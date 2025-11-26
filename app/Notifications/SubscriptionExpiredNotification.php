<?php

namespace App\Notifications;

use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;

class SubscriptionExpiredNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $subscription;

    public function __construct(Subscription $subscription)
    {
        $this->subscription = $subscription;
        $this->subscription->loadMissing(['plan', 'user']);
    }

    public function via($notifiable): array
    {
        return ['mail', 'database', 'broadcast'];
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
                'content' => "Hi {$notifiable->name},\nYour **{$plan->name}** plan has expired on **{$expiryDate}**.\nYou still have {$this->subscription->remaining_sessions} sessions remaining.\nRenew now to continue your yoga journey without interruption.",
            ]);
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'title' => 'Subscription Expired',
            'body' => "Your {$this->subscription->plan->name} plan has expired.",
            'type' => 'subscription_expired',
            'subscription_id' => $this->subscription->id,
        ]);
    }

    public function toDatabase($notifiable): array
    {
        $plan = $this->subscription->plan;
        $expiryDate = $this->subscription->valid_until->format('d M Y');
        return [
            'type' => 'subscription_expired',
            'title' => 'Subscription Expired',
            'body' => "Your {$plan->name} plan has expired on {$expiryDate}. {$this->subscription->remaining_sessions} sessions remaining.",
            'subscription_id' => $this->subscription->id,
            'plan_id' => $plan->id,
            'user_id' => $this->subscription->user->id,
        ];
    }
}
