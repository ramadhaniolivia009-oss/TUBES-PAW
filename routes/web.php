<?php

use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\AuthUserController;
use App\Http\Middleware\EnsureInternalAdmin;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('auth.screen', ['screen' => 'welcome']);
});

// Preview halaman autentikasi
Route::get('/preview/{screen}', function (string $screen) {
    $allowed = [
        'welcome',
        'signup',
        'signin',
        'phone',
        'reset',
        'splash',
    ];

    abort_unless(in_array($screen, $allowed, true), 404);

    return view("auth.{$screen}");
})->name('auth.preview');

// Halaman autentikasi
Route::get('/auth/{screen?}', [AuthUserController::class, 'showScreen'])
    ->name('auth.screen');

// Registrasi
Route::post('/auth/register', [AuthUserController::class, 'register'])
    ->name('auth.register');

// Login
Route::post('/auth/login', [AuthUserController::class, 'login'])
    ->name('auth.login');

// Kirim kode reset password
Route::post('/auth/reset', [AuthUserController::class, 'sendResetCode'])
    ->name('auth.reset');

// Logout
Route::post('/auth/logout', [AuthUserController::class, 'logout'])
    ->middleware('auth')
    ->name('auth.logout');

// Verifikasi WhatsApp
Route::post('/auth/whatsapp/send', [AuthUserController::class, 'sendWhatsAppLink'])
    ->name('auth.whatsapp.send');

Route::get('/auth/whatsapp/verify/{user}', [AuthUserController::class, 'verifyWhatsAppLink'])
    ->middleware('signed')
    ->name('auth.whatsapp.verify');

// Halaman customer dan admin
Route::middleware('auth')->group(function () {

    // Halaman customer
    Route::get('/customer', [AuthUserController::class, 'customerArea'])
        ->name('customer.external');

    Route::get('/customer/home', [AuthUserController::class, 'customerArea'])
        ->name('customer.home');

    // Halaman admin internal
    Route::get('/internal/admin', [AuthUserController::class, 'internalAdminArea'])
        ->middleware(EnsureInternalAdmin::class)
        ->name('admin.internal');

    Route::get('/admin/internal', [AuthUserController::class, 'internalAdminArea'])
        ->middleware(EnsureInternalAdmin::class)
        ->name('admin.internal.home');

});

// REST API USER (GET ONLY)
Route::middleware('auth')->group(function () {

    // Menampilkan daftar user (khusus admin)
    Route::get('/api/users', [UserApiController::class, 'index'])
        ->middleware(EnsureInternalAdmin::class);

    // Menampilkan detail user berdasarkan ID
    Route::get('/api/users/{id}', [UserApiController::class, 'show'])
        ->whereNumber('id');

});