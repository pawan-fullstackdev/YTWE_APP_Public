<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

Route::get('/test-email', function () {
    try {
        Mail::raw('This is a test email from Yoga Time', function($message) {
            $message->to(env('MAIL_FROM_ADDRESS'))
                   ->subject('Yoga Time - SMTP Test');
        });
        
        return 'Test email sent successfully to ' . env('MAIL_FROM_ADDRESS');
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});
