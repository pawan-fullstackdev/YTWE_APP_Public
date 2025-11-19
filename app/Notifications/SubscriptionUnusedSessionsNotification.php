<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class SubscriptionUnusedSessionsNotification extends Notification implements ShouldQueue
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
        $remaining = $this->subscription->remaining_sessions;
        $expiry = $this->subscription->valid_until->format('d M Y');

        return (new MailMessage)
            ->subject("You Still Have {$remaining} Sessions Left!")
            ->markdown('emails.universal-template', [
                'user' => $notifiable,
                'actionText' => 'Join Your Next Session',
                'actionUrl' => route('user.meetings.index'),
                'content' => "
                    Hi {$notifiable->name},  
                    You still have **{$remaining} sessions** left in your **{$plan->name}** plan!  
                    Make sure to use them before your plan expires on **{$expiry}**.  
                    Stay consistent with your practice and keep growing 🌿.
                ",
            ]);
    }
}
