<?php

use App\Http\Controllers\AuthUserController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('auth.screen', ['screen' => 'welcome']);
});

// Halaman autentikasi
Route::get('/auth/{screen?}', [AuthUserController::class, 'showScreen'])
    ->name('auth.screen');

// Registrasi Customer
Route::post('/auth/register', [AuthUserController::class, 'register'])
    ->name('auth.register');

// Login Admin dan Customer
Route::post('/auth/login', [AuthUserController::class, 'login'])
    ->name('auth.login');

// Logout
Route::post('/auth/logout', [AuthUserController::class, 'logout'])
    ->middleware('auth')
    ->name('auth.logout');

// Halaman Customer
Route::get('/customer', [AuthUserController::class, 'customerArea'])
    ->middleware('auth')
    ->name('customer.external');

// Halaman Internal Admin
Route::get('/internal/admin', [AuthUserController::class, 'internalAdminArea'])
    ->middleware(['auth', 'admin.internal'])
    ->name('admin.internal');

// Verifikasi WhatsApp
Route::post('/auth/whatsapp/send', [AuthUserController::class, 'sendWhatsAppLink'])
    ->name('auth.whatsapp.send');

Route::get('/auth/whatsapp/verify/{user}', [AuthUserController::class, 'verifyWhatsAppLink'])
    ->middleware('signed')
    ->name('auth.whatsapp.verify');