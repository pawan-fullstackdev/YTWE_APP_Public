@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Subscription Details</h1>
            <p class="text-gray-600 mt-1">Detailed information about this user subscription</p>
        </div>
        <a href="{{ route('admin.subscriptions.index') }}" class="text-red-600 hover:text-red-700 font-medium flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Back to Subscriptions</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Subscription Details -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-red-600 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">Subscription Details</h2>
                </div>
                <div class="p-6 space-y-4">

                    @php
                        $planSessions = $subscription->plan->sessions ?? 0;
                        $remaining = $subscription->remaining_sessions ?? 0;
                        $used = max(0, $planSessions - $remaining); // prevent negatives
                        $totalSessions = max($planSessions, $remaining); // for extended plans
                        $progress = $totalSessions > 0 ? min(100, ($used / $totalSessions) * 100) : 0;
                    @endphp

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">User</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $subscription->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Email</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $subscription->user->email }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Plan</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $subscription->plan->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Status</p>
                            <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                {{ $subscription->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($subscription->status) }}
                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Valid Until</p>
                            <p class="text-lg font-semibold text-gray-900">
                                {{ \Carbon\Carbon::parse($subscription->valid_until)->format('M d, Y') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Remaining Sessions</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $remaining }}</p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-200">
                        <p class="text-sm text-gray-500 mb-2">Progress</p>
                        <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                            <div class="h-3 rounded-full bg-green-500 transition-all duration-500"
                                 style="width: {{ $progress }}%">
                            </div>
                        </div>
                        <div class="mt-2 text-sm text-gray-600">
                            <span class="font-semibold">{{ $used }}</span> used • 
                            <span class="font-semibold">{{ $remaining }}</span> remaining
                        </div>
                    </div>

                    <div class="flex items-center space-x-3 pt-4">
                        <a href="{{ route('admin.users.edit', $subscription->user) }}" 
                           class="px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-lg shadow">
                            Edit User
                        </a>
                        <a href="{{ route('admin.subscriptions.edit', $subscription) }}" 
                           class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow">
                            Manage Subscription
                        </a>
                        <form action="{{ route('admin.subscriptions.destroy', $subscription) }}" method="POST" 
                              onsubmit="return confirm('Delete this subscription?');" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg shadow">
                                Delete Subscription
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Subscription History -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-orange-600 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">Subscription History</h2>
                </div>
                <div class="p-6 space-y-3">
                    @forelse($history as $s)
                        <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg hover:bg-gray-100">
                            <div>
                                <p class="font-medium text-gray-900">{{ $s->plan->name }}</p>
                                <p class="text-sm text-gray-600">
                                    {{ $s->created_at->format('M d, Y') }} • Sessions: {{ $s->remaining_sessions }}
                                </p>
                            </div>
                            <div class="text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($s->valid_until)->format('M d, Y') }}
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">No previous subscriptions</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Sidebar -->
        <div class="space-y-6">
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gradient-to-r from-gray-700 to-gray-800 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">Actions</h2>
                </div>
                <div class="p-6 space-y-3">
                    <a href="{{ route('admin.users.edit', $subscription->user) }}" 
                       class="w-full inline-flex items-center justify-center px-4 py-3 bg-orange-600 hover:bg-orange-700 text-white rounded-lg shadow">
                       Edit User
                    </a>
                    <a href="{{ route('admin.subscriptions.edit', $subscription) }}" 
                       class="w-full inline-flex items-center justify-center px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow">
                       Manage Subscription
                    </a>
                    <form action="{{ route('admin.subscriptions.destroy', $subscription) }}" method="POST" 
                          onsubmit="return confirm('Delete this subscription?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full inline-flex items-center justify-center px-4 py-3 bg-red-600 hover:bg-red-700 text-white rounded-lg shadow">
                            Delete Subscription
                        </button>
                    </form>
                </div>
            </div>

            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">Statistics</h2>
                </div>
                <div class="p-6 space-y-4 text-center">
                    <div>
                        <p class="text-3xl font-bold text-gray-900">{{ $used }}</p>
                        <p class="text-sm text-gray-500">Total Sessions Used</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-gray-900">{{ $remaining }}</p>
                        <p class="text-sm text-gray-500">Remaining Sessions</p>
                    </div>
                    <div>
                        <p class="text-lg font-bold text-gray-900">
                            {{ \Carbon\Carbon::parse($subscription->valid_until)->format('M d, Y') }}
                        </p>
                        <p class="text-sm text-gray-500">Valid Until</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
