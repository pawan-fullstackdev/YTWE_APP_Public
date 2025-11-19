<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class SubscriptionNoticeBuilder
{
    /**
     * Build subscription notice context for the given user.
     */
    public static function buildFor(User $user, array $options = []): array
    {
        $options = array_merge([
            'force_show' => false,
            'suppress_acknowledged' => true,
        ], $options);

        $activeSubscription = $user->subscriptions()
            ->where('status', 'active')
            ->where('valid_until', '>=', now())
            ->where('remaining_sessions', '>', 0)
            ->first();

        $hasActiveSubscription = (bool) $activeSubscription;

        $latestSubscription = $user->subscriptions()
            ->latest('created_at')
            ->first();

        $hasExpiredSubscription = $latestSubscription && (
            $latestSubscription->status === 'expired' ||
            ($latestSubscription->valid_until && $latestSubscription->valid_until < now())
        );

        $planName = optional(optional($latestSubscription)->plan)->name;
        $endedOn = $hasExpiredSubscription && optional($latestSubscription)->valid_until
            ? Carbon::parse($latestSubscription->valid_until)->format('M d, Y')
            : null;

        $headline = '';
        $message = '';

        if ($hasExpiredSubscription) {
            $headline = 'Your plan has expired';
            $message = trim('Your' . ($planName ? " {$planName}" : '') . ' plan ended' . ($endedOn ? " on {$endedOn}" : '') . '. Renew now to keep flowing with your classes.');
        } elseif (!$hasActiveSubscription && !$latestSubscription) {
            $headline = 'Activate your first subscription';
            $message = 'Choose a plan to unlock live sessions, recordings, and personalised yoga journeys.';
        } elseif (!$hasActiveSubscription) {
            $headline = 'Activate your subscription';
            $message = 'Pick your next plan to continue booking sessions and tracking progress.';
        }

        /** @var Collection<int, array> $notifications */
        $notifications = collect();

        if ($hasActiveSubscription && session()->has('subscription_notices_acknowledged')) {
            session()->forget('subscription_notices_acknowledged');
        }

        $acknowledged = session()->has('subscription_notices_acknowledged');

        $shouldIncludeSynthetic = !$hasActiveSubscription
            && (!$options['suppress_acknowledged'] || !$acknowledged || $options['force_show']);

        if ($shouldIncludeSynthetic) {
            if (!$latestSubscription) {
                $notifications->push([
                    'title' => 'Welcome to Yoga Time with Prachi',
                    'message' => 'We are excited to guide your practice. Explore sessions and get started today.',
                    'icon' => 'fa-hands-praying',
                    'cta_link' => null,
                    'cta_text' => null,
                    'type' => 'welcome',
                ]);

                $notifications->push([
                    'title' => 'Activate your first plan',
                    'message' => 'Choose a plan to access live classes, recordings, and personalised routines.',
                    'icon' => 'fa-seedling',
                    'cta_link' => route('user.plans.index'),
                    'cta_text' => 'Buy Now',
                    'type' => 'plan-call-to-action',
                ]);
            } elseif ($hasExpiredSubscription) {
                $notifications->push([
                    'title' => 'Plan expired',
                    'message' => 'Your previous plan has ended. Renew to keep your mat reserved every week.',
                    'icon' => 'fa-hourglass-end',
                    'cta_link' => route('user.plans.index'),
                    'cta_text' => 'Buy Now',
                    'type' => 'expired',
                ]);
            } else {
                $notifications->push([
                    'title' => 'No active subscription',
                    'message' => 'Book your next plan to continue attending sessions without interruption.',
                    'icon' => 'fa-calendar-plus',
                    'cta_link' => route('user.plans.index'),
                    'cta_text' => 'Buy Now',
                    'type' => 'inactive',
                ]);
            }
        }

        return [
            'has_active_subscription' => $hasActiveSubscription,
            'headline' => $headline,
            'message' => $message,
            'notifications' => $notifications,
            'plan_name' => $planName,
            'ended_on' => $endedOn,
            'active_subscription' => $activeSubscription,
            'latest_subscription' => $latestSubscription,
        ];
    }
}
