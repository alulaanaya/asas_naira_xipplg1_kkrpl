<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan form login
    public function showLoginForm()
    {
        return view('login');
    }

    // Menggunakan LoginRequest (validasi otomatis terjadi sebelum fungsi ini dijalankan)
    public function login(LoginRequest $request)
    {
        // Jalankan logika autentikasi yang ada di LoginRequest
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended('/admin/dashboard');
    }

    // Memproses logout -> kembali ke dashboard admin (mode lihat), tombol navbar jadi Login
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin/dashboard');
    }
}