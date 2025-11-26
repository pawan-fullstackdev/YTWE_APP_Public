<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;

class SubscriptionConfirmedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $subscription;
    protected $plan;

    public function __construct($subscription)
    {
        $this->subscription = $subscription;
        $this->plan = $subscription->plan;
    }

    public function via($notifiable)
    {
        return ['mail', 'database', 'broadcast'];
    }

    public function toMail($notifiable)
    {
        $plan = $this->subscription->plan;
        $expiryDate = $this->subscription->valid_until->format('d M Y');
        $sessions = $this->subscription->remaining_sessions;

        return (new MailMessage)
            ->subject("Subscription Confirmed - {$plan->name}")
            ->markdown('emails.universal-template', [
                'user' => $notifiable,
                'actionText' => 'View My Classes',
                // Use route helper so domain is always correct (uses APP_URL in production)
                'actionUrl' => route('user.dashboard'),
                'content' => "
                    Hi {$notifiable->name},  
                    Thank you for subscribing to the **{$plan->name}** plan!  
                    Your subscription is now active and includes **{$sessions} sessions**.  
                    It will remain valid until **{$expiryDate}**.  

                    Start your wellness journey today by joining your next session. 🌸
                ",
            ]);
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'title' => 'Subscription Confirmed',
            'body' => "Your {$this->plan->name} subscription is now active with {$this->subscription->remaining_sessions} sessions.",
            'type' => 'subscription_confirmed',
            'subscription_id' => $this->subscription->id,
            'plan_id' => $this->plan->id,
        ]);
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type' => 'subscription_confirmed',
            'title' => 'Subscription Confirmed',
            'body' => "Your {$this->plan->name} subscription is now active with {$this->subscription->remaining_sessions} sessions.",
            'subscription_id' => $this->subscription->id,
            'plan_id' => $this->plan->id,
            'expires_at' => $this->subscription->valid_until->toDateTimeString(),
        ];
    }
}
