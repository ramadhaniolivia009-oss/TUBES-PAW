<?php

use Illuminate\Support\Facades\Route;

// Cek tampilan halaman pertama (Welcome) saja
Route::get('/preview/welcome', function () {
    return view('auth.welcome');
})->name('auth.preview.welcome');