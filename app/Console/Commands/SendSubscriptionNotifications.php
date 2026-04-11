<?php

namespace App\Console\Commands;

use App\Jobs\SendSubscriptionNotificationJob;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class SendSubscriptionNotifications extends Command
{
    protected $signature = 'subscriptions:send-notifications';

    protected $description = 'Dispatch subscription expiry and post-expiry notifications';

    public function handle(): int
    {
        $now = Carbon::now();
        $this->info('Processing subscription notifications at ' . $now->toDateTimeString());

        $reminderCutoff = $now->copy()->addDays(3)->endOfDay();
        $todayStart = $now->copy()->startOfDay();

        $this->sendUpcomingExpiryReminders($todayStart, $reminderCutoff);
        $this->handleExpiredSubscriptions($todayStart);
        $this->handlePostExpiryNotifications($todayStart, 2);
        $this->handlePostExpiryNotifications($todayStart, 7);

        $this->info('Subscription notification processing completed.');

        return Command::SUCCESS;
    }

    private function sendUpcomingExpiryReminders(Carbon $todayStart, Carbon $reminderCutoff): void
    {
        Subscription::query()
            ->active()
            ->where('expiry_reminder_sent', false)
            ->whereNotNull('valid_until')
            ->whereBetween('valid_until', [$todayStart, $reminderCutoff])
            ->where('valid_until', '<', $todayStart->copy()->addDays(30)) // Safety limit
            ->chunkById(50, function ($subscriptions) use ($todayStart) {
                foreach ($subscriptions as $subscription) {
                    $daysLeft = $todayStart->diffInDays($subscription->valid_until->startOfDay(), false);

                    if ($daysLeft < 0) {
                        continue;
                    }

                    if (!$this->shouldNotify($subscription->id)) {
                        continue;
                    }

                    SendSubscriptionNotificationJob::dispatch($subscription->id, 'expiry_reminder', [
                        'days_left' => $daysLeft,
                    ])->onQueue('notifications');

                    $subscription->forceFill(['expiry_reminder_sent' => true])->save();
                    $this->info("Queued {$daysLeft}-day reminder for subscription {$subscription->id}");
                }
            });
    }

    private function handleExpiredSubscriptions(Carbon $todayStart): void
    {
        Subscription::query()
            ->whereIn('status', [Subscription::STATUS_ACTIVE, Subscription::STATUS_UPCOMING])
            ->whereNotNull('valid_until')
            ->whereBetween('valid_until', [$todayStart->copy()->subDays(30), $todayStart])
            ->chunkById(50, function ($subscriptions) {
                foreach ($subscriptions as $subscription) {
                    $subscription->forceFill([
                        'status' => Subscription::STATUS_EXPIRED,
                        'ended_at' => $subscription->ended_at ?? Carbon::now(),
                    ])->save();

                    if (!$this->shouldNotify($subscription->id)) {
                        continue;
                    }

                    if (!$subscription->expired_sent) {
                        SendSubscriptionNotificationJob::dispatch($subscription->id, 'expired')
                            ->onQueue('notifications');
                        $subscription->forceFill(['expired_sent' => true])->save();
                        $this->info("Queued expiry notification for subscription {$subscription->id}");
                    }
                }
            });
    }

    private function handlePostExpiryNotifications(Carbon $todayStart, int $daysAfter): void
    {
        $column = $daysAfter === 2 ? 'post_expiry_2_sent' : 'post_expiry_7_sent';

        Subscription::query()
            ->where('status', Subscription::STATUS_EXPIRED)
            ->whereNotNull('valid_until')
            ->whereBetween('valid_until', [
                $todayStart->copy()->subDays($daysAfter + 30), // Start: daysAfter + 30 days ago
                $todayStart->copy()->subDays($daysAfter)        // End: exactly daysAfter ago
            ])
            ->where(function ($query) use ($column) {
                $query->whereNull($column)->orWhere($column, false);
            })
            ->chunkById(50, function ($subscriptions) use ($daysAfter, $column) {
                foreach ($subscriptions as $subscription) {
                    if (!$this->shouldNotify($subscription->id)) {
                        continue;
                    }

                    SendSubscriptionNotificationJob::dispatch($subscription->id, 'post_expiry', [
                        'days_after' => $daysAfter,
                    ])->onQueue('notifications');

                    $subscription->forceFill([$column => true])->save();
                    $this->info("Queued post-expiry ({$daysAfter}d) notification for subscription {$subscription->id}");
                }
            });
    }

    /**
     * Check if a notification should be sent for the given subscription.
     * Implements a 24-hour rate limit per subscription.
     */
    private function shouldNotify(int $subscriptionId): bool
    {
        $cacheKey = "subscription_notified_{$subscriptionId}";
        
        if (Cache::has($cacheKey)) {
            return false;
        }

        // Set cache for 24 hours
        Cache::put($cacheKey, true, now()->addDay());
        
        return true;
    }
}

