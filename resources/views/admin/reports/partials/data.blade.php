<div class="bg-white rounded-lg shadow">
    <div class="border-b px-4 pt-4 flex flex-wrap gap-2">
        <button @click="activeTab = 'subscriptions'" :class="activeTab === 'subscriptions' ? 'bg-red-50 text-red-700 border-red-200' : 'text-gray-600 hover:bg-gray-50'" class="px-4 py-2 text-xs font-semibold rounded-t border-b-2" style="border-bottom-width: 2px;">Subscriptions</button>
        <button @click="activeTab = 'trials'" :class="activeTab === 'trials' ? 'bg-red-50 text-red-700 border-red-200' : 'text-gray-600 hover:bg-gray-50'" class="px-4 py-2 text-xs font-semibold rounded-t border-b-2" style="border-bottom-width: 2px;">New Joinees & Trials</button>
        <button @click="activeTab = 'payments'" :class="activeTab === 'payments' ? 'bg-red-50 text-red-700 border-red-200' : 'text-gray-600 hover:bg-gray-50'" class="px-4 py-2 text-xs font-semibold rounded-t border-b-2" style="border-bottom-width: 2px;">Payments</button>
        <button @click="activeTab = 'attendance'" :class="activeTab === 'attendance' ? 'bg-red-50 text-red-700 border-red-200' : 'text-gray-600 hover:bg-gray-50'" class="px-4 py-2 text-xs font-semibold rounded-t border-b-2" style="border-bottom-width: 2px;">Meetings & Attendance</button>
    </div>

    <div class="p-4 space-y-6">
        {{-- Subscriptions Tab --}}
        <div x-show="activeTab === 'subscriptions'" x-cloak>
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-users text-red-600 mr-2"></i>
                    Subscriptions
                </h2>
                <a :href="exportUrl('admin.reports.subscriptions.export')" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                    <i class="fas fa-file-export mr-1"></i>
                    Export CSV
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Plan</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Start</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Valid Until</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($subscriptions as $sub)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ optional($sub->user)->name }}</td>
                                <td class="px-6 py-4">{{ optional($sub->plan)->name }}</td>
                                <td class="px-6 py-4 text-right">₹{{ optional($sub->plan)->price }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] {{ $sub->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ ucfirst($sub->status) }}</span>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500">{{ optional($sub->activated_at)->format('Y-m-d') }}</td>
                                <td class="px-6 py-4 text-xs text-gray-500">{{ optional($sub->valid_until)->format('Y-m-d') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500">No subscriptions in this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Trials Tab --}}
        <div x-show="activeTab === 'trials'" x-cloak>
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-user-plus text-red-600 mr-2"></i>
                    New Joinees & Trials
                </h2>
                <a :href="exportUrl('admin.reports.trials.export')" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                    <i class="fas fa-file-export mr-1"></i>
                    Export CSV
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">City</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Profession</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Yoga Level</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Medical Conditions</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Primary Goal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nutrition Interest</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Referral Source</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Industry Association</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($trials as $trial)
                            @php $meta = $trial->meta ?? []; @endphp
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $trial->name ?? optional($trial->user)->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $trial->email ?? optional($trial->user)->email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $trial->phone ?: 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $trial->city ?: 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs {{ $trial->type === 'free' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                                        {{ ucfirst($trial->type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $meta['profession'] ?? 'N/A' }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $level = $meta['yoga_level'] ?? 'N/A';
                                        $shortLevel = explode(' (', $level)[0];
                                    @endphp
                                    {{ $shortLevel }}
                                </td>
                                <td class="px-6 py-4 max-w-xs truncate" title="{{ $trial->medical_conditions ?: 'None' }}">
                                    {{ $trial->medical_conditions ?: 'None' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $meta['reason'] ?? 'N/A' }}
                                    @if(!empty($meta['reason_other']))
                                        <span class="text-xs text-gray-500">({{ $meta['reason_other'] }})</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $meta['nutrition_interest'] ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $meta['referral_source'] ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{ $meta['fitness_association'] ?? 'N/A' }}
                                    @if(!empty($meta['fitness_association_other']))
                                        <span class="text-xs text-gray-500">({{ $meta['fitness_association_other'] }})</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">{{ optional($trial->created_at)->format('Y-m-d H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" class="px-6 py-12 text-center text-sm text-gray-500">No trial requests in this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Payments Tab --}}
        <div x-show="activeTab === 'payments'" x-cloak>
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-credit-card text-red-600 mr-2"></i>
                    Payments
                </h2>
                <a :href="exportUrl('admin.reports.payments.export')" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                    <i class="fas fa-file-export mr-1"></i>
                    Export CSV
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Plan</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment Method</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment Date</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($orders as $payment)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ optional($payment->user)->name }}</td>
                                <td class="px-6 py-4">{{ optional($payment->plan)->name }}</td>
                                <td class="px-6 py-4 text-right">₹{{ number_format($payment->amount / 100, 2) }}</td>
                                <td class="px-6 py-4">{{ $payment->payment_method }}</td>
                                <td class="px-6 py-4 text-xs text-gray-500">{{ optional($payment->paid_at)->format('Y-m-d H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500">No payments in this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Attendance Tab --}}
        <div x-show="activeTab === 'attendance'" x-cloak>
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-calendar-check text-red-600 mr-2"></i>
                    Meetings & Attendance
                </h2>
                <template x-if="exportUrl('admin.reports.attendance.export') !== '#'"><a :href="exportUrl('admin.reports.attendance.export')" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg shadow-sm transition"><i class="fas fa-file-export mr-1"></i>Export CSV</a></template>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Session</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Start</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Attendees</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($meetings as $meeting)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    <div class="flex items-center space-x-3">
                                        <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-red-100 text-red-600">
                                            <i class="fas fa-video"></i>
                                        </span>
                                        <div>
                                            <p>{{ $meeting->topic ?? 'Untitled Session' }}</p>
                                            <p class="text-xs text-gray-500">{{ $meeting->meeting_id ?? 'ID: N/A' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-600">
                                    <div>{{ optional($meeting->start_time)->timezone(config('app.timezone'))->format('d M Y') }}</div>
                                    <div class="text-gray-400">{{ optional($meeting->start_time)->timezone(config('app.timezone'))->format('h:i A') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-gray-100 text-xs font-semibold text-gray-700">
                                        {{ $meeting->attendances_count }} attendees
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button type="button" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold text-white bg-red-600 hover:bg-red-700 rounded-lg transition" @click="$dispatch('show-attendance', { id: {{ $meeting->id }} })">
                                        <i class="fas fa-users mr-1"></i>
                                        View Details
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-sm text-gray-500">No meetings found for this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
