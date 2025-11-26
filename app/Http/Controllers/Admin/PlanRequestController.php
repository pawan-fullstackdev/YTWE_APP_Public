<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\PlanRequest;
use App\Models\SubscriptionHistory;
use App\Services\SubscriptionLifecycleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PlanRequestController extends Controller
{
    public function __construct(private SubscriptionLifecycleService $lifecycleService)
    {
    }

    public function show(PlanRequest $planRequest)
    {
        $planRequest->load(['user', 'plan', 'subscription.plan']);

        if (!$planRequest->user) {
            abort(404, 'User not found for this request.');
        }

        $isCustomTopUp = $planRequest->isCustomTopUp();

        return response()->json([
            'request' => [
                'id' => $planRequest->id,
                'status' => $planRequest->status,
                'message' => $planRequest->message,
                'admin_notes' => $planRequest->admin_notes,
                'requested_at' => optional($planRequest->requested_at)->toIso8601String(),
                'processed_at' => optional($planRequest->processed_at)->toIso8601String(),
                'custom_sessions' => $planRequest->custom_sessions,
                'custom_days' => $planRequest->custom_days,
            ],
            'user' => [
                'id' => $planRequest->user->id,
                'name' => $planRequest->user->name,
                'email' => $planRequest->user->email,
            ],
            'plan' => $planRequest->plan ? [
                'id' => $planRequest->plan->id,
                'name' => $planRequest->plan->name,
                'price' => $planRequest->plan->price,
                'sessions' => $planRequest->plan->sessions,
                'validity_days' => $planRequest->plan->validity_days,
            ] : null,
            'subscription' => $planRequest->subscription ? [
                'id' => $planRequest->subscription->id,
                'plan_name' => optional($planRequest->subscription->plan)->name,
                'plan_sessions' => optional($planRequest->subscription->plan)->sessions,
                'remaining_sessions' => $planRequest->subscription->remaining_sessions,
                'valid_until' => optional($planRequest->subscription->valid_until)->toIso8601String(),
            ] : null,
            'available_plans' => ($isCustomTopUp || $planRequest->isValidityExtension())
                ? []
                : Plan::orderBy('name')
                ->get()
                ->map(fn (Plan $plan) => [
                    'id' => $plan->id,
                    'name' => $plan->name,
                    'price' => $plan->price,
                    'sessions' => $plan->sessions,
                ]),
            'is_custom_top_up' => $isCustomTopUp,
            'is_validity_extension' => $planRequest->isValidityExtension(),
        ]);
    }

    public function process(Request $request, PlanRequest $planRequest)
    {
        if (!$planRequest->isPending()) {
            return response()->json([
                'message' => 'This plan request has already been processed.',
            ], 422);
        }

        $isCustomTopUp = $planRequest->isCustomTopUp();
        $isValidityExtension = $planRequest->isValidityExtension();

        $rules = [
            'action' => 'required|in:approve,reject',
            'notes' => 'nullable|string|max:500',
        ];

        if (!$isCustomTopUp && !$isValidityExtension) {
            $rules['plan_id'] = 'required_if:action,approve|exists:plans,id';
            $rules['mode'] = 'nullable|in:queue,upgrade,start_now';
        }

        $validated = $request->validate($rules);

        $admin = Auth::user();

        return DB::transaction(function () use ($planRequest, $validated, $admin, $isCustomTopUp, $isValidityExtension) {
            if ($validated['action'] === 'approve') {
                // Handle Validity Extension
                if ($isValidityExtension) {
                    $planRequest->loadMissing('subscription', 'subscription.plan');

                    $subscription = $planRequest->subscription;

                    if (!$subscription) {
                        $subscription = $planRequest->user->subscriptions()
                            ->active()
                            ->orderByDesc('activated_at')
                            ->orderByDesc('created_at')
                            ->first();
                    }

                    if (!$subscription) {
                        return response()->json([
                            'message' => 'No subscription found to extend validity.',
                        ], 422);
                    }

                    $customDays = (int) ($planRequest->custom_days ?? 0);

                    if ($customDays <= 0) {
                        return response()->json([
                            'message' => 'Invalid extension days on this request.',
                        ], 422);
                    }

                    $subscription->refresh();

                    // Calculate new validity date
                    $currentValidUntil = $subscription->valid_until ?? now();
                    $newValidUntil = \Carbon\Carbon::parse($currentValidUntil)->addDays($customDays);

                    // Update subscription validity
                $updateData = [
                    'valid_until' => $newValidUntil,
                ];

                if ($subscription->status === 'expired') {
                    $updateData['status'] = 'active';
                }

                $subscription->update($updateData);

                    // Create history record
                    SubscriptionHistory::create([
                        'user_id' => $subscription->user_id,
                        'subscription_id' => $subscription->id,
                        'plan_id' => $subscription->plan_id,
                        'event_type' => 'validity_extension',
                        'sessions' => 0,
                        'sessions_used' => 0,
                        'purchased_at' => now(),
                        'activated_at' => $subscription->activated_at,
                        'expires_at' => $newValidUntil,
                        'meta' => [
                            'source' => 'admin_plan_request_validity_extension',
                            'plan_request_id' => $planRequest->id,
                            'days_extended' => $customDays,
                            'previous_valid_until' => $currentValidUntil->toDateTimeString(),
                        ],
                    ]);

                    $planRequest->update([
                        'status' => 'approved',
                        'subscription_id' => $subscription->id,
                        'admin_notes' => $validated['notes'] ?? null,
                        'processed_at' => now(),
                        'processed_by' => optional($admin)->id,
                    ]);

                    return response()->json([
                        'message' => "Validity extended by {$customDays} days successfully.",
                        'subscription_id' => $subscription->id,
                        'new_valid_until' => $newValidUntil->format('Y-m-d'),
                    ]);
                }

                // Handle Custom Session Top-Up (keep for backward compatibility)
                if ($isCustomTopUp) {
                    $planRequest->loadMissing('subscription', 'subscription.plan');

                    $subscription = $planRequest->subscription;

                    if (!$subscription) {
                        $subscription = $planRequest->user->subscriptions()
                            ->active()
                            ->orderByDesc('activated_at')
                            ->orderByDesc('created_at')
                            ->first();
                    }

                    if (!$subscription) {
                        return response()->json([
                            'message' => 'No active subscription found to apply the top-up.',
                        ], 422);
                    }

                    $customSessions = (int) ($planRequest->custom_sessions ?? 0);

                    if ($customSessions <= 0) {
                        return response()->json([
                            'message' => 'Invalid custom session quantity on this request.',
                        ], 422);
                    }

                    $subscription->refresh();

                    $subscription->update([
                        'remaining_sessions' => ($subscription->remaining_sessions ?? 0) + $customSessions,
                    ]);

                    SubscriptionHistory::create([
                        'user_id' => $subscription->user_id,
                        'subscription_id' => $subscription->id,
                        'plan_id' => $subscription->plan_id,
                        'event_type' => 'top_up',
                        'sessions' => $customSessions,
                        'sessions_used' => 0,
                        'purchased_at' => now(),
                        'activated_at' => $subscription->activated_at,
                        'expires_at' => $subscription->valid_until,
                        'meta' => [
                            'source' => 'admin_plan_request_custom_top_up',
                            'plan_request_id' => $planRequest->id,
                        ],
                    ]);

                    $planRequest->update([
                        'status' => 'approved',
                        'subscription_id' => $subscription->id,
                        'admin_notes' => $validated['notes'] ?? null,
                        'processed_at' => now(),
                        'processed_by' => optional($admin)->id,
                    ]);

                    return response()->json([
                        'message' => 'Custom top-up approved and sessions added successfully.',
                        'subscription_id' => $subscription->id,
                    ]);
                }

                $plan = Plan::findOrFail($validated['plan_id']);

                $mode = $validated['mode'] ?? 'queue';
                $contextMode = $mode;

                $activeSubscription = $planRequest->user->subscriptions()
                    ->active()
                    ->orderByDesc('activated_at')
                    ->orderByDesc('created_at')
                    ->first();

                $carryForwardSessions = 0;
                $extendByDays = 0;

                if ($mode === 'start_now' && $activeSubscription) {
                    $contextMode = 'start_now';

                    $carryForwardSessions = max(0, $activeSubscription->remaining_sessions ?? 0);

                    if ($activeSubscription->valid_until) {
                        $extendByDays = max(0, $activeSubscription->valid_until->diffInDays(now(), false) * -1);
                    }
                }

                $subscription = $this->lifecycleService->purchase(
                    $planRequest->user,
                    $plan,
                    [
                        'mode' => $contextMode,
                        'meta' => [
                            'source' => 'admin_plan_request',
                            'plan_request_id' => $planRequest->id,
                        ],
                    ]
                );

                if ($mode === 'start_now' && isset($subscription)) {
                    $subscription->update([
                        'status' => 
                            $subscription->status === \App\Models\Subscription::STATUS_UPCOMING
                                ? \App\Models\Subscription::STATUS_ACTIVE
                                : $subscription->status,
                        'activated_at' => now(),
                        'activates_at' => now(),
                        'valid_until' => now()->copy()->addDays($plan->validity_days + $extendByDays),
                        'remaining_sessions' => ($subscription->remaining_sessions ?? 0) + $carryForwardSessions,
                    ]);

                    if ($activeSubscription) {
                        $activeSubscription->update([
                            'status' => \App\Models\Subscription::STATUS_UPGRADED,
                            'ended_at' => now(),
                            'remaining_sessions' => 0,
                        ]);
                    }
                }

                $planRequest->update([
                    'status' => 'approved',
                    'plan_id' => $plan->id,
                    'admin_notes' => $validated['notes'] ?? null,
                    'processed_at' => now(),
                    'processed_by' => optional($admin)->id,
                ]);

                return response()->json([
                    'message' => 'Plan request approved and subscription created successfully.',
                    'subscription_id' => $subscription->id,
                ]);
            }

            $planRequest->update([
                'status' => 'rejected',
                'admin_notes' => $validated['notes'] ?? null,
                'processed_at' => now(),
                'processed_by' => optional($admin)->id,
            ]);

            return response()->json([
                'message' => 'Plan request rejected.',
            ]);
        });
    }
}
