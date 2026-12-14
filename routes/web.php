<?php

use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/checkout', [OrderController::class, 'create'])->name('orders.create');
Route::get('/orders/information', [OrderController::class, 'information'])->name('orders.information');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
Route::patch('/orders/{order}/items', [OrderController::class, 'updateItems'])->name('orders.items.update');
Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');

Route::get('/orders/{order}/proof', [OrderController::class, 'proof'])->name('orders.proof');
Route::post('/orders/{order}/proof', [OrderController::class, 'storeProof'])->name('orders.proof.store');
Route::get('/orders/{order}/status', [OrderController::class, 'status'])->name('orders.status');

Route::get('/kitchen/orders', [OrderController::class, 'kitchenIndex'])->name('kitchen.orders.index');
Route::patch('/kitchen/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('kitchen.orders.status');

Route::prefix('admin/orders')->name('admin.orders.')->group(function () {
    Route::get('/payments', function () {
        return view('orders.admin_payments');
    })->name('payments');

    Route::patch('/{order}/status', [OrderController::class, 'updateStatus'])->name('status');
    Route::delete('/{order}', [OrderController::class, 'destroy'])->name('destroy');
});