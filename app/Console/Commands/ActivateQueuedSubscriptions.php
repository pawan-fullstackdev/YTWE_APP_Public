<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Services\SubscriptionLifecycleService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ActivateQueuedSubscriptions extends Command
{
    protected $signature = 'subscriptions:activate-queued';

    protected $description = 'Promote upcoming subscriptions to active when current plans end or run out of sessions.';

    public function __construct(private SubscriptionLifecycleService $lifecycleService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info('Scanning for subscriptions that need activation...');

        $processed = 0;

        Subscription::query()
            ->where('status', Subscription::STATUS_ACTIVE)
            ->where(function ($query) {
                $query->where('remaining_sessions', '<=', 0)
                    ->orWhere(function ($q) {
                        $q->whereNotNull('valid_until')
                            ->whereDate('valid_until', '<', Carbon::today());
                    });
            })
            ->chunkById(100, function ($subscriptions) use (&$processed) {
                foreach ($subscriptions as $subscription) {
                    $this->line("Expiring subscription #{$subscription->id} for user #{$subscription->user_id}");

                    $this->lifecycleService->closeAsExpired($subscription);
                    $this->lifecycleService->activateNext($subscription->user);
                    $processed++;
                }
            });

        // Also handle users with no active subscription but a queued one whose activation time is due.
        Subscription::query()
            ->upcoming()
            ->whereNotNull('activates_at')
            ->where('activates_at', '<=', Carbon::now())
            ->with('user')
            ->chunkById(100, function ($subscriptions) use (&$processed) {
                foreach ($subscriptions as $subscription) {
                    if (!$subscription->user) {
                        continue;
                    }

                    $this->line("Activating queued subscription #{$subscription->id} for user #{$subscription->user_id}");

                    $this->lifecycleService->activateNext($subscription->user);
                    $processed++;
                }
            });

        $this->info("Processed {$processed} subscriptions.");

        return self::SUCCESS;
    }
}
