<?php

use Illuminate\Support\Facades\Route;

Route::get('/auth/telegram/login', [\App\Http\Controllers\TelegramAuthController::class, 'login'])->name('auth.telegram.login');
Route::get('/auth/telegram/callback', [\App\Http\Controllers\TelegramAuthController::class, 'callback']);

// MAX OTP auth
Route::post('/auth/max/send-code', [\App\Http\Controllers\MaxAuthController::class, 'sendCode'])->name('auth.max.send-code');
Route::post('/auth/max/verify-code', [\App\Http\Controllers\MaxAuthController::class, 'verifyCode'])->name('auth.max.verify-code');

Route::post('/webhooks/tilda', [\App\Http\Controllers\TildaWebhookController::class, 'handle'])->name('webhooks.tilda');

// Mango Office IP telephony webhooks
Route::post('/webhooks/mango/summary', [\App\Http\Controllers\MangoWebhookController::class, 'handleSummary'])->name('webhooks.mango.summary');
Route::post('/webhooks/mango/record-added', [\App\Http\Controllers\MangoWebhookController::class, 'handleRecordAdded'])->name('webhooks.mango.record-added');
Route::get('/mango/recording/{activityId}', [\App\Http\Controllers\MangoWebhookController::class, 'playRecording'])->middleware('auth')->name('mango.recording');

Route::get('/', function () {
    return redirect('/admin');
});

Route::get('/pending-approval', function () {
    return view('pending-approval');
})->name('pending.approval');
