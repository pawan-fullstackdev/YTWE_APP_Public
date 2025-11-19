<?php

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

Route::get('/test-email', function() {
    try {
        Mail::raw('Test email from Yoga Time', function($message) {
            $message->to(env('MAIL_FROM_ADDRESS'))
                   ->subject('SMTP Test Email');
        });
        
        return 'Test email sent successfully!';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});
