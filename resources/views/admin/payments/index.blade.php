@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Payment Transactions</h1>
                <p class="text-sm text-gray-600">Review captured and failed payments, including user and plan details.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.subscriptions.index') }}" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-semibold transition">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    Manage Subscriptions
                </a>
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 hover:bg-gray-50 rounded-lg text-sm font-semibold transition">
                    <i class="fas fa-users mr-2"></i>
                    Manage Users
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-gradient-to-br from-red-500 to-red-600 text-white rounded-xl p-5 shadow">
                <p class="text-xs uppercase tracking-wide text-red-100 font-semibold">Captured Amount (INR)</p>
                <p class="mt-2 text-3xl font-bold">@if(config('app.demo_mode')) **** @else ₹{{ number_format(($successAmount ?? 0) / 100, 2) }} @endif</p>
                <p class="mt-1 text-xs text-red-100">Across {{ $successCount }} successful payments</p>
            </div>
            <div class="bg-white border border-green-100 rounded-xl p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs uppercase tracking-wide text-green-600 font-semibold">Successful Payments</p>
                    <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-green-100 text-green-600"><i class="fas fa-check"></i></span>
                </div>
                <p class="mt-2 text-3xl font-bold text-gray-900">{{ $successCount }}</p>
                <p class="mt-1 text-xs text-gray-500">Captured by Razorpay</p>
            </div>
            <div class="bg-white border border-red-100 rounded-xl p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs uppercase tracking-wide text-red-600 font-semibold">Failed Payments</p>
                    <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-red-100 text-red-600"><i class="fas fa-times"></i></span>
                </div>
                <p class="mt-2 text-3xl font-bold text-gray-900">{{ $failedCount }}</p>
                <p class="mt-1 text-xs text-gray-500">Require follow-up</p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.payments.index') }}" class="grid grid-cols-1 md:grid-cols-6 gap-4 mb-6">
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Search</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="User, order ID or payment ID"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Status</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    <option value="">All</option>
                    @foreach($statusOptions as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Method</label>
                <select name="method" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    <option value="">All</option>
                    @foreach($methodOptions as $method)
                        <option value="{{ $method }}" @selected(request('method') === $method)>{{ strtoupper($method) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">From</label>
                <input type="date" name="from" value="{{ request('from') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">To</label>
                <input type="date" name="to" value="{{ request('to') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
            </div>
            <div class="md:col-span-6 flex flex-col sm:flex-row sm:items-center gap-3">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-semibold transition">
                    <i class="fas fa-search mr-2"></i>
                    Filter
                </button>
                <a href="{{ route('admin.payments.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 hover:bg-gray-50 rounded-lg text-sm font-semibold transition">
                    <i class="fas fa-undo mr-2"></i>
                    Reset
                </a>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">User</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Plan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Order ID</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Payment ID</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Method</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Amount</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-4 text-sm text-gray-700">
                                <div class="font-semibold">{{ optional($payment->created_at)->timezone(config('app.timezone'))->format('d M Y') }}</div>
                                <div class="text-xs text-gray-500">{{ optional($payment->created_at)->timezone(config('app.timezone'))->format('h:i A') }}</div>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-700">
                                <div class="font-semibold">{{ optional($payment->user)->name ?? '—' }}</div>
                                <div class="text-xs text-gray-500">{{ optional($payment->user)->email ?? 'N/A' }}</div>
                                @if($payment->user_id)
                                    <a href="{{ route('admin.users.show', $payment->user_id) }}" class="inline-flex items-center text-xs text-red-600 hover:text-red-700 mt-1">
                                        View profile <i class="fas fa-arrow-right ml-1"></i>
                                    </a>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-700">
                                <div class="font-semibold">{{ optional(optional($payment->order)->plan)->name ?? '—' }}</div>
                                <div class="text-xs text-gray-500">Mode: {{ strtoupper(optional($payment->order)->activation_mode ?? 'QUEUE') }}</div>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-700">
                                <span class="font-mono text-xs bg-gray-100 px-2 py-1 rounded">{{ $payment->razorpay_order_id }}</span>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-700">
                                <span class="font-mono text-xs bg-gray-100 px-2 py-1 rounded">{{ $payment->razorpay_payment_id ?? '—' }}</span>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-700">
                                {{ $payment->payment_method ? strtoupper($payment->payment_method) : '—' }}
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-700">
                                @if(config('app.demo_mode')) **** @else ₹{{ number_format(((int) ($payment->amount ?? 0)) / 100, 2) }} @endif
                            </td>
                            <td class="px-4 py-4 text-sm">
                                @php
                                    $status = $payment->status;
                                    $statusStyles = [
                                        'captured' => 'bg-green-100 text-green-800',
                                        'failed' => 'bg-red-100 text-red-800',
                                        'authorized' => 'bg-blue-100 text-blue-800',
                                        'created' => 'bg-yellow-100 text-yellow-800',
                                    ];
                                    $statusLabel = [
                                        'captured' => 'Success',
                                        'failed' => 'Failed',
                                        'authorized' => 'Authorized',
                                        'created' => 'Created',
                                    ][$status] ?? ucfirst($status ?? 'unknown');
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $statusStyles[$status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ $statusLabel }}
                                </span>
                                @if($payment->status === \App\Models\Payment::STATUS_FAILED && $payment->error_description)
                                    <p class="mt-2 text-xs text-red-600">{{ $payment->error_description }}</p>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center space-y-3">
                                    <i class="fas fa-receipt text-4xl text-gray-300"></i>
                                    <p class="text-sm">No transactions found. Try adjusting filters or check back later.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $payments->links() }}
        </div>
    </div>
</div>
@endsection
