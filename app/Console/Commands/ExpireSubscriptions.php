<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Subscription;
use Carbon\Carbon;

class ExpireSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:expire-active';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sweeps database for active subscriptions that are actually expired (date or sessions) and sets them to expired.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info("Starting Strict Expiry Sweeper...");

        // Find subscriptions that are ACTIVE but should be EXPIRED
        $staleSubscriptions = Subscription::where('status', 'active')
            ->where(function ($query) {
                $query->whereDate('valid_until', '<', now())
                      ->orWhere('remaining_sessions', '<=', 0);
            })
            ->get();

        $count = $staleSubscriptions->count();

        if ($count === 0) {
            $this->info("No stale subscriptions found. Database is clean.");
            return 0;
        }

        $this->info("Found {$count} stale subscriptions. Expiring them now...");

        $bar = $this->output->createProgressBar($count);
        $bar->start();

        foreach ($staleSubscriptions as $subscription) {
            $subscription->update([
                'status' => Subscription::STATUS_EXPIRED,
                'ended_at' => now(), // Record when it actually ended (or was processed)
            ]);
            
            // Optional: Log specific user for audit trail
            \Log::info("Strict Expiry: Expired Subscription ID {$subscription->id} for User {$subscription->user_id}.");
            
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Successfully expired {$count} subscriptions.");

        return 0;
    }
}
