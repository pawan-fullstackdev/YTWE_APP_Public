@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">

    <!-- Header -->
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Subscriptions</h1>
            <p class="text-gray-600 mt-1">Manage platform subscriptions, plans, and user allocations</p>
        </div>

        <div class="flex space-x-4">
            <!-- Download CSV (optional) -->
            <a href="{{ route('admin.subscriptions.export') ?? '#' }}"
               class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg shadow-md flex items-center space-x-2 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2m-5-8l-3 3-3-3m3 3V4" />
                </svg>
                <span>Download CSV</span>
            </a>

            <!-- Bulk Upload (keeps pattern; implement route if you want) -->
            <form action="{{ route('admin.subscriptions.import') ?? '#' }}" method="POST" enctype="multipart/form-data" id="bulkUploadSubscriptionsForm">
                @csrf
                <label for="bulkSubscriptionsFile" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg shadow-md flex items-center space-x-2 cursor-pointer transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Bulk Upload</span>
                    <input type="file" name="file" id="bulkSubscriptionsFile" accept=".csv" class="hidden" onchange="document.getElementById('bulkUploadSubscriptionsForm').submit();">
                </label>
            </form>

            <!-- Add Subscription -->
            <a href="{{ route('admin.subscriptions.create') }}"
               class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg shadow-md flex items-center space-x-2 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Add Subscription</span>
            </a>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-4 mb-6 rounded-r-lg shadow-sm">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 mb-6 rounded-r-lg shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- Filter Cards with Instant Filter -->
    <div x-data="{ filter: 'all', expiringDays: null }" class="mb-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Total Subscriptions -->
            <div @click="filter = 'all'; expiringDays = null"
               :class="filter === 'all' ? 'ring-2 ring-red-500' : ''"
               class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500 hover:shadow-lg transition cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Subscriptions</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $counts['total'] ?? 0 }}</p>
                    </div>
                    <div class="bg-red-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Active Subscriptions -->
            <div @click="filter = 'active'; expiringDays = null"
               :class="filter === 'active' ? 'ring-2 ring-green-500' : ''"
               class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Active</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $counts['active'] ?? 0 }}</p>
                    </div>
                    <div class="bg-green-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Expiring Soon with Tabs -->
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500 hover:shadow-lg transition"
                 :class="filter === 'expiring' || filter === 'expired' ? 'ring-2 ring-orange-500' : ''">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Expiring Soon</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $counts['expiring'] ?? 0 }}</p>
                    </div>
                    <div class="bg-orange-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button @click="filter = 'expiring'; expiringDays = 7" 
                       :class="filter === 'expiring' && expiringDays === 7 ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                       class="flex-1 text-center px-2 py-1 text-xs font-medium rounded transition">
                        7 days
                    </button>
                    <button @click="filter = 'expiring'; expiringDays = 15" 
                       :class="filter === 'expiring' && expiringDays === 15 ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                       class="flex-1 text-center px-2 py-1 text-xs font-medium rounded transition">
                        15 days
                    </button>
                    <button @click="filter = 'expiring'; expiringDays = 30" 
                       :class="filter === 'expiring' && expiringDays === 30 ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                       class="flex-1 text-center px-2 py-1 text-xs font-medium rounded transition">
                        30 days
                    </button>
                    <button @click="filter = 'expired'; expiringDays = null" 
                       :class="filter === 'expired' ? 'bg-gray-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                       class="flex-1 text-center px-2 py-1 text-xs font-medium rounded transition">
                        Expired
                    </button>
                </div>
            </div>
        </div>

    <!-- Search -->
    <form method="GET" class="mb-6 flex space-x-3">
        <input type="text" name="search" value="{{ $search ?? request('search') ?? '' }}"
               placeholder="Search by user name or email..."
               class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-red-500 focus:outline-none">
        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg shadow-md">Search</button>
        @if(!empty($search) || request()->has('search'))
            <a href="{{ route('admin.subscriptions.index') }}" class="bg-gray-200 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-300 shadow">Clear</a>
        @endif
    </form>

    <!-- Subscriptions Table -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Plan</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Start</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">End</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Sessions</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($subscriptions as $subscription)
                        @php
                            $isActive = $subscription->status === 'active' && $subscription->valid_until >= now() && $subscription->remaining_sessions > 0;
                            $isExpired = $subscription->status === 'expired' || $subscription->valid_until < now();
                            $daysUntilExpiry = $subscription->valid_until ? now()->diffInDays($subscription->valid_until, false) : -999;
                            $isExpiring7 = $isActive && $daysUntilExpiry >= 0 && $daysUntilExpiry <= 7;
                            $isExpiring15 = $isActive && $daysUntilExpiry >= 0 && $daysUntilExpiry <= 15;
                            $isExpiring30 = $isActive && $daysUntilExpiry >= 0 && $daysUntilExpiry <= 30;
                        @endphp
                        <tr class="hover:bg-gray-50 transition duration-150"
                            x-show="filter === 'all' || 
                                    (filter === 'active' && {{ $isActive ? 'true' : 'false' }}) || 
                                    (filter === 'expired' && {{ $isExpired ? 'true' : 'false' }}) || 
                                    (filter === 'expiring' && expiringDays === 7 && {{ $isExpiring7 ? 'true' : 'false' }}) || 
                                    (filter === 'expiring' && expiringDays === 15 && {{ $isExpiring15 ? 'true' : 'false' }}) || 
                                    (filter === 'expiring' && expiringDays === 30 && {{ $isExpiring30 ? 'true' : 'false' }})">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-red-100 rounded-full flex items-center justify-center">
                                        <span class="text-red-600 font-bold text-lg">{{ strtoupper(substr(optional($subscription->user)->name ?? '—', 0, 1)) }}</span>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-semibold text-gray-900">{{ optional($subscription->user)->name ?? '—' }}</div>
                                        <div class="text-xs text-gray-500">ID: {{ $subscription->user_id ?? '—' }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ optional($subscription->plan)->name ?? '—' }}
                            </td>

                            <td class="px-6 py-4 text-center text-sm text-gray-700">
                                {{ optional($subscription->created_at)->format('M d, Y') ?? '—' }}
                            </td>

                            <td class="px-6 py-4 text-center text-sm text-gray-700">
                                {{ optional($subscription->valid_until)->format('M d, Y') ?? '—' }}
                            </td>

                            <td class="px-6 py-4 text-center text-sm text-gray-700">
                                {{ $subscription->remaining_sessions ?? 0 }} / {{ optional($subscription->plan)->sessions ?? '—' }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                @php $status = $subscription->status ?? 'inactive'; @endphp
                                <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-center space-x-3">
                                <a href="{{ route('admin.subscriptions.show', $subscription) }}" title="View" class="text-blue-600 hover:text-blue-900">
                                    <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7s-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                                <a href="{{ route('admin.subscriptions.edit', $subscription) }}" title="Edit" class="text-orange-600 hover:text-orange-900">
                                    <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                <form action="{{ route('admin.subscriptions.destroy', $subscription) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this subscription?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                                <h3 class="text-sm font-medium text-gray-900">No subscriptions found</h3>
                                <p class="text-sm text-gray-500 mt-1">Add subscriptions or upload in bulk to get started.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    </div>

    @if($subscriptions->hasPages())
        <div class="mt-6">
            {{ $subscriptions->links() }}
        </div>
    @endif

    <!-- Validity Extension Requests -->
    <div class="mt-10 bg-white shadow-md rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b bg-gradient-to-r from-orange-50 to-white flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-calendar-plus text-orange-600"></i>
                    Validity Extension Requests
                </h2>
                <p class="text-xs text-gray-500 mt-1">Review recently requested validity extensions.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Days Requested</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Plan</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Requested At</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Processed At</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Processed By</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Admin Notes</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($customTopUpRequests as $request)
                        @php
                            $statusBadge = match($request->status) {
                                'approved' => 'bg-green-100 text-green-700',
                                'rejected' => 'bg-red-100 text-red-700',
                                default => 'bg-yellow-100 text-yellow-700',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-800">
                                <div class="font-semibold">{{ optional($request->user)->name ?? '—' }}</div>
                                <div class="text-xs text-gray-500">{{ optional($request->user)->email ?? '—' }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-800">
                                <span class="font-semibold">{{ $request->custom_days }} days</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-800">
                                <div class="font-medium">{{ optional(optional($request->subscription)->plan)->name ?? '—' }}</div>
                                <div class="text-xs text-gray-500">Expires: {{ optional(optional($request->subscription)->valid_until)->format('d M Y') ?? '—' }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-800">{{ optional($request->requested_at)->format('d M Y, h:i A') ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800">{{ optional($request->processed_at)->format('d M Y, h:i A') ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800">{{ optional($request->processedBy)->name ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800 max-w-xs">{{ $request->admin_notes ?? '—' }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold rounded-full {{ $statusBadge }}">
                                    @if($request->status === 'approved')
                                        <i class="fas fa-check-circle"></i>
                                    @elseif($request->status === 'rejected')
                                        <i class="fas fa-times-circle"></i>
                                    @else
                                        <i class="fas fa-clock"></i>
                                    @endif
                                    {{ ucfirst($request->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-clipboard-list text-3xl text-gray-300 mb-3"></i>
                                <p>No validity extension requests found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customTopUpRequests->hasPages())
            <div class="px-6 py-4 border-t">
                {{ $customTopUpRequests->appends(request()->except('topups_page'))->links('pagination::tailwind') }}
            </div>
        @endif
    </div>
</div>
@endsection
