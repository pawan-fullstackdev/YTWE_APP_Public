<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\CreateSubscriptionOrderRequest;
use App\Http\Requests\User\VerifySubscriptionPaymentRequest;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\PlanRequest;
use App\Models\Subscription;
use App\Models\SubscriptionOrder;
use App\Models\TrialIntake;
use App\Notifications\SubscriptionConfirmedNotification;
use App\Services\Payments\RazorpayService;
use App\Services\RazorpayPaymentProcessor;
use App\Services\SubscriptionLifecycleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Razorpay\Api\Errors\SignatureVerificationError;

class SubscriptionController extends Controller
{
    public function __construct(
        private SubscriptionLifecycleService $lifecycleService,
        private RazorpayService $razorpayService,
        private RazorpayPaymentProcessor $paymentProcessor
    )
    {
    }

    /**
     * Display user's subscription details
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get active subscription
        $activeSubscription = $user->subscriptions()
            ->active()
            ->where('remaining_sessions', '>', 0)
            ->with('plan')
            ->orderByDesc('activated_at')
            ->first();

        $upcomingSubscriptions = $user->subscriptions()
            ->upcoming()
            ->with('plan')
            ->orderBy('activates_at')
            ->get();
        
        // Get subscription history
        $subscriptionHistory = $user->subscriptions()
            ->with('plan')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $extensionRequests = PlanRequest::with(['subscription.plan'])
            ->where('user_id', $user->id)
            ->where(function ($query) {
                $query->whereNotNull('custom_days')
                      ->orWhereNotNull('custom_sessions');
            })
            ->orderByDesc('requested_at')
            ->get();
        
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
            && $extensionEligibleSubscription->remaining_sessions > 4
            && ($daysRemaining !== null && $daysRemaining <= 3)
            && (!$latestExtensionRequest || $latestExtensionRequest->status !== 'pending');
        
        // Get available plans for renewal/upgrade
        $isFirstTimeUser = !$user->subscriptions()->exists();
        $trialPlanIds = array_filter([
            (int) config('plans.free_trial_plan_id'),
            (int) config('plans.paid_trial_plan_id'),
        ]);

        $plansQuery = Plan::where('is_active', true)
            ->orderBy('price', 'asc');

        if (! $isFirstTimeUser && ! empty($trialPlanIds)) {
            $plansQuery->whereNotIn('id', $trialPlanIds);
        }

        $availablePlans = $plansQuery->get();

        $pendingOrders = SubscriptionOrder::where('user_id', $user->id)
            ->whereIn('status', [SubscriptionOrder::STATUS_CREATED, SubscriptionOrder::STATUS_PROCESSING])
            ->latest('created_at')
            ->get()
            ->keyBy('plan_id');
        
        $paidTrialPlanId = (int) config('plans.paid_trial_plan_id');
        $hasTrialIntake = TrialIntake::where('user_id', $user->id)->exists();

        return view('user.subscription.index', compact(
            'activeSubscription',
            'upcomingSubscriptions',
            'subscriptionHistory',
            'availablePlans',
            'pendingOrders',
            'paidTrialPlanId',
            'extensionRequests',
            'extensionEligibleSubscription',
            'latestExtensionRequest',
            'latestExtensionRequest',
            'canRequestExtension',
            'daysRemaining',
            'hasTrialIntake'
        ));
    }

    /**
     * Purchase or queue a subscription plan for the authenticated user.
     */
    public function purchase(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'plan_id' => ['required', 'exists:plans,id'],
            'activation_mode' => ['nullable', Rule::in(['queue', 'upgrade', 'start_now'])],
        ]);

        // Enforce Mandatory Intake for Trial Plans
        $trialPlanIds = array_filter([
            (int) config('plans.free_trial_plan_id'),
            (int) config('plans.paid_trial_plan_id'),
        ]);

        if (in_array((int)$validated['plan_id'], $trialPlanIds)) {
            $hasIntake = TrialIntake::where('user_id', $user->id)->exists();
            
            if (!$hasIntake) {
                if ($request->wantsJson()) {
                    return response()->json([
                        'message' => 'You must complete the brief Trial Intake questionnaire on your dashboard before activating a trial.',
                    ], 422);
                }
                
                return redirect()
                    ->route('user.dashboard')
                    ->with('error', 'You must complete the brief Trial Intake questionnaire on your dashboard before activating a trial.');
            }
        }

        $plan = Plan::where('is_active', true)->findOrFail($validated['plan_id']);

        $requestedMode = $validated['activation_mode'] ?? 'queue';

        $mode = match ($requestedMode) {
            'upgrade', 'start_now' => 'upgrade',
            default => 'queue',
        };

        $subscription = $this->lifecycleService->purchase($user, $plan, [
            'mode' => $mode,
            'meta' => [
                'source' => 'user_portal',
                'requested_mode' => $requestedMode,
            ],
        ]);

        if ($subscription->status === Subscription::STATUS_ACTIVE && !$subscription->confirmed_sent) {
            $user->notify(new SubscriptionConfirmedNotification($subscription));
            $subscription->update(['confirmed_sent' => true]);
        }

        $message = $subscription->status === Subscription::STATUS_ACTIVE
            ? 'Your new plan is active. See you in class!'
            : 'Plan queued. It will activate automatically once your current plan finishes.';

        $responseData = [
            'message' => $message,
            'subscription' => $subscription->load('plan'),
        ];

        if ($request->wantsJson()) {
            return response()->json($responseData);
        }

        return redirect()
            ->route('user.subscription')
            ->with('success', $message);
    }

    public function createOrder(CreateSubscriptionOrderRequest $request): JsonResponse
    {
        $user = $request->user();

        $plan = Plan::where('is_active', true)->findOrFail($request->integer('plan_id'));

        $activeSubscription = $user->subscriptions()
            ->active()
            ->where('remaining_sessions', '>', 0)
            ->orderByDesc('activated_at')
            ->orderByDesc('activated_at')
            ->first();

        // Enforce Mandatory Intake for Trial Plans (Razorpay Orders)
        $trialPlanIds = array_filter([
            (int) config('plans.free_trial_plan_id'),
            (int) config('plans.paid_trial_plan_id'),
        ]);

        if (in_array($plan->id, $trialPlanIds)) {
            $hasIntake = TrialIntake::where('user_id', $user->id)->exists();
            
            if (!$hasIntake) {
                return response()->json([
                    'message' => 'Please complete the brief Trial Intake questionnaire on your dashboard before purchasing this plan.',
                ], 422);
            }
        }

        $mode = $this->resolveActivationMode($activeSubscription, $request->input('activation_mode'));

        $pendingOrder = SubscriptionOrder::pending()
            ->where('user_id', $user->id)
            ->where('plan_id', $plan->id)
            ->first();

        if ($pendingOrder) {
            return response()->json($this->buildOrderPayload($pendingOrder, $user, true));
        }

        $amountPaise = (int) round($plan->price * 100);
        $receipt = Str::uuid()->toString();

        $razorpayOrder = $this->razorpayService->createOrder([
            'amount' => $amountPaise,
            'currency' => 'INR',
            'receipt' => $receipt,
            'payment_capture' => 1,
            'notes' => [
                'user_id' => (string) $user->id,
                'plan_id' => (string) $plan->id,
                'plan_name' => $plan->name,
                'activation_mode' => $mode,
            ],
        ]);

        $subscriptionOrder = SubscriptionOrder::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'razorpay_order_id' => $razorpayOrder['id'],
            'amount' => $razorpayOrder['amount'],
            'currency' => $razorpayOrder['currency'] ?? 'INR',
            'status' => SubscriptionOrder::STATUS_CREATED,
            'activation_mode' => $mode,
            'receipt' => $razorpayOrder['receipt'] ?? $receipt,
            'meta' => [
                'plan_name' => $plan->name,
                'requested_mode' => $request->input('activation_mode'),
                'activation_mode' => $mode,
                'ip' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 500),
            ],
        ]);

        $subscriptionOrder->setRelation('plan', $plan);

        return response()->json($this->buildOrderPayload($subscriptionOrder, $user));
    }

    public function verifyPayment(VerifySubscriptionPaymentRequest $request): JsonResponse
    {
        $user = $request->user();

        $attributes = $request->validated();

        $order = SubscriptionOrder::where('razorpay_order_id', $attributes['razorpay_order_id'])
            ->where('user_id', $user->id)
            ->firstOrFail();

        if ($order->status === SubscriptionOrder::STATUS_PAID) {
            return response()->json([
                'message' => 'Payment already verified for this order.',
            ], 200);
        }

        try {
            $this->razorpayService->verifySignature([
                'razorpay_order_id' => $attributes['razorpay_order_id'],
                'razorpay_payment_id' => $attributes['razorpay_payment_id'],
                'razorpay_signature' => $attributes['razorpay_signature'],
            ]);
        } catch (SignatureVerificationError $exception) {
            return response()->json([
                'message' => 'Payment signature verification failed.',
                'reason' => $exception->getMessage(),
            ], 422);
        }

        $paymentData = $this->razorpayService->fetchPayment($attributes['razorpay_payment_id']);

        if ((int) ($paymentData['amount'] ?? 0) !== (int) $order->amount) {
            $failureData = $paymentData;
            $failureData['status'] = $failureData['status'] ?? Payment::STATUS_FAILED;
            $failureData['error_code'] = $failureData['error_code'] ?? 'amount_mismatch';
            $failureData['error_description'] = $failureData['error_description']
                ?? 'Payment amount mismatch detected.';

            $this->paymentProcessor->recordFailure($order, $failureData, $attributes['razorpay_signature']);

            return response()->json([
                'message' => 'Payment amount mismatch detected. Contact support.',
            ], 422);
        }

        $status = $paymentData['status'] ?? null;

        if ($status !== 'captured') {
            if ($status === Payment::STATUS_FAILED) {
                $failureData = $paymentData;
                $failureData['error_description'] = $failureData['error_description']
                    ?? 'Payment failed during Razorpay checkout.';

                $this->paymentProcessor->recordFailure($order, $failureData, $attributes['razorpay_signature']);

                return response()->json([
                    'message' => $failureData['error_description'],
                    'status' => $status,
                ], 422);
            }

            return response()->json([
                'message' => 'Payment is not captured yet. Please wait a moment and try again.',
                'status' => $status,
            ], 409);
        }

        $subscription = $this->paymentProcessor->finalize($order, $paymentData, $attributes['razorpay_signature']);

        if (!$subscription) {
            return response()->json([
                'message' => 'Payment processed but subscription could not be activated automatically. Please contact support.',
            ], 500);
        }

        return response()->json([
            'message' => 'Payment verified and subscription activated successfully.',
            'subscription' => $subscription?->load('plan'),
        ]);
    }

    public function recordFailedPayment(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'razorpay_order_id' => ['required', 'string'],
            'razorpay_payment_id' => ['nullable', 'string'],
            'error_code' => ['nullable', 'string'],
            'error_description' => ['nullable', 'string'],
            'payment_method' => ['nullable', 'string'],
            'amount' => ['nullable', 'numeric'],
            'currency' => ['nullable', 'string', 'max:3'],
        ]);

        $order = SubscriptionOrder::where('razorpay_order_id', $validated['razorpay_order_id'] ?? '')
            ->where('user_id', $user->id)
            ->latest('id')
            ->first();

        if (!$order) {
            return response()->json([
                'message' => 'Order not found for failure logging.',
            ], 404);
        }

        try {
            $orderPayments = $this->razorpayService->fetchOrderPayments($order->razorpay_order_id);
        } catch (\Throwable $exception) {
            return response()->json([
                'message' => 'Unable to validate payment with Razorpay. Please try again.',
                'reason' => $exception->getMessage(),
            ], 502);
        }

        $items = collect($orderPayments['items'] ?? []);

        $matched = null;

        if (!empty($validated['razorpay_payment_id'])) {
            $matched = $items->firstWhere('id', $validated['razorpay_payment_id']);
        }

        if (!$matched) {
            $matched = $items->first(fn ($payment) => ($payment['status'] ?? null) === 'failed');
        }

        if (!$matched) {
            return response()->json([
                'message' => 'No failed Razorpay payment found for this order yet. Please try again shortly.',
            ], 202);
        }

        if (($matched['status'] ?? null) !== 'failed') {
            return response()->json([
                'message' => 'Payment is not marked failed on Razorpay.',
                'status' => $matched['status'] ?? null,
            ], 409);
        }

        $failureData = [
            'id' => $matched['id'] ?? $validated['razorpay_payment_id'] ?? null,
            'order_id' => $matched['order_id'] ?? $validated['razorpay_order_id'],
            'status' => Payment::STATUS_FAILED,
            'amount' => isset($matched['amount']) ? (int) $matched['amount'] : ($order->amount ?? null),
            'currency' => $matched['currency'] ?? $order->currency,
            'method' => $matched['method'] ?? $validated['payment_method'] ?? null,
            'error_code' => $matched['error_code'] ?? $validated['error_code'] ?? null,
            'error_description' => $matched['error_description']
                ?? $matched['reason']
                ?? $validated['error_description']
                ?? null,
        ];

        $payment = $this->paymentProcessor->recordFailure($order, $failureData);

        return response()->json([
            'message' => 'Failure recorded.',
            'payment' => $payment,
        ]);
    }

    private function resolveActivationMode(?Subscription $activeSubscription, ?string $requestedMode): string
    {
        if (!$activeSubscription) {
            return SubscriptionOrder::MODE_QUEUE;
        }

        if (in_array($requestedMode, ['upgrade', 'start_now'], true)) {
            return SubscriptionOrder::MODE_UPGRADE;
        }

        return SubscriptionOrder::MODE_QUEUE;
    }

    private function buildOrderPayload(SubscriptionOrder $order, $user, bool $existing = false): array
    {
        $order->loadMissing('plan');

        $notes = [
            'plan_name' => optional($order->plan)->name,
            'activation_mode' => $order->activation_mode,
        ];

        return [
            'message' => $existing
                ? 'You have an existing pending payment for this plan. Complete it to finish activation.'
                : 'Order created successfully.',
            'existing' => $existing,
            'order' => [
                'id' => $order->id,
                'razorpay_order_id' => $order->razorpay_order_id,
                'amount' => $order->amount,
                'currency' => $order->currency,
                'receipt' => $order->receipt,
                'status' => $order->status,
                'notes' => $notes,
            ],
            'razorpay' => [
                'key' => config('services.razorpay.key_id'),
                'name' => config('app.name'),
                'prefill' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'contact' => $user->phone,
                ],
            ],
        ];
    }
}
