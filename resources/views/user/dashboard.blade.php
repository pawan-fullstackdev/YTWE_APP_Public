@extends('layouts.user')

@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    
    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-lg shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold">Welcome back, {{ Auth::user()->name }}! 🙏</h1>
                <p class="mt-2 text-red-100">Ready for your next yoga session?</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-om text-6xl text-white opacity-20"></i>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Current Plan Snapshot -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
            @php
                $currentPlan = optional($activeSubscription)->plan;
                $availableSessions = $activeSubscription->remaining_sessions ?? 0;
                $totalSessions = $currentPlan->sessions ?? 0;
                $validThrough = optional($activeSubscription)->valid_until;
            @endphp
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Current Plan</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $availableSessions }}
                        <span class="text-base font-semibold text-gray-500">of {{ $totalSessions > 0 ? $totalSessions : '—' }} sessions</span>
                    </p>
                </div>
                <div class="bg-red-100 rounded-full p-3">
                    <i class="fas fa-ticket-alt text-red-600 text-2xl"></i>
                </div>
            </div>
            <div class="mt-3 space-y-1 text-xs text-gray-500">
                <p class="uppercase tracking-wide font-semibold text-gray-600">
                    {{ $currentPlan ? $currentPlan->name : 'No Active Subscription' }}
                </p>
                @if($validThrough)
                    <p>Valid until {{ \Carbon\Carbon::parse($validThrough)->format('M d, Y') }}</p>
                @else
                    <p>Activate a plan to start booking sessions.</p>
                @endif
            </div>
        </div>

        <!-- Total Attended -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Attended</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_attended'] }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-3">{{ $stats['total_hours'] }} hours practiced</p>
        </div>

        <!-- This Month -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">This Month</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['this_month_attended'] }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-calendar-check text-blue-600 text-2xl"></i>
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-3">Sessions attended</p>
        </div>

        <!-- Attendance Rate -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Attendance Rate</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['attendance_rate'] }}%</p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <i class="fas fa-chart-line text-purple-600 text-2xl"></i>
                </div>
            </div>
            <div class="mt-3">
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-purple-600 h-2 rounded-full" style="width: {{ $stats['attendance_rate'] }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Upcoming Yoga Sessions -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-red-50 to-white border-b">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-800">
                        <i class="fas fa-spa text-red-600 mr-2"></i>
                        Upcoming Yoga Sessions
                    </h2>
                    <a href="{{ route('user.meetings.index') }}" class="text-sm text-red-600 hover:text-red-700 font-medium">
                        View All →
                    </a>
                </div>
            </div>
            <div class="p-6">
                @forelse($upcomingMeetings as $meeting)
                    <div class="flex items-start space-x-4 p-4 hover:bg-gray-50 rounded-lg transition mb-3 border border-gray-100">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-lg bg-red-100 flex items-center justify-center">
                                <i class="fas fa-spa text-red-600"></i>
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ $meeting->topic }}</p>
                            <p class="text-xs text-gray-500 mt-1">
                                <i class="far fa-calendar mr-1"></i>
                                {{ $meeting->start_time->format('M d, Y') }} at {{ $meeting->start_time->format('h:i A') }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                <i class="far fa-clock mr-1"></i>
                                {{ $meeting->duration }} minutes
                            </p>
                        </div>
                        @if($meeting->start_time->diffInMinutes(now()) <= 15 && $meeting->start_time->isFuture())
                            <a href="{{ $meeting->join_url }}" target="_blank" 
                               class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition">
                                <i class="fas fa-play mr-1"></i> Join Now
                            </a>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-12">
                        <i class="fas fa-calendar-times text-gray-300 text-5xl mb-4"></i>
                        <p class="text-gray-500">No upcoming yoga sessions</p>
                        <p class="text-sm text-gray-400 mt-2">New sessions will appear here</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Attendance -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-green-50 to-white border-b">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-800">
                        <i class="fas fa-history text-green-600 mr-2"></i>
                        Recent Attendance
                    </h2>
                    <a href="{{ route('user.attendance.index') }}" class="text-sm text-green-600 hover:text-green-700 font-medium">
                        View All →
                    </a>
                </div>
            </div>
            <div class="p-6">
                @forelse($recentAttendance as $attendance)
                    <div class="flex items-start space-x-4 p-4 hover:bg-gray-50 rounded-lg transition mb-3 border border-gray-100">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 rounded-lg {{ $attendance->status === 'joined' ? 'bg-green-100' : 'bg-gray-100' }} flex items-center justify-center">
                                <i class="fas {{ $attendance->status === 'joined' ? 'fa-check text-green-600' : 'fa-times text-gray-400' }}"></i>
                            </div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ $attendance->meeting->topic }}</p>
                            <p class="text-xs text-gray-500 mt-1">
                                <i class="far fa-calendar mr-1"></i>
                                {{ $attendance->join_time ? $attendance->join_time->format('M d, Y') : 'N/A' }}
                            </p>
                            @if($attendance->duration)
                                <p class="text-xs text-gray-500 mt-1">
                                    <i class="far fa-clock mr-1"></i>
                                    {{ $attendance->duration }} minutes
                                </p>
                            @endif
                        </div>
                        <span class="px-3 py-1 text-xs font-medium rounded-full {{ $attendance->status === 'joined' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                            {{ ucfirst($attendance->status) }}
                        </span>
                    </div>
                @empty
                    <div class="text-center py-12">
                        <i class="fas fa-clipboard-list text-gray-300 text-5xl mb-4"></i>
                        <p class="text-gray-500">No attendance records yet</p>
                        <p class="text-sm text-gray-400 mt-2">Attend meetings to see your history</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Subscription Status -->
    @if($activeSubscription)
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-800">
                    <i class="fas fa-crown text-yellow-500 mr-2"></i>
                    Active Subscription
                </h2>
                <a href="{{ route('user.subscription') }}" class="text-sm text-red-600 hover:text-red-700 font-medium">
                    Manage →
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="text-center p-4 bg-red-50 rounded-lg">
                    <p class="text-sm text-gray-600">Plan</p>
                    <p class="text-lg font-bold text-gray-900 mt-1">{{ $activeSubscription->plan->name }}</p>
                </div>
                <div class="text-center p-4 bg-blue-50 rounded-lg">
                    <p class="text-sm text-gray-600">Sessions Left</p>
                    <p class="text-lg font-bold text-gray-900 mt-1">{{ $activeSubscription->remaining_sessions }}</p>
                </div>
                <div class="text-center p-4 bg-green-50 rounded-lg">
                    <p class="text-sm text-gray-600">Valid Until</p>
                    <p class="text-lg font-bold text-gray-900 mt-1">{{ \Carbon\Carbon::parse($activeSubscription->valid_until)->format('M d, Y') }}</p>
                </div>
                <div class="text-center p-4 bg-purple-50 rounded-lg">
                    <p class="text-sm text-gray-600">Days Left</p>
                    <p class="text-lg font-bold text-gray-900 mt-1">{{ \Carbon\Carbon::parse($activeSubscription->valid_until)->diffInDays(now()) }}</p>
                </div>
            </div>
        </div>
    @else
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 rounded-r-lg">
            <div class="flex items-center">
                <i class="fas fa-exclamation-triangle text-yellow-600 text-2xl mr-4"></i>
                <div>
                    <h3 class="font-semibold text-yellow-900">No Active Subscription</h3>
                    <p class="text-sm text-yellow-700 mt-1">Subscribe to a plan to join yoga sessions</p>
                    <a href="{{ route('user.subscription') }}" class="inline-block mt-3 px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition text-sm font-medium">
                        View Plans
                    </a>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection
