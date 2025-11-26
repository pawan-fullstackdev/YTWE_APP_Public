@extends('layouts.user')

@section('page-title', 'Available Plans')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-lg shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold">Available Plans</h1>
                <p class="mt-2 text-red-100">Choose the perfect plan for your yoga journey</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-shopping-bag text-6xl text-white opacity-20"></i>
            </div>
        </div>
    </div>

    @php
        $paidTrialPlanId = (int) config('plans.paid_trial_plan_id');
        $paidTrialPlan = $paidTrialPlanId ? $plans->firstWhere('id', $paidTrialPlanId) : null;
    @endphp

    <!-- Plans Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($plans as $plan)
            @php
                $requestStatus = $planRequests[$plan->id] ?? null;
                $isActive = $activePlanId === $plan->id;
            @endphp
            
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 {{ $isActive ? 'border-2 border-green-500' : ($requestStatus === 'pending' ? 'border-2 border-yellow-400' : '') }}">
                <!-- Plan Header -->
                <div class="bg-gradient-to-r from-red-50 to-white p-6 border-b">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-2xl font-bold text-gray-900">{{ $plan->name }}</h3>
                        @if($isActive)
                            <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-bold rounded-full">
                                <i class="fas fa-check-circle mr-1"></i> ACTIVE
                            </span>
                        @elseif($requestStatus === 'pending')
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full">
                                <i class="fas fa-clock mr-1"></i> REQUESTED
                            </span>
                        @elseif($requestStatus === 'approved')
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded-full">
                                <i class="fas fa-thumbs-up mr-1"></i> APPROVED
                            </span>
                        @endif
                    </div>
                    
                    @if($plan->description)
                        <p class="text-sm text-gray-600">{{ $plan->description }}</p>
                    @endif
                </div>

                <!-- Price -->
                <div class="p-6 text-center bg-gradient-to-b from-white to-red-50">
                    <div class="mb-2">
                        <span class="text-5xl font-bold text-red-600">₹{{ number_format($plan->price) }}</span>
                    </div>
                    <p class="text-sm text-gray-500">One-time payment</p>
                </div>

                <!-- Features -->
                <div class="p-6 space-y-3">
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0 w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-check text-green-600"></i>
                        </div>
                        <span class="text-gray-700"><strong>{{ $plan->sessions }}</strong> Yoga Sessions</span>
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-calendar text-blue-600"></i>
                        </div>
                        <span class="text-gray-700">Valid for <strong>{{ $plan->validity_days }} days</strong></span>
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0 w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-video text-purple-600"></i>
                        </div>
                        <span class="text-gray-700">Live Zoom Classes</span>
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0 w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user-graduate text-yellow-600"></i>
                        </div>
                        <span class="text-gray-700">Expert Guidance</span>
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0 w-8 h-8 bg-pink-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-certificate text-pink-600"></i>
                        </div>
                        <span class="text-gray-700">Personalized Attention</span>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="p-6 bg-gray-50 border-t">
                    @if($isActive)
                        <button disabled class="w-full px-6 py-3 bg-green-600 text-white rounded-lg font-medium cursor-not-allowed flex items-center justify-center shadow-lg">
                            <i class="fas fa-check-circle mr-2"></i>
                            Active Plan
                        </button>
                        <p class="text-xs text-green-600 text-center mt-2 font-medium">
                            <i class="fas fa-info-circle mr-1"></i>
                            This is your current active plan
                        </p>
                    @elseif($requestStatus === 'pending')
                        <button disabled class="w-full px-6 py-3 bg-yellow-400 text-yellow-900 rounded-lg font-medium cursor-not-allowed flex items-center justify-center">
                            <i class="fas fa-clock mr-2"></i>
                            Request Sent - Pending
                        </button>
                        <p class="text-xs text-gray-500 text-center mt-2">
                            Admin will contact you soon
                        </p>
                    @elseif($requestStatus === 'approved')
                        <button disabled class="w-full px-6 py-3 bg-blue-500 text-white rounded-lg font-medium cursor-not-allowed flex items-center justify-center">
                            <i class="fas fa-thumbs-up mr-2"></i>
                            Request Approved
                        </button>
                        <p class="text-xs text-gray-500 text-center mt-2">
                            Contact admin to complete payment
                        </p>
                    @elseif($requestStatus === 'rejected')
                        <button disabled class="w-full px-6 py-3 bg-red-500 text-white rounded-lg font-medium cursor-not-allowed flex items-center justify-center">
                            <i class="fas fa-times-circle mr-2"></i>
                            Request Rejected
                        </button>
                        <p class="text-xs text-gray-500 text-center mt-2">
                            Contact admin for more information
                        </p>
                    @else
                        @php
                            $isFreeTrialPlan = (int) config('plans.free_trial_plan_id') === $plan->id;
                            $isPaidTrialPlan = (int) config('plans.paid_trial_plan_id') === $plan->id;
                        @endphp

                        @if($isFreeTrialPlan)
                            <button type="button"
                                    onclick="window.dispatchEvent(new CustomEvent('open-trial-modal'))"
                                    class="w-full px-6 py-3 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition flex items-center justify-center">
                                <i class="fas fa-spa mr-2"></i>
                                Activate for Free
                            </button>
                        @elseif($isPaidTrialPlan)
                            <button type="button"
                                    onclick="window.dispatchEvent(new CustomEvent('open-paid-trial-modal'))"
                                    class="w-full px-6 py-3 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition flex items-center justify-center">
                                <i class="fas fa-spa mr-2"></i>
                                Pay & Activate Trial
                            </button>
                        @else
                            <button onclick="openRequestModal({{ $plan->id }}, '{{ $plan->name }}', {{ $plan->price }})" 
                                    class="w-full px-6 py-3 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition flex items-center justify-center">
                                <i class="fas fa-shopping-cart mr-2"></i>
                                Buy Now
                            </button>
                        @endif
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white rounded-lg shadow-md p-12 text-center">
                <i class="fas fa-box-open text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-xl font-bold text-gray-900 mb-2">No Plans Available</h3>
                <p class="text-gray-500">Please check back later for available plans</p>
            </div>
        @endforelse
    </div>

    @if($extensionEligibleSubscription && $canRequestExtension)
        <div class="bg-white rounded-xl shadow-lg border border-orange-100 overflow-hidden">
            <div class="bg-gradient-to-r from-orange-50 via-orange-50 to-white px-6 py-4 flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-orange-700 flex items-center gap-2">
                        <i class="fas fa-calendar-plus"></i>
                        Extend Plan Validity
                    </h2>
                    <p class="text-sm text-gray-600 mt-1">Extend your plan validity to keep using your remaining sessions.</p>
                </div>
                <div class="hidden md:flex flex-col text-right text-xs text-gray-600">
                    <span>Current Plan: <strong class="text-gray-900">{{ optional($extensionEligibleSubscription->plan)->name ?? '—' }}</strong></span>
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

    <!-- Info Box -->
    <div class="bg-blue-50 border-l-4 border-blue-500 p-6 rounded-r-lg">
        <div class="flex items-start">
            <i class="fas fa-info-circle text-blue-600 text-2xl mr-4 mt-1"></i>
            <div>
                <h3 class="font-semibold text-blue-900 mb-2">How It Works</h3>
                <ol class="list-decimal list-inside space-y-1 text-sm text-blue-800">
                    <li>Click "Buy Now" on your preferred plan</li>
                    <li>Add an optional message and submit your request</li>
                    <li>Admin will receive your request via email (you'll be CC'd)</li>
                    <li>Wait for admin approval and payment instructions</li>
                    <li>Complete payment and start your yoga journey!</li>
                </ol>
            </div>
        </div>
    </div>

