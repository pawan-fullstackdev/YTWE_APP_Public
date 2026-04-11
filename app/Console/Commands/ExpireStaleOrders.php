<?php

namespace App\Console\Commands;

use App\Models\SubscriptionOrder;
use Illuminate\Console\Command;
use Carbon\Carbon;

class ExpireStaleOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:expire-stale-orders {--hours=48 : Hours before an order is considered stale}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire subscription orders that have been pending for too long';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $hours = (int) $this->option('hours');
        $cutoff = Carbon::now()->subHours($hours);

        $this->info("Checking for stale orders created before {$cutoff->toDateTimeString()}...");

        // Find orders that are 'created' (pending) and older than cutoff
        // Assuming 'created' is the status for pending Razorpay orders
        $staleOrders = SubscriptionOrder::where('status', 'created')
            ->where('created_at', '<', $cutoff)
            ->get();

        $count = $staleOrders->count();

        if ($count === 0) {
            $this->info('No stale orders found.');
            return Command::SUCCESS;
        }

        $this->info("Found {$count} stale orders. Cancelling...");

        foreach ($staleOrders as $order) {
            $order->update([
                'status' => 'cancelled' // 'expired' is not in enum
            ]);
            $this->line("Cancelled order #{$order->id} (User: {$order->user_id})");
        }

        $this->info("✅ Successfully cancelled {$count} stale orders.");

        return Command::SUCCESS;
    }
}
