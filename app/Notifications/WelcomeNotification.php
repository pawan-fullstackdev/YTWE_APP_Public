<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class WelcomeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Welcome to Yoga Time With Prachi')
            ->view('emails.universal-template', [
                'subject' => 'Welcome to Yoga Time With Prachi',
                'user' => $notifiable,
                'content' => 'Welcome to <strong>Yoga Time With Prachi</strong> — we’re thrilled to have you!<br><br>
                              Explore classes, join live sessions, and start your wellness journey today.',
                'actionUrl' => route('user.dashboard'),
                'actionText' => 'Go to Dashboard',
                'note' => 'If you need help, just reply to this email — we’re always here for you!',
            ]);
    }
}
