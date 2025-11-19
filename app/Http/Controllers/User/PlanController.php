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
        
        // Get user's plan requests (exclude custom top-ups)
        $planRequests = PlanRequest::where('user_id', $user->id)
            ->whereNull('custom_sessions')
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

        $customTopUpSubscription = $activeSubscription;

        $latestCustomTopUpRequest = PlanRequest::where('user_id', $user->id)
            ->whereNotNull('custom_sessions')
            ->orderByDesc('requested_at')
            ->first();

        $canRequestCustomTopUp = $customTopUpSubscription
            && (!$latestCustomTopUpRequest || $latestCustomTopUpRequest->status !== 'pending');

        return view('user.plans.index', compact(
            'plans',
            'planRequests',
            'activePlanId',
            'customTopUpSubscription',
            'latestCustomTopUpRequest',
            'canRequestCustomTopUp'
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

    public function requestCustomTopUp(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'custom_sessions' => 'required|integer|min:1|max:10',
            'message' => 'nullable|string|max:500',
        ]);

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
            return back()->with('error', 'You do not have an active subscription eligible for a top-up.');
        }

        $hasPendingCustomRequest = PlanRequest::where('user_id', $user->id)
            ->whereNotNull('custom_sessions')
            ->where('status', 'pending')
            ->exists();

        if ($hasPendingCustomRequest) {
            return back()->with('error', 'You already have a pending custom top-up request.');
        }

        DB::beginTransaction();
        try {
            $planRequest = PlanRequest::create([
                'user_id' => $user->id,
                'plan_id' => $subscription->plan_id,
                'subscription_id' => $subscription->id,
                'status' => 'pending',
                'message' => $validated['message'] ?? null,
                'custom_sessions' => $validated['custom_sessions'],
                'requested_at' => now(),
            ]);

            $planRequest->loadMissing('plan', 'subscription', 'user');

            $adminEmail = config('mail.admin_email', env('ADMIN_EMAIL', 'admin@yogatime.com'));

            Mail::to($adminEmail)
                ->cc($user->email)
                ->send(new PlanRequestNotification($planRequest));

            DB::commit();

            return back()->with('success', 'Your custom top-up request has been sent to the admin. You will receive a confirmation email shortly.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to send custom top-up request: ' . $e->getMessage());
        }
    }
}
