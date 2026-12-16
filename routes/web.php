<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\TamuController;
use Illuminate\Support\Facades\Route;

// Halaman tamu (tanpa login) untuk Dashboard, Data Guru, dan About
Route::prefix('tamu')->name('tamu.')->group(function () {
    Route::get('/dashboard', [TamuController::class, 'dashboard'])->name('dashboard');
    Route::get('/dataguru', [TamuController::class, 'dataGuru'])->name('dataguru.index');
    Route::get('/about', [TamuController::class, 'about'])->name('about');
});

// Masuk langsung ke halaman tamu (tanpa login)
Route::get('/', function () {
    return redirect()->route('tamu.dashboard');
});

// Alias agar akses langsung ke /dashboard, /dataguru, /about mengarah ke tamu
Route::get('/dashboard', function () {
    return redirect()->route('tamu.dashboard');
})->name('dashboard');

Route::get('/dataguru', function () {
    return redirect()->route('tamu.dataguru.index');
})->name('dataguru.index');

Route::get('/about', function () {
    return redirect()->route('tamu.about');
})->name('about');

// Route untuk tamu (tidak login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('proses_login');
});

// Halaman admin (mode lihat saja sebelum login, CRUD setelah login)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard', ['canCrud' => auth()->check()]);
    })->name('dashboard');

    Route::get('/dataguru', [GuruController::class, 'index'])->name('dataguru.index');

    Route::get('/about', function () {
        return view('about', ['canCrud' => auth()->check()]);
    })->name('about');

    // Aksi CRUD baru bisa dilakukan setelah login
    Route::middleware(['auth'])->group(function () {
        Route::get('/dataguru/create', [GuruController::class, 'create'])->name('dataguru.create');
        Route::post('/dataguru', [GuruController::class, 'store'])->name('dataguru.store');
        Route::get('/dataguru/{id}/edit', [GuruController::class, 'edit'])->name('dataguru.edit')->where('id', '[^/]+');
        Route::put('/dataguru/{id}', [GuruController::class, 'update'])->name('dataguru.update')->where('id', '[^/]+');
        Route::delete('/dataguru/{id}', [GuruController::class, 'destroy'])->name('dataguru.destroy')->where('id', '[^/]+');
    });
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');