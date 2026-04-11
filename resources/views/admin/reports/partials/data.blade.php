<div class="bg-white rounded-lg shadow">
    <div class="border-b px-4 pt-4 flex flex-wrap gap-2">
        <button @click="activeTab = 'subscriptions'" :class="activeTab === 'subscriptions' ? 'bg-red-50 text-red-700 border-red-200' : 'text-gray-600 hover:bg-gray-50'" class="px-4 py-2 text-xs font-semibold rounded-t border-b-2" style="border-bottom-width: 2px;">Subscriptions</button>
        <button @click="activeTab = 'trials'" :class="activeTab === 'trials' ? 'bg-red-50 text-red-700 border-red-200' : 'text-gray-600 hover:bg-gray-50'" class="px-4 py-2 text-xs font-semibold rounded-t border-b-2" style="border-bottom-width: 2px;">New Joinees & Trials</button>
        <button @click="activeTab = 'payments'" :class="activeTab === 'payments' ? 'bg-red-50 text-red-700 border-red-200' : 'text-gray-600 hover:bg-gray-50'" class="px-4 py-2 text-xs font-semibold rounded-t border-b-2" style="border-bottom-width: 2px;">Payments</button>
        <button @click="activeTab = 'attendance'" :class="activeTab === 'attendance' ? 'bg-red-50 text-red-700 border-red-200' : 'text-gray-600 hover:bg-gray-50'" class="px-4 py-2 text-xs font-semibold rounded-t border-b-2" style="border-bottom-width: 2px;">Meetings & Attendance</button>
        <button @click="activeTab = 'recordings'" :class="activeTab === 'recordings' ? 'bg-red-50 text-red-700 border-red-200' : 'text-gray-600 hover:bg-gray-50'" class="px-4 py-2 text-xs font-semibold rounded-t border-b-2" style="border-bottom-width: 2px;">Recording Access</button>
        <button @click="activeTab = 'deductions'" :class="activeTab === 'deductions' ? 'bg-red-50 text-red-700 border-red-200' : 'text-gray-600 hover:bg-gray-50'" class="px-4 py-2 text-xs font-semibold rounded-t border-b-2" style="border-bottom-width: 2px;">Session Deductions</button>
    </div>

    <div class="p-4 space-y-6" x-data="tableSorter()">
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
                <table class="min-w-full divide-y divide-gray-200" id="subscriptions-table">
                    <thead class="bg-gray-50">
                        <tr>
                            <th @click="sortTable('subscriptions-table', 0)" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Student <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('subscriptions-table', 1)" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Plan <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('subscriptions-table', 2, true)" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Amount <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('subscriptions-table', 3)" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Status <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('subscriptions-table', 4)" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Start <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('subscriptions-table', 5)" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Valid Until <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($subscriptions as $sub)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    @if(config('app.demo_mode')) Demo Student #{{ $sub->id ?? 'id' }} @else {{ optional($sub->user)->name ?? 'User' }} @endif
                                    @if(isset($sub->is_admin) && $sub->is_admin)
                                        <span class="ml-2 inline-flex px-2 py-0.5 rounded-full text-[10px] bg-purple-100 text-purple-700 font-semibold">ADMIN</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if(isset($sub->is_admin) && $sub->is_admin)
                                        <span class="inline-flex px-2 py-1 rounded text-xs bg-purple-50 text-purple-700 font-semibold">
                                            <i class="fas fa-crown mr-1"></i> @if(config('app.demo_mode')) Admin Plan @else {{ optional($sub->plan)->name ?? 'Admin' }} @endif
                                        </span>
                                    @else
                                        @if(config('app.demo_mode')) Yoga Plan #{{ optional($sub->plan)->id ?? 0 }} @else {{ optional($sub->plan)->name ?? 'N/A' }} @endif
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right" data-sort-value="{{ optional($sub->plan)->price ?? 0 }}">
                                    @if(isset($sub->is_admin) && $sub->is_admin)
                                        <span class="text-gray-400">—</span>
                                    @else
                                        @if(config('app.demo_mode')) **** @else ₹{{ optional($sub->plan)->price ?? '0' }} @endif
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] {{ ($sub->status ?? '') === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ ucfirst($sub->status ?? 'unknown') }}</span>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500" data-sort-value="{{ isset($sub->activated_at) ? optional($sub->activated_at)->format('Y-m-d') : '' }}">
                                    @if(isset($sub->is_admin) && $sub->is_admin)
                                        <span class="text-gray-400">—</span>
                                    @else
                                        {{ isset($sub->activated_at) ? optional($sub->activated_at)->format('Y-m-d') : 'N/A' }}
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-500" data-sort-value="{{ isset($sub->valid_until) ? optional($sub->valid_until)->format('Y-m-d') : '' }}">
                                    @if(isset($sub->is_admin) && $sub->is_admin)
                                        <span class="text-purple-600 font-semibold">∞ (No Expiry)</span>
                                    @else
                                        {{ isset($sub->valid_until) ? optional($sub->valid_until)->format('Y-m-d') : 'N/A' }}
                                    @endif
                                </td>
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
                <table class="min-w-full divide-y divide-gray-200" id="trials-table">
                    <thead class="bg-gray-50">
                        <tr>
                            <th @click="sortTable('trials-table', 0)" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Student <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('trials-table', 1)" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Email <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('trials-table', 2)" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Phone <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('trials-table', 3)" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                City <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('trials-table', 4)" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Type <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Profession</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Yoga Level</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Medical</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Goal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nutrition</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Referral</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Industry</th>
                            <th @click="sortTable('trials-table', 12)" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Created <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($trials as $trial)
                            @php $meta = $trial->meta ?? []; @endphp
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">@if(config('app.demo_mode')) Demo Trialist #{{ $trial->id ?? 'id' }} @else {{ $trial->name ?? optional($trial->user)->name ?? 'User' }} @endif</td>
                                <td class="px-6 py-4 whitespace-nowrap">@if(config('app.demo_mode')) demo{{ $trial->id ?? 'id' }}@example.com @else {{ $trial->email ?? optional($trial->user)->email ?? 'N/A' }} @endif</td>
                                <td class="px-6 py-4 whitespace-nowrap">@if(config('app.demo_mode')) +91-XXXXX-XXXXX @else {{ $trial->phone ?? 'N/A' }} @endif</td>
                                <td class="px-6 py-4 whitespace-nowrap">@if(config('app.demo_mode')) Secret City @else {{ $trial->city ?? 'N/A' }} @endif</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs {{ ($trial->type ?? '') === 'free' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                                        {{ ucfirst($trial->type ?? 'unknown') }}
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
                                <td class="px-6 py-4 max-w-xs truncate" title="{{ $trial->medical_conditions ?? 'None' }}">
                                    {{ $trial->medical_conditions ?? 'None' }}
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
                                <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap" data-sort-value="{{ optional($trial->created_at)->format('Y-m-d H:i') ?? '' }}">{{ optional($trial->created_at)->format('Y-m-d H:i') }}</td>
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
                <table class="min-w-full divide-y divide-gray-200" id="payments-table">
                    <thead class="bg-gray-50">
                        <tr>
                            <th @click="sortTable('payments-table', 0)" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Student <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('payments-table', 1)" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Plan <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('payments-table', 2, true)" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Amount <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('payments-table', 3)" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Payment Method <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('payments-table', 4)" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Payment Date <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($orders as $payment)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 font-medium text-gray-900">@if(config('app.demo_mode')) Student #{{ $payment->user_id ?? 'id' }} @else {{ optional($payment->user)->name ?? 'User' }} @endif</td>
                                <td class="px-6 py-4">@if(config('app.demo_mode')) Plan #{{ $payment->plan_id ?? 'id' }} @else {{ optional($payment->plan)->name ?? 'Plan' }} @endif</td>
                                <td class="px-6 py-4 text-right" data-sort-value="{{ $payment->amount ?? 0 }}">@if(config('app.demo_mode')) **** @else ₹{{ number_format(($payment->amount ?? 0) / 100, 2) }} @endif</td>
                                <td class="px-6 py-4">{{ $payment->payment_method ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-xs text-gray-500" data-sort-value="{{ optional($payment->paid_at)->format('Y-m-d H:i') ?? '' }}">{{ isset($payment->paid_at) ? optional($payment->paid_at)->format('Y-m-d H:i') : 'N/A' }}</td>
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
                <table class="min-w-full divide-y divide-gray-200" id="attendance-table">
                    <thead class="bg-gray-50">
                        <tr>
                            <th @click="sortTable('attendance-table', 0)" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Session <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('attendance-table', 1)" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Start <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('attendance-table', 2, true)" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Attendees <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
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
                                            <p>@if(config('app.demo_mode')) Yoga Session #{{ $meeting->id ?? 'id' }} @else {{ $meeting->topic ?? 'Untitled Session' }} @endif</p>
                                            <p class="text-xs text-gray-500">ID: @if(config('app.demo_mode')) *** @else {{ $meeting->meeting_id ?? 'N/A' }} @endif</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-600" data-sort-value="{{ optional($meeting->start_time)->format('Y-m-d H:i') ?? '' }}">
                                    <div>{{ $meeting->start_time ? $meeting->start_time->timezone(config('app.timezone'))->format('d M Y') : 'N/A' }}</div>
                                    <div class="text-gray-400">{{ $meeting->start_time ? $meeting->start_time->timezone(config('app.timezone'))->format('h:i A') : 'N/A' }}</div>
                                </td>
                                <td class="px-6 py-4" data-sort-value="{{ $meeting->attendances_count ?? 0 }}">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-gray-100 text-xs font-semibold text-gray-700">
                                        {{ $meeting->attendances_count ?? 0 }} attendees
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button type="button" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold text-white bg-red-600 hover:bg-red-700 rounded-lg transition" @click="$dispatch('show-attendance', { id: {{ $meeting->id ?? 0 }} })">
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

        {{-- Recording Access Tab --}}
        <div x-show="activeTab === 'recordings'" x-cloak>
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-play-circle text-red-600 mr-2"></i>
                    Recording Access Log
                </h2>
                <a :href="exportUrl('admin.reports.recording-access.export')" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                    <i class="fas fa-file-export mr-1"></i>
                    Export CSV
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200" id="recordings-table">
                    <thead class="bg-gray-50">
                        <tr>
                            <th @click="sortTable('recordings-table', 0, true)" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                User ID <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('recordings-table', 1)" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                User Name <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('recordings-table', 2)" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Email <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('recordings-table', 3)" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                User Type <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('recordings-table', 4)" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Meeting <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('recordings-table', 5)" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Plan Used <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('recordings-table', 6, true)" class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Sessions After <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('recordings-table', 7)" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Access Time <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('recordings-table', 8)" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Expires At <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('recordings-table', 9)" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Status <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($recordingAccesses ?? [] as $access)
                            @php
                                $user = optional($access)->user;
                                $subscription = optional($access)->subscription;
                                $recording = optional($access)->recording;
                                $meeting = $recording ? $recording->meeting : null;
                            @endphp
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-4 py-3 text-xs text-gray-600" data-sort-value="{{ $user->id ?? 0 }}">#{{ $user->id ?? 'N/A' }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">@if(config('app.demo_mode')) User #{{ $user->id ?? 0 }} @else {{ $user->name ?? 'Unknown' }} @endif</td>
                                <td class="px-4 py-3 text-xs text-gray-600">@if(config('app.demo_mode')) demo@example.com @else {{ $user->email ?? 'N/A' }} @endif</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] {{ 
                                        ((optional($access)->user_type ?? '') === 'Trial' || (optional($access)->user_type ?? '') === 'Free Trial') 
                                            ? 'bg-blue-100 text-blue-700' 
                                            : ((optional($access)->user_type ?? '') === 'Regular' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600') 
                                    }}">
                                        {{ optional($access)->user_type ?? 'Unknown' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-600" title="{{ $meeting->topic ?? 'N/A' }}">
                                    @if(config('app.demo_mode')) Session #{{ $meeting->id ?? 0 }} @else {{ Str::limit($meeting->topic ?? 'N/A', 25) }} @endif
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-600">@if(config('app.demo_mode')) Plan #{{ optional($subscription)->plan_id ?? 0 }} @else {{ optional(optional($subscription)->plan)->name ?? ($access->plan_name_fallback ?? 'N/A') }} @endif</td>
                                <td class="px-4 py-3 text-center" data-sort-value="{{ optional($access)->historical_balance ?? (optional($subscription)->remaining_sessions ?? (optional($access)->remaining_sessions_fallback ?? 0)) }}">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] bg-orange-100 text-orange-700">
                                        {{ optional($access)->historical_balance ?? (optional($subscription)->remaining_sessions ?? (optional($access)->remaining_sessions_fallback ?? 'N/A')) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-500" data-sort-value="{{ optional(optional($access)->access_started_at)->format('Y-m-d H:i') ?? '' }}">
                                    {{ optional($access)->access_started_at ? $access->access_started_at->timezone('Asia/Kolkata')->format('d M Y, h:i A') : 'N/A' }}
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-500" data-sort-value="{{ optional(optional($access)->access_expires_at)->format('Y-m-d H:i') ?? '' }}">
                                    {{ optional($access)->access_expires_at ? $access->access_expires_at->timezone('Asia/Kolkata')->format('d M Y, h:i A') : 'N/A' }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] {{ 
                                        optional($access)->status === 'active' && optional(optional($access)->access_expires_at)->isFuture() 
                                            ? 'bg-green-100 text-green-700' 
                                            : 'bg-gray-100 text-gray-600' 
                                    }}">
                                        {{ ucfirst(optional($access)->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-6 py-12 text-center text-sm text-gray-500">No recording access logs in this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Session Deductions Tab --}}
        <div x-show="activeTab === 'deductions'" x-cloak>
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-minus-circle text-red-600 mr-2"></i>
                        Meeting-wise Session Deductions
                    </h2>
                    <p class="text-[11px] text-gray-500">History of automated deductions from Zoom attendance sync.</p>
                </div>
                <a :href="exportUrl('admin.reports.deductions.export')" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                    <i class="fas fa-file-export mr-1"></i>
                    Export CSV
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200" id="deductions-list-table">
                    <thead class="bg-gray-50">
                        <tr>
                            <th @click="sortTable('deductions-list-table', 0)" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Session <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('deductions-list-table', 1)" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Date & Time <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th @click="sortTable('deductions-list-table', 2, true)" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 select-none group">
                                Total Deductions <span class="sort-icon ml-1 text-gray-400">↕</span>
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($groupedDeductions ?? [] as $group)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="h-8 w-8 rounded-lg bg-red-50 flex items-center justify-center text-red-600">
                                            <i class="fas fa-video text-xs"></i>
                                        </div>
                                        <div>
                                            <div class="text-sm font-semibold text-gray-900">@if(config('app.demo_mode')) Session Detail #{{ $group['meeting_id'] }} @else {{ $group['meeting_title'] }} @endif</div>
                                            <div class="text-[10px] text-gray-400">ID: @if(config('app.demo_mode')) *** @else {{ $group['meeting_id'] }} @endif</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-600" data-sort-value="{{ $group['meeting_date'] ? $group['meeting_date']->format('Y-m-d H:i') : '' }}">
                                    @if($group['meeting_date'])
                                        <div>{{ $group['meeting_date']->format('d M Y') }}</div>
                                        <div class="text-gray-400">{{ $group['meeting_date']->format('h:i A') }}</div>
                                    @else
                                        <span class="text-gray-400">Unknown</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center" data-sort-value="{{ $group['total_deducted'] }}">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-red-50 text-xs font-bold text-red-600">
                                        -{{ $group['total_deducted'] }} sessions
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button type="button" 
                                            class="inline-flex items-center px-3 py-1.5 text-[11px] font-bold text-white bg-red-600 hover:bg-red-700 rounded-lg transition shadow-sm"
                                            @click="$dispatch('show-deductions', { id: '{{ $group['meeting_id'] ?? 0 }}' })">
                                        <i class="fas fa-list-ul mr-1.5"></i>
                                        View Details
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-sm text-gray-500">
                                    <i class="fas fa-history text-3xl text-gray-200 mb-3 block"></i>
                                    No deduction records for this period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <!-- Attendance Modal -->
    <div x-show="attendanceModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-3xl max-h-[80vh] overflow-hidden flex flex-col">
            <div class="flex items-center justify-between px-5 py-3 border-b">
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">Meeting Attendance</h3>
                    <p class="text-xs text-gray-500">Instant view of participants for the selected session.</p>
                </div>
                <button type="button" @click="attendanceModalOpen = false" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto">
                @foreach($meetings as $meeting)
                    <div x-show="attendanceMeetingId === {{ $meeting->id }}" class="p-4 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-gray-800">{{ $meeting->topic }}</p>
                                <p class="text-xs text-gray-500">{{ optional($meeting->start_time)->format('d M Y, h:i A') }}</p>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-gray-100 text-xs text-gray-700">{{ $meeting->attendances_count }} attendees</span>
                        </div>

                        <div class="mt-3 overflow-x-auto">
                            <table class="min-w-full text-xs">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-3 py-2 text-left text-[11px] font-semibold text-gray-500 uppercase">Student</th>
                                        <th class="px-3 py-2 text-left text-[11px] font-semibold text-gray-500 uppercase">Email</th>
                                        <th class="px-3 py-2 text-left text-[11px] font-semibold text-gray-500 uppercase">Join Time</th>
                                        <th class="px-3 py-2 text-left text-[11px] font-semibold text-gray-500 uppercase">Leave Time</th>
                                        <th class="px-3 py-2 text-right text-[11px] font-semibold text-gray-500 uppercase">Duration (mins)</th>
                                        <th class="px-3 py-2 text-left text-[11px] font-semibold text-gray-500 uppercase">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($meeting->attendances as $attendance)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-3 py-2">{{ optional($attendance->user)->name }}</td>
                                            <td class="px-3 py-2">{{ optional($attendance->user)->email }}</td>
                                            <td class="px-3 py-2 text-[11px]">{{ optional($attendance->join_time)->format('Y-m-d H:i') }}</td>
                                            <td class="px-3 py-2 text-[11px]">{{ optional($attendance->leave_time)->format('Y-m-d H:i') }}</td>
                                            <td class="px-3 py-2 text-right text-[11px]">{{ $attendance->duration }}</td>
                                            <td class="px-3 py-2 text-[11px]">{{ ucfirst($attendance->status) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-3 py-4 text-center text-xs text-gray-500">No attendance records for this meeting.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="px-5 py-3 border-t bg-gray-50 flex justify-end">
                <button type="button" @click="attendanceModalOpen = false" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 hover:bg-white rounded-lg text-xs font-semibold transition">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Session Deductions Modal -->
    <div x-show="deductionsModalOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-black bg-opacity-40">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-4xl max-h-[85vh] overflow-hidden flex flex-col mx-4">
            <div class="flex items-center justify-between px-6 py-4 border-b">
                <div>
                    <h3 class="text-sm font-bold text-gray-900">Session Deduction Details</h3>
                    <p class="text-[11px] text-gray-500">Breakdown of credits consumed for this meeting.</p>
                </div>
                <button type="button" @click="deductionsModalOpen = false" class="h-8 w-8 rounded-full border border-gray-200 flex items-center justify-center text-gray-400 hover:text-red-600 hover:border-red-100 transition">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto">
                @foreach($groupedDeductions ?? [] as $group)
                    <div x-show="deductionsMeetingId === '{{ $group['meeting_id'] }}'" class="p-0">
                        <!-- Meeting Info Banner -->
                        <div class="px-6 py-4 bg-gray-50/50 border-b border-gray-100 flex items-center justify-between">
                            <div>
                                <h4 class="text-sm font-bold text-gray-900">{{ $group['meeting_title'] }}</h4>
                                <p class="text-[11px] text-gray-500">
                                    {{ $group['meeting_date'] ? $group['meeting_date']->format('d M Y, h:i A') : 'N/A' }}
                                </p>
                            </div>
                            <div class="px-4 py-2 bg-white rounded-lg border border-gray-100 shadow-sm text-center min-w-[100px]">
                                <span class="block text-base font-black text-red-600">-{{ $group['total_deducted'] }}</span>
                                <span class="text-[9px] text-gray-400 font-bold uppercase tracking-widest">Total Credits</span>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-100">
                                <thead class="bg-gray-50/30">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest">Student</th>
                                        <th class="px-6 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-widest">Plan Details</th>
                                        <th class="px-6 py-3 text-center text-[10px] font-bold text-gray-400 uppercase tracking-widest">Deducted</th>
                                        <th class="px-6 py-3 text-center text-[10px] font-bold text-gray-400 uppercase tracking-widest">Balance After</th>
                                        <th class="px-6 py-3 text-right text-[10px] font-bold text-gray-400 uppercase tracking-widest">Sync Time</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($group['deductions'] as $redemption)
                                        <tr class="hover:bg-gray-50 transition duration-150">
                                            <td class="px-6 py-3">
                                                <div class="flex items-center">
                                                    <div class="h-8 w-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center font-black text-xs mr-3">
                                                        {{ substr(optional($redemption->user)->name ?? 'U', 0, 1) }}
                                                    </div>
                                                    <div>
                                                        <div class="text-xs font-bold text-gray-900">@if(config('app.demo_mode')) Demo Student #{{ $redemption->user_id }} @else {{ optional($redemption->user)->name ?? 'Unknown' }} @endif</div>
                                                        <div class="text-[10px] text-gray-400">@if(config('app.demo_mode')) demo@example.com @else {{ optional($redemption->user)->email ?? 'N/A' }} @endif</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-3">
                                                <div class="inline-flex items-center space-x-2">
                                                    <span class="px-2 py-0.5 text-[10px] font-medium rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100">
                                                        @if(config('app.demo_mode')) Yoga Plan #{{ $redemption->subscription->plan_id ?? 0 }} @else {{ optional(optional($redemption->subscription)->plan)->name ?? 'N/A' }} @endif
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="px-6 py-3 text-center">
                                                <div class="h-6 w-12 bg-orange-50 text-orange-600 font-black text-xs flex items-center justify-center rounded-lg mx-auto">
                                                    -{{ abs($redemption->sessions_used) }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-3 text-center">
                                                <span class="text-xs font-black {{ ($redemption->remaining_after ?? ($redemption->subscription->remaining_sessions ?? 0)) <= 5 ? 'text-red-500' : 'text-emerald-600' }}">
                                                    {{ $redemption->remaining_after ?? ($redemption->subscription->remaining_sessions ?? 0) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-3 text-right text-[10px] text-gray-400 font-mono">
                                                {{ $redemption->created_at->format('H:i:s') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="px-6 py-4 border-t bg-gray-50 flex justify-end">
                <button type="button" @click="deductionsModalOpen = false" class="px-5 py-2 border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 rounded-lg text-xs font-bold shadow-sm transition">
                    Close Details
                </button>
            </div>
        </div>
    </div>
</div>
