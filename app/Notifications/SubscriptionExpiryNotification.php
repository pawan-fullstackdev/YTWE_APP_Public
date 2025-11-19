<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class SubscriptionExpiryNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $daysLeft;

    public function __construct($daysLeft)
    {
        $this->daysLeft = $daysLeft;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Subscription Expiry Notice - Yoga Time With Prachi')
            ->view('emails.universal-template', [
                'subject' => 'Subscription Expiry Notice - Yoga Time With Prachi',
                'user' => $notifiable,
                'content' => "Your current yoga subscription will expire in <strong>{$this->daysLeft}</strong> days.<br><br>
                              Renew now to continue your yoga journey without interruption.",
                'actionUrl' => route('user.subscription'),
                'actionText' => 'Renew Subscription',
                'note' => 'If you’ve already renewed, please ignore this message.',
            ]);
    }
}
