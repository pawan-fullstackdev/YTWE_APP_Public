@extends('layouts.user')

@section('page-title', 'Payment History')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Payment History</h1>
                <p class="text-sm text-gray-600">Track your successful and failed transactions in one place.</p>
            </div>
            <a href="{{ route('user.subscription') }}" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-semibold transition">
                <i class="fas fa-credit-card mr-2"></i>
                Manage Subscription
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
            <div class="bg-gradient-to-br from-red-500 to-red-600 text-white rounded-lg p-3 shadow-sm">
                <p class="text-[10px] uppercase tracking-wide text-red-100 font-bold">Total Success Amount</p>
                <div class="flex items-baseline gap-1 mt-1">
                    <p class="text-xl font-bold">₹{{ number_format(($successAmount ?? 0) / 100, 2) }}</p>
                    <span class="text-[10px] text-red-100 uppercase">/ {{ $successCount }} TXNs</span>
                </div>
            </div>
            <div class="bg-white border border-green-100 rounded-lg p-3 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-[10px] uppercase tracking-wide text-green-600 font-bold">Successful</p>
                    <p class="text-xl font-bold text-gray-900 mt-1">{{ $successCount }}</p>
                </div>
                <div class="h-8 w-8 rounded-full bg-green-50 flex items-center justify-center text-green-600">
                    <i class="fas fa-check text-sm"></i>
                </div>
            </div>
            <div class="bg-white border border-red-100 rounded-lg p-3 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-[10px] uppercase tracking-wide text-red-600 font-bold">Failed</p>
                    <p class="text-xl font-bold text-gray-900 mt-1">{{ $failedCount }}</p>
                </div>
                <div class="h-8 w-8 rounded-full bg-red-50 flex items-center justify-center text-red-600">
                    <i class="fas fa-times text-sm"></i>
                </div>
            </div>
        </div>

        <form method="GET" action="{{ route('user.payments.index') }}" class="grid grid-cols-12 gap-3 mb-4 items-end bg-gray-50 p-3 rounded-lg border border-gray-100">
            <div class="col-span-12 md:col-span-3">
                <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Search</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Order/Payment ID"
                       class="w-full px-2 py-1.5 text-xs border border-gray-300 rounded focus:ring-1 focus:ring-red-500 focus:border-red-500">
            </div>

            <div class="col-span-6 md:col-span-2">
                <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Status</label>
                <select name="status" class="w-full px-2 py-1.5 text-xs border border-gray-300 rounded focus:ring-1 focus:ring-red-500 focus:border-red-500">
                    <option value="">All</option>
                    @foreach($statusOptions as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-span-6 md:col-span-2">
                <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Method</label>
                <select name="method" class="w-full px-2 py-1.5 text-xs border border-gray-300 rounded focus:ring-1 focus:ring-red-500 focus:border-red-500">
                    <option value="">All</option>
                    @foreach($methodOptions as $method)
                        <option value="{{ $method }}" @selected(request('method') === $method)>{{ strtoupper($method) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-span-6 md:col-span-2">
                <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">From</label>
                <input type="date" name="from" value="{{ request('from') }}"
                       class="w-full px-2 py-1.5 text-xs border border-gray-300 rounded focus:ring-1 focus:ring-red-500 focus:border-red-500">
            </div>

            <div class="col-span-6 md:col-span-2">
                <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">To</label>
                <input type="date" name="to" value="{{ request('to') }}"
                       class="w-full px-2 py-1.5 text-xs border border-gray-300 rounded focus:ring-1 focus:ring-red-500 focus:border-red-500">
            </div>

            <div class="col-span-12 md:col-span-1 flex gap-1">
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white rounded px-2 py-1.5 text-xs font-medium transition">
                     Go
                </button>
                <a href="{{ route('user.payments.index') }}" class="w-full bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 rounded px-2 py-1.5 text-xs font-medium transition text-center">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </form>

        <div class="overflow-x-auto border rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wide">Date</th>
                        <th class="px-3 py-2 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wide">Order ID</th>
                        <th class="px-3 py-2 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wide">Plan</th>
                        <th class="px-3 py-2 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wide">Method</th>
                        <th class="px-3 py-2 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wide">Amount</th>
                        <th class="px-3 py-2 text-left text-[10px] font-bold text-gray-500 uppercase tracking-wide">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-2 text-xs text-gray-700">
                                <div class="font-bold">{{ $payment->created_at->format('d M Y') }}</div>
                                <div class="text-[10px] text-gray-500">{{ $payment->created_at->format('h:i A') }}</div>
                            </td>
                            <td class="px-3 py-2 text-xs text-gray-700">
                                <span class="font-mono text-[10px] bg-gray-100 px-1.5 py-0.5 rounded">{{ $payment->razorpay_order_id }}</span>
                            </td>
                            <td class="px-3 py-2 text-xs text-gray-700 hidden sm:table-cell">
                                <div class="font-bold">{{ optional($payment->order->plan)->name ?? '—' }}</div>
                                <div class="text-[10px] text-gray-500">Mode: {{ strtoupper($payment->order->activation_mode ?? 'QUEUE') }}</div>
                            </td>
                            <td class="px-3 py-2 text-xs text-gray-700">
                                {{ $payment->payment_method ? strtoupper($payment->payment_method) : '—' }}
                            </td>
                            <td class="px-3 py-2 text-xs text-gray-700 font-bold">
                                ₹{{ number_format(((int) ($payment->amount ?? 0)) / 100, 2) }}
                            </td>
                            <td class="px-3 py-2 text-xs">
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
                            <td colspan="7" class="px-4 py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center space-y-3">
                                    <i class="fas fa-receipt text-4xl text-gray-300"></i>
                                    <p class="text-sm">No transactions found. Try adjusting your filters or make a new payment.</p>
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
