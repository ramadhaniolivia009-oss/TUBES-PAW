<?php

use App\Http\Controllers\AuthUserController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/whatsapp/send', [AuthUserController::class, 'sendWhatsAppLink'])
    ->name('auth.whatsapp.send');

Route::get('/auth/whatsapp/verify/{user}', [AuthUserController::class, 'verifyWhatsAppLink'])
    ->middleware('signed')
    ->name('auth.whatsapp.verify');