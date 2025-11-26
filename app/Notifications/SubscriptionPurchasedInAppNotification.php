<?php

namespace App\Notifications;

use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;

class SubscriptionPurchasedInAppNotification extends Notification implements ShouldQueue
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
        return ['database', 'broadcast'];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'title' => $this->subscription->user->name . ' subscription activated',
            'body' => $this->subscription->plan->name . ' is now active.',
            'type' => 'subscription_activated',
            'subscription_id' => $this->subscription->id,
        ]);
    }

    public function toDatabase($notifiable): array
    {
        $plan = $this->subscription->plan;
        $user = $this->subscription->user;
        $isAdmin = method_exists($notifiable, 'isAdmin') ? $notifiable->isAdmin() : false;

        $amount = optional($plan)->price ?? 0;

        return [
            'type' => 'subscription_purchased',
            'title' => $isAdmin
                ? sprintf('%s purchased %s', $user?->name ?? 'A user', $plan?->name ?? 'a plan')
                : 'Subscription activated',
            'body' => $isAdmin
                ? sprintf(
                    '%s activated the %s plan on %s.',
                    $user?->name ?? 'A user',
                    $plan?->name ?? 'subscription',
                    now()->timezone(config('app.timezone'))->format('d M Y, h:i A')
                )
                : sprintf(
                    'Your %s plan is now active%s.',
                    $plan?->name ?? 'subscription',
                    $amount ? ' (₹' . number_format($amount, 2) . ')' : ''
                ),
            'subscription_id' => $this->subscription->id,
            'plan_id' => $plan?->id,
            'user_id' => $user?->id,
            'status' => $this->subscription->status,
        ];
    }
}
