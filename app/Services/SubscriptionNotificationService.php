<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;
use App\Notifications\SubscriptionExpiredNotification;
use App\Notifications\SubscriptionExpiryReminderNotification;
use App\Notifications\SubscriptionPaymentFailedNotification;
use App\Notifications\SubscriptionPostExpiryNotification;
use App\Notifications\SubscriptionPurchasedInAppNotification;
use Illuminate\Notifications\Notification as BaseNotification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;

class SubscriptionNotificationService
{
    public function sendPurchaseNotifications(Subscription $subscription): void
    {
        $subscription->loadMissing(['plan', 'user']);

        $user = $subscription->user;

        if ($user) {
            $this->notifyIfMissing($user, $subscription);
        }

        $this->notifyAdminsUsing(fn () => new SubscriptionPurchasedInAppNotification($subscription), $user);
    }

    protected function notifyIfMissing(User $notifiable, Subscription $subscription): void
    {
        if ($this->alreadyNotified($notifiable, $subscription)) {
            return;
        }

        $notifiable->notify(new SubscriptionPurchasedInAppNotification($subscription));
    }

    protected function alreadyNotified(User $notifiable, Subscription $subscription): bool
    {
        return $notifiable->notifications()
            ->where('type', SubscriptionPurchasedInAppNotification::class)
            ->where('data->subscription_id', $subscription->id)
            ->exists();
    }

    public function sendFailureNotifications(Payment $payment): void
    {
        $payment->loadMissing(['user', 'order.plan']);

        $user = $payment->user;

        if ($user) {
            $user->notify(new SubscriptionPaymentFailedNotification($payment));
        }

        $this->notifyAdminsUsing(fn () => new SubscriptionPaymentFailedNotification($payment), $user);
    }

    public function sendExpiryReminder(Subscription $subscription, int $daysLeft): void
    {
        $subscription->loadMissing(['user', 'plan']);

        $user = $subscription->user;

        if ($user) {
            $user->notify(new SubscriptionExpiryReminderNotification($subscription, $daysLeft));
        }

        $this->notifyAdminsUsing(fn () => new SubscriptionExpiryReminderNotification($subscription, $daysLeft), $user);
    }

    public function sendExpiredNotification(Subscription $subscription): void
    {
        $subscription->loadMissing(['user', 'plan']);

        $user = $subscription->user;

        if ($user) {
            $user->notify(new SubscriptionExpiredNotification($subscription));
        }

        $this->notifyAdminsUsing(fn () => new SubscriptionExpiredNotification($subscription), $user);
    }

    public function sendPostExpiryNotification(Subscription $subscription, int $daysAfter): void
    {
        $subscription->loadMissing(['user', 'plan']);

        $user = $subscription->user;

        if ($user) {
            $user->notify(new SubscriptionPostExpiryNotification($subscription, $daysAfter));
        }

        $this->notifyAdminsUsing(fn () => new SubscriptionPostExpiryNotification($subscription, $daysAfter), $user);
    }

    private function notifyAdminsUsing(callable $notificationFactory, ?User $exclude = null): void
    {
        $query = User::query()->where('role', 'admin');

        if ($exclude) {
            $query->where('id', '!=', $exclude->id);
        }

        $admins = $query->get();

        if ($admins->isEmpty()) {
            return;
        }

        foreach ($admins as $admin) {
            $notification = $notificationFactory($admin);

            if ($notification instanceof BaseNotification) {
                $admin->notify($notification);
            }
        }
    }
}
