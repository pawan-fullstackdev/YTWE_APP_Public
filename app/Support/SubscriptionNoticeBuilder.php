<?php

namespace App\Support;

use App\Models\PlanRequest;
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

        $activeSubscriptionRecord = $user->subscriptions()
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('valid_until')
                    ->orWhere('valid_until', '>=', now());
            })
            ->with('plan')
            ->orderByDesc('activated_at')
            ->orderByDesc('created_at')
            ->first();

        $currentValidSubscription = $user->subscriptions()
            ->where(function ($query) {
                $query->whereNull('valid_until')
                    ->orWhere('valid_until', '>=', now());
            })
            ->with('plan')
            ->orderByDesc('activated_at')
            ->orderByDesc('created_at')
            ->first();

        $displaySubscription = $activeSubscriptionRecord ?? $currentValidSubscription;

        $hasActiveSubscription = (bool) $displaySubscription && (
            ($displaySubscription->status === 'active')
            || ($displaySubscription->valid_until ? $displaySubscription->valid_until >= now() : true)
        );

        $isOutOfSessions = (bool) $displaySubscription
            && ($displaySubscription->remaining_sessions ?? 0) <= 0
            && ($displaySubscription->valid_until ? $displaySubscription->valid_until >= now() : true);

        $hasAnySubscriptionHistory = $user->subscriptions()->exists();

        $latestSubscription = $user->subscriptions()
            ->with('plan')
            ->latest('created_at')
            ->first();

        $topUpEligibleSubscription = $displaySubscription;

        if (!$topUpEligibleSubscription) {
            $topUpEligibleSubscription = $user->subscriptions()
                ->where('status', 'active')
                ->where(function ($query) {
                    $query->whereNull('valid_until')
                        ->orWhere('valid_until', '>=', now());
                })
                ->with('plan')
                ->orderByDesc('activated_at')
                ->orderByDesc('created_at')
                ->first();
        }

        $latestCustomTopUpRequest = PlanRequest::where('user_id', $user->id)
            ->whereNotNull('custom_sessions')
            ->orderByDesc('requested_at')
            ->first();

        $canRequestTopUp = $topUpEligibleSubscription
            && (($topUpEligibleSubscription->remaining_sessions ?? 0) <= 0)
            && (!$latestCustomTopUpRequest || $latestCustomTopUpRequest->status !== 'pending');

        $hasExpiredSubscription = $latestSubscription && (
            $latestSubscription->status === 'expired' ||
            ($latestSubscription->valid_until && $latestSubscription->valid_until < now())
        );

        // Check if validity is expiring soon or expired BUT still has sessions
        // Conditions:
        // 1. Must have MORE than 4 sessions remaining
        // 2. Validity must be expired OR expiring within 3 days
        // 3. Must NOT be a trial plan
        // 4. If validity is more than 10 days away, don't show (approved extension case)
        $isValidityExpiringSoon = false;
        $daysUntilExpiry = null;
        $expiryCheckSubscription = null;
        
        // For expiring case: check displaySubscription (active with valid_until >= now)
        if ($displaySubscription && $displaySubscription->valid_until && $displaySubscription->remaining_sessions > 4) {
            $daysUntilExpiry = now()->diffInDays($displaySubscription->valid_until, false);
            $isTrial = optional($displaySubscription->plan)->is_trial ?? false;
            
            if (!$isTrial && $daysUntilExpiry <= 3 && $daysUntilExpiry >= 0) {
                $isValidityExpiringSoon = true;
                $expiryCheckSubscription = $displaySubscription;
            }
        }
        
        // For expired case: check latestSubscription if it's expired but has sessions > 4
        if (!$isValidityExpiringSoon && $hasExpiredSubscription && $latestSubscription->remaining_sessions > 4) {
            $isTrial = optional($latestSubscription->plan)->is_trial ?? false;
            
            if (!$isTrial && $latestSubscription->valid_until) {
                $daysUntilExpiry = now()->diffInDays($latestSubscription->valid_until, false);
                // For expired, days will be negative
                $isValidityExpiringSoon = true;
                $expiryCheckSubscription = $latestSubscription;
            }
        }

        $planForMessaging = $displaySubscription ?? $latestSubscription;
        $planName = optional(optional($planForMessaging)->plan)->name;
        $endedOn = $hasExpiredSubscription && optional($latestSubscription)->valid_until
            ? Carbon::parse($latestSubscription->valid_until)->format('M d, Y')
            : null;

        $headline = '';
        $message = '';
        $primaryCta = null;
        $secondaryCta = null;
        $bannerVariant = 'default';

        if ($isValidityExpiringSoon) {
            $expiryDate = Carbon::parse($expiryCheckSubscription->valid_until)->format('M d, Y');
            $userName = $user->name ? explode(' ', $user->name)[0] : 'there';
            $planDetails = $planName ? "{$planName}" : 'your plan';
            $sessionsText = $expiryCheckSubscription->remaining_sessions == 1 
                ? '1 session' 
                : "{$expiryCheckSubscription->remaining_sessions} sessions";
            
            // Check if expired (negative days) or expiring
            if ($daysUntilExpiry < 0) {
                // Expired
                $headline = 'Plan Validity Expired';
                $daysExpired = abs($daysUntilExpiry);
                if ($daysExpired == 1) {
                    $message = "Hi {$userName}! Your {$planDetails} plan expired yesterday on {$expiryDate} but you still have {$sessionsText} pending. Don't worry, you can extend it now!";
                } else {
                    $message = "Hi {$userName}! Your {$planDetails} plan expired on {$expiryDate} ({$daysExpired} days ago) but you still have {$sessionsText} pending. Don't worry, you can extend it now!";
                }
            } else {
                // Expiring soon
                $headline = 'Plan Validity Expiring Soon';
                if ($daysUntilExpiry == 0) {
                    $message = "Hi {$userName}! Your {$planDetails} plan expires today but you still have {$sessionsText} pending. Don't worry, you can extend it now!";
                } elseif ($daysUntilExpiry == 1) {
                    $message = "Hi {$userName}! Your {$planDetails} plan expires tomorrow on {$expiryDate} but you still have {$sessionsText} pending. Don't worry, you can extend it now!";
                } else {
                    $message = "Hi {$userName}! Your {$planDetails} plan is expiring on {$expiryDate} ({$daysUntilExpiry} days) but you still have {$sessionsText} pending. Don't worry, you can extend it now!";
                }
            }
            
            $bannerVariant = 'expiring-soon';
            $primaryCta = [
                'label' => 'Extend Validity',
                'action' => 'open_extension_modal',
                'link' => '#',
                'icon' => 'fa-calendar-plus',
                'fallback_link' => route('user.subscription'),
            ];
            $secondaryCta = [
                'label' => 'Buy New Plan',
                'action' => 'navigate',
                'link' => route('user.subscription'),
                'icon' => 'fa-shopping-cart',
            ];
        } elseif ($isOutOfSessions) {
            $headline = 'Sessions exhausted';
            $validText = optional($displaySubscription->valid_until)
                ? 'valid until ' . Carbon::parse($displaySubscription->valid_until)->format('M d, Y')
                : 'with ongoing validity';
            $planDetails = $planName ? "{$planName} plan" : 'your plan';
            $message = trim("Hi! You are out of sessions but your {$planDetails} is {$validText}. Top-up additional sessions to keep attending classes without interruption.");
            $bannerVariant = 'out-of-sessions';
            $primaryCta = [
                'label' => 'Buy / Renew Plan',
                'action' => 'navigate',
                'link' => route('user.subscription'),
                'icon' => 'fa-shopping-cart',
            ];
            $topUpAnchor = route('user.plans.index') . '#custom-top-up';
            $secondaryCta = [
                'label' => 'Top-up Sessions',
                'action' => 'open_topup_modal',
                'link' => $topUpAnchor,
                'icon' => 'fa-layer-group',
                'fallback_link' => $topUpAnchor,
            ];
        } elseif ($hasExpiredSubscription) {
            $headline = 'Your plan has expired';
            $message = trim('Your' . ($planName ? " {$planName}" : '') . ' plan ended' . ($endedOn ? " on {$endedOn}" : '') . '. Renew now to keep flowing with your classes.');
            $bannerVariant = 'expired';
            $primaryCta = [
                'label' => 'Renew Plan',
                'action' => 'renew_last_plan',
                'link' => route('user.plans.index', ['renew' => 'last-plan']),
                'icon' => 'fa-undo',
                'payload' => [
                    'plan-id' => optional(optional($latestSubscription)->plan)->id,
                    'activation-mode' => 'start_now',
                ],
                'fallback_link' => route('user.subscription', ['renew' => 'last-plan']),
            ];
            $secondaryCta = [
                'label' => 'View All Plans',
                'action' => 'navigate',
                'link' => route('user.subscription'),
                'icon' => 'fa-th-large',
            ];
        } elseif (!$hasActiveSubscription && !$latestSubscription) {
            $headline = 'Welcome to ' . config('app.name');
            $message = 'We are thrilled to guide your yoga journey. Activate your first plan or try a session to get started.';
            $bannerVariant = 'welcome';
            $primaryCta = [
                'label' => 'Buy a Plan',
                'action' => 'navigate',
                'link' => route('user.subscription'),
                'icon' => 'fa-shopping-bag',
            ];
            $secondaryCta = [
                'label' => 'Book a Trial Plan',
                'action' => 'open_trial_modal',
                'link' => route('user.dashboard', ['openTrial' => true]),
                'icon' => 'fa-calendar-plus',
                'fallback_link' => route('user.dashboard', ['openTrial' => true]),
            ];
        } elseif (!$hasActiveSubscription) {
            $headline = 'Activate your subscription';
            $message = 'Pick your next plan to continue booking sessions and tracking progress.';
            $bannerVariant = 'inactive';
            $primaryCta = [
                'label' => 'Buy / Renew Plan',
                'action' => 'navigate',
                'link' => route('user.subscription'),
                'icon' => 'fa-shopping-cart',
            ];
            $secondaryCta = [
                'label' => 'Book a Trial Plan',
                'action' => 'open_trial_modal',
                'link' => route('user.dashboard', ['openTrial' => true]),
                'icon' => 'fa-calendar-plus',
                'fallback_link' => route('user.dashboard', ['openTrial' => true]),
            ];
        }

        /** @var Collection<int, array> $notifications */
        $notifications = collect();

        if ($hasActiveSubscription && session()->has('subscription_notices_acknowledged')) {
            session()->forget('subscription_notices_acknowledged');
        }

        $acknowledged = session()->has('subscription_notices_acknowledged');

        $shouldIncludeSynthetic = (!$hasActiveSubscription || $isOutOfSessions)
            && (!$options['suppress_acknowledged'] || !$acknowledged || $options['force_show']);

        if ($shouldIncludeSynthetic) {
            if ($isOutOfSessions && $displaySubscription) {
                $notifications->push([
                    'title' => 'Sessions exhausted',
                    'message' => 'You still have an active plan. Request a session top-up to continue booking classes.',
                    'icon' => 'fa-layer-group',
                    'cta_link' => route('user.dashboard'),
                    'cta_text' => 'Buy Sessions',
                    'type' => 'out-of-sessions',
                ]);
            } elseif (!$latestSubscription) {
                $notifications->push([
                    'title' => 'Welcome to ' . config('app.name'),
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
            'active_subscription' => $displaySubscription,
            'raw_active_subscription' => $activeSubscriptionRecord,
            'latest_subscription' => $latestSubscription,
            'banner_variant' => $bannerVariant,
            'primary_cta' => $primaryCta,
            'secondary_cta' => $secondaryCta,
            'is_out_of_sessions' => $isOutOfSessions,
            'has_any_subscription_history' => $hasAnySubscriptionHistory,
            'top_up_subscription' => $topUpEligibleSubscription,
            'latest_custom_top_up_request' => $latestCustomTopUpRequest,
            'can_request_top_up' => $canRequestTopUp,
        ];
    }
}
