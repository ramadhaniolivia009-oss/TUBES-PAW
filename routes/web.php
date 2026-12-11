<?php

use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/checkout', [OrderController::class, 'create'])->name('orders.create');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
Route::patch('/orders/{order}/items', [OrderController::class, 'updateItems'])->name('orders.items.update');
Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');

Route::get('/kitchen/orders', [OrderController::class, 'kitchenIndex'])->name('kitchen.orders.index');
Route::patch('/kitchen/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('kitchen.orders.status');