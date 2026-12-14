<?php

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// GET daftar semua pesanan
Route::get('/orders', function () {
    $orders = Order::latest()->get();

    return response()->json([
        'success' => true,
        'message' => 'Daftar pesanan',
        'data'    => $orders,
    ]);
});

// GET detail satu pesanan berdasarkan ID
Route::get('/orders/{id}', function ($id) {
    $order = Order::find($id);

    if (! $order) {
        return response()->json([
            'success' => false,
            'message' => 'Pesanan tidak ditemukan',
        ], 404);
    }

    return response()->json([
        'success' => true,
        'message' => 'Detail pesanan',
        'data'    => $order,
    ]);
});