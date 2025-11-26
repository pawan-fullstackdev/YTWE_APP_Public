<?php

namespace App\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use App\Models\PlanRequest;

class SubscriptionExtensionComposer
{
    /**
     * Bind data to the view.
     *
     * @param  \Illuminate\View\View  $view
     * @return void
     */
    public function compose(View $view)
    {
        $user = Auth::user();

        if (!$user) {
            return;
        }

        // Check for validity extension eligibility
        $extensionEligibleSubscription = $user->subscriptions()
            ->where('status', 'active')
            ->where('remaining_sessions', '>', 0) // Must have sessions
            ->with('plan')
            ->orderByDesc('activated_at')
            ->orderByDesc('created_at')
            ->first();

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
        // 1. Has subscription with remaining sessions
        // 2. Validity is expiring within 23 days or expired
        // 3. No pending extension request
        $canRequestExtension = $extensionEligibleSubscription
            && $extensionEligibleSubscription->remaining_sessions > 0
            && ($daysRemaining !== null && $daysRemaining <= 23)
            && (!$latestExtensionRequest || $latestExtensionRequest->status !== 'pending');

        $view->with([
            'extensionEligibleSubscription' => $extensionEligibleSubscription,
            'daysRemaining' => $daysRemaining,
            'latestExtensionRequest' => $latestExtensionRequest,
            'canRequestExtension' => $canRequestExtension,
        ]);
    }
}
