<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;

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

    public function via($notifiable) { return ['mail', 'database', 'broadcast']; }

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

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'title' => 'Subscription Expired',
            'body' => "Your {$this->plan->name} plan expired {$this->daysAfter} day(s) ago. {$this->subscription->remaining_sessions} sessions were unused.",
            'type' => 'subscription_post_expiry',
            'subscription_id' => $this->subscription->id,
            'plan_id' => $this->plan->id,
            'days_after' => $this->daysAfter,
        ]);
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type' => 'subscription_post_expiry',
            'title' => 'Subscription Expired',
            'body' => "Your {$this->plan->name} plan expired {$this->daysAfter} day(s) ago. {$this->subscription->remaining_sessions} sessions were unused.",
            'subscription_id' => $this->subscription->id,
            'plan_id' => $this->plan->id,
            'days_after' => $this->daysAfter,
            'expired_at' => $this->subscription->valid_until->toDateTimeString(),
        ];
    }
}
