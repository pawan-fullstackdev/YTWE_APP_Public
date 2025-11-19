<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailNotification extends BaseVerifyEmail
{
    public function toMail($notifiable)
    {
        $verifyUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('Welcome! Verify Your Email - Yoga Time With Prachi')
            ->view('emails.universal-template', [
                'subject' => 'Welcome to Yoga Time With Prachi',
                'user' => $notifiable,
                'content' => 'Welcome to <strong>Yoga Time With Prachi</strong> — we’re thrilled to have you!<br><br>' .
                    'Please verify your email address to activate your account. After verification you can set or change your password anytime from the portal.',
                'actionUrl' => $verifyUrl,
                'actionText' => 'Verify My Email',
                'note' => 'This verification link will expire in 60 minutes.',
            ]);
    }
}
