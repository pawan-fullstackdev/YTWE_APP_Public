<?php

namespace App\Services;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionHistory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\TrialActivatedNotification;

class SubscriptionLifecycleService
{
    public function purchase(User $user, Plan $plan, array $context = []): Subscription
    {
        $requestedMode = $context['mode'] ?? 'queue';
        $mode = $requestedMode === 'start_now' ? 'upgrade' : $requestedMode;
        $now = Carbon::now();

        return DB::transaction(function () use ($user, $plan, $mode, $now, $context) {
            // GUARD: Check for duplicate subscription with same plan
            $existingWithSamePlan = $user->subscriptions()
                ->whereIn('status', [Subscription::STATUS_ACTIVE, Subscription::STATUS_UPCOMING])
                ->where('plan_id', $plan->id)
                ->lockForUpdate()
                ->first();

            if ($existingWithSamePlan) {
                // If already has this plan active/upcoming, just return existing
                \Log::warning('Duplicate subscription attempt prevented', [
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'existing_subscription_id' => $existingWithSamePlan->id,
                    'existing_status' => $existingWithSamePlan->status,
                ]);
                return $existingWithSamePlan;
            }

            // Get current active subscription (any plan)
            $active = $user->subscriptions()
                ->active()
                ->lockForUpdate()
                ->orderByDesc('activated_at')
                ->orderByDesc('created_at')
                ->first();

            // GUARD: Prevent multiple active subscriptions when not upgrading
            if ($active && $mode !== 'upgrade') {
                // Check if there are too many queued subscriptions already
                $queuedCount = $user->subscriptions()
                    ->where('status', Subscription::STATUS_UPCOMING)
                    ->count();

                if ($queuedCount >= 3) {
                    throw new \Exception('You already have 3 subscriptions queued. Please wait for some to complete.');
                }
            }

            if ($mode === 'upgrade' && $active) {
                // Rollover Logic: Calculate remaining sessions and validity days
                $rolloverSessions = $active->remaining_sessions > 0 ? $active->remaining_sessions : 0;
                
                $rolloverDays = 0;
                if ($active->valid_until && $active->valid_until->isFuture()) {
                    $rolloverDays = $now->diffInDays($active->valid_until, false); // false = allows 0 or negative (handled by isFuture)
                    $rolloverDays = (int) ceil($rolloverDays); // Round up partial days
                }

                $this->closeAsUpgraded($active);
            } else {
                $rolloverSessions = 0;
                $rolloverDays = 0;
            }

            $validityDays = $plan->validity_days + $rolloverDays;
            $totalSessions = $plan->sessions + $rolloverSessions;

            $subscriptionData = [
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'remaining_sessions' => $totalSessions,
                'sessions_used' => 0,
                'status' => Subscription::STATUS_ACTIVE,
                'valid_until' => $now->copy()->addDays($validityDays),
                'activates_at' => $now,
                'activated_at' => $now,
            ];

            if ($active && $mode !== 'upgrade') {
                $activationTime = $active->valid_until && $active->valid_until->isFuture()
                    ? $active->valid_until->copy()
                    : $now;

                $subscriptionData['status'] = Subscription::STATUS_UPCOMING;
                $subscriptionData['activates_at'] = $activationTime;
                $subscriptionData['activated_at'] = null;
                $subscriptionData['valid_until'] = $activationTime->copy()->addDays($plan->validity_days);
            }

            /** @var Subscription $subscription */
            $subscription = Subscription::create($subscriptionData);

            SubscriptionHistory::create([
                'user_id' => $user->id,
                'subscription_id' => $subscription->id,
                'plan_id' => $plan->id,
                'event_type' => $mode === 'upgrade' ? 'upgrade' : 'purchase',
                'sessions' => $plan->sessions,
                'sessions_used' => 0,
                'purchased_at' => $now,
                'activated_at' => $subscription->activated_at,
                'expires_at' => $subscription->valid_until,
                'meta' => array_merge(
                    $context['meta'] ?? [],
                    ['requested_mode' => $context['mode'] ?? 'queue']
                ),
            ]);

            // Send Trial Activation Email if source is free_trial
            if (($context['meta']['source'] ?? '') === 'free_trial') {
                try {
                    $adminEmail = config('mail.admin_to') ?? config('mail.from.address');
                    Mail::to($user->email)
                        ->bcc($adminEmail)
                        ->send(new TrialActivatedNotification($user, $plan));
                } catch (\Throwable $e) {
                    \Log::error('Failed to send trial activation email', [
                        'user_id' => $user->id,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            return $subscription;
        });
    }

    public function activateNext(User $user): ?Subscription
    {
        $now = Carbon::now();

        return DB::transaction(function () use ($user, $now) {
            $active = $user->subscriptions()->active()->first();
            if ($active) {
                return $active;
            }

            $upcoming = $user->subscriptions()
                ->upcoming()
                ->orderBy('activates_at')
                ->first();

            if (!$upcoming) {
                return null;
            }

            $upcoming->update([
                'status' => Subscription::STATUS_ACTIVE,
                'activated_at' => $upcoming->activates_at ?? $now,
                'valid_until' => ($upcoming->activates_at ?? $now)->copy()->addDays(optional($upcoming->plan)->validity_days ?? 0),
            ]);

            return $upcoming;
        });
    }

    public function closeAsExpired(Subscription $subscription): void
    {
        if ($subscription->status === Subscription::STATUS_EXPIRED) {
            return;
        }

        $subscription->update([
            'status' => Subscription::STATUS_EXPIRED,
            'ended_at' => $subscription->ended_at ?? Carbon::now(),
        ]);
    }

    public function closeAsUpgraded(Subscription $subscription): void
    {
        $subscription->update([
            'status' => Subscription::STATUS_UPGRADED,
            'ended_at' => Carbon::now(),
        ]);
    }
}
