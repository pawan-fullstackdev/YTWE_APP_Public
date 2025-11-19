<?php

use Illuminate\Support\Facades\Route;

Route::post('/razorpay', [\App\Http\Controllers\Webhook\RazorpayWebhookController::class, 'handle'])
    ->middleware('throttle:webhooks')
    ->name('webhook.razorpay');
