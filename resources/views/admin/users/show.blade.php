@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">{{ $user->name }}</h1>
                <p class="text-gray-600 mt-1">User Details & History</p>
            </div>
            <a href="{{ route('admin.users.index') }}" 
               class="text-red-600 hover:text-red-700 font-medium flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Back to Users</span>
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-4 mb-6 rounded-r-lg shadow-sm" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 mb-6 rounded-r-lg shadow-sm" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <p class="font-medium">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Subscription Details -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">Subscription Details</h2>
                </div>

                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Email</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $user->email }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Phone</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $user->phone ?? '—' }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Role</p>
                            <p class="text-lg font-semibold text-gray-900">{{ ucfirst($user->role) }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Status</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $user->isActive() ? 'Active' : 'Inactive' }}</p>
                        </div>

                        {{-- Active subscription summary --}}
                        <div>
                            <p class="text-sm text-gray-500">Active Plan</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $activeSubscription && $activeSubscription->plan ? $activeSubscription->plan->name : 'None' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Valid Until</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $stats['valid_until'] ? \Carbon\Carbon::parse($stats['valid_until'])->format('M d, Y') : '—' }}</p>
                        </div>
                    </div>

                    @if($activeSubscription)
                        <div class="pt-4 border-t border-gray-200">
                            <p class="text-sm text-gray-500 mb-2">Progress</p>
                            @php
                                $used = $stats['used_sessions'] ?? 0;
                                $remaining = $stats['remaining_sessions'] ?? 0;
                                $total = ($used + $remaining) ?: 1;
                                $percent = round(($used / $total) * 100);
                            @endphp

                            <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                                <div class="h-3 rounded-full bg-green-500" style="width: {{ $percent }}%"></div>
                            </div>
                            <div class="mt-2 text-sm text-gray-600">
                                <span class="font-semibold">{{ $used }}</span> used • <span class="font-semibold">{{ $remaining }}</span> remaining • <span class="font-semibold">{{ $percent }}%</span> used
                            </div>
                        </div>
                    @endif

                    <div class="pt-4 border-t border-gray-200 flex flex-wrap gap-3">
                        <a href="{{ route('admin.users.edit', $user) }}" 
                           class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.414 2.586a2 2 0 112.828 2.828L11.828 15H9v-2.828L18.414 2.586z"/>
                            </svg>
                            Edit User
                        </a>

                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg shadow transition">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11v6m4-6v6M9 7h6"/>
                                </svg>
                                Delete User
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Subscription History -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gradient-to-r from-orange-600 to-orange-700 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">Subscription History ({{ $subscriptionHistory->count() }})</h2>
                </div>

                <div class="p-6">
                    @if($subscriptionHistory->count() > 0)
                        <div class="space-y-3">
                            @foreach($subscriptionHistory as $s)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $s->plan->name ?? 'Plan #' . $s->plan_id }}</p>
                                        <p class="text-sm text-gray-600">
                                            {{ $s->created_at->format('M d, Y') }} • Sessions: {{ $s->remaining_sessions + ($s->sessions_used ?? 0) }} • Status: {{ ucfirst($s->status) }}
                                        </p>
                                    </div>
                                    <div class="text-right text-sm text-gray-500">
                                        <div>{{ $s->valid_until ? \Carbon\Carbon::parse($s->valid_until)->format('M d, Y') : '—' }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No subscription history</p>
                    @endif
                </div>
            </div>

            <!-- Attendance History -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">Attendance History ({{ $attendanceHistory->count() }})</h2>
                </div>

                <div class="p-6">
                    @if($attendanceHistory->count() > 0)
                        <div class="space-y-3">
                            @foreach($attendanceHistory as $a)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $a->zoomMeeting->topic ?? ('Meeting ID: ' . ($a->zoom_meeting_id ?? '—')) }}</p>
                                        <p class="text-sm text-gray-600">
                                            {{ $a->join_time ? \Carbon\Carbon::parse($a->join_time)->format('M d, Y h:i A') : '—' }}
                                            — Duration: {{ $a->duration ? $a->duration . ' mins' : '—' }}
                                        </p>
                                    </div>
                                    <div class="text-right text-sm text-gray-500">
                                        <div>{{ $a->zoom_meeting_id }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No attendance history</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Actions Sidebar -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gradient-to-r from-gray-700 to-gray-800 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">Actions</h2>
                </div>
                <div class="p-6 space-y-3">
                    <a href="{{ route('admin.users.edit', $user) }}" 
                       class="w-full inline-flex items-center justify-center px-4 py-3 bg-orange-600 hover:bg-orange-700 text-white rounded-lg shadow transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.414 2.586a2 2 0 112.828 2.828L11.828 15H9v-2.828L18.414 2.586z"/>
                        </svg>
                        Edit User
                    </a>

                    @if($activeSubscription)
                        <a href="{{ route('admin.subscriptions.edit', $activeSubscription) }}"
                           class="w-full inline-flex items-center justify-center px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">
                            Manage Subscriptions
                        </a>
                    @else
                        <a href="{{ route('admin.subscriptions.index') }}"
                           class="w-full inline-flex items-center justify-center px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">
                            Manage Subscriptions
                        </a>
                    @endif

                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full inline-flex items-center justify-center px-4 py-3 bg-red-600 hover:bg-red-700 text-white rounded-lg shadow transition">
                            Delete User
                        </button>
                    </form>
                </div>
            </div>

            <!-- User Stats -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">Statistics</h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="text-center">
                        <p class="text-3xl font-bold text-gray-900">{{ $attendanceHistory->count() }}</p>
                        <p class="text-sm text-gray-500">Total Sessions Attended</p>
                    </div>

                    <div class="pt-4 border-t border-gray-200">
                        <p class="text-sm text-gray-500">Remaining Sessions</p>
                        <p class="text-lg font-bold text-gray-900">{{ $stats['remaining_sessions'] ?? 0 }}</p>
                    </div>
                    <div class="pt-2 border-t border-gray-200">
                        <p class="text-sm text-gray-500">Valid Until</p>
                        <p class="text-lg font-bold text-gray-900">{{ $stats['valid_until'] ? \Carbon\Carbon::parse($stats['valid_until'])->format('M d, Y') : '—' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