</div>

<!-- Request Modal -->
<div id="requestModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
        <div class="p-6 border-b">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-900">Request Plan Purchase</h3>
                <button onclick="closeRequestModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>

        <form id="requestForm" method="POST" action="">
            @csrf
            <div class="p-6 space-y-4">
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm text-gray-600">Plan:</span>
                        <span id="modalPlanName" class="font-bold text-gray-900"></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Price:</span>
                        <span id="modalPlanPrice" class="font-bold text-red-600"></span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Message (Optional)
                    </label>
                    <textarea name="message" rows="4" 
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                              placeholder="Add any special requirements or questions..."></textarea>
                    <p class="text-xs text-gray-500 mt-1">This message will be sent to the admin</p>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                    <p class="text-sm text-yellow-800">
                        <i class="fas fa-info-circle mr-1"></i>
                        Your request will be sent to admin via email. You will be CC'd on the email.
                    </p>
                </div>
            </div>

            <div class="p-6 bg-gray-50 border-t flex items-center justify-end space-x-3">
                <button type="button" onclick="closeRequestModal()" 
                        class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium">
                    <i class="fas fa-paper-plane mr-2"></i>
                    Send Request
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const planRequestRouteTemplate = @json(route('user.plans.request', ['plan' => '__PLAN_ID__']));

    function openRequestModal(planId, planName, planPrice) {
        document.getElementById('requestModal').classList.remove('hidden');
        document.getElementById('modalPlanName').textContent = planName;
        document.getElementById('modalPlanPrice').textContent = '₹' + planPrice.toLocaleString();
        document.getElementById('requestForm').action = planRequestRouteTemplate.replace('__PLAN_ID__', planId);
    }

    function closeRequestModal() {
        document.getElementById('requestModal').classList.add('hidden');
        document.getElementById('requestForm').reset();
    }

    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeRequestModal();
        }
    });

    // Close modal on outside click
    document.getElementById('requestModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeRequestModal();
        }
    });

    @if(request('trial') === 'paid' && $paidTrialPlan)
    window.addEventListener('load', function() {
        openRequestModal({{ $paidTrialPlan->id }}, @json($paidTrialPlan->name), {{ $paidTrialPlan->price }});
    });
    @endif
</script>
@endpush
@endsection
