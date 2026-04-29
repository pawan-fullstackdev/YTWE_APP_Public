<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionOrder;
use App\Models\Payment;
use Illuminate\Http\Request;
use Razorpay\Api\Api;

class SubscriptionController extends Controller
{
    /**
     * Get all available plans
     */
    public function plans()
    {
        $plans = Plan::where('is_active', true)
            ->orderBy('price', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $plans
        ]);
    }

    /**
     * Get user's current subscription
     */
    public function current(Request $request)
    {
        $subscription = $request->user()
            ->subscriptions()
            ->with('plan')
            ->whereIn('status', ['active', 'upcoming'])
            ->latest()
            ->first();

        return response()->json([
            'success' => true,
            'data' => $subscription
        ]);
    }

    /**
     * Get subscription history
     */
    public function history(Request $request)
    {
        $subscriptions = $request->user()
            ->subscriptions()
            ->with('plan')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $subscriptions
        ]);
    }

    /**
     * Create Razorpay order
     */
    public function createOrder(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $plan = Plan::findOrFail($request->plan_id);
        
        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));
        
        $orderData = [
            'receipt' => 'order_' . time(),
            'amount' => $plan->price * 100, // Amount in paise
            'currency' => 'INR',
            'notes' => [
                'plan_id' => $plan->id,
                'user_id' => $request->user()->id,
            ]
        ];

        $razorpayOrder = $api->order->create($orderData);

        // Save order to database
        $order = SubscriptionOrder::create([
            'user_id' => $request->user()->id,
            'plan_id' => $plan->id,
            'order_id' => $razorpayOrder['id'],
            'amount' => $plan->price,
            'currency' => 'INR',
            'status' => 'created',
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'order_id' => $razorpayOrder['id'],
                'amount' => $razorpayOrder['amount'],
                'currency' => $razorpayOrder['currency'],
                'key' => config('services.razorpay.key'),
            ]
        ]);
    }

    /**
     * Verify payment and create subscription
     */
    public function verifyPayment(Request $request)
    {
        $request->validate([
            'razorpay_order_id' => 'required',
            'razorpay_payment_id' => 'required',
            'razorpay_signature' => 'required',
        ]);

        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        try {
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ];

            $api->utility->verifyPaymentSignature($attributes);

            // Find order
            $order = SubscriptionOrder::where('order_id', $request->razorpay_order_id)->firstOrFail();
            $plan = Plan::findOrFail($order->plan_id);

            // Update order status
            $order->update([
                'payment_id' => $request->razorpay_payment_id,
                'status' => 'paid',
            ]);

            // Create payment record
            Payment::create([
                'user_id' => $order->user_id,
                'subscription_order_id' => $order->id,
                'amount' => $order->amount,
                'currency' => $order->currency,
                'payment_method' => 'razorpay',
                'transaction_id' => $request->razorpay_payment_id,
                'status' => 'success',
            ]);

            // Create subscription
            $subscription = Subscription::create([
                'user_id' => $order->user_id,
                'plan_id' => $plan->id,
                'remaining_sessions' => $plan->sessions,
                'sessions_used' => 0,
                'valid_until' => now()->addDays($plan->validity_days),
                'activates_at' => now(),
                'activated_at' => now(),
                'status' => 'active',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Payment verified and subscription activated',
                'data' => $subscription->load('plan')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Payment verification failed',
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get all subscriptions for admin (with filters)
     */
    public function adminIndex(Request $request)
    {
        $query = Subscription::with(['user', 'plan']);

        // Search by user name or email
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by plan type (monthly/annual)
        if ($request->filled('plan_type')) {
            $planType = $request->input('plan_type');
            if ($planType === 'monthly') {
                $query->whereHas('plan', function ($q) {
                    $q->where('validity_days', '<=', 31);
                });
            } elseif ($planType === 'annual') {
                $query->whereHas('plan', function ($q) {
                    $q->where('validity_days', '>', 31);
                });
            }
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Sort
        $query->orderBy('created_at', 'desc');

        // Paginate
        $perPage = $request->input('per_page', 20);
        $subscriptions = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $subscriptions->items(),
            'pagination' => [
                'current_page' => $subscriptions->currentPage(),
                'last_page' => $subscriptions->lastPage(),
                'per_page' => $subscriptions->perPage(),
                'total' => $subscriptions->total(),
            ]
        ]);
    }

    /**
     * Get subscription statistics for admin
     */
    public function stats()
    {
        $total = Subscription::count();
        $active = Subscription::where('status', 'active')
            ->where('valid_until', '>=', now())
            ->where('remaining_sessions', '>', 0)
            ->count();
        $expiring = Subscription::where('status', 'active')
            ->where('valid_until', '>=', now())
            ->where('valid_until', '<=', now()->addDays(7))
            ->count();
        $expired = Subscription::where(function($q) {
            $q->where('status', 'expired')
              ->orWhere('valid_until', '<', now())
              ->orWhere('remaining_sessions', '<=', 0);
        })->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total' => $total,
                'active' => $active,
                'expiring' => $expiring,
                'expired' => $expired,
            ]
        ]);
    }

    /**
     * Get all plans for admin
     */
    public function adminPlans(Request $request)
    {
        $query = Plan::query();

        // Search by plan name
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%");
        }

        // Filter by status
        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'active') {
                $query->where('is_active', true);
            } elseif ($status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Sort
        $query->orderBy('price', 'asc');

        // Paginate
        $perPage = $request->input('per_page', 20);
        $plans = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $plans->items(),
            'pagination' => [
                'current_page' => $plans->currentPage(),
                'last_page' => $plans->lastPage(),
                'per_page' => $plans->perPage(),
                'total' => $plans->total(),
            ]
        ]);
    }

    /**
     * Get plan statistics for admin
     */
    public function planStats()
    {
        $totalPlans = Plan::count();
        $activePlans = Plan::where('is_active', true)->count();
        
        // Most popular plan (by subscription count)
        $mostPopular = Plan::withCount('subscriptions')
            ->orderBy('subscriptions_count', 'desc')
            ->first();
        
        // Average revenue
        $avgRevenue = Plan::where('is_active', true)->avg('price') ?? 0;
        
        // Active views (total subscriptions)
        $activeViews = \App\Models\Subscription::where('status', 'active')->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total_plans' => $totalPlans,
                'active_plans' => $activePlans,
                'most_popular' => $mostPopular ? $mostPopular->name : 'N/A',
                'avg_revenue' => round($avgRevenue, 2),
                'active_views' => $activeViews,
            ]
        ]);
    }

    /**
     * Create a new plan
     */
    public function createPlan(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sessions' => 'required|integer|min:1',
            'validity_days' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'recommended_for' => 'nullable|string|max:1000',
        ]);

        $plan = Plan::create([
            'name' => $validated['name'],
            'sessions' => $validated['sessions'],
            'validity_days' => $validated['validity_days'],
            'price' => $validated['price'],
            'recommended_for' => $validated['recommended_for'] ?? null,
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Plan created successfully',
            'data' => $plan
        ], 201);
    }
}
