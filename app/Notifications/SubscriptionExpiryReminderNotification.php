<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;

class SubscriptionExpiryReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $subscription;
    protected $plan;
    protected $daysLeft;

    public function __construct($subscription, $daysLeft = 3)
    {
        $this->subscription = $subscription;
        $this->plan = $subscription->plan;
        $this->daysLeft = $daysLeft;
    }

    public function via($notifiable)
    {
        return ['mail', 'database', 'broadcast'];
    }

    public function toMail($notifiable)
    {
        $expiry = $this->subscription->valid_until->toFormattedDateString();
        $content = "Your <strong>{$this->plan->name}</strong> plan will expire in <strong>{$this->daysLeft}</strong> days (on {$expiry}). You have <strong>{$this->subscription->remaining_sessions}</strong> sessions left.";

        return (new MailMessage)
            ->subject("Your plan expires in {$this->daysLeft} day(s) - {$this->plan->name}")
            ->view('emails.universal-template', [
                'subject' => "Plan expiring in {$this->daysLeft} days",
                'user' => $notifiable,
                'content' => $content,
                'actionUrl' => route('user.subscription'),
                'actionText' => 'Renew / Manage',
                'note' => "Don't lose remaining sessions — consider renewing or using them up before expiry.",
            ]);
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type' => 'subscription_expiry_reminder',
            'subscription_id' => $this->subscription->id,
            'plan_id' => $this->plan?->id,
            'days_left' => $this->daysLeft,
            'remaining_sessions' => $this->subscription->remaining_sessions,
            'expires_at' => optional($this->subscription->valid_until)?->toDateTimeString(),
            'title' => 'Subscription expiring soon',
            'body' => sprintf(
                'Your %s plan expires in %d day(s). %d sessions remaining.',
                $this->plan?->name ?? 'subscription',
                $this->daysLeft,
                $this->subscription->remaining_sessions ?? 0
            ),
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'title' => 'Subscription Expiring Soon',
            'body' => "Your {$this->plan->name} plan expires in {$this->daysLeft} day(s). {$this->subscription->remaining_sessions} sessions remaining.",
            'type' => 'subscription_expiry_reminder',
            'subscription_id' => $this->subscription->id,
            'plan_id' => $this->plan->id,
            'days_left' => $this->daysLeft,
        ]);
    }
}
