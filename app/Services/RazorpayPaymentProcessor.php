<?php

namespace App\Services;

use App\Mail\AdminSubscriptionPurchasedMail;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\SubscriptionOrder;
use App\Notifications\SubscriptionConfirmedNotification;
use App\Services\SubscriptionNotificationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class RazorpayPaymentProcessor
{
    public function __construct(
        private readonly SubscriptionLifecycleService $lifecycleService,
        private readonly SubscriptionNotificationService $notificationService
    )
    {
    }

    public function finalize(SubscriptionOrder $order, array $paymentData, ?string $signature = null): ?Subscription
    {
        $order->loadMissing(['user', 'plan']);
        $user = $order->user;

        if (!$user) {
            return null;
        }

        $plan = $order->plan;

        if (!$plan || !$plan->is_active) {
            return null;
        }

        $subscription = DB::transaction(function () use ($order, $paymentData, $signature, $user, $plan) {
            $lockedOrder = SubscriptionOrder::query()->lockForUpdate()->find($order->id);

            if (!$lockedOrder) {
                return null;
            }

            if ($lockedOrder->status === SubscriptionOrder::STATUS_PAID) {
                return $user->subscriptions()->with('plan')->latest('activated_at')->first();
            }

            $lockedOrder->update(['status' => SubscriptionOrder::STATUS_PROCESSING]);

            $capturedAt = isset($paymentData['captured_at'])
                ? Carbon::createFromTimestamp($paymentData['captured_at'])
                : now();

            Payment::updateOrCreate(
                ['razorpay_payment_id' => $paymentData['id'] ?? null],
                [
                    'user_id' => $user->id,
                    'subscription_order_id' => $lockedOrder->id,
                    'razorpay_order_id' => $paymentData['order_id'] ?? $lockedOrder->razorpay_order_id,
                    'razorpay_signature' => $signature,
                    'status' => Payment::STATUS_CAPTURED,
                    'captured_at' => $capturedAt,
                    'amount' => $paymentData['amount'] ?? $lockedOrder->amount,
                    'currency' => $paymentData['currency'] ?? $lockedOrder->currency,
                    'payment_method' => $paymentData['method'] ?? null,
                    'error_code' => null,
                    'error_description' => null,
                    'payload' => $paymentData,
                ]
            );

            $subscription = $this->lifecycleService->purchase($user, $plan, [
                'mode' => $lockedOrder->activation_mode,
                'meta' => [
                    'source' => 'razorpay',
                    'subscription_order_id' => $lockedOrder->id,
                    'razorpay_payment_id' => $paymentData['id'] ?? null,
                ],
            ]);

            $lockedOrder->update([
                'status' => SubscriptionOrder::STATUS_PAID,
                'paid_at' => now(),
                'meta' => array_merge($lockedOrder->meta ?? [], [
                    'subscription_id' => $subscription->id,
                    'razorpay_payment_id' => $paymentData['id'] ?? null,
                ]),
            ]);

            return $subscription;
        });

        if ($subscription && $subscription->status === Subscription::STATUS_ACTIVE) {
            if (!$subscription->confirmed_sent) {
                $user->notify(new SubscriptionConfirmedNotification($subscription));
                $subscription->update(['confirmed_sent' => true]);
            }

            // Admin in-app notifications (database, etc.)
            $this->notificationService->sendPurchaseNotifications($subscription);

            // Admin email notification (if configured)
            if (config('mail.admin_to')) {
                Mail::to(config('mail.admin_to'))->send(new AdminSubscriptionPurchasedMail($subscription));
            }
        }

        return $subscription;
    }

    public function recordFailure(SubscriptionOrder $order, array $paymentData, ?string $signature = null): ?Payment
    {
        $order->loadMissing(['user', 'plan']);
        $user = $order->user;

        if (!$user) {
            return null;
        }

        $paymentId = $paymentData['id'] ?? null;

        $payment = Payment::updateOrCreate(
            [
                'subscription_order_id' => $order->id,
                'razorpay_payment_id' => $paymentId,
            ],
            [
                'user_id' => $user->id,
                'subscription_order_id' => $order->id,
                'razorpay_order_id' => $paymentData['order_id'] ?? $order->razorpay_order_id,
                'razorpay_signature' => $signature,
                'status' => match ($paymentData['status'] ?? null) {
                    'failed' => Payment::STATUS_FAILED,
                    'authorized' => Payment::STATUS_AUTHORIZED,
                    default => Payment::STATUS_CREATED,
                },
                'captured_at' => null,
                'amount' => $paymentData['amount'] ?? $order->amount,
                'currency' => $paymentData['currency'] ?? $order->currency,
                'payment_method' => $paymentData['method'] ?? null,
                'error_code' => $paymentData['error_code'] ?? null,
                'error_description' => $paymentData['error_description']
                    ?? $paymentData['error_reason']
                    ?? null,
                'payload' => $paymentData,
            ]
        );

        if (($paymentData['status'] ?? null) === Payment::STATUS_FAILED) {
            $order->update(['status' => SubscriptionOrder::STATUS_FAILED]);
            $this->notificationService->sendFailureNotifications($payment);
        }

        return $payment;
    }
}
