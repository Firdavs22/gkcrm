<?php

use Illuminate\Support\Facades\Route;

Route::get('/auth/telegram/login', [\App\Http\Controllers\TelegramAuthController::class, 'login'])->name('auth.telegram.login');
Route::get('/auth/telegram/callback', [\App\Http\Controllers\TelegramAuthController::class, 'callback']);

Route::post('/webhooks/tilda', [\App\Http\Controllers\TildaWebhookController::class, 'handle'])->name('webhooks.tilda');

Route::get('/', function () {
    return redirect('/admin');
});

Route::get('/pending-approval', function () {
    return view('pending-approval');
})->name('pending.approval');
