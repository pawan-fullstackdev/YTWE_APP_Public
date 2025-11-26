<?php

namespace App\Notifications;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class SubscriptionPaymentFailedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly Payment $payment)
    {
        $this->payment->loadMissing(['order.plan', 'user']);
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toBroadcast($notifiable)
    {
        return new \Illuminate\Notifications\Messages\BroadcastMessage([
            'title' => $this->payment->user->name . ' payment failed',
            'body' => $this->payment->error_description ?? 'Payment failed',
            'type' => 'payment_failed',
            'payment_id' => $this->payment->id,
        ]);
    }

    public function toDatabase($notifiable): array
    {
        $order = $this->payment->order;
        $plan = $order?->plan;
        $user = $this->payment->user;
        $isAdmin = method_exists($notifiable, 'isAdmin') ? $notifiable->isAdmin() : false;

        $amountInRupees = $this->payment->amount ? number_format($this->payment->amount / 100, 2) : null;

        return [
            'type' => 'subscription_payment_failed',
            'payment_id' => $this->payment->razorpay_payment_id,
            'order_id' => $this->payment->razorpay_order_id,
            'user_id' => $user?->id,
            'plan_id' => $plan?->id,
            'status' => $this->payment->status,
            'amount' => $this->payment->amount,
            'currency' => $this->payment->currency,
            'payment_method' => $this->payment->payment_method,
            'error_code' => $this->payment->error_code,
            'error_description' => $this->payment->error_description,
            'title' => $isAdmin
                ? sprintf('%s payment failed for %s', strtoupper($this->payment->payment_method ?? 'Payment'), $user?->name ?? 'User')
                : 'Payment failed',
            'body' => $isAdmin
                ? sprintf(
                    '%s attempted to pay for %s (%s%s) but Razorpay declined the transaction. Reason: %s',
                    $user?->name ?? 'A user',
                    $plan?->name ?? 'a plan',
                    $this->payment->currency ?? 'INR',
                    $amountInRupees ? ' ' . $amountInRupees : '',
                    $this->payment->error_description ?? $this->payment->error_code ?? 'Unknown'
                )
                : sprintf(
                    'Your payment%s for %s was declined. Reason: %s',
                    $amountInRupees ? ' of ₹' . $amountInRupees : '',
                    $plan?->name ?? 'subscription',
                    $this->payment->error_description ?? $this->payment->error_code ?? 'Unknown'
                ),
        ];
    }
}
