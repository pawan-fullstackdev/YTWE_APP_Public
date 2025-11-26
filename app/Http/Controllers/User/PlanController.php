<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\PlanRequest;
use App\Mail\PlanRequestNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;

class PlanController extends Controller
{
    /**
     * Display all available plans
     */
    public function index()
    {
        $user = Auth::user();

        $plansQuery = Plan::where('is_active', true)
            ->orderBy('price', 'asc');

        $isFirstTimeUser = !$user->subscriptions()->exists();
        $trialPlanIds = array_filter([
            (int) config('plans.free_trial_plan_id'),
            (int) config('plans.paid_trial_plan_id'),
        ]);

        if (! $isFirstTimeUser && ! empty($trialPlanIds)) {
            $plansQuery->whereNotIn('id', $trialPlanIds);
        }

        $plans = $plansQuery->get();
        
        // Get user's plan requests (exclude custom top-ups/extensions)
        $planRequests = PlanRequest::where('user_id', $user->id)
            ->whereNull('custom_sessions')
            ->whereNull('custom_days')
            ->pluck('status', 'plan_id')
            ->toArray();
        
        // Get user's active subscription plan ID
        $activeSubscription = $user->subscriptions()
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('valid_until')
                    ->orWhere('valid_until', '>=', now());
            })
            ->first();

        $activePlanId = $activeSubscription ? $activeSubscription->plan_id : null;

        $extensionEligibleSubscription = $user->subscriptions()
            ->where('status', 'active')
            ->where('remaining_sessions', '>', 0)
            ->with('plan')
            ->orderByDesc('activated_at')
            ->orderByDesc('created_at')
            ->first();

        $latestExtensionRequest = PlanRequest::where('user_id', $user->id)
            ->whereNotNull('custom_days')
            ->orderByDesc('requested_at')
            ->first();

        // Calculate days remaining for extension eligibility
        $daysRemaining = null;
        if ($extensionEligibleSubscription && $extensionEligibleSubscription->valid_until) {
            $daysRemaining = now()->diffInDays($extensionEligibleSubscription->valid_until, false);
        }

        $canRequestExtension = $extensionEligibleSubscription
            && $extensionEligibleSubscription->remaining_sessions > 0
            && ($daysRemaining !== null && $daysRemaining <= 2)
            && (!$latestExtensionRequest || $latestExtensionRequest->status !== 'pending');

        return view('user.plans.index', compact(
            'plans',
            'planRequests',
            'activePlanId',
            'extensionEligibleSubscription',
            'latestExtensionRequest',
            'canRequestExtension',
            'daysRemaining'
        ));
    }
    
    /**
     * Request to purchase a plan
     */
    public function requestPurchase(Request $request, Plan $plan)
    {
        $user = Auth::user();
        
        // Check if user already has a pending request for this plan
        $existingRequest = PlanRequest::where('user_id', $user->id)
            ->where('plan_id', $plan->id)
            ->where('status', 'pending')
            ->first();
        
        if ($existingRequest) {
            return back()->with('error', 'You already have a pending request for this plan.');
        }
        
        $validated = $request->validate([
            'message' => 'nullable|string|max:500'
        ]);
        
        DB::beginTransaction();
        try {
            // Create plan request
            $planRequest = PlanRequest::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'status' => 'pending',
                'message' => $validated['message'] ?? null,
                'requested_at' => now(),
            ]);
            
            // Get admin email from config or use default
            $adminEmail = config('mail.admin_email', env('ADMIN_EMAIL', 'admin@yogatime.com'));
            
            // Send email to admin with user in CC
            Mail::to($adminEmail)
                ->cc($user->email)
                ->send(new PlanRequestNotification($planRequest));
            
            DB::commit();
            
            return back()->with('success', 'Your purchase request has been sent to the admin. You will receive a confirmation email shortly.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to send request: ' . $e->getMessage());
        }
    }

    /**
     * Request validity extension for active subscription
     */
    public function requestValidityExtension(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'custom_days' => 'required|integer|min:1|max:90',
            'message' => 'nullable|string|max:500',
        ]);

        // Find active subscription
        $subscription = $user->subscriptions()
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('valid_until')
                    ->orWhere('valid_until', '>=', now());
            })
            ->orderByDesc('activated_at')
            ->orderByDesc('created_at')
            ->first();

        if (!$subscription) {
            return back()->with('error', 'You do not have an active subscription eligible for validity extension.');
        }

        // Check eligibility: Must have more than 4 sessions remaining
        if ($subscription->remaining_sessions <= 4) {
            return back()->with('error', 'Validity extension requires more than 4 sessions remaining. You currently have ' . $subscription->remaining_sessions . ' sessions.');
        }

        // Check eligibility: Validity must be expiring soon (≤ 3 days) or expired
        $daysRemaining = $subscription->valid_until 
            ? now()->diffInDays($subscription->valid_until, false) 
            : PHP_INT_MAX;

        if ($daysRemaining > 3) {
            return back()->with('error', 'Validity extension is only available when your plan expires within 3 days. You have ' . $daysRemaining . ' days remaining.');
        }

        // Check for pending validity extension request
        $hasPendingRequest = PlanRequest::where('user_id', $user->id)
            ->whereNotNull('custom_days')
            ->where('status', 'pending')
            ->exists();

        if ($hasPendingRequest) {
            return back()->with('error', 'You already have a pending validity extension request.');
        }

        DB::beginTransaction();
        try {
            $planRequest = PlanRequest::create([
                'user_id' => $user->id,
                'plan_id' => $subscription->plan_id,
                'subscription_id' => $subscription->id,
                'status' => 'pending',
                'message' => $validated['message'] ?? null,
                'custom_days' => $validated['custom_days'],
                'requested_at' => now(),
            ]);

            $planRequest->loadMissing('plan', 'subscription', 'user');

            $adminEmail = config('mail.admin_email', env('ADMIN_EMAIL', 'admin@yogatime.com'));

            Mail::to($adminEmail)
                ->cc($user->email)
                ->send(new PlanRequestNotification($planRequest));

            DB::commit();

            return back()->with('success', 'Your validity extension request has been sent to the admin. You will receive a confirmation email shortly.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to send validity extension request: ' . $e->getMessage());
        }
    }
}
