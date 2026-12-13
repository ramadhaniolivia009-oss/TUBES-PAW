<?php

use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('menus.index');
});

// Halaman Katalog & Detail Menu (User)
Route::get('/menu', [MenuController::class, 'index'])->name('menus.index');
Route::get('/menu/{menu}', [MenuController::class, 'show'])->name('menus.show');

// Halaman Manajemen Menu (Admin)
Route::prefix('admin/menu')->name('admin.menus.')->group(function () {
    Route::get('/', [MenuController::class, 'adminIndex'])->name('index');
    Route::get('/create', [MenuController::class, 'create'])->name('create');
    Route::post('/', [MenuController::class, 'store'])->name('store');
    Route::get('/{menu}/edit', [MenuController::class, 'edit'])->name('edit');
    Route::put('/{menu}', [MenuController::class, 'update'])->name('update');
    Route::delete('/{menu}', [MenuController::class, 'destroy'])->name('destroy');
});

// Halaman Pesanan & Dapur (Order)
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/checkout', [OrderController::class, 'create'])->name('orders.create');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
Route::patch('/orders/{order}/items', [OrderController::class, 'updateItems'])->name('orders.items.update');
Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');

Route::get('/kitchen/orders', [OrderController::class, 'kitchenIndex'])->name('kitchen.orders.index');
Route::patch('/kitchen/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('kitchen.orders.status');
