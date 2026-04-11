<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Models\SubscriptionRedemption;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackfillRemainingAfter extends Command
{
    protected $signature = 'subscriptions:backfill-remaining-after';
    protected $description = 'Backfill remaining_after column for old redemption records';

    public function handle(): int
    {
        $this->info('Starting backfill of remaining_after...');

        $redemptions = SubscriptionRedemption::whereNull('remaining_after')
            ->orderBy('created_at', 'asc')
            ->get()
            ->groupBy('subscription_id');

        $updated = 0;

        DB::transaction(function () use ($redemptions, &$updated) {
            foreach ($redemptions as $subId => $group) {
                $subscription = Subscription::find($subId);
                if (!$subscription) {
                    $this->warn("Subscription {$subId} not found, skipping " . $group->count() . " records");
                    continue;
                }

                // Calculate starting balance: current + all sessions used in these records
                $currentRemaining = (int) $subscription->remaining_sessions;
                $totalUsed = $group->sum('sessions_used');
                $startingBalance = $currentRemaining + $totalUsed;

                $this->info("Subscription #{$subId}: starting={$startingBalance}, current={$currentRemaining}, to_backfill={$group->count()}");

                $runningBalance = $startingBalance;

                foreach ($group->sortBy('created_at') as $redemption) {
                    $runningBalance -= $redemption->sessions_used;
                    $redemption->remaining_after = $runningBalance;
                    $redemption->save();
                    $updated++;
                }
            }
        });

        $this->info("✅ Backfilled {$updated} records");
        return Command::SUCCESS;
    }
}
