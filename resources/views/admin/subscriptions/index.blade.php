@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">

    <!-- Header -->
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Subscriptions</h1>
            <p class="text-gray-600 mt-1">Manage user subscriptions, plans, and validity</p>
        </div>
        <div class="flex space-x-4">
            <!-- Export Button -->
            @if(Route::has('admin.subscriptions.export'))
            <a href="{{ route('admin.subscriptions.export', request()->query()) }}"
               class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg shadow-md flex items-center space-x-2 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2m-5-8l-3 3-3-3m3 3V4" />
                </svg>
                <span>Export</span>
            </a>
            @endif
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

    <!-- Filter cards & controls -->
    <div class="space-y-6">
        @php
            $baseQuery = request()->except(['page', 'sort', 'direction']);
            $isFiltered = request('plan_id') || request('status') || request('search') || request('expiring') || request('expiry_filter') || request('valid_from') || request('valid_until');
            $highlightClasses = 'ring-2 ring-offset-2';
        @endphp

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-4">
            <a href="{{ route('admin.subscriptions.index') }}"
               class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500 hover:shadow-lg transition flex items-center justify-between {{ !$isFiltered ? $highlightClasses : '' }}">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Subscriptions</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $subscriptions->total() }}</p>
                </div>
                <div class="bg-red-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
            </a>

            <a href="{{ route('admin.subscriptions.index', ['status' => 'active']) }}"
               class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition flex items-center justify-between {{ request('status') === 'active' ? $highlightClasses : '' }}">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Active</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ \App\Models\Subscription::where('status', 'active')->count() }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </a>

            <a href="{{ route('admin.subscriptions.index', ['expiring' => 7]) }}"
               class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500 hover:shadow-lg transition flex items-center justify-between {{ request('expiring') == '7' ? $highlightClasses : '' }}">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Expiring Soon (7 days)</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ \App\Models\Subscription::where('status', 'active')->whereDate('valid_until', '<=', now()->addDays(7))->whereDate('valid_until', '>=', now())->count() }}</p>
                </div>
                <div class="bg-orange-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </a>

            <a href="{{ route('admin.subscriptions.index', ['status' => 'expired']) }}"
               class="bg-white rounded-lg shadow-md p-6 border-l-4 border-gray-500 hover:shadow-lg transition flex items-center justify-between {{ request('status') === 'expired' ? $highlightClasses : '' }}">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Expired</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ \App\Models\Subscription::where('status', 'expired')->count() }}</p>
                </div>
                <div class="bg-gray-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </a>
        </div>

        <!-- Search & Filters -->
        <form method="GET" class="grid gap-3 md:grid-cols-7">
            <!-- Preserve sort -->
            @if(request('sort'))
                <input type="hidden" name="sort" value="{{ request('sort') }}">
                <input type="hidden" name="direction" value="{{ request('direction') }}">
            @endif

            <div class="md:col-span-2">
                <label for="search" class="sr-only">Search</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}"
                       placeholder="Search by name or email..."
                       class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
            <div>
                <label for="plan_id" class="sr-only">Plan</label>
                <select id="plan_id" name="plan_id"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="">All Plans</option>
                    @foreach(\App\Models\Plan::all() as $plan)
                        <option value="{{ $plan->id }}" {{ request('plan_id') == $plan->id ? 'selected' : '' }}>{{ $plan->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status" class="sr-only">Status</label>
                <select id="status" name="status"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
            </div>
            <div>
                <label for="expiry_filter" class="sr-only">Expiration</label>
                <select id="expiry_filter" name="expiry_filter"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="">All Expiration</option>
                    <optgroup label="Expiring Soon">
                        <option value="today" {{ request('expiry_filter') === 'today' ? 'selected' : '' }}>Expiring Today</option>
                        <option value="2days" {{ request('expiry_filter') === '2days' ? 'selected' : '' }}>Expiring in 2 Days</option>
                        <option value="week" {{ request('expiry_filter') === 'week' ? 'selected' : '' }}>Expiring This Week</option>
                        <option value="month" {{ request('expiry_filter') === 'month' ? 'selected' : '' }}>Expiring This Month</option>
                    </optgroup>
                    <optgroup label="Already Expired">
                        <option value="expired" {{ request('expiry_filter') === 'expired' ? 'selected' : '' }}>Expired (All)</option>
                        <option value="expired_5days" {{ request('expiry_filter') === 'expired_5days' ? 'selected' : '' }}>Expired 5 Days Ago</option>
                        <option value="expired_week" {{ request('expiry_filter') === 'expired_week' ? 'selected' : '' }}>Expired Week Ago</option>
                    </optgroup>
                </select>
            </div>
            <div>
                <label for="per_page" class="sr-only">Per Page</label>
                <select id="per_page" name="per_page"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500"
                        onchange="this.form.submit()">
                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10 per page</option>
                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per page</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per page</option>
                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 per page</option>
                </select>
            </div>
            <div class="flex items-stretch gap-2">
                <button type="submit" class="flex-1 rounded-lg bg-red-600 px-5 py-2 text-white shadow-md transition hover:bg-red-700">Apply</button>
                @if($isFiltered)
                    <a href="{{ route('admin.subscriptions.index') }}"
                       class="rounded-lg bg-gray-200 px-4 py-2 text-center text-sm text-gray-700 shadow transition hover:bg-gray-300">Clear</a>
                @endif
            </div>
        </form>

        <!-- Subscriptions Table -->
        <div class="overflow-hidden rounded-lg bg-white shadow-md">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            @php
                                $sortColumn = request('sort', 'created_at');
                                $sortDirection = request('direction', 'desc');
                                $nextDirection = $sortDirection === 'asc' ? 'desc' : 'asc';
                            @endphp
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'user_name', 'direction' => $sortColumn === 'user_name' ? $nextDirection : 'asc']) }}" class="flex items-center gap-1 hover:text-red-600">
                                    User
                                    @if($sortColumn === 'user_name')
                                        <span class="text-red-600">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                    @else
                                        <span class="text-gray-400">↕</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'plan_name', 'direction' => $sortColumn === 'plan_name' ? $nextDirection : 'asc']) }}" class="flex items-center gap-1 hover:text-red-600">
                                    Plan
                                    @if($sortColumn === 'plan_name')
                                        <span class="text-red-600">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                    @else
                                        <span class="text-gray-400">↕</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'created_at', 'direction' => $sortColumn === 'created_at' ? $nextDirection : 'desc']) }}" class="flex items-center justify-center gap-1 hover:text-red-600">
                                    Start Date
                                    @if($sortColumn === 'created_at')
                                        <span class="text-red-600">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                    @else
                                        <span class="text-gray-400">↕</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'valid_until', 'direction' => $sortColumn === 'valid_until' ? $nextDirection : 'asc']) }}" class="flex items-center justify-center gap-1 hover:text-red-600">
                                    Valid Until
                                    @if($sortColumn === 'valid_until')
                                        <span class="text-red-600">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                    @else
                                        <span class="text-gray-400">↕</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'remaining_sessions', 'direction' => $sortColumn === 'remaining_sessions' ? $nextDirection : 'desc']) }}" class="flex items-center justify-center gap-1 hover:text-red-600">
                                    Sessions
                                    @if($sortColumn === 'remaining_sessions')
                                        <span class="text-red-600">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                    @else
                                        <span class="text-gray-400">↕</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <a href="{{ request()->fullUrlWithQuery(['sort' => 'status', 'direction' => $sortColumn === 'status' ? $nextDirection : 'asc']) }}" class="flex items-center justify-center gap-1 hover:text-red-600">
                                    Status
                                    @if($sortColumn === 'status')
                                        <span class="text-red-600">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                    @else
                                        <span class="text-gray-400">↕</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($subscriptions as $subscription)
                            <tr class="transition duration-150 hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-red-100">
                                            <span class="text-lg font-bold text-red-600">{{ strtoupper(substr($subscription->user->name ?? 'U', 0, 1)) }}</span>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-semibold text-gray-900">{{ optional($subscription->user)->name ?? 'User' }}</div>
                                            <div class="text-xs text-gray-500">{{ optional($subscription->user)->email ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold 
                                        {{ match($subscription->plan_id) {
                                            1 => 'bg-green-100 text-green-700',
                                            2 => 'bg-blue-100 text-blue-700',
                                            3 => 'bg-purple-100 text-purple-700',
                                            default => 'bg-gray-100 text-gray-700'
                                        } }}">
                                        {{ optional($subscription->plan)->name ?? 'Plan' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center text-sm text-gray-600">
                                    {{ $subscription->created_at ? $subscription->created_at->format('M d, Y') : '-' }}
                                </td>
                                <td class="px-6 py-4 text-center text-sm text-gray-600">
                                    {{ $subscription->valid_until ? \Carbon\Carbon::parse($subscription->valid_until)->format('M d, Y') : '-' }}
                                    @if($subscription->status === 'active' && $subscription->valid_until && \Carbon\Carbon::parse($subscription->valid_until)->lte(now()->addDays(7)) && \Carbon\Carbon::parse($subscription->valid_until)->gte(now()))
                                        <span class="ml-1 text-xs text-orange-600">(soon)</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center text-sm font-medium text-gray-800">
                                    {{ $subscription->remaining_sessions ?? 0 }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold 
                                        {{ $subscription->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                        {{ ucfirst($subscription->status ?? 'Active') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-3">
                                        @if(Route::has('admin.subscriptions.show'))
                                        <a href="{{ route('admin.subscriptions.show', $subscription) }}" title="View" class="text-blue-600 transition hover:text-blue-900">
                                            <svg class="inline h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7s-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        @endif
                                        <a href="{{ route('admin.subscriptions.edit', $subscription) }}" title="Edit" class="text-orange-600 transition hover:text-orange-900">
                                            <svg class="inline h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        @if(Route::has('admin.subscriptions.destroy'))
                                        <form action="{{ route('admin.subscriptions.destroy', $subscription) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this subscription?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Delete" class="text-red-600 transition hover:text-red-900">
                                                <svg class="inline h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    <svg class="mx-auto mb-3 h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                    </svg>
                                    <h3 class="text-sm font-medium text-gray-900">No subscriptions found</h3>
                                    <p class="mt-1 text-sm text-gray-500">Try adjusting your filters.</p>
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
            {{ $subscriptions->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
