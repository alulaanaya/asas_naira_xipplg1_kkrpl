<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller untuk menampilkan halaman publik (mode tamu) tanpa memerlukan login.
 */
class TamuController extends Controller
{
    /**
     * Menampilkan halaman dashboard untuk tamu.
     */
    public function dashboard(): View
    {
        return view('tamu.dashboard');
    }

    /**
     * Menampilkan daftar data guru untuk tamu dengan dukungan filter mapel dan pencarian.
     */
    public function dataGuru(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $mapelId = $request->query('mapel_id');

        // Urutkan data guru berdasarkan id_guru dan muat relasi mapel
        $query = Guru::with('mapel')->orderBy('id_guru');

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

        return view('tamu.dataguru', [
            'gurus' => $query->get(),
            'mapels' => Mapel::orderBy('nama_mapel')->get(),
            'search' => $search,
            'selectedMapel' => $mapelId,
        ]);
    }

    /**
     * Menampilkan halaman about untuk tamu.
     */
    public function about(): View
    {
        return view('tamu.about');
    }
}