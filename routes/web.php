<?php

use Illuminate\Support\Facades\Route;

// Halaman Dashboard
Route::get('/', function () {
    return view('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

// Halaman Data Guru
Route::get('/dataguru', function () {
    return view('dataguru');
});


