<?php

use App\Http\Controllers\Api\MenuApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/menu', [MenuApiController::class, 'index']);
Route::get('/menu/{menu}', [MenuApiController::class, 'show'])->whereNumber('menu');