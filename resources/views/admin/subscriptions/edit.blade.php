@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Edit Subscription</h1>
            <p class="text-gray-600 mt-1">Modify user subscription details or upgrade/downgrade plan</p>
        </div>
        <a href="{{ route('admin.subscriptions.index') }}" class="text-red-600 hover:text-red-700 font-medium flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Back to Subscriptions</span>
        </a>
    </div>

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 py-4">
            <h2 class="text-xl font-semibold text-white">Subscription Information</h2>
        </div>

        <div class="p-6 space-y-6">
            <form action="{{ route('admin.subscriptions.update', $subscription) }}" method="POST" id="subscriptionForm">
                @csrf
                @method('PUT')

                <!-- User (readonly) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">User</label>
                    <input type="text" value="{{ $subscription->user->name }} ({{ $subscription->user->email }})" disabled
                        class="w-full px-4 py-3 bg-gray-100 border border-gray-300 rounded-lg">
                </div>

                <!-- Plan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Plan</label>
                    <select id="planSelectEdit" class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed" disabled>
                        @foreach($plans as $plan)
                            <option value="{{ $plan->id }}"
                                data-sessions="{{ $plan->sessions }}"
                                data-days="{{ $plan->validity_days }}"
                                {{ $subscription->plan_id == $plan->id ? 'selected' : '' }}>
                                {{ $plan->name }} ({{ $plan->sessions }} sessions, {{ $plan->validity_days }} days)
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="plan_id" value="{{ $subscription->plan_id }}">
                </div>

                <!-- Remaining Sessions -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Remaining Sessions</label>
                    <input type="number" id="remaining_sessions" name="remaining_sessions" value="{{ $subscription->remaining_sessions }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                </div>

                <!-- Valid Until -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Valid Until</label>
                    <input type="date" id="valid_until" name="valid_until"
                        value="{{ optional($subscription->valid_until)->format('Y-m-d') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-red-500 focus:border-red-500 transition">
                        <option value="active" {{ $subscription->status === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="expired" {{ $subscription->status === 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                </div>

                <!-- Actions -->
                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.subscriptions.index') }}" class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">Cancel</a>
                    <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg shadow-md flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 
                                0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span>Update Subscription</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const planSelect = document.getElementById('planSelectEdit');
    const remainingField = document.getElementById('remaining_sessions');
    const validUntilField = document.getElementById('valid_until');

    // Store original values
    const originalPlanId = planSelect.value;
    const originalSessions = parseInt(remainingField.value || 0);
    const originalValidUntil = validUntilField.value;

    planSelect.addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        const newPlanSessions = parseInt(selected.dataset.sessions || 0);
        const newPlanDays = parseInt(selected.dataset.days || 0);
        const newPlanId = selected.value;

        // If plan changed, add/subtract sessions and extend validity
        if (newPlanId !== originalPlanId) {
            // Add new plan sessions to current remaining sessions
            const currentRemaining = parseInt(remainingField.value || 0);
            remainingField.value = currentRemaining + newPlanSessions;

            // Extend validity by adding new plan days to current valid_until date
            if (validUntilField.value && newPlanDays > 0) {
                const currentDate = new Date(validUntilField.value);
                currentDate.setDate(currentDate.getDate() + newPlanDays);
                validUntilField.value = currentDate.toISOString().split('T')[0];
            } else if (newPlanDays > 0) {
                // If no valid_until set, start from today
                const newDate = new Date();
                newDate.setDate(newDate.getDate() + newPlanDays);
                validUntilField.value = newDate.toISOString().split('T')[0];
            }
        }
    });
});
</script>
@endpush

@endsection
