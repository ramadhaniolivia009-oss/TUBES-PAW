<?php

use App\Http\Controllers\Admin\AdminCategoryTableController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\AuthUserController;
use App\Http\Controllers\MenuController;
use App\Http\Middleware\EnsureInternalAdmin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

// 1. Halaman Utama
Route::get('/', function () {
    return view('auth.welcome');
})->name('home');

// 1b. Katalog Menu Customer
Route::get('/menu', [MenuController::class, 'index'])->name('menus.index');
Route::get('/menu/{menu}', [MenuController::class, 'show'])
    ->whereNumber('menu')
    ->name('menus.show');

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
    $companyDomain = strtolower((string) config('moods_user.admin_company_domain', '@moodstation_cafe.com'));

    if (!str_ends_with($email, $companyDomain)) {
        return back()->withErrors([
            'email' => "Login admin wajib memakai email {$companyDomain}.",
        ])->withInput();
    }

    $user = User::where('email', $email)->first();
    $lockedPrefix = (string) config('moods_user.locked_password_prefix', 'LOCKED_');

    if (!$user || str_starts_with((string) $user->password, $lockedPrefix) || !Hash::check($credentials['password'], $user->password)) {
        return back()->withErrors([
            'email' => 'Email atau kata sandi admin salah.',
        ])->withInput();
    }

    if ((int) $user->is_active !== 1) {
        return back()->withErrors([
            'email' => 'Akun admin belum aktif.',
        ])->withInput();
    }

    $internalRoles = (array) config('moods_user.internal_roles', ['admin']);

    if (!in_array($user->role, $internalRoles, true)) {
        return back()->withErrors([
            'email' => 'Akun ini tidak memiliki akses ke panel admin.',
        ])->withInput();
    }

    Auth::login($user, $request->boolean('remember'));
    $request->session()->regenerate();

    return redirect()->route('admin.dashboard');
})->name('admin.login.submit');

// 3. Halaman Autentikasi Customer
Route::get('/preview/{screen}', function (string $screen) {
    $allowed = ['welcome', 'signup', 'signin', 'reset', 'splash'];
    abort_unless(in_array($screen, $allowed, true), 404);
    return view("auth.{$screen}");
})->name('auth.preview');

Route::get('/auth/{screen?}', [AuthUserController::class, 'showScreen'])->name('auth.screen');
Route::post('/auth/register', [AuthUserController::class, 'register'])->name('auth.register');
Route::post('/auth/login', [AuthUserController::class, 'login'])->name('auth.login');
Route::post('/auth/reset', [AuthUserController::class, 'sendResetCode'])->name('auth.reset');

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

    // Dashboard, Pesanan, Kategori & Meja, CRUD User & Menu Admin
    Route::prefix('admin')
        ->middleware(EnsureInternalAdmin::class)
        ->name('admin.')
        ->group(function () {
            Route::get('/dashboard', function () {
                return view('admin.dashboard');
            })->name('dashboard');

            Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
            Route::patch('/pesanan/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
            Route::delete('/pesanan/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');

            Route::get('/categories-tables', function () {
                return view('admin.categories-tables');
            })->name('categories-tables.index');

<<<<<<< HEAD
            Route::resource('users', AdminUserController::class)->except(['show']);

            // CRUD Menu Admin
            Route::prefix('menu')->name('menus.')->group(function () {
                Route::get('/', [MenuController::class, 'adminIndex'])->name('index');
                Route::get('/create', [MenuController::class, 'create'])->name('create');
                Route::post('/', [MenuController::class, 'store'])->name('store');
                Route::get('/{menu}/edit', [MenuController::class, 'edit'])->name('edit');
                Route::put('/{menu}', [MenuController::class, 'update'])->name('update');
                Route::delete('/{menu}', [MenuController::class, 'destroy'])->name('destroy');
            });
        });
=======
        // CRUD Menu Admin
        Route::prefix('menus')->name('menus.')->group(function () {
            Route::get('/', [MenuController::class, 'adminIndex'])->name('index');
            Route::get('/create', [MenuController::class, 'create'])->name('create');
            Route::post('/', [MenuController::class, 'store'])->name('store');
            Route::get('/{menu}/edit', [MenuController::class, 'edit'])->name('edit');
            Route::put('/{menu}', [MenuController::class, 'update'])->name('update');
            Route::delete('/{menu}', [MenuController::class, 'destroy'])->name('destroy');
        });

        // Kategori & Meja / Layanan
        Route::prefix('categories-tables')->name('categories_tables.')->group(function () {
            Route::get('/', [AdminCategoryTableController::class, 'index'])->name('index');
            Route::post('/', [AdminCategoryTableController::class, 'store'])->name('store');
            Route::put('/{type}/{id}', [AdminCategoryTableController::class, 'update'])->name('update');
            Route::delete('/{type}/{id}', [AdminCategoryTableController::class, 'destroy'])->name('destroy');
        });
    });
>>>>>>> 00a8bc95639e9d575481bc8411efdaaea28c7eca

    // Rute lama dialihkan ke dashboard/users/orders
    Route::middleware(EnsureInternalAdmin::class)->group(function () {
        Route::get('/internal/admin', fn () => redirect()->route('admin.dashboard'))->name('admin.internal');
        Route::get('/internal/admin/stok', fn () => redirect()->route('admin.orders.index'))->name('admin.internal.stok');
        Route::get('/internal/admin/users', fn () => redirect()->route('admin.users.index'))->name('admin.users');
        Route::get('/admin/internal', fn () => redirect()->route('admin.dashboard'))->name('admin.internal.home');
    });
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