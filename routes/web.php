<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Helper data default guru agar tidak berulang
$defaultGuru = [
    ['nama' => 'P. Taufik H, S.Kom', 'nip' => 'NIP. 001 001 001', 'jabatan' => 'Kaprog PPLG', 'mapel' => '', 'foto' => 'images/gurucowok.jpg'],
    ['nama' => 'P. Zul Hilmi, S.T', 'nip' => 'NIP. 002 002 002', 'jabatan' => 'Kabeng PPLG', 'mapel' => '', 'foto' => 'images/gurucowok.jpg'],
    ['nama' => 'P. Andi M. P, S.Kom', 'nip' => 'NIP. 003 003 003', 'jabatan' => 'Konsentrasi Keahlian', 'mapel' => '(Figma, Desain)', 'foto' => 'images/gurucowok.jpg'],
    ['nama' => 'P. Adi Iasan, S.T', 'nip' => 'NIP. 004 004 004', 'jabatan' => 'Konsentrasi Keahlian', 'mapel' => '(CSS, Frontend)', 'foto' => 'images/gurucowok.jpg'],
    ['nama' => 'P. Bintang A. W, S.T', 'nip' => 'NIP. 005 005 005', 'jabatan' => 'Konsentrasi Keahlian', 'mapel' => '(Laravel, Backend)', 'foto' => 'images/gurucowok.jpg'],
    ['nama' => 'P. Deni M, S.T', 'nip' => 'NIP. 006 006 006', 'jabatan' => 'Konsentrasi Keahlian', 'mapel' => '(Database, Backend)', 'foto' => 'images/gurucowok.jpg'],
    ['nama' => 'B. Lisye D.I, S.Kom', 'nip' => 'NIP. 007 007 007', 'jabatan' => 'Mapel Pilihan', 'mapel' => '(Android)', 'foto' => 'images/gurucewek.png'],
    ['nama' => 'B. Suminar, S.Kom., M.Kom', 'nip' => 'NIP. 008 008 008', 'jabatan' => 'Mapel Pilihan', 'mapel' => '(BRD)', 'foto' => 'images/gurucewek.png'],
];

// Route khusus tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('proses_login');
});

// Route publik / guest (bisa diakses tanpa login)
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/dataguru', function (Request $request) use ($defaultGuru) {
    if (!$request->session()->has('data_guru')) {
        $request->session()->put('data_guru', $defaultGuru);
    }

    return view('dataguru', [
        'gurus' => $request->session()->get('data_guru'),
    ]);
})->name('dataguru.index');

Route::get('/about', function () {
    return view('about');
})->name('about');

// Route khusus admin (URL diawali /admin dan butuh login + role admin)
Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () use ($defaultGuru) {
        Route::get('/dataguru/create', function () {
            return view('tambahguru');
        })->name('dataguru.create');

        Route::post('/dataguru', function (Request $request) use ($defaultGuru) {
            if (!$request->session()->has('data_guru')) {
                $request->session()->put('data_guru', $defaultGuru);
            }

            $request->validate([
                'nama' => 'required|string|max:150',
                'nip' => 'required|string|max:100',
                'jabatan' => 'required|string|max:150',
                'mapel' => 'nullable|string|max:150',
                'gender' => 'required|in:cowok,cewek',
            ]);

            $gurus = $request->session()->get('data_guru', []);
            $gurus[] = [
                'nama' => $request->nama,
                'nip' => $request->nip,
                'jabatan' => $request->jabatan,
                'mapel' => $request->mapel ?? '',
                'foto' => $request->gender === 'cewek'
                    ? 'images/gurucewek.png'
                    : 'images/gurucowok.jpg',
            ];

            $request->session()->put('data_guru', $gurus);

            return redirect('/dataguru')->with('success', 'Data guru baru berhasil ditambahkan.');
        })->name('dataguru.store');

        Route::get('/dataguru/{id}/edit', function (Request $request, $id) use ($defaultGuru) {
            if (!$request->session()->has('data_guru')) {
                $request->session()->put('data_guru', $defaultGuru);
            }

            $gurus = $request->session()->get('data_guru', []);
            abort_unless(array_key_exists($id, $gurus), 404);

            return view('editguru', [
                'id' => $id,
                'guru' => $gurus[$id],
            ]);
        })->name('dataguru.edit');

        Route::put('/dataguru/{id}', function (Request $request, $id) use ($defaultGuru) {
            if (!$request->session()->has('data_guru')) {
                $request->session()->put('data_guru', $defaultGuru);
            }

            $request->validate([
                'nama' => 'required|string|max:150',
                'nip' => 'required|string|max:100',
                'jabatan' => 'required|string|max:150',
                'mapel' => 'nullable|string|max:150',
            ]);

            $gurus = $request->session()->get('data_guru', []);
            abort_unless(array_key_exists($id, $gurus), 404);

            $gurus[$id]['nama'] = $request->nama;
            $gurus[$id]['nip'] = $request->nip;
            $gurus[$id]['jabatan'] = $request->jabatan;
            $gurus[$id]['mapel'] = $request->mapel ?? '';

            $request->session()->put('data_guru', $gurus);

            return redirect('/dataguru')->with('success', 'Data guru berhasil diperbarui.');
        })->name('dataguru.update');

        // Route ubah password
        Route::get('/ubah-password', [PasswordController::class, 'edit'])->name('password.edit');
        Route::put('/ubah-password', [PasswordController::class, 'update'])->name('password.update');
    });

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
