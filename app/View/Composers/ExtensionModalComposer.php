<?php

namespace App\View\Composers;

use App\Models\PlanRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ExtensionModalComposer
{
    public function compose(View $view)
    {
        $user = Auth::user();

        if (!$user) {
            return;
        }

        // Check for validity extension eligibility
        // First try active subscriptions
        $extensionEligibleSubscription = $user->subscriptions()
            ->where('status', 'active')
            ->where('remaining_sessions', '>', 4) // Must have more than 4 sessions
            ->with('plan')
            ->orderByDesc('activated_at')
            ->orderByDesc('created_at')
            ->first();

        // If no active subscription found, check for expired ones with sessions
        if (!$extensionEligibleSubscription) {
            $extensionEligibleSubscription = $user->subscriptions()
                ->where('status', 'expired')
                ->where('remaining_sessions', '>', 4) // Must have more than 4 sessions
                ->with('plan')
                ->orderByDesc('valid_until')
                ->orderByDesc('created_at')
                ->first();
        }

        // Calculate days remaining for extension eligibility
        $daysRemaining = null;
        if ($extensionEligibleSubscription && $extensionEligibleSubscription->valid_until) {
            $daysRemaining = now()->diffInDays($extensionEligibleSubscription->valid_until, false);
        }

        $latestExtensionRequest = PlanRequest::where('user_id', $user->id)
            ->whereNotNull('custom_days')
            ->orderByDesc('requested_at')
            ->first();

        // Can request extension if:
        // 1. Has subscription (active or expired) with remaining sessions > 4
        // 2. Validity is expiring within 3 days or already expired
        // 3. No pending extension request
        $canRequestExtension = $extensionEligibleSubscription
            && $extensionEligibleSubscription->remaining_sessions > 4
            && ($daysRemaining !== null && $daysRemaining <= 3)
            && (!$latestExtensionRequest || $latestExtensionRequest->status !== 'pending');

        $view->with([
            'extensionEligibleSubscription' => $extensionEligibleSubscription,
            'daysRemaining' => $daysRemaining,
            'latestExtensionRequest' => $latestExtensionRequest,
            'canRequestExtension' => $canRequestExtension,
        ]);
    }
}
