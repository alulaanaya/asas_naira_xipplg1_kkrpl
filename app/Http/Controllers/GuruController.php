<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Mapel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller untuk mengelola data guru (CRUD) di panel admin.
 */
class GuruController extends Controller
{
    /**
     * Menampilkan daftar data guru dengan dukungan pencarian kata kunci dan filter mapel.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $mapelId = $request->query('mapel_id');

        // Urutkan id_guru (VARCHAR) secara numerik dan muat relasi mapel serta user
        $query = Guru::with(['mapel', 'user'])
            ->orderByRaw('CAST(id_guru AS UNSIGNED) ASC')
            ->orderBy('id_guru');

        // Filter berdasarkan mata pelajaran jika dipilih
        if (!empty($mapelId)) {
            $query->where('id_mapel', $mapelId);
        }

        // Pencarian berdasarkan nama guru, NIP, atau nama mapel
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_guru', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%")
                    ->orWhereHas('mapel', function ($m) use ($search) {
                        $m->where('nama_mapel', 'like', "%{$search}%");
                    });
            });
        }

        return view('dataguru', [
            'gurus' => $query->get(),
            'mapels' => Mapel::orderBy('nama_mapel')->get(),
            'search' => $search,
            'selectedMapel' => $mapelId,
            'canCrud' => auth()->check(),
        ]);
    }

    /**
     * Menampilkan halaman form tambah data guru.
     */
    public function create(): View
    {
        return view('tambahguru', [
            'mapels' => Mapel::orderBy('nama_mapel')->get(),
        ]);
    }

    /**
     * Menyimpan data guru baru ke tabel tbl_guru.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validasi input form tambah guru
        $request->validate([
            'id_guru' => 'nullable|string|max:50',
            'nama_guru' => 'required_without:nama|nullable|string|max:150',
            'nama' => 'required_without:nama_guru|nullable|string|max:150',
            'nip' => 'required|string|max:100',
            'id_mapel' => 'nullable|exists:tbl_mapel,id_mapel',
            'foto' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:50',
        ]);

        // Normalisasi nama guru, format NIP, dan mapel opsional
        $namaGuru = trim((string) ($request->input('nama_guru') ?? $request->input('nama')));
        $nipBaru = $this->formatNip($request->nip);
        $idMapel = $request->filled('id_mapel') ? $request->input('id_mapel') : null;

        // Cegah duplikasi NIP (case-insensitive)
        if (Guru::whereRaw('LOWER(nip) = ?', [mb_strtolower($nipBaru)])->exists()) {
            return back()
                ->withInput()
                ->withErrors(['nip' => 'NIP tersebut sudah digunakan oleh guru lain.']);
        }

        // Gunakan id_guru kustom jika diisi, atau generate otomatis jika kosong
        $idGuruInput = trim((string) $request->input('id_guru', ''));
        $idGuru = $idGuruInput !== '' ? $idGuruInput : $this->generateIdGuru();

        // Pastikan id_guru unik jika terjadi tabrakan
        if (Guru::where('id_guru', $idGuru)->exists()) {
            $idGuru = $this->generateIdGuru();
        }

        Guru::create([
            'id_guru' => $idGuru,
            'nama_guru' => $namaGuru,
            'nip' => $nipBaru,
            'id_user' => auth()->id(),
            'id_mapel' => $idMapel,
            'foto' => $this->resolveFoto($request, 'images/gurucowok.jpg'),
        ]);

        return redirect()->route('admin.dataguru.index')
            ->with('success', 'Data guru baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan halaman form edit data guru berdasarkan id_guru.
     */
    public function edit(string $id): View
    {
        $guru = $this->findGuruById($id);

        return view('editguru', [
            'guru' => $guru,
            'mapels' => Mapel::orderBy('nama_mapel')->get(),
        ]);
    }

    /**
     * Memperbarui data guru yang sudah ada berdasarkan id_guru.
     */
    public function update(Request $request, string $id): RedirectResponse
    {
        // Validasi input form edit guru
        $request->validate([
            'nama_guru' => 'required_without:nama|nullable|string|max:150',
            'nama' => 'required_without:nama_guru|nullable|string|max:150',
            'nip' => 'required|string|max:100',
            'id_mapel' => 'nullable|exists:tbl_mapel,id_mapel',
            'foto' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:50',
        ]);

        $guru = $this->findGuruById($id);
        $namaGuru = trim((string) ($request->input('nama_guru') ?? $request->input('nama')));
        $nipBaru = $this->formatNip($request->nip);
        $idMapel = $request->filled('id_mapel') ? $request->input('id_mapel') : null;

        // Pastikan NIP baru tidak dipakai oleh guru lain
        $nipDipakai = Guru::where('id_guru', '!=', $guru->id_guru)
            ->whereRaw('LOWER(nip) = ?', [mb_strtolower($nipBaru)])
            ->exists();

        if ($nipDipakai) {
            return back()
                ->withInput()
                ->withErrors(['nip' => 'NIP tersebut sudah digunakan oleh guru lain.']);
        }

        $guru->update([
            'nama_guru' => $namaGuru,
            'nip' => $nipBaru,
            'id_user' => auth()->id(),
            'id_mapel' => $idMapel,
            'foto' => $this->resolveFoto($request, $guru->foto ?? 'images/gurucowok.jpg'),
        ]);

        return redirect()->route('admin.dataguru.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    /**
     * Menghapus data guru berdasarkan id_guru.
     */
    public function destroy(string $id): RedirectResponse
    {
        $guru = $this->findGuruById($id);
        $guru->delete();

        return redirect()->route('admin.dataguru.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }

    /**
     * Mencari data guru berdasarkan primary key VARCHAR id_guru.
     */
    private function findGuruById(string $id): Guru
    {
        $decodedId = urldecode($id);

        return Guru::where('id_guru', $decodedId)->firstOrFail();
    }

    /**
     * Menghasilkan id_guru angka berurutan berikutnya (misalnya 10, 11, dst.)
     * berdasarkan nilai numerik terbesar yang sudah ada di tbl_guru.
     */
    private function generateIdGuru(): string
    {
        $maxNumber = Guru::pluck('id_guru')
            ->map(function ($id) {
                $trimmed = trim((string) $id);

                return ctype_digit($trimmed) ? (int) $trimmed : 0;
            })
            ->max() ?? 0;

        do {
            $maxNumber++;
            $id = (string) $maxNumber;
        } while (Guru::where('id_guru', $id)->exists());

        return $id;
    }

    /**
     * Menyeragamkan format penulisan NIP dengan awalan "NIP. ".
     */
    private function formatNip(?string $value): string
    {
        $cleaned = trim((string) $value);
        $body = preg_replace('/^nip\.?\s*/i', '', $cleaned);

        return 'NIP. ' . trim((string) $body);
    }

    /**
     * Menentukan path file foto guru dari input foto/gender atau nilai fallback.
     */
    private function resolveFoto(Request $request, ?string $fallback = null): string
    {
        $raw = trim((string) ($request->input('foto') ?: $request->input('gender') ?: ''));
        $lower = mb_strtolower($raw);

        if (in_array($lower, ['cewek', 'perempuan', 'female', 'images/gurucewek.png', '/images/gurucewek.png'], true)) {
            return 'images/gurucewek.png';
        }

        if (in_array($lower, ['cowok', 'laki-laki', 'laki', 'male', 'images/gurucowok.jpg', '/images/gurucowok.jpg'], true)) {
            return 'images/gurucowok.jpg';
        }

        if ($raw !== '') {
            return ltrim($raw, '/');
        }

        return $fallback ?: 'images/gurucowok.jpg';
    }
}