<?php

use App\Http\Controllers\Api\MenuApiController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Middleware\EnsureInternalAdmin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

// Public API
Route::get('/menu', [MenuApiController::class, 'index']);
Route::get('/menu/{menu}', [MenuApiController::class, 'show'])->whereNumber('menu');

// Auth API (untuk dapat Bearer Token di Postman)
Route::post('/login', function (Request $request) {
    $data = $request->validate([
        'email' => ['required', 'string'],
        'password' => ['required', 'string'],
    ]);

    $user = User::where('email', strtolower(trim($data['email'])))->first();
    $lockedPrefix = (string) config('moods_user.locked_password_prefix', 'LOCKED_');

    if (!$user || str_starts_with((string) $user->password, $lockedPrefix) || !Hash::check($data['password'], $user->password)) {
        return response()->json(['message' => 'Email atau password salah.'], 401);
    }

    if ((int) $user->is_active !== 1) {
        return response()->json(['message' => 'Akun belum aktif.'], 403);
    }

    $token = $user->createToken('postman')->plainTextToken;

    return response()->json([
        'message' => 'Login berhasil.',
        'token_type' => 'Bearer',
        'token' => $token,
        'user' => $user->only(['id', 'name', 'email', 'role']),
    ]);
});

// Protected API (butuh Bearer Token)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());

    Route::post('/logout', function (Request $request) {
        $request->user()->currentAccessToken()?->delete();
        return response()->json(['message' => 'Logout berhasil.']);
    });

    Route::middleware(EnsureInternalAdmin::class)
        ->prefix('users')
        ->group(function () {
            Route::get('/', [UserApiController::class, 'index']);
            Route::get('/{id}', [UserApiController::class, 'show'])->whereNumber('id');
            Route::post('/', [UserApiController::class, 'store']);
            Route::put('/{id}', [UserApiController::class, 'update'])->whereNumber('id');
            Route::delete('/{id}', [UserApiController::class, 'destroy'])->whereNumber('id');
        });
});