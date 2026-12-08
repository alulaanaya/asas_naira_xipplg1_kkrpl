<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/dataguru', function () {
    return view('dataguru');
});

Route::get('/about', function () {
    return view('about');
});
