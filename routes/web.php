<?php

<<<<<<< HEAD
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\AuthUserController;
use App\Http\Middleware\EnsureInternalAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// 1. Halaman Utama (http://127.0.0.1:8000) -> Tampilan Welcome Customer + Tombol Login Admin
Route::get('/', function () {
    return view('auth.welcome');
})->name('home');

// 2. Halaman Login Admin Desktop ("Hai! Masuk Admin" sesuai Desktop-6)
Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login');

Route::post('/admin/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'string', function ($attribute, $value, $fail) {
            if (!preg_match('/^[^@\s]+@[^@\s]+\.[^@\s]+$/', (string) $value)) {
                $fail('Format email tidak valid.');
            }
        }],
        'password' => ['required', 'string'],
    ]);

    $email = strtolower(trim((string) $credentials['email']));

    if (!str_ends_with($email, '@moodstation_cafe.com')) {
        return back()->withErrors([
            'email' => 'Login admin wajib memakai email @moodstation_cafe.com.',
        ])->withInput();
    }

    if (Auth::attempt([
        'email' => $credentials['email'],
        'password' => $credentials['password'],
    ], $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->route('admin.dashboard');
    }

    return back()->withErrors([
        'email' => 'Email atau kata sandi admin salah.',
    ])->withInput();
})->name('admin.login.submit');

// 3. Halaman Autentikasi Customer (Mobile Card sesuai Figma)
Route::get('/preview/{screen}', function (string $screen) {
    $allowed = ['welcome', 'signup', 'signin', 'phone', 'otp', 'reset', 'splash'];
    abort_unless(in_array($screen, $allowed, true), 404);
    return view("auth.{$screen}");
})->name('auth.preview');

Route::get('/auth/{screen?}', [AuthUserController::class, 'showScreen'])->name('auth.screen');
Route::post('/auth/register', [AuthUserController::class, 'register'])->name('auth.register');
Route::post('/auth/login', [AuthUserController::class, 'login'])->name('auth.login');
Route::post('/auth/reset', [AuthUserController::class, 'sendResetCode'])->name('auth.reset');
Route::post('/auth/whatsapp/send', [AuthUserController::class, 'sendWhatsAppLink'])->name('auth.whatsapp.send');
Route::get('/auth/whatsapp/verify/{user}', [AuthUserController::class, 'verifyWhatsAppLink'])
    ->middleware('signed')
    ->name('auth.whatsapp.verify');

Route::post('/auth/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('auth.logout');

// 4. Area Customer & Admin setelah Login
Route::middleware('auth')->group(function () {
    Route::get('/customer', [AuthUserController::class, 'customerArea'])->name('customer.external');
    Route::get('/customer/home', [AuthUserController::class, 'customerArea'])->name('customer.home');
    Route::get('/internal/admin/stok', function () {
        return redirect()->route('admin.dashboard');
    })->middleware(EnsureInternalAdmin::class)->name('admin.stok');

    // Dashboard & CRUD User Admin
    Route::prefix('admin')->middleware(EnsureInternalAdmin::class)->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::resource('users', AdminUserController::class)->except(['show']);
    });

    // Rute lama dialihkan ke dashboard/users supaya tidak nyasar ke stok
    Route::get('/internal/admin', fn () => redirect()->route('admin.dashboard'))->name('admin.internal');
    Route::get('/internal/admin/users', fn () => redirect()->route('admin.users.index'))->name('admin.users');
    Route::get('/admin/internal', fn () => redirect()->route('admin.dashboard'))->name('admin.internal.home');
});

// 5. REST API Users
Route::middleware(['auth', EnsureInternalAdmin::class])
    ->prefix('api/users')
    ->group(function () {
        Route::get('/', [UserApiController::class, 'index']);
        Route::get('/{id}', [UserApiController::class, 'show'])->whereNumber('id');
        Route::post('/', [UserApiController::class, 'store']);
        Route::put('/{id}', [UserApiController::class, 'update'])->whereNumber('id');
        Route::delete('/{id}', [UserApiController::class, 'destroy'])->whereNumber('id');
    });
=======
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('menus.index'));

Route::get('/menu', [MenuController::class, 'index'])->name('menus.index');
Route::get('/menu/{menu}', [MenuController::class, 'show'])
    ->whereNumber('menu')
    ->name('menus.show');

Route::prefix('admin/menu')->name('admin.menus.')->group(function () {
    Route::get('/', [MenuController::class, 'adminIndex'])->name('index');
    Route::get('/create', [MenuController::class, 'create'])->name('create');
    Route::post('/', [MenuController::class, 'store'])->name('store');
    Route::get('/{menu}/edit', [MenuController::class, 'edit'])->name('edit');
    Route::put('/{menu}', [MenuController::class, 'update'])->name('update');
    Route::delete('/{menu}', [MenuController::class, 'destroy'])->name('destroy');
});
>>>>>>> origin/milestone/m11/moods-products
