@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Add / Extend Subscription</h1>
            <p class="text-gray-600 mt-1">Create or extend user subscriptions by selecting a plan</p>
        </div>
        <a href="{{ route('admin.subscriptions.index') }}" 
           class="text-red-600 hover:text-red-700 font-medium flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Back to Subscriptions</span>
        </a>
    </div>

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 py-4">
            <h2 class="text-xl font-semibold text-white">Subscription Information</h2>
        </div>

        <div class="p-6 space-y-6">
            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 mb-6 rounded-r-lg">
                    <p class="font-semibold mb-2">Please fix the following errors:</p>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.subscriptions.store') }}" method="POST" id="createSubscriptionForm" class="space-y-6">
                @csrf

                <!-- User -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select User <span class="text-red-500">*</span></label>
                    <select name="user_id" id="userSelect"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 transition">
                        <option value="">-- Choose User --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Plan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Plan <span class="text-red-500">*</span></label>
                    <select name="plan_id" id="planSelect"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 transition">
                        <option value="">-- Choose Plan --</option>
                        @foreach($plans as $plan)
                            <option value="{{ $plan->id }}" data-sessions="{{ $plan->sessions }}" data-days="{{ $plan->validity_days }}">
                                {{ $plan->name }} ({{ $plan->sessions }} sessions, {{ $plan->validity_days }} days)
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Activation Mode -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Activation Mode</label>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <label class="p-4 border rounded-lg cursor-pointer flex items-start space-x-3 hover:border-red-500 transition">
                            <input type="radio" name="activation_mode" value="start_now" class="mt-1 text-red-600 focus:ring-red-500" checked>
                            <div>
                                <p class="font-semibold text-gray-900">Start now (upgrade)</p>
                                <p class="text-sm text-gray-600">Immediately activates this plan. Existing active plan will be marked as upgraded.</p>
                            </div>
                        </label>
                        <label class="p-4 border rounded-lg cursor-pointer flex items-start space-x-3 hover:border-red-500 transition">
                            <input type="radio" name="activation_mode" value="queue" class="mt-1 text-red-600 focus:ring-red-500">
                            <div>
                                <p class="font-semibold text-gray-900">Queue after current</p>
                                <p class="text-sm text-gray-600">Adds this plan as upcoming. It will auto-activate when the current plan ends.</p>
                            </div>
                        </label>
                        <label class="p-4 border rounded-lg cursor-pointer flex items-start space-x-3 hover:border-red-500 transition">
                            <input type="radio" name="activation_mode" value="upgrade" class="mt-1 text-red-600 focus:ring-red-500">
                            <div>
                                <p class="font-semibold text-gray-900">Force upgrade</p>
                                <p class="text-sm text-gray-600">Immediately swaps to this plan without queuing. Use for manual upgrades.</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Current subscription snapshot -->
                <div id="subscriptionSummary" class="bg-gray-50 border border-gray-200 rounded-lg p-4 hidden">
                    <p class="text-sm font-semibold text-gray-700 mb-2">Current subscription status</p>
                    <div class="space-y-3" id="subscriptionSummaryContent"></div>
                </div>

                <!-- Actions -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.subscriptions.index') }}" 
                        class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg shadow-md transition flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 
                                  0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span>Save Subscription</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const userSelect = document.getElementById('userSelect');
    const planSelect = document.getElementById('planSelect');
    const summaryContainer = document.getElementById('subscriptionSummary');
    const summaryContent = document.getElementById('subscriptionSummaryContent');

    function renderSummary(data) {
        if (!data || (!data.active && (!data.upcoming || data.upcoming.length === 0))) {
            summaryContainer.classList.add('hidden');
            summaryContent.innerHTML = '';
            return;
        }

        summaryContainer.classList.remove('hidden');

        const fragments = [];

        if (data.active) {
            fragments.push(`
                <div class="bg-white border border-green-200 rounded-lg p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500 uppercase tracking-wide">Active Plan</p>
                            <p class="text-lg font-semibold text-gray-900">${data.active.plan ?? '—'}</p>
                        </div>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Active</span>
                    </div>
                    <dl class="mt-3 grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm text-gray-600">
                        <div><dt class="font-medium text-gray-500">Remaining Sessions</dt><dd>${data.active.remaining_sessions}</dd></div>
                        <div><dt class="font-medium text-gray-500">Valid Until</dt><dd>${data.active.valid_until ?? '—'}</dd></div>
                        <div><dt class="font-medium text-gray-500">Activated At</dt><dd>${data.active.activated_at ?? '—'}</dd></div>
                    </dl>
                </div>
            `);
        }

        if (data.upcoming && data.upcoming.length) {
            const items = data.upcoming.map(item => `
                <div class="border border-orange-200 rounded-lg p-3">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-800">${item.plan ?? 'Upcoming Plan'}</p>
                            <p class="text-xs text-gray-500">Activates ${item.activates_at ?? 'TBD'}</p>
                        </div>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-orange-100 text-orange-700">Upcoming</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Valid until ${item.valid_until ?? 'TBD'}</p>
                </div>
            `).join('');

            fragments.push(`
                <div class="space-y-2">
                    <p class="text-sm text-gray-600 font-medium">Upcoming Queue</p>
                    <div class="grid gap-2">
                        ${items}
                    </div>
                </div>
            `);
        }

        summaryContent.innerHTML = fragments.join('');
    }

    // 🔹 Fetch user’s latest subscription details
    userSelect.addEventListener('change', function() {
        const userId = this.value;
        if (!userId) return;

        fetch(`{{ url('admin/subscriptions/user') }}/${userId}`)
            .then(response => {
                if (!response.ok) throw new Error('Network error');
                return response.json();
            })
            .then(data => {
                renderSummary(data);
            })
            .catch(() => alert('{{ config('app.name') }} says:\nError fetching user subscription data.'));
    });
});

</script>
@endpush
@endsection
