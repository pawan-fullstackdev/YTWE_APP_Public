@php
    $action = $action ?? route('user.plans.extend-validity');
    $latestExtensionRequest = $latestCustomTopUpRequest ?? null;
    $pendingRequest = $latestExtensionRequest && $latestExtensionRequest->status === 'pending';
@endphp

@if($pendingRequest)
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 flex items-start gap-3">
        <i class="fas fa-clock text-yellow-600 text-xl mt-1"></i>
        <div>
            <h3 class="font-semibold text-yellow-800">Request Pending</h3>
            <p class="text-sm text-yellow-700 mt-1">
                You asked for <strong>{{ $latestExtensionRequest->custom_days }}</strong> extra days on
                {{ optional($latestExtensionRequest->requested_at)->format('d M Y, h:i A') }}.
                Please wait for the admin to approve your request.
            </p>
        </div>
    </div>
@else
    <form method="POST" action="{{ $action }}" class="grid md:grid-cols-2 gap-6">
        @csrf
        <div>
            <label for="custom_days" class="block text-sm font-semibold text-gray-700 mb-2">Extension Duration<span class="text-red-500">*</span></label>
            <select id="custom_days" name="custom_days" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                <option value="">Select duration</option>
                <option value="7" {{ old('custom_days') == 7 ? 'selected' : '' }}>7 Days (1 Week)</option>
                <option value="15" {{ old('custom_days') == 15 ? 'selected' : '' }}>15 Days (2 Weeks)</option>
                <option value="30" {{ old('custom_days') == 30 ? 'selected' : '' }}>30 Days (1 Month)</option>
                <option value="60" {{ old('custom_days') == 60 ? 'selected' : '' }}>60 Days (2 Months)</option>
                <option value="90" {{ old('custom_days') == 90 ? 'selected' : '' }}>90 Days (3 Months)</option>
            </select>
            <p class="text-xs text-gray-500 mt-2">Your remaining sessions will stay the same, only validity will be extended.</p>
        </div>

        <div>
            <label for="custom_message" class="block text-sm font-semibold text-gray-700 mb-2">Message to Admin (optional)</label>
            <textarea id="custom_message" name="message" rows="3"
                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                      placeholder="Share any context or reason for extension">{{ old('message') }}</textarea>
        </div>

        <div class="md:col-span-2 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="text-sm text-gray-600 flex items-center gap-2">
                <i class="fas fa-info-circle text-red-500"></i>
                Admin will evaluate your request and confirm payment details before validity is extended.
            </div>

            <button type="submit"
                    class="inline-flex items-center justify-center px-6 py-3 bg-red-600 text-white font-semibold rounded-lg shadow hover:bg-red-700 transition">
                <i class="fas fa-calendar-plus mr-2"></i>
                Request Extension
            </button>
        </div>
    </form>
@endif
