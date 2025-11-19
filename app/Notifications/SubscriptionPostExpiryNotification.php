<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class SubscriptionPostExpiryNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $subscription;
    protected $plan;
    protected $daysAfter;

    public function __construct($subscription, $daysAfter = 2)
    {
        $this->subscription = $subscription;
        $this->plan = $subscription->plan;
        $this->daysAfter = $daysAfter;
    }

    public function via($notifiable) { return ['mail']; }

    public function toMail($notifiable)
    {
        $expiry = $this->subscription->valid_until->toFormattedDateString();
        $content = "It has been <strong>{$this->daysAfter}</strong> days since your <strong>{$this->plan->name}</strong> plan expired on <strong>{$expiry}</strong>. You had <strong>{$this->subscription->remaining_sessions}</strong> sessions remaining.";

        return (new MailMessage)
            ->subject("Your plan expired {$this->daysAfter} day(s) ago - renew now")
            ->view('emails.universal-template', [
                'subject' => "Plan expired {$this->daysAfter} day(s) ago",
                'user' => $notifiable,
                'content' => $content,
                'actionUrl' => route('user.plans.index'),
                'actionText' => 'Renew Now',
                'note' => 'Renew to resume access and keep your practice going.',
            ]);
    }
}
