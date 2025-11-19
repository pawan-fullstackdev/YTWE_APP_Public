<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class SubscriptionExpiredNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $subscription;

    public function __construct($subscription)
    {
        $this->subscription = $subscription;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $plan = $this->subscription->plan;
        $expiryDate = $this->subscription->valid_until->format('d M Y');

        return (new MailMessage)
            ->subject("Your {$plan->name} Plan Has Expired")
            ->markdown('emails.universal-template', [
                'user' => $notifiable,
                'actionText' => 'Renew Subscription',
                'actionUrl' => route('user.subscription'),
                'content' => "
                    Hi {$notifiable->name},  
                    Your **{$plan->name}** plan has expired on **{$expiryDate}**.  
                    You still have {$this->subscription->remaining_sessions} sessions remaining.  
                    Renew now to continue your yoga journey without interruption.
                ",
            ]);
    }
}
