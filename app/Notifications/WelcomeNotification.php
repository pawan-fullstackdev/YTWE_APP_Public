<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class WelcomeNotification extends Notification
{

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Welcome to ' . config('app.name'))
            ->view('emails.universal-template', [
                'subject' => 'Welcome to ' . config('app.name'),
                'user' => $notifiable,
                'content' => 'Welcome to <strong>' . config('app.name') . '</strong> — we’re thrilled to have you!<br><br>
                              Explore classes, join live sessions, and start your wellness journey today.',
                'actionUrl' => route('user.dashboard'),
                'actionText' => 'Go to Dashboard',
                'note' => 'If you need help, just reply to this email — we’re always here for you!',
            ]);
    }
}
