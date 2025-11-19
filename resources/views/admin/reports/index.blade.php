@extends('layouts.admin')

@section('content')
<div x-data="{
        activeTab: 'subscriptions',
        attendanceModalOpen: false,
        attendanceMeetingId: null
    }" 
    x-on:show-attendance.window="attendanceModalOpen = true; attendanceMeetingId = $event.detail.id" 
    class="space-y-6">

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-chart-bar text-red-600 mr-2"></i>
                Admin Reports
            </h1>
            <p class="mt-1 text-sm text-gray-600">Switch between subscriptions, trials, payments, and meeting attendance.</p>
        </div>

        {{-- Top section cards acting as large tabs --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <button type="button" @click="activeTab = 'subscriptions'"
                    :class="activeTab === 'subscriptions' ? 'bg-red-600 text-white shadow' : 'bg-white text-gray-800 border border-gray-200 hover:border-red-300'"
                    class="text-left rounded-xl p-5 transition">
                <p class="text-xs uppercase tracking-wide font-semibold"
                   :class="activeTab === 'subscriptions' ? 'text-red-100' : 'text-gray-500'">
                    Subscriptions
                </p>
                <p class="mt-2 text-lg font-semibold" :class="activeTab === 'subscriptions' ? 'text-white' : 'text-gray-900'">
                    All active and recent plans
                </p>
            </button>

            <button type="button" @click="activeTab = 'trials'"
                    :class="activeTab === 'trials' ? 'bg-red-600 text-white shadow' : 'bg-white text-gray-800 border border-gray-200 hover:border-red-300'"
                    class="text-left rounded-xl p-5 transition">
                <p class="text-xs uppercase tracking-wide font-semibold"
                   :class="activeTab === 'trials' ? 'text-red-100' : 'text-gray-500'">
                    New Joinees & Trials
                </p>
                <p class="mt-2 text-lg font-semibold" :class="activeTab === 'trials' ? 'text-white' : 'text-gray-900'">
                    Recent enquiries and signups
                </p>
            </button>

            <button type="button" @click="activeTab = 'payments'"
                    :class="activeTab === 'payments' ? 'bg-red-600 text-white shadow' : 'bg-white text-gray-800 border border-gray-200 hover:border-red-300'"
                    class="text-left rounded-xl p-5 transition">
                <p class="text-xs uppercase tracking-wide font-semibold"
                   :class="activeTab === 'payments' ? 'text-red-100' : 'text-gray-500'">
                    Payments
                </p>
                <p class="mt-2 text-lg font-semibold" :class="activeTab === 'payments' ? 'text-white' : 'text-gray-900'">
                    Captured and failed transactions
                </p>
            </button>

            <button type="button" @click="activeTab = 'attendance'"
                    :class="activeTab === 'attendance' ? 'bg-red-600 text-white shadow' : 'bg-white text-gray-800 border border-gray-200 hover:border-red-300'"
                    class="text-left rounded-xl p-5 transition">
                <p class="text-xs uppercase tracking-wide font-semibold"
                   :class="activeTab === 'attendance' ? 'text-red-100' : 'text-gray-500'">
                    Meetings & Attendance
                </p>
                <p class="mt-2 text-lg font-semibold" :class="activeTab === 'attendance' ? 'text-white' : 'text-gray-900'">
                    Session-wise attendance details
                </p>
            </button>
        </div>

        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-2">
            <div class="md:col-span-2 flex items-center space-x-2">
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Quick Range</span>
                <div class="flex flex-wrap gap-2">
                    <button type="submit" name="range" value="this_month" class="px-3 py-1.5 text-xs font-semibold rounded-full border {{ $range === 'this_month' ? 'bg-red-600 text-white border-red-600' : 'bg-white text-gray-700 border-gray-300' }}">This Month</button>
                    <button type="submit" name="range" value="last_30_days" class="px-3 py-1.5 text-xs font-semibold rounded-full border {{ $range === 'last_30_days' ? 'bg-red-600 text-white border-red-600' : 'bg-white text-gray-700 border-gray-300' }}">Last 30 Days</button>
                    <button type="submit" name="range" value="last_7_days" class="px-3 py-1.5 text-xs font-semibold rounded-full border {{ $range === 'last_7_days' ? 'bg-red-600 text-white border-red-600' : 'bg-white text-gray-700 border-gray-300' }}">Last 7 Days</button>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">From</label>
                <input type="date" name="from" value="{{ optional($from)->format('Y-m-d') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">To</label>
                <input type="date" name="to" value="{{ optional($to)->format('Y-m-d') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent text-xs">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-semibold transition">
                    <i class="fas fa-filter mr-2"></i>
                    Filter
                </button>
                <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 hover:bg-gray-50 rounded-lg text-xs font-semibold transition">
                    <i class="fas fa-undo mr-2"></i>
                    Reset
                </a>
            </div>
        </form>
    </div>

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
                    <a href="{{ route('admin.reports.subscriptions.export', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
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
                    <a href="{{ route('admin.reports.trials.export', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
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
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Profession</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Yoga Level</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($trials as $trial)
                                @php $meta = $trial->meta ?? []; @endphp
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ optional($trial->user)->name }}</td>
                                    <td class="px-6 py-4">{{ optional($trial->user)->email }}</td>
                                    <td class="px-6 py-4 text-xs uppercase text-gray-600">{{ $trial->type }}</td>
                                    <td class="px-6 py-4">{{ $meta['profession'] ?? '' }}</td>
                                    <td class="px-6 py-4">{{ $meta['yoga_level'] ?? '' }}</td>
                                    <td class="px-6 py-4 text-xs text-gray-500">{{ optional($trial->created_at)->format('Y-m-d H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500">No trial requests in this period.</td>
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
                    <a href="{{ route('admin.reports.payments.export', request()->query()) }}" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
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
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Amount (₹)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Paid At</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($orders as $order)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ optional($order->user)->name }}</td>
                                    <td class="px-6 py-4">{{ optional($order->plan)->name }}</td>
                                    <td class="px-6 py-4 text-right">₹{{ number_format($order->amount / 100, 2) }}</td>
                                    <td class="px-6 py-4">
                                        @php
                                            $statusColor = match($order->status) {
                                                'paid' => 'bg-green-100 text-green-700',
                                                'failed' => 'bg-red-100 text-red-700',
                                                default => 'bg-yellow-100 text-yellow-700',
                                            };
                                        @endphp
                                        <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] {{ $statusColor }}">{{ ucfirst($order->status) }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-xs text-gray-500">{{ optional($order->created_at)->format('Y-m-d H:i') }}</td>
                                    <td class="px-6 py-4 text-xs text-gray-500">{{ optional($order->paid_at)->format('Y-m-d H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500">No payments in this period.</td>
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
                    <p class="text-[11px] text-gray-500">Click on a meeting to view detailed attendance and export it.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Topic</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Attendees</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($meetings as $meeting)
                                <tr class="hover:bg-gray-50 transition duration-150">
                                    <td class="px-6 py-4 text-xs text-gray-500">{{ optional($meeting->start_time)->format('Y-m-d H:i') }}</td>
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ $meeting->topic }}</td>
                                    <td class="px-6 py-4 text-right">{{ $meeting->attendances_count }}</td>
                                    <td class="px-6 py-4 text-center">
                                        <button type="button" @click="$dispatch('show-attendance', { id: {{ $meeting->id }} })" class="inline-flex items-center px-3 py-1 text-[11px] font-semibold rounded border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 mr-1 transition">
                                            <i class="fas fa-list mr-1"></i>
                                            View
                                        </button>
                                        <a href="{{ route('admin.reports.meetings.export', $meeting) }}" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-[11px] font-semibold rounded-lg shadow-sm transition">
                                            <i class="fas fa-file-export mr-1"></i>
                                            Export
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-sm text-gray-500">No meetings in this period.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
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
</div>
@endsection


































