<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword as BaseResetPassword;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPassword extends BaseResetPassword implements ShouldQueue
{
    use Queueable;

    public function toMail($notifiable)
    {
        $resetUrl = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        $expiresIn = config('auth.passwords.'.config('auth.defaults.passwords').'.expire');

        return (new MailMessage)
            ->subject('Reset Your Password - Yoga Time With Prachi')
            ->view('emails.universal-template', [
                'subject' => 'Reset Your Password - Yoga Time With Prachi',
                'user' => $notifiable,
                'content' => 'We received a request to reset the password for your <strong>Yoga Time With Prachi</strong> account.<br><br>Click the button below to set a new password.',
                'actionUrl' => $resetUrl,
                'actionText' => 'Reset Password',
                'note' => "This password reset link will expire in {$expiresIn} minutes.",
            ]);
    }
}
