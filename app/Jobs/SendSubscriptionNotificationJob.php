<?php

namespace App\Jobs;

use App\Models\Subscription;
use App\Services\SubscriptionNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendSubscriptionNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private readonly int $subscriptionId,
        private readonly string $type,
        private readonly array $payload = []
    ) {
    }

    public function handle(SubscriptionNotificationService $notificationService): void
    {
        $subscription = Subscription::find($this->subscriptionId);

        if (!$subscription) {
            return;
        }

        switch ($this->type) {
            case 'expiry_reminder':
                $daysLeft = (int) ($this->payload['days_left'] ?? 0);
                $notificationService->sendExpiryReminder($subscription, $daysLeft);
                break;
            case 'expired':
                $notificationService->sendExpiredNotification($subscription);
                break;
            case 'post_expiry':
                $daysAfter = (int) ($this->payload['days_after'] ?? 0);
                $notificationService->sendPostExpiryNotification($subscription, $daysAfter);
                break;
        }
    }
}

