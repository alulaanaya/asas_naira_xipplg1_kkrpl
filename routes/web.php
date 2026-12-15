<?php

use App\Http\Controllers\AuthController;
use App\Models\Guru;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Helper otomatis menambahkan prefix "NIP. " tanpa menggandakan jika sudah ada
$formatNip = function (?string $value): string {
    $cleaned = trim((string) $value);
    $body = preg_replace('/^nip\.?\s*/i', '', $cleaned);
    return 'NIP. ' . trim((string) $body);
};

// Helper ambil data guru & mapel dari database (bukan session)
$getDataGuru = function (Request $request): array {
    $search = trim((string) $request->query('q', ''));
    $mapelId = $request->query('mapel_id');

    $query = Guru::with(['mapel', 'user'])->orderBy('id_guru');

    if (!empty($mapelId)) {
        $query->where('id_mapel', $mapelId);
    }

    if ($search !== '') {
        $query->where(function ($q) use ($search) {
            // Cari berdasarkan kolom nama_guru di tbl_guru
            $q->where('nama_guru', 'like', "%{$search}%")
                ->orWhere('nip', 'like', "%{$search}%")
                ->orWhereHas('mapel', function ($m) use ($search) {
                    $m->where('nama_mapel', 'like', "%{$search}%");
                });
        });
    }

    return [
        'gurus' => $query->get(),
        'mapels' => Mapel::orderBy('nama_mapel')->get(),
        'search' => $search,
        'selectedMapel' => $mapelId,
        'canCrud' => auth()->check(),
    ];
};

// Masuk langsung ke tampilan admin (bisa dilihat tanpa login)
Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

// Alias agar akses langsung ke /dashboard, /dataguru, /about tetap jalan
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->name('dashboard');

Route::get('/dataguru', function () {
    return redirect()->route('admin.dataguru.index');
})->name('dataguru.index');

Route::get('/about', function () {
    return redirect()->route('admin.about');
})->name('about');

// Route login untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('proses_login');
});

// Halaman bisa dibuka tanpa login (mode lihat saja sebelum login)
Route::prefix('admin')->name('admin.')->group(function () use ($getDataGuru, $formatNip) {
    Route::get('/dashboard', function () {
        return view('dashboard', ['canCrud' => auth()->check()]);
    })->name('dashboard');

    Route::get('/dataguru', function (Request $request) use ($getDataGuru) {
        return view('dataguru', $getDataGuru($request));
    })->name('dataguru.index');

    Route::get('/about', function () {
        return view('about', ['canCrud' => auth()->check()]);
    })->name('about');

    // Aksi CRUD baru bisa dilakukan setelah login
    Route::middleware(['auth'])->group(function () use ($formatNip) {
        Route::get('/dataguru/create', function () {
            return view('tambahguru', [
                'mapels' => Mapel::orderBy('nama_mapel')->get(),
            ]);
        })->name('dataguru.create');

        Route::post('/dataguru', function (Request $request) use ($formatNip) {
            // Terima nama_guru maupun nama agar kompatibel dengan form
            $request->validate([
                'nama_guru' => 'required_without:nama|nullable|string|max:150',
                'nama' => 'required_without:nama_guru|nullable|string|max:150',
                'nip' => 'required|string|max:100',
                'id_mapel' => 'nullable|exists:tbl_mapel,id_mapel',
                'foto' => 'nullable|string|max:255',
            ]);

            $namaGuru = trim((string) ($request->input('nama_guru') ?? $request->input('nama')));
            $nipBaru = $formatNip($request->nip);

            if (Guru::whereRaw('LOWER(nip) = ?', [mb_strtolower($nipBaru)])->exists()) {
                return back()
                    ->withInput()
                    ->withErrors(['nip' => 'NIP tersebut sudah digunakan oleh guru lain.']);
            }

            Guru::create([
                'nama_guru' => $namaGuru,
                'nip' => $nipBaru,
                'id_user' => auth()->id(),
                'id_mapel' => $request->id_mapel,
                'foto' => $request->input('foto', 'images/gurucowok.jpg') ?: 'images/gurucowok.jpg',
            ]);

            return redirect()->route('admin.dataguru.index')
                ->with('success', 'Data guru baru berhasil ditambahkan.');
        })->name('dataguru.store');

        Route::get('/dataguru/{id}/edit', function ($id) {
            $guru = Guru::findOrFail($id);

            return view('editguru', [
                'guru' => $guru,
                'mapels' => Mapel::orderBy('nama_mapel')->get(),
            ]);
        })->name('dataguru.edit');

        Route::put('/dataguru/{id}', function (Request $request, $id) use ($formatNip) {
            // Terima nama_guru maupun nama agar tidak gagal validasi saat form mengirim salah satunya
            $request->validate([
                'nama_guru' => 'required_without:nama|nullable|string|max:150',
                'nama' => 'required_without:nama_guru|nullable|string|max:150',
                'nip' => 'required|string|max:100',
                'id_mapel' => 'nullable|exists:tbl_mapel,id_mapel',
                'foto' => 'nullable|string|max:255',
            ]);

            $guru = Guru::findOrFail($id);
            $namaGuru = trim((string) ($request->input('nama_guru') ?? $request->input('nama')));
            $nipBaru = $formatNip($request->nip);

            $nipDipakai = Guru::where('id_guru', '!=', $guru->id_guru)
                ->whereRaw('LOWER(nip) = ?', [mb_strtolower($nipBaru)])
                ->exists();

            if ($nipDipakai) {
                return back()
                    ->withInput()
                    ->withErrors(['nip' => 'NIP tersebut sudah digunakan oleh guru lain.']);
            }

            // Simpan ke kolom nama_guru dan foto sesuai struktur tabel tbl_guru
            $guru->update([
                'nama_guru' => $namaGuru,
                'nip' => $nipBaru,
                'id_user' => auth()->id(),
                'id_mapel' => $request->id_mapel,
                'foto' => $request->input('foto', $guru->foto ?? 'images/gurucowok.jpg') ?: 'images/gurucowok.jpg',
            ]);

            return redirect()->route('admin.dataguru.index')
                ->with('success', 'Data guru berhasil diperbarui.');
        })->name('dataguru.update');

        Route::delete('/dataguru/{id}', function ($id) {
            $guru = Guru::findOrFail($id);
            $guru->delete();

            return redirect()->route('admin.dataguru.index')
                ->with('success', 'Data guru berhasil dihapus.');
        })->name('dataguru.destroy');
    });
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');