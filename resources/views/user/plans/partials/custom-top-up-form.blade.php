@php
    $action = $action ?? route('user.plans.custom-top-up');
    $latestCustomTopUpRequest = $latestCustomTopUpRequest ?? null;
    $pendingRequest = $latestCustomTopUpRequest && $latestCustomTopUpRequest->status === 'pending';
@endphp

@if($pendingRequest)
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 flex items-start gap-3">
        <i class="fas fa-clock text-yellow-600 text-xl mt-1"></i>
        <div>
            <h3 class="font-semibold text-yellow-800">Request Pending</h3>
            <p class="text-sm text-yellow-700 mt-1">
                You asked for <strong>{{ $latestCustomTopUpRequest->custom_sessions }}</strong> extra sessions on
                {{ optional($latestCustomTopUpRequest->requested_at)->format('d M Y, h:i A') }}.
                Please wait for the admin to approve your request.
            </p>
        </div>
    </div>
@else
    <form method="POST" action="{{ $action }}" class="grid md:grid-cols-2 gap-6">
        @csrf
        <div>
            <label for="custom_sessions" class="block text-sm font-semibold text-gray-700 mb-2">Number of Extra Sessions<span class="text-red-500">*</span></label>
            <input type="number" id="custom_sessions" name="custom_sessions" min="1" max="10" required
                   value="{{ old('custom_sessions') }}"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                   placeholder="Enter sessions (1-10)">
            <p class="text-xs text-gray-500 mt-2">Each session will maintain your current plan's expiry date.</p>
        </div>

        <div>
            <label for="custom_message" class="block text-sm font-semibold text-gray-700 mb-2">Message to Admin (optional)</label>
            <textarea id="custom_message" name="message" rows="3"
                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent"
                      placeholder="Share any context or scheduling needs">{{ old('message') }}</textarea>
        </div>

        <div class="md:col-span-2 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="text-sm text-gray-600 flex items-center gap-2">
                <i class="fas fa-info-circle text-red-500"></i>
                Admin will evaluate your request and confirm payment details before sessions are added.
            </div>

            <button type="submit"
                    class="inline-flex items-center justify-center px-6 py-3 bg-red-600 text-white font-semibold rounded-lg shadow hover:bg-red-700 transition">
                <i class="fas fa-paper-plane mr-2"></i>
                Request Top-Up
            </button>
        </div>
    </form>
@endif
