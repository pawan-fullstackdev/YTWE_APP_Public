@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Plans</h1>
                <p class="text-gray-600 mt-1">Manage your yoga class subscription plans</p>
            </div>
            <a href="{{ route('admin.plans.create') }}" 
               class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg shadow-md transition duration-150 flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Create New Plan</span>
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-4 mb-6 rounded-r-lg shadow-sm" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" 
                          d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 
                             7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 
                             0l4-4z" clip-rule="evenodd" />
                </svg>
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 mb-6 rounded-r-lg shadow-sm" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" 
                          d="M10 18a8 8 0 100-16 8 8 0 000 
                             16zM8.707 7.293a1 1 0 00-1.414 
                             1.414L8.586 10l-1.293 1.293a1 1 
                             0 101.414 1.414L10 11.414l1.293 
                             1.293a1 1 0 001.414-1.414L11.414 
                             10l1.293-1.293a1 1 0 00-1.414-1.414L10 
                             8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
                <p class="font-medium">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Total Plans -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Plans</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $plans->total() }}</p>
                </div>
                <div class="bg-red-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Most Popular -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Most Popular</p>
                    <p class="text-lg font-bold text-gray-800 mt-2">
                        @if(config('app.demo_mode')) Standard Plan @else {{ optional($plans->sortByDesc('subscriptions_count')->first())->name ?? '-' }} @endif
                    </p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v8m-4-4h8" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Average Price -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Average Price</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">
                        @if(config('app.demo_mode')) ***** @else ₹{{ number_format($plans->avg('price') ?? 0, 2) }} @endif
                    </p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M12 8c1.657 0 3 1.343 3 3v5a3 3 0 11-6 0v-5c0-1.657 1.343-3 3-3z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Revenue (approx)</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">
                        @if(config('app.demo_mode')) ***** @else ₹{{ number_format($plans->sum('price') ?? 0, 2) }} @endif
                    </p>
                </div>
                <div class="bg-orange-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M12 8v8m-4-4h8M4 12a8 8 0 1116 0 8 8 0 01-16 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Plans Table -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        @php
                            $currentSort = $sortColumn ?? 'name';
                            $currentDir = $sortDirection ?? 'asc';
                        @endphp
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'name', 'direction' => ($currentSort === 'name' && $currentDir === 'asc') ? 'desc' : 'asc']) }}" class="flex items-center gap-1 hover:text-red-600">
                                Plan Name
                                @if($currentSort === 'name')
                                    <span class="text-red-600">{{ $currentDir === 'asc' ? '↑' : '↓' }}</span>
                                @else
                                    <span class="text-gray-400">↕</span>
                                @endif
                            </a>
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'sessions', 'direction' => ($currentSort === 'sessions' && $currentDir === 'asc') ? 'desc' : 'asc']) }}" class="flex items-center justify-center gap-1 hover:text-red-600">
                                Sessions
                                @if($currentSort === 'sessions')
                                    <span class="text-red-600">{{ $currentDir === 'asc' ? '↑' : '↓' }}</span>
                                @else
                                    <span class="text-gray-400">↕</span>
                                @endif
                            </a>
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'validity_days', 'direction' => ($currentSort === 'validity_days' && $currentDir === 'asc') ? 'desc' : 'asc']) }}" class="flex items-center justify-center gap-1 hover:text-red-600">
                                Validity (days)
                                @if($currentSort === 'validity_days')
                                    <span class="text-red-600">{{ $currentDir === 'asc' ? '↑' : '↓' }}</span>
                                @else
                                    <span class="text-gray-400">↕</span>
                                @endif
                            </a>
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <a href="{{ request()->fullUrlWithQuery(['sort' => 'price', 'direction' => ($currentSort === 'price' && $currentDir === 'asc') ? 'desc' : 'asc']) }}" class="flex items-center justify-center gap-1 hover:text-red-600">
                                Price
                                @if($currentSort === 'price')
                                    <span class="text-red-600">{{ $currentDir === 'asc' ? '↑' : '↓' }}</span>
                                @else
                                    <span class="text-gray-400">↕</span>
                                @endif
                            </a>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Recommended For</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($plans as $plan)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 font-medium text-gray-900">
                                @if(config('app.demo_mode')) Yoga Class Plan #{{ $plan->id }} @else {{ $plan->name }} @endif
                            </td>
                            <td class="px-6 py-4 text-center">{{ $plan->sessions }}</td>
                            <td class="px-6 py-4 text-center">
                                @if(config('app.demo_mode')) *** @else {{ $plan->validity_days }} @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if(config('app.demo_mode')) ***** @else ₹{{ number_format($plan->price, 2) }} @endif
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $plan->recommended_for ?? '-' }}</td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="{{ route('admin.plans.edit', $plan) }}" 
                                       class="text-orange-600 hover:text-orange-900 transition" title="Edit">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 
                                                  2h11a2 2 0 002-2v-5m-1.414-9.414a2 
                                                  2 0 112.828 2.828L11.828 15H9v-2.828
                                                  l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.plans.destroy', $plan) }}" method="POST" class="inline" 
                                          onsubmit="return confirm('Are you sure you want to delete this plan?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 transition" title="Delete">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                      d="M19 7l-.867 12.142A2 2 0 0116.138 
                                                      21H7.862a2 2 0 01-1.995-1.858L5 
                                                      7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4
                                                      a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No plans found</h3>
                                <p class="mt-1 text-sm text-gray-500">Start by creating a new plan.</p>
                                <div class="mt-6">
                                    <a href="{{ route('admin.plans.create') }}" 
                                       class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700">
                                        <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                        Create Plan
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($plans->hasPages())
        <div class="mt-6">
            {{ $plans->links() }}
        </div>
    @endif
</div>
@endsection
