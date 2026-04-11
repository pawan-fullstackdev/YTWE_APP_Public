<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\SubscriptionRedemption;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SubscriptionUsageService
{
    protected SubscriptionLifecycleService $lifecycleService;

    public function __construct(SubscriptionLifecycleService $lifecycleService)
    {
        $this->lifecycleService = $lifecycleService;
    }

    /**
     * Consume one or more sessions from the user's active subscription.
     *
     * - Decrements remaining_sessions
     * - Increments sessions_used
     * - Creates a SubscriptionRedemption row with metadata
     * - When remaining_sessions reaches 0, marks the subscription expired and activates the next one (if any)
     */
    public function consumeSessions(User $user, int $count = 1, array $meta = []): ?Subscription
    {
        // Skip deduction for admin users
        if ($user->isAdmin()) {
            \Log::info('Admin session access - no deduction', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'user_name' => $user->name,
                'source' => $meta['source'] ?? 'unknown',
                'meta' => $meta,
            ]);
            
            // Return null to indicate no subscription was used
            return null;
        }

        if ($count <= 0) {
            return null;
        }

        return DB::transaction(function () use ($user, $count, $meta) {
            /** @var Subscription|null $subscription */
            $subscription = Subscription::where('user_id', $user->id)
                ->where('status', Subscription::STATUS_ACTIVE)
                ->where('remaining_sessions', '>', 0)
                ->where(function ($q) {
                    $q->whereNull('valid_until')->orWhere('valid_until', '>=', now());
                })
                ->orderByDesc('activated_at')
                ->orderByDesc('created_at')
                ->first();

            if (!$subscription) {
                return null;
            }

            $available = (int) $subscription->remaining_sessions;
            $toConsume = min($count, $available);

            if ($toConsume <= 0) {
                return $subscription;
            }

            $subscription->remaining_sessions = $available - $toConsume;
            $subscription->sessions_used = (int) $subscription->sessions_used + $toConsume;
            $subscription->save();

            SubscriptionRedemption::create([
                'subscription_id' => $subscription->id,
                'user_id'         => $user->id,
                'sessions_used'   => $toConsume,
                'remaining_after' => $subscription->remaining_sessions,
                'redeemed_at'     => Carbon::now(),
                'source'          => $meta['source'] ?? null,
                'meta'            => $meta,
            ]);

            if ($subscription->remaining_sessions <= 0) {
                $hasValidityRemaining = $subscription->valid_until
                    ? $subscription->valid_until->isFuture()
                    : false;

                if (!$hasValidityRemaining) {
                    $this->lifecycleService->closeAsExpired($subscription);
                    $this->lifecycleService->activateNext($user);
                }
            }

            return $subscription;
        });
    }
}
