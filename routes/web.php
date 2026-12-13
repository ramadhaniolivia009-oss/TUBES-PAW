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
    'otp',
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

Route::get('/internal/admin', function () {
    return redirect()->route('admin.stok');
})->middleware(EnsureInternalAdmin::class)->name('admin.internal');

Route::get('/internal/admin/stok', function () {
    return view('admin.stok');
})->middleware(EnsureInternalAdmin::class)->name('admin.stok');

// Halaman User & Account
Route::get('/internal/admin/users', function () {
    $users = \App\Models\User::select(
        'id',
        'name',
        'email',
        'phone',
        'role',
        'is_active',
        'created_at'
    )->orderByDesc('id')->get();

    return view('admin.users', compact('users'));
})->middleware(EnsureInternalAdmin::class)->name('admin.users');

Route::get('/internal/admin/mutasi', function () {
    return view('admin.mutasi');
})->middleware(EnsureInternalAdmin::class)->name('admin.mutasi');

Route::get('/internal/admin/opname', function () {
    return view('admin.opname');
})->middleware(EnsureInternalAdmin::class)->name('admin.opname');

Route::get('/admin/internal', [AuthUserController::class, 'internalAdminArea'])
    ->middleware(EnsureInternalAdmin::class)
    ->name('admin.internal.home');

});

Route::middleware(['auth', EnsureInternalAdmin::class])
    ->prefix('api/users')
    ->group(function () {

        Route::get('/', [UserApiController::class, 'index']);

        Route::get('/{id}', [UserApiController::class, 'show'])
            ->whereNumber('id');

        Route::post('/', [UserApiController::class, 'store']);

        Route::put('/{id}', [UserApiController::class, 'update'])
            ->whereNumber('id');

        Route::delete('/{id}', [UserApiController::class, 'destroy'])
            ->whereNumber('id');
    });
use App\Http\Controllers\Admin\AdminUserController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', AdminUserController::class)->except(['show']);
});