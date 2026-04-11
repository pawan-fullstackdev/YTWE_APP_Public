@extends('layouts.user')

@section('page-title', 'My Subscription')

@section('content')
<div class="space-y-6">

    @if($activeSubscription)
        <!-- Active Subscription Card -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-gray-50 to-white px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="bg-red-100 p-3 rounded-full">
                        <i class="fas fa-crown text-red-600 text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">{{ $activeSubscription->plan->name }}</h2>
                        <div class="flex items-center gap-2 mt-0.5">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1.5"></span>
                                Active Subscription
                            </span>
                        </div>
                    </div>
                </div>
                <div class="text-right hidden sm:block">
                    <p class="text-sm text-gray-500">Price Paid</p>
                    <p class="text-lg font-bold text-gray-900">@if(config('app.demo_mode')) ***** @else ₹{{ number_format($activeSubscription->plan->price) }} @endif</p>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Sessions Remaining -->
                <div class="flex items-start space-x-4 p-4 rounded-xl bg-blue-50 border border-blue-100 transition hover:shadow-sm">
                    <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-layer-group text-blue-600 text-lg"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-blue-900">Sessions Remaining</p>
                        <p class="text-2xl font-bold text-blue-700 mt-1">{{ $activeSubscription->remaining_sessions }}</p>
                    </div>
                </div>

                <!-- Sessions Used -->
                <div class="flex items-start space-x-4 p-4 rounded-xl bg-green-50 border border-green-100 transition hover:shadow-sm">
                    <div class="flex-shrink-0 w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-600 text-lg"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-green-900">Sessions Used</p>
                        <p class="text-2xl font-bold text-green-700 mt-1">{{ $activeSubscription->sessions_used ?? 0 }}</p>
                    </div>
                </div>

                <!-- Days Left -->
                <div class="flex items-start space-x-4 p-4 rounded-xl bg-orange-50 border border-orange-100 transition hover:shadow-sm">
                    <div class="flex-shrink-0 w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-clock text-orange-600 text-lg"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-orange-900">Days Left</p>
                        <p class="text-2xl font-bold text-orange-700 mt-1">{{ \Carbon\Carbon::parse($activeSubscription->valid_until)->diffInDays(now()) }}</p>
                    </div>
                </div>

                <!-- Started On -->
                <div class="flex items-start space-x-4 p-4 rounded-xl bg-purple-50 border border-purple-100 transition hover:shadow-sm">
                    <div class="flex-shrink-0 w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-calendar-check text-purple-600 text-lg"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-purple-900">Started On</p>
                        <p class="text-xl font-bold text-purple-700 mt-1">{{ \Carbon\Carbon::parse($activeSubscription->starts_at ?? $activeSubscription->activated_at)->format('M d, Y') }}</p>
                    </div>
                </div>

                <!-- Valid Until -->
                <div class="flex items-start space-x-4 p-4 rounded-xl bg-red-50 border border-red-100 transition hover:shadow-sm">
                    <div class="flex-shrink-0 w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-calendar-times text-red-600 text-lg"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-red-900">Valid Until</p>
                        <p class="text-xl font-bold text-red-700 mt-1">{{ \Carbon\Carbon::parse($activeSubscription->valid_until)->format('M d, Y') }}</p>
                    </div>
                </div>

                <!-- Price (Mobile only) -->
                <div class="flex items-center space-x-3 sm:hidden">
                    <div class="flex-shrink-0 w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-rupee-sign text-gray-600"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold">Price Paid</p>
                        <p class="text-sm font-bold text-gray-900">@if(config('app.demo_mode')) ***** @else ₹{{ number_format($activeSubscription->plan->price) }} @endif</p>
                    </div>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="px-6 pb-6">
                <div class="flex items-center justify-between text-xs font-medium text-gray-500 mb-2">
                    <span>Usage Progress</span>
                    <span>{{ $activeSubscription->sessions_used ?? 0 }} / {{ ($activeSubscription->sessions_used ?? 0) + $activeSubscription->remaining_sessions }} sessions</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                    @php
                        $totalSessions = ($activeSubscription->sessions_used ?? 0) + $activeSubscription->remaining_sessions;
                        $usagePercent = $totalSessions > 0 ? (($activeSubscription->sessions_used ?? 0) / $totalSessions) * 100 : 0;
                    @endphp
                    <div class="bg-gradient-to-r from-red-500 to-red-600 h-2.5 rounded-full transition-all shadow-sm" style="width: {{ $usagePercent }}%"></div>
                </div>
            </div>
        </div>

        <!-- Warning if expiring soon -->
        @if(\Carbon\Carbon::parse($activeSubscription->valid_until)->diffInDays(now()) <= 7)
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-triangle text-yellow-600 text-xl mr-3"></i>
                    <div>
                        <p class="font-medium text-yellow-900">Your subscription is expiring soon!</p>
                        <p class="text-sm text-yellow-700 mt-1">
                            Renew now to continue enjoying yoga sessions
                        </p>
                    </div>
                </div>
            </div>
        @endif

    @else
        <!-- No Active Subscription -->
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-box-open text-gray-300 text-6xl mb-4"></i>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">No Active Subscription</h3>
            <p class="text-gray-600 mb-6">Choose a plan below to start your yoga journey</p>
        </div>
    @endif

    @if($extensionEligibleSubscription && $canRequestExtension)
        <div class="bg-white rounded-xl shadow-lg border border-orange-100 overflow-hidden" id="extend-validity">
            <div class="bg-gradient-to-r from-orange-50 via-orange-50 to-white px-6 py-4 flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-orange-700 flex items-center gap-2">
                        <i class="fas fa-calendar-plus"></i>
                        Extend Plan Validity
                    </h2>
                    <p class="text-sm text-gray-600 mt-1">Extend your plan validity to keep using your remaining sessions.</p>
                </div>
                <div class="hidden md:flex flex-col text-right text-xs text-gray-600">
                    <span>Current Plan: <strong class="text-gray-900">{{ optional($extensionEligibleSubscription->plan)->name ?? '???' }}</strong></span>
                    <span>Remaining Sessions: <strong class="text-gray-900">{{ $extensionEligibleSubscription->remaining_sessions }}</strong></span>
                    <span>Expires: <strong class="text-red-600">{{ optional($extensionEligibleSubscription->valid_until)->format('d M Y') ?? 'No expiry' }}</strong></span>
                </div>
            </div>

            <div class="px-6 py-6 space-y-6">
                @include('user.plans.partials.validity-extension-form', [
                    'latestExtensionRequest' => $latestExtensionRequest,
                ])
            </div>
        </div>
    @endif

    <!-- Available Plans -->
    <div class="bg-white rounded-lg shadow-md p-5">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">
            <i class="fas fa-shopping-bag text-red-600 mr-2"></i>
            {{ $activeSubscription ? 'Upgrade or Renew' : 'Available Plans' }}
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach($availablePlans as $plan)
                @php
                    $pendingOrder = $pendingOrders[$plan->id] ?? null;
                    $isActive = $activeSubscription && $activeSubscription->plan_id === $plan->id;
                    $isPending = $pendingOrder && in_array($pendingOrder->status, [\App\Models\SubscriptionOrder::STATUS_CREATED, \App\Models\SubscriptionOrder::STATUS_PROCESSING], true);
                @endphp

                <div class="border-2 {{ $isActive ? 'border-red-500 bg-red-50' : ($isPending ? 'border-yellow-400 bg-yellow-50' : 'border-gray-200') }} rounded-lg p-4 hover:shadow-md transition flex flex-col justify-between">
                    @if($isActive)
                        <span class="inline-flex px-3 py-1 bg-red-600 text-white text-xs font-bold rounded-full mb-3">
                            CURRENT PLAN
                        </span>
                    @elseif($isPending)
                        <span class="inline-flex px-3 py-1 bg-yellow-400 text-yellow-900 text-xs font-bold rounded-full mb-3">
                            PAYMENT PENDING
                        </span>
                    @endif
                    <h4 class="text-lg font-bold text-gray-900 mb-1">{{ $plan->name }}</h4>

                    @if($plan->description)
                        <p class="text-xs text-gray-600 mb-3 leading-snug">{{ $plan->description }}</p>
                    @endif

                    <div class="mb-3">
                        <span class="text-2xl font-bold text-red-600">@if(config('app.demo_mode')) ***** @else ₹{{ number_format($plan->price) }} @endif</span>
                    </div>

                    <ul class="space-y-1 mb-4 text-sm">
                        <li class="flex items-center text-sm text-gray-700">
                            <i class="fas fa-check text-green-600 mr-2"></i>
                            {{ $plan->sessions }} Sessions
                        </li>
                        <li class="flex items-center text-sm text-gray-700">
                            <i class="fas fa-check text-green-600 mr-2"></i>
                            Valid for {{ $plan->validity_days }} days
                        </li>
                        <li class="flex items-center text-sm text-gray-700">
                            <i class="fas fa-check text-green-600 mr-2"></i>
                            Live Zoom Classes
                        </li>
                        <li class="flex items-center text-sm text-gray-700">
                            <i class="fas fa-check text-green-600 mr-2"></i>
                            Expert Guidance
                        </li>
                    </ul>

                    <div class="space-y-2 mt-2">
                        @if($isActive)
                            <button class="w-full px-4 py-2.5 bg-gray-300 text-gray-500 cursor-not-allowed rounded-lg font-medium text-sm" disabled>
                                Active Plan
                            </button>
                        @elseif($isPending)
                            <button type="button" class="w-full px-4 py-2.5 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg font-medium flex items-center justify-center text-sm"
                                    data-plan-id="{{ $plan->id }}"
                                    data-activation-mode="{{ $pendingOrder->activation_mode }}"
                                    data-plan-name="{{ $plan->name }}"
                                    data-plan-price="{{ $plan->price }}"
                                    onclick="SubscriptionCheckout.start(event)">
                                <i class="fas fa-sync-alt mr-2"></i>
                                Complete Pending Payment
                            </button>
                            <p class="text-xs text-gray-600 text-center">Order #{{ $pendingOrder->razorpay_order_id }}</p>
                        @else
                            @php
                                $isFreeTrialPlan = (int) config('plans.free_trial_plan_id') === $plan->id;
                                $isPaidTrialPlan = (int) config('plans.paid_trial_plan_id') === $plan->id;
                            @endphp

                            @if($activeSubscription)
                                <button type="button" class="w-full px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium flex items-center justify-center text-sm"
                                        data-plan-id="{{ $plan->id }}"
                                        data-activation-mode="queue"
                                        data-plan-name="{{ $plan->name }}"
                                        data-plan-price="{{ $plan->price }}"
                                        onclick="SubscriptionCheckout.start(event)">
                                    <i class="fas fa-clock mr-2"></i>
                                    Queue After Current Plan
                                </button>
                                <button type="button" class="w-full px-4 py-2.5 border border-red-600 text-red-600 hover:bg-red-50 rounded-lg font-medium flex items-center justify-center text-sm"
                                        data-plan-id="{{ $plan->id }}"
                                        data-activation-mode="upgrade"
                                        data-plan-name="{{ $plan->name }}"
                                        data-plan-price="{{ $plan->price }}"
                                        onclick="SubscriptionCheckout.start(event)">
                                    <i class="fas fa-bolt mr-2"></i>
                                    Upgrade & Start Now
                                </button>
                            @else
                                @if($isFreeTrialPlan)
                                    <button type="button"
                                            class="w-full px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium flex items-center justify-center text-sm"
                                            onclick="window.dispatchEvent(new CustomEvent('open-trial-modal'))">
                                        <i class="fas fa-spa mr-2"></i>
                                        Activate for Free
                                    </button>
                                @elseif($isPaidTrialPlan)
                                    @if(isset($hasTrialIntake) && !$hasTrialIntake)
                                        <button type="button"
                                                class="w-full px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium flex items-center justify-center text-sm"
                                                onclick="window.dispatchEvent(new CustomEvent('open-paid-trial-modal'))">
                                            <i class="fas fa-spa mr-2"></i>
                                            Complete Profile & Activate
                                        </button>
                                    @else
                                        <button type="button" class="w-full px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium flex items-center justify-center text-sm"
                                                data-plan-id="{{ $plan->id }}"
                                                data-activation-mode="queue"
                                                data-plan-name="{{ $plan->name }}"
                                                data-plan-price="{{ $plan->price }}"
                                                onclick="SubscriptionCheckout.start(event)">
                                            <i class="fas fa-shopping-cart mr-2"></i>
                                            Pay & Activate Trial
                                        </button>
                                    @endif
                                @else
                                    <button type="button" class="w-full px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium flex items-center justify-center text-sm"
                                            data-plan-id="{{ $plan->id }}"
                                            data-activation-mode="queue"
                                            data-plan-name="{{ $plan->name }}"
                                            data-plan-price="{{ $plan->price }}"
                                            onclick="SubscriptionCheckout.start(event)">
                                        <i class="fas fa-shopping-cart mr-2"></i>
                                        Pay & Activate
                                    </button>
                                @endif
                            @endif
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Subscription History -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-purple-50 to-white border-b">
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-history text-purple-600 mr-2"></i>
                Subscription History
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Plan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Period</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Sessions</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Price</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($subscriptionHistory as $subscription)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-900">{{ $subscription->plan->name }}</p>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ optional($subscription->activated_at ?? $subscription->created_at)->format('M d, Y') }} - 
                                {{ \Carbon\Carbon::parse($subscription->valid_until)->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 text-center text-sm">
                                <span class="text-gray-900">{{ $subscription->remaining_sessions }} / {{ $subscription->plan->sessions }}</span>
                            </td>
                            <td class="px-6 py-4 text-center text-sm font-medium text-gray-900">
                                @if(config('app.demo_mode')) ***** @else ₹{{ number_format($subscription->plan->price) }} @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex px-3 py-1 text-xs font-medium rounded-full 
                                    {{ $subscription->status === 'active' ? 'bg-green-100 text-green-800' : 
                                       ($subscription->status === 'expired' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-600') }}">
                                    {{ ucfirst($subscription->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                No subscription history
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($subscriptionHistory->hasPages())
            <div class="px-6 py-4 border-t">
                {{ $subscriptionHistory->links() }}
            </div>
        @endif
    </div>

    <!-- Custom Request History -->
    @if(isset($extensionRequests) && $extensionRequests->isNotEmpty())
        <div class="bg-white rounded-lg shadow-md overflow-hidden mt-10">
            <div class="px-6 py-4 bg-gradient-to-r from-orange-50 to-white border-b">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-history text-orange-600"></i>
                    Extension & Top-Up History
                </h3>
                <p class="text-xs text-gray-500 mt-1">Track your validity extensions and session top-up requests.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Requested On</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Request Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Details</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Plan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Processed On</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Admin Notes</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($extensionRequests as $request)
                            @php
                                $subscription = $request->subscription;
                                $plan = optional($subscription)->plan;
                                $isExtension = $request->isValidityExtension();
                                $isTopUp = $request->isCustomTopUp();
                                
                                $statusBadge = match($request->status) {
                                    'approved' => 'bg-green-100 text-green-700',
                                    'rejected' => 'bg-red-100 text-red-700',
                                    default => 'bg-yellow-100 text-yellow-700',
                                };
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ optional($request->requested_at)->format('d M Y, h:i A') ?? '???' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    @if($isExtension)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-medium bg-orange-100 text-orange-800">
                                            <i class="fas fa-calendar-plus"></i> Validity Extension
                                        </span>
                                    @elseif($isTopUp)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">
                                            <i class="fas fa-layer-group"></i> Session Top-Up
                                        </span>
                                    @else
                                        <span class="text-gray-500">Unknown</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    @if($isExtension)
                                        <span class="font-semibold text-gray-900">{{ $request->custom_days }} days</span>
                                    @elseif($isTopUp)
                                        <span class="font-semibold text-gray-900">{{ $request->custom_sessions }} sessions</span>
                                    @else
                                        ???
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    <div class="flex flex-col">
                                        <span class="font-medium text-gray-900">{{ $plan->name ?? '???' }}</span>
                                        <span class="text-xs text-gray-500">Remaining sessions: {{ optional($subscription)->remaining_sessions ?? '???' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ optional($request->processed_at)->format('d M Y, h:i A') ?? '???' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700 max-w-xs">
                                    {{ $request->admin_notes ?? '???' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold rounded-full {{ $statusBadge }}">
                                        @if($request->status === 'approved')
                                            <i class="fas fa-check-circle"></i>
                                        @elseif($request->status === 'rejected')
                                            <i class="fas fa-times-circle"></i>
                                        @else
                                            <i class="fas fa-clock"></i>
                                        @endif
                                        {{ ucfirst($request->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @push('scripts')
    <script src="https://checkout.razorpay.com/v1/checkout.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            window.SubscriptionCheckout = {
                async start(event) {
                    event.preventDefault();
                    const button = event.currentTarget;
                    const planId = button.dataset.planId;
                    const activationMode = button.dataset.activationMode || 'queue';

                    button.disabled = true;
                    const originalText = button.innerHTML;
                    button.innerHTML = '<span class="flex items-center"><i class="fas fa-spinner fa-spin mr-2"></i>Processing...</span>';

                    try {
                        const orderPayload = await SubscriptionCheckout.createOrder(planId, activationMode);
                        await SubscriptionCheckout.openCheckout(orderPayload);
                    } catch (error) {
                        SubscriptionCheckout.showAlert(error.message || 'Unable to start checkout.');
                        console.error(error);
                    } finally {
                        button.disabled = false;
                        button.innerHTML = originalText;
                    }
                },

                async createOrder(planId, activationMode) {
                    const response = await fetch('{{ route('user.subscription.order') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ plan_id: planId, activation_mode: activationMode }),
                    });

                    if (!response.ok) {
                        const error = await response.json().catch(() => ({ message: 'Failed to create order.' }));
                        throw new Error(error.message || 'Failed to create order.');
                    }

                    return response.json();
                },

                async openCheckout(payload) {
                    return new Promise((resolve, reject) => {
                        if (typeof Razorpay === 'undefined') {
                            reject(new Error('Razorpay script failed to load.'));
                            return;
                        }

                        const orderInfo = payload?.order || {};

                        const options = {
                            key: payload.razorpay.key,
                            amount: payload.order.amount,
                            currency: payload.order.currency,
                            name: payload.razorpay.name,
                            order_id: payload.order.razorpay_order_id,
                            notes: payload.order.notes || {},
                            prefill: payload.razorpay.prefill || {},
                            theme: { color: '#dc2626' },
                            handler: async function (response) {
                                try {
                                    await SubscriptionCheckout.verifyPayment(response);
                                    SubscriptionCheckout.showAlert('Payment successful! Redirecting...', 'success');
                                    setTimeout(() => window.location.reload(), 1200);
                                    resolve();
                                } catch (error) {
                                    await SubscriptionCheckout.logFailure(orderInfo, {
                                        code: 'verification_failed',
                                        description: error.message,
                                        metadata: {
                                            order_id: response?.razorpay_order_id,
                                            payment_id: response?.razorpay_payment_id,
                                            payment_method: response?.method || null,
                                        },
                                    });
                                    SubscriptionCheckout.showAlert(error.message || 'Payment verification failed. Please contact support.');
                                    reject(error);
                                }
                            },
                            modal: {
                                ondismiss: function () {
                                    resolve();
                                },
                            },
                        };

                        const rzp = new Razorpay(options);

                        rzp.on('payment.failed', async function (failureResponse) {
                            const error = failureResponse?.error || {};
                            await SubscriptionCheckout.logFailure(orderInfo, error);

                            const message = error?.description
                                || error?.reason
                                || 'Payment failed on Razorpay. Please try a different method or contact support.';

                            SubscriptionCheckout.showAlert(message);
                        });

                        rzp.open();
                    });
                },

                async verifyPayment(response) {
                    const verifyResponse = await fetch('{{ route('user.subscription.verify') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_order_id: response.razorpay_order_id,
                            razorpay_signature: response.razorpay_signature,
                        }),
                    });

                    if (!verifyResponse.ok) {
                        const error = await verifyResponse.json().catch(() => ({ message: 'Verification failed.' }));
                        throw new Error(error.message || 'Verification failed.');
                    }

                    return verifyResponse.json();
                },

                async logFailure(order, error) {
                    if (!order?.razorpay_order_id && !error?.metadata?.order_id) {
                        return;
                    }

                    const payload = {
                        razorpay_order_id: error?.metadata?.order_id || order?.razorpay_order_id,
                        razorpay_payment_id: error?.metadata?.payment_id || null,
                        error_code: error?.code || error?.reason || null,
                        error_description: error?.description || error?.reason || null,
                        payment_method: error?.metadata?.payment_method || error?.metadata?.payment_mode || null,
                        amount: order?.amount ?? null,
                        currency: order?.currency ?? 'INR',
                    };

                    try {
                        await fetch('{{ route('user.subscription.failure') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify(payload),
                        });
                    } catch (loggingError) {
                        console.error('Failed to record payment failure', loggingError);
                    }
                },

                showAlert(message, type = 'error') {
                    const containerId = 'subscription-alert-container';
                    let container = document.getElementById(containerId);
                    if (!container) {
                        container = document.createElement('div');
                        container.id = containerId;
                        container.className = 'fixed top-4 right-4 z-50 space-y-3 max-w-sm';
                        document.body.appendChild(container);
                    }

                    const alert = document.createElement('div');
                    alert.className = `rounded-lg px-4 py-3 shadow-lg text-sm font-medium flex items-start space-x-2 ${type === 'success' ? 'bg-green-600 text-white' : 'bg-red-600 text-white'}`;
                    alert.innerHTML = `<span class="mt-0.5"><i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'}"></i></span><span>${message}</span>`;

                    container.appendChild(alert);

                    setTimeout(() => {
                        alert.classList.add('opacity-0', 'transition');
                        setTimeout(() => alert.remove(), 300);
                    }, 4000);
                },
            };

            // If redirected from trial form for the paid trial plan, auto-start checkout
            @php
                $paidTrialPlan = isset($paidTrialPlanId) && $paidTrialPlanId
                    ? $availablePlans->firstWhere('id', $paidTrialPlanId)
                    : null;
            @endphp

            @if(request('trial') === 'paid' && $paidTrialPlan)
                const autoButton = document.querySelector('[data-plan-id="{{ $paidTrialPlan->id }}"][data-activation-mode="queue"]');
                if (autoButton) {
                    SubscriptionCheckout.start({ currentTarget: autoButton, preventDefault: () => {} });
                }
            @endif
        });
    </script>
    @endpush

</div>
@endsection

