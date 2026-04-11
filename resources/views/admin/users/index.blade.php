@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">

    <!-- Header -->
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Users</h1>
            <p class="text-gray-600 mt-1">Manage platform users, roles, and subscription plans</p>
        </div>

        <div class="flex space-x-4">
            <!-- Download Template -->
            <a href="{{ route('admin.users.download-template') }}"
               class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg shadow-md flex items-center space-x-2 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2m-5-8l-3 3-3-3m3 3V4" />
                </svg>
                <span>Download Template</span>
            </a>

            <!-- Bulk Upload -->
            <form action="{{ route('admin.users.import') }}" method="POST" enctype="multipart/form-data" id="bulkUploadForm">
                @csrf
                <label for="bulkFile" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg shadow-md flex items-center space-x-2 cursor-pointer transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Bulk Upload</span>
                    <input type="file" name="file" id="bulkFile" accept=".csv" class="hidden" onchange="document.getElementById('bulkUploadForm').submit();">
                </label>
            </form>

            <!-- Add User -->
            <a href="{{ route('admin.users.create') }}"
               class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg shadow-md flex items-center space-x-2 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Add User</span>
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

    <!-- Filter cards & controls -->
    <div class="space-y-6">
        @php
            $baseQuery = request()->except(['page', 'sort_by', 'sort_dir']);
            $isFiltered = $filterRole || $filterStatus || $filterPlan || $search;
            $highlightClasses = 'ring-2 ring-offset-2';
        @endphp
        <div class="grid grid-cols-1 gap-6 md:grid-cols-4">
            <a href="{{ route('admin.users.index') }}"
               class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500 hover:shadow-lg transition flex items-center justify-between {{ !$isFiltered ? $highlightClasses : '' }}">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Users</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $counts['total'] ?? 0 }}</p>
                </div>
                <div class="bg-red-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1z" />
                    </svg>
                </div>
            </a>

            @php
                $activeQuery = array_merge($baseQuery, ['filter_status' => 'active']);
                $instructorQuery = array_merge($baseQuery, ['filter_role' => 'instructor']);
                $adminQuery = array_merge($baseQuery, ['filter_role' => 'admin']);
            @endphp

            <a href="{{ route('admin.users.index', $activeQuery) }}"
               class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition flex items-center justify-between {{ ($filterStatus === 'active') ? $highlightClasses : '' }}">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Active Users</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $counts['active'] ?? 0 }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </a>

            <a href="{{ route('admin.users.index', $instructorQuery) }}"
               class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition flex items-center justify-between {{ ($filterRole === 'instructor') ? $highlightClasses : '' }}">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Instructors</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $counts['instructor'] ?? 0 }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zM12 14v7m0 0h9m-9 0H3" />
                    </svg>
                </div>
            </a>

            <a href="{{ route('admin.users.index', $adminQuery) }}"
               class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500 hover:shadow-lg transition flex items-center justify-between {{ ($filterRole === 'admin') ? $highlightClasses : '' }}">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Admins</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $counts['admin'] ?? 0 }}</p>
                </div>
                <div class="bg-orange-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
            </a>
        </div>

        <!-- Search & Filters -->
        <form method="GET" class="grid gap-3 md:grid-cols-6">
            <div class="md:col-span-1">
                <label for="search" class="sr-only">Search</label>
                <input type="text" id="search" name="search" value="{{ $search ?? '' }}"
                       placeholder="Search..."
                       class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
            <div>
                <label for="filter_role" class="sr-only">Role</label>
                <select id="filter_role" name="filter_role"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="">All Roles</option>
                    @foreach($roles as $roleOption)
                        <option value="{{ $roleOption }}" {{ $filterRole === $roleOption ? 'selected' : '' }}>{{ ucfirst($roleOption) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="filter_status" class="sr-only">Status</label>
                <select id="filter_status" name="filter_status"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="">All Statuses</option>
                    <option value="none" {{ $filterStatus === 'none' ? 'selected' : '' }}>No Subscription</option>
                    @foreach($statuses as $statusOption)
                        <option value="{{ $statusOption }}" {{ $filterStatus === $statusOption ? 'selected' : '' }}>{{ ucfirst($statusOption) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="filter_plan" class="sr-only">Plan</label>
                <select id="filter_plan" name="filter_plan"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="">All Plans</option>
                    <option value="none" {{ $filterPlan === 'none' ? 'selected' : '' }}>No Plan</option>
                    @foreach($plans as $planId => $planName)
                        <option value="{{ $planId }}" {{ (string) $filterPlan === (string) $planId ? 'selected' : '' }}>{{ $planName }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="per_page" class="sr-only">Rows</label>
                <select id="per_page" name="per_page" onchange="this.form.submit()"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10 per page</option>
                    <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25 per page</option>
                    <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50 per page</option>
                    <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100 per page</option>
                </select>
            </div>
            <div class="flex items-stretch gap-2">
                <input type="hidden" name="sort_by" value="{{ $sortBy ?? '' }}">
                <input type="hidden" name="sort_dir" value="{{ $sortDir ?? '' }}">
                <button type="submit" class="flex-1 rounded-lg bg-red-600 px-5 py-2 text-white shadow-md transition hover:bg-red-700">Apply</button>
                @if($isFiltered)
                    <a href="{{ route('admin.users.index', ['sort_by' => $sortBy, 'sort_dir' => $sortDir]) }}"
                       class="rounded-lg bg-gray-200 px-4 py-2 text-center text-sm text-gray-700 shadow transition hover:bg-gray-300">Clear</a>
                @endif
            </div>
        </form>

        <!-- Users Table -->
        <div class="overflow-hidden rounded-lg bg-white shadow-md">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            @php
                                $currentSort = $sortBy ?? 'name';
                                $currentDir = $sortDir ?? 'asc';
                            @endphp
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'name', 'sort_dir' => ($currentSort === 'name' && $currentDir === 'asc') ? 'desc' : 'asc']) }}" class="flex items-center gap-1 hover:text-red-600">
                                    User
                                    @if($currentSort === 'name')
                                        <span class="text-red-600">{{ $currentDir === 'asc' ? '↑' : '↓' }}</span>
                                    @else
                                        <span class="text-gray-400">↕</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'email', 'sort_dir' => ($currentSort === 'email' && $currentDir === 'asc') ? 'desc' : 'asc']) }}" class="flex items-center gap-1 hover:text-red-600">
                                    Email
                                    @if($currentSort === 'email')
                                        <span class="text-red-600">{{ $currentDir === 'asc' ? '↑' : '↓' }}</span>
                                    @else
                                        <span class="text-gray-400">↕</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'role', 'sort_dir' => ($currentSort === 'role' && $currentDir === 'asc') ? 'desc' : 'asc']) }}" class="flex items-center justify-center gap-1 hover:text-red-600">
                                    Role
                                    @if($currentSort === 'role')
                                        <span class="text-red-600">{{ $currentDir === 'asc' ? '↑' : '↓' }}</span>
                                    @else
                                        <span class="text-gray-400">↕</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'plan', 'sort_dir' => ($currentSort === 'plan' && $currentDir === 'asc') ? 'desc' : 'asc']) }}" class="flex items-center justify-center gap-1 hover:text-red-600">
                                    Plan
                                    @if($currentSort === 'plan')
                                        <span class="text-red-600">{{ $currentDir === 'asc' ? '↑' : '↓' }}</span>
                                    @else
                                        <span class="text-gray-400">↕</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'status', 'sort_dir' => ($currentSort === 'status' && $currentDir === 'asc') ? 'desc' : 'asc']) }}" class="flex items-center justify-center gap-1 hover:text-red-600">
                                    Status
                                    @if($currentSort === 'status')
                                        <span class="text-red-600">{{ $currentDir === 'asc' ? '↑' : '↓' }}</span>
                                    @else
                                        <span class="text-gray-400">↕</span>
                                    @endif
                                </a>
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($users as $user)
                            @php
                                $hasActiveSubscription = $user->subscriptions->first() && $user->subscriptions->first()->status === 'active';
                                $isInstructor = $user->role === 'instructor';
                                $isAdmin = $user->role === 'admin';
                            @endphp
                            <tr class="transition duration-150 hover:bg-gray-50"
                                x-show="filter === 'all' || 
                                        (filter === 'active' && {{ $hasActiveSubscription ? 'true' : 'false' }}) || 
                                        (filter === 'instructor' && {{ $isInstructor ? 'true' : 'false' }}) || 
                                        (filter === 'admin' && {{ $isAdmin ? 'true' : 'false' }})">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-red-100">
                                            <span class="text-lg font-bold text-red-600">{{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}</span>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-semibold text-gray-900">{{ $user->name }}</div>
                                            <div class="text-xs text-gray-500">ID: {{ $user->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $user->email }}</td>
                                <td class="px-6 py-4 text-center text-sm capitalize text-gray-800">{{ $user->role }}</td>
                                <td class="px-6 py-4 text-center text-sm text-gray-600">
                                    @php
                                        // Find the truly active subscription using the model's logic
                                        $activeSub = $user->subscriptions->first(fn($sub) => $sub->status === 'active');
                                        $displayPlan = $activeSub ? (optional($activeSub->plan)->name ?? 'Plan') : ($user->latest_plan_name ?? '—');
                                    @endphp
                                    {{ $displayPlan }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        // Status logic: "Active" if any vald sub exists, otherwise "Expired"
                                        $statusLabel = $activeSub ? 'Active' : 'Expired';
                                        $statusColor = $activeSub ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700';
                                    @endphp
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusColor }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-3">
                                        <a href="{{ route('admin.users.show', $user) }}" title="View" class="text-blue-600 transition hover:text-blue-900">
                                            <svg class="inline h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7s-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('admin.users.edit', $user) }}" title="Edit" class="text-orange-600 transition hover:text-orange-900">
                                            <svg class="inline h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 transition hover:text-red-900">
                                                <svg class="inline h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    <svg class="mx-auto mb-3 h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                    </svg>
                                    <h3 class="text-sm font-medium text-gray-900">No users found</h3>
                                    <p class="mt-1 text-sm text-gray-500">Add a user or upload in bulk to get started.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if($users->hasPages())
        <div class="mt-6">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
