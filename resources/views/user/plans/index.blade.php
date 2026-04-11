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
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-6xl mx-auto">
        @forelse($plans as $plan)
            @php
                $requestStatus = $planRequests[$plan->id] ?? null;
                $isActive = $activePlanId === $plan->id;
            @endphp
            
            <div class="group relative bg-white rounded-2xl shadow-sm hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100 hover:border-red-100 overflow-hidden flex flex-col {{ $isActive ? 'ring-2 ring-green-500 ring-offset-2' : '' }}">
                
                {{-- Decorative Top Line --}}
                <div class="h-1 w-full bg-gradient-to-r from-red-500 via-orange-400 to-red-500 opacity-80 group-hover:opacity-100 transition-opacity"></div>

                <!-- Card Header -->
                <div class="px-5 py-4 flex justify-between items-start bg-white relative">
                    <div>
                        @if($isActive)
                            <span class="inline-block px-2 py-0.5 rounded-md bg-green-100 text-green-700 text-[10px] font-bold tracking-wider mb-1">
                                ACTIVE PLAN
                            </span>
                        @elseif($requestStatus === 'pending')
                            <span class="inline-block px-2 py-0.5 rounded-md bg-yellow-100 text-yellow-700 text-[10px] font-bold tracking-wider mb-1">
                                PENDING
                            </span>
                        @endif
                        <h3 class="text-xl font-black text-gray-900 leading-tight group-hover:text-red-600 transition-colors">
                            @if(config('app.demo_mode')) Yoga Class Plan #{{ $plan->id }} @else {{ $plan->name }} @endif
                        </h3>
                        @if($plan->description)
                            <p class="text-[11px] text-gray-500 mt-1 line-clamp-2">
                                @if(config('app.demo_mode')) Professional yoga instruction for all levels. @else {{ $plan->description }} @endif
                            </p>
                        @endif
                    </div>
                    
                    <!-- Icon Placeholder (Optional) -->
                    <div class="w-8 h-8 rounded-full bg-red-50 flex items-center justify-center group-hover:bg-red-100 transition-colors">
                        <i class="fas fa-spa text-red-500 text-sm"></i>
                    </div>
                </div>

                <!-- Split Content: Features & Price -->
                <div class="flex-1 grid grid-cols-2 divide-x divide-red-50/50 border-t border-gray-100">
                    
                    <!-- LEFT: Features -->
                    <div class="px-3 py-2 space-y-1 flex flex-col justify-center bg-white">
                        <div class="flex items-center gap-2">
                            <span class="flex-shrink-0 w-4 h-4 rounded-full bg-green-50 text-green-600 flex items-center justify-center text-[9px]">
                                <i class="fas fa-check"></i>
                            </span>
                            <span class="text-xs font-extrabold text-green-700">{{ $plan->sessions }} Sessions</span>
                        </div>
                        <div class="flex items-center gap-2">
                             <span class="flex-shrink-0 w-4 h-4 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-[9px]">
                                <i class="fas fa-calendar-alt"></i>
                            </span>
                            <span class="text-xs font-extrabold text-blue-700">@if(config('app.demo_mode')) *** @else {{ $plan->validity_days }} @endif Days</span>
                        </div>
                        <div class="flex items-center gap-2">
                             <span class="flex-shrink-0 w-4 h-4 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center text-[9px]">
                                <i class="fas fa-video"></i>
                            </span>
                            <span class="text-[10px] font-bold text-purple-700 uppercase tracking-wide">Live Classes</span>
                        </div>
                         <div class="flex items-center gap-2">
                             <span class="flex-shrink-0 w-4 h-4 rounded-full bg-yellow-50 text-yellow-600 flex items-center justify-center text-[9px]">
                                <i class="fas fa-user-graduate"></i>
                            </span>
                            <span class="text-[10px] font-bold text-yellow-700 uppercase tracking-wide">Expert Guide</span>
                        </div>
                    </div>

                    <!-- RIGHT: Price -->
                    <div class="px-2 py-2 flex flex-col items-center justify-center text-center bg-gradient-to-br from-white to-red-50/30">
                        <span class="text-2xl font-black text-red-600 tracking-tighter drop-shadow-sm">
                            @if(config('app.demo_mode')) ***** @else ₹{{ number_format($plan->price) }} @endif
                        </span>
                    </div>
                </div>

                <!-- Footer: Action Button -->
                <div class="p-4 bg-white border-t border-gray-100 mt-auto">
                     @if($isActive)
                        <button disabled class="w-full py-2.5 rounded-xl bg-gray-100 text-gray-500 font-bold text-xs cursor-not-allowed shadow-inner flex items-center justify-center gap-2">
                             <i class="fas fa-check-circle"></i>
                             Current Plan
                        </button>
                    @elseif($requestStatus === 'pending')
                         <button disabled class="w-full py-2.5 rounded-xl bg-yellow-50 text-yellow-600 font-bold text-xs cursor-not-allowed border border-yellow-100 flex items-center justify-center gap-2">
                             <i class="fas fa-clock"></i>
                             Request Pending
                        </button>
                    @elseif($requestStatus === 'approved')
                         <button disabled class="w-full py-2.5 rounded-xl bg-blue-50 text-blue-600 font-bold text-xs cursor-not-allowed border border-blue-100 flex items-center justify-center gap-2">
                             <i class="fas fa-thumbs-up"></i>
                             Approved
                        </button>
                    @elseif($requestStatus === 'rejected')
                         <button disabled class="w-full py-2.5 rounded-xl bg-red-50 text-red-600 font-bold text-xs cursor-not-allowed border border-red-100 flex items-center justify-center gap-2">
                             <i class="fas fa-times"></i>
                             Rejected
                        </button>
                    @else
                        @php
                            $isFreeTrialPlan = (int) config('plans.free_trial_plan_id') === $plan->id;
                            $isPaidTrialPlan = (int) config('plans.paid_trial_plan_id') === $plan->id;
                        @endphp

                        @if($isFreeTrialPlan)
                            <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-trial-modal'))"
                                class="w-full py-2.5 rounded-xl bg-gradient-to-r from-gray-900 to-gray-800 text-white font-bold text-xs hover:shadow-lg hover:from-black hover:to-gray-900 transition-all transform active:scale-95 flex items-center justify-center gap-2">
                                <i class="fas fa-bolt text-yellow-400"></i> Free Trial
                            </button>
                        @elseif($isPaidTrialPlan)
                             <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-paid-trial-modal'))"
                                class="w-full py-2.5 rounded-xl bg-gradient-to-r from-red-600 to-red-500 text-white font-bold text-xs hover:shadow-lg hover:from-red-700 hover:to-red-600 transition-all transform active:scale-95 flex items-center justify-center gap-2">
                                <i class="fas fa-star text-yellow-200"></i> Start Trial
                            </button>
                        @else
                            <button onclick="openRequestModal({{ $plan->id }}, '{{ config('app.demo_mode') ? 'Standard Plan' : $plan->name }}', '{{ config('app.demo_mode') ? '*****' : $plan->price }}')" 
                                class="w-full py-2.5 rounded-xl bg-gradient-to-r from-red-600 to-red-500 text-white font-bold text-xs hover:shadow-lg hover:from-red-700 hover:to-red-600 transition-all transform active:scale-95 flex items-center justify-center gap-2 group-hover:animate-pulse-slow">
                                <span>Buy Now</span> <i class="fas fa-arrow-right text-[10px] opacity-70 group-hover:translate-x-1 transition-transform"></i>
                            </button>
                        @endif
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white rounded-lg shadow-md p-8 text-center">
                <i class="fas fa-box-open text-gray-300 text-4xl mb-3"></i>
                <h3 class="text-lg font-bold text-gray-900 mb-1">No Plans Available</h3>
                <p class="text-sm text-gray-500">Please check back later.</p>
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
        document.getElementById('modalPlanPrice').textContent = planPrice === '*****' ? '*****' : '₹' + Number(planPrice).toLocaleString();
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
        openRequestModal({{ $paidTrialPlan->id }}, @json($paidTrialPlan->name), '{{ config('app.demo_mode') ? '*****' : $paidTrialPlan->price }}');
    });
    @endif
</script>
@endpush
@endsection
