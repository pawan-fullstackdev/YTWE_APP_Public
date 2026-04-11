<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail as BaseVerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\URL;

class VerifyEmailNotification extends BaseVerifyEmail
{
    /**
     * Get the verification URL for the given notifiable.
     * Override to ensure correct APP_URL is used.
     */
    protected function verificationUrl($notifiable)
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(Config::get('auth.verification.expire', 60)),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );
    }

    public function toMail($notifiable)
    {
        $verifyUrl = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('Welcome! Verify Your Email - ' . config('app.name'))
            ->view('emails.universal-template', [
                'subject' => 'Welcome to ' . config('app.name'),
                'user' => $notifiable,
                'content' => 'Welcome to <strong>' . config('app.name') . '</strong> — we are thrilled to have you!<br><br>' .
                    'Please verify your email address to activate your account. After verification you can set or change your password anytime from the portal.',
                'actionUrl' => $verifyUrl,
                'actionText' => 'Verify My Email',
                'note' => 'This verification link will expire in 60 minutes.',
            ]);
    }
}
