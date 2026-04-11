<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword as BaseResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPassword extends BaseResetPassword
{

    public function toMail($notifiable)
    {
        $resetUrl = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        $expiresIn = config('auth.passwords.'.config('auth.defaults.passwords').'.expire');

        return (new MailMessage)
            ->subject('Reset Your Password - ' . config('app.name'))
            ->view('emails.universal-template', [
                'subject' => 'Reset Your Password - ' . config('app.name'),
                'user' => $notifiable,
                'content' => 'We received a request to reset the password for your <strong>' . config('app.name') . '</strong> account.<br><br>Click the button below to set a new password.',
                'actionUrl' => $resetUrl,
                'actionText' => 'Reset Password',
                'note' => "This password reset link will expire in {$expiresIn} minutes.",
            ]);
    }
}
