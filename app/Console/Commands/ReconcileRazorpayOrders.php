<?php

namespace App\Console\Commands;

use App\Models\SubscriptionOrder;
use App\Services\Payments\RazorpayService;
use App\Services\RazorpayPaymentProcessor;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ReconcileRazorpayOrders extends Command
{
    protected $signature = 'razorpay:reconcile-orders {--minutes=10 : Only inspect orders created more than N minutes ago}';

    protected $description = 'Reconcile pending Razorpay subscription orders and activate captured payments';

    public function __construct(
        private readonly RazorpayService $razorpayService,
        private readonly RazorpayPaymentProcessor $paymentProcessor
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $cutoffMinutes = (int) $this->option('minutes');
        $cutoff = Carbon::now()->subMinutes(max($cutoffMinutes, 1));

        $orders = SubscriptionOrder::query()
            ->pending()
            ->where('created_at', '<=', $cutoff)
            ->get();

        if ($orders->isEmpty()) {
            $this->info('No pending orders found for reconciliation.');
            return self::SUCCESS;
        }

        $processed = 0;

        foreach ($orders as $order) {
            try {
                $payments = $this->razorpayService->fetchOrderPayments($order->razorpay_order_id);

                $items = collect($payments['items'] ?? []);

                $capturedPayment = $items->first(fn ($payment) => ($payment['status'] ?? null) === 'captured');

                if ($capturedPayment) {
                    $subscription = $this->paymentProcessor->finalize($order, $capturedPayment);

                    if ($subscription) {
                        $processed++;
                        $this->info("Activated subscription for order {$order->id}.");
                        continue;
                    }
                }

                $failedPayments = $items->filter(fn ($payment) => ($payment['status'] ?? null) === 'failed');

                foreach ($failedPayments as $failed) {
                    $this->paymentProcessor->recordFailure($order, $failed);
                    $this->warn("Recorded failed payment {$failed['id']} for order {$order->id}.");
                }
            } catch (\Throwable $exception) {
                Log::error('Failed to reconcile Razorpay order', [
                    'order_id' => $order->id,
                    'razorpay_order_id' => $order->razorpay_order_id,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        $this->info("Reconciliation complete. {$processed} orders updated.");

        return self::SUCCESS;
    }
}
