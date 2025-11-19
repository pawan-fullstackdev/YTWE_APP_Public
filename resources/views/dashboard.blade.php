@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-lg shadow-lg p-8 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-4xl font-bold flex items-center">
                    <i class="fas fa-chart-line mr-3"></i>
                    Admin Dashboard
                </h1>
                <p class="mt-2 text-red-100">Welcome back, {{ Auth::user()->name }}! Here's your business overview</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-spa text-6xl text-white opacity-20"></i>
            </div>
        </div>
    </div>

    @php
        // Business Metrics
        $totalUsers = \App\Models\User::where('role', 'user')->count();
        $activeSubscriptions = \App\Models\Subscription::where('status', 'active')
            ->where('valid_until', '>=', now())
            ->where('remaining_sessions', '>', 0)
            ->count();
        $totalRevenue = \App\Models\Subscription::join('plans', 'subscriptions.plan_id', '=', 'plans.id')
            ->sum('plans.price');
        $pendingRequests = \App\Models\PlanRequest::where('status', 'pending')->count();
        
        // Zoom Meetings
        $totalMeetings = \App\Models\ZoomMeeting::count();
        $upcomingMeetings = \App\Models\ZoomMeeting::where('start_time', '>', now())->count();
        $todayMeetings = \App\Models\ZoomMeeting::whereDate('start_time', today())->count();
        
        // Attendance Stats
        $totalAttendance = \App\Models\MeetingAttendance::where('status', 'joined')->count();
        $thisMonthAttendance = \App\Models\MeetingAttendance::where('status', 'joined')
            ->whereMonth('join_time', now()->month)
            ->count();
        
        // Chart Data - Last 7 days
        $last7Days = collect();
        for($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = \App\Models\MeetingAttendance::where('status', 'joined')
                ->whereDate('join_time', $date)
                ->count();
            $last7Days->push([
                'date' => $date->format('M d'),
                'count' => $count
            ]);
        }
        
        // Chart Data - Last 30 days
        $last30Days = collect();
        for($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = \App\Models\MeetingAttendance::where('status', 'joined')
                ->whereDate('join_time', $date)
                ->count();
            $last30Days->push([
                'date' => $date->format('M d'),
                'count' => $count
            ]);
        }
        
        // Chart Data - Last 90 days
        $last90Days = collect();
        for($i = 89; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = \App\Models\MeetingAttendance::where('status', 'joined')
                ->whereDate('join_time', $date)
                ->count();
            $last90Days->push([
                'date' => $date->format('M d'),
                'count' => $count
            ]);
        }
        
        // Recent Meetings with Attendance
        $recentMeetingsWithAttendance = \App\Models\ZoomMeeting::withCount([
            'attendances as attended_count' => function($q) {
                $q->where('status', 'joined');
            }
        ])
        ->where('start_time', '<', now())
        ->orderBy('start_time', 'desc')
        ->take(5)
        ->get();
    @endphp

    <!-- Key Business Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Users -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Users</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalUsers }}</p>
                    <p class="text-xs text-green-600 mt-1 flex items-center">
                        <i class="fas fa-arrow-up mr-1"></i> Registered members
                    </p>
                </div>
                <div class="bg-blue-100 rounded-full p-4">
                    <i class="fas fa-users text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Active Subscriptions -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Active Subscriptions</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $activeSubscriptions }}</p>
                    <p class="text-xs text-gray-400 mt-1">Currently active plans</p>
                </div>
                <div class="bg-green-100 rounded-full p-4">
                    <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Revenue</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">₹{{ number_format($totalRevenue, 0) }}</p>
                    <p class="text-xs text-gray-400 mt-1">From all subscriptions</p>
                </div>
                <div class="bg-purple-100 rounded-full p-4">
                    <i class="fas fa-rupee-sign text-purple-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Pending Requests -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Pending Requests</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $pendingRequests }}</p>
                    <p class="text-xs text-orange-600 mt-1 flex items-center">
                        <i class="fas fa-exclamation-circle mr-1"></i> Needs attention
                    </p>
                </div>
                <div class="bg-orange-100 rounded-full p-4">
                    <i class="fas fa-clock text-orange-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Trend & Recent Subscriptions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Attendance Trend Chart -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-chart-line text-blue-600 mr-2"></i>
                    Attendance Trend
                </h3>
                <!-- Period Tabs -->
                <div class="flex space-x-2" x-data="{ period: '7days' }">
                    <button @click="period = '7days'" 
                            :class="period === '7days' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'"
                            class="px-3 py-1 rounded text-xs font-medium transition">
                        7 Days
                    </button>
                    <button @click="period = '1month'" 
                            :class="period === '1month' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'"
                            class="px-3 py-1 rounded text-xs font-medium transition">
                        1 Month
                    </button>
                    <button @click="period = '3months'" 
                            :class="period === '3months' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'"
                            class="px-3 py-1 rounded text-xs font-medium transition">
                        3 Months
                    </button>
                </div>
            </div>
            
            <div x-data="{ period: '7days' }">
                <!-- 7 Days Chart -->
                <div x-show="period === '7days'" class="relative h-48">
                    @php $maxCount = $last7Days->max('count') ?: 1; @endphp
                    <div class="flex items-end justify-between h-full space-x-1">
                        @foreach($last7Days as $day)
                            @php $height = $maxCount > 0 ? ($day['count'] / $maxCount) * 100 : 0; @endphp
                            <div class="flex-1 flex flex-col items-center">
                                <div class="w-full bg-gradient-to-t from-blue-500 to-blue-400 rounded-t-lg hover:from-blue-600 hover:to-blue-500 transition-all cursor-pointer relative group" 
                                     style="height: {{ max($height, 5) }}%">
                                    <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-gray-800 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-10">
                                        {{ $day['count'] }}
                                    </div>
                                </div>
                                <p class="text-xs text-gray-600 mt-2 font-medium">{{ $day['date'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- 1 Month Chart -->
                <div x-show="period === '1month'" class="relative h-48">
                    @php $maxCount = $last30Days->max('count') ?: 1; @endphp
                    <div class="flex items-end justify-between h-full space-x-0.5">
                        @foreach($last30Days as $index => $day)
                            @if($index % 3 === 0)
                                @php $height = $maxCount > 0 ? ($day['count'] / $maxCount) * 100 : 0; @endphp
                                <div class="flex-1 flex flex-col items-center">
                                    <div class="w-full bg-gradient-to-t from-green-500 to-green-400 rounded-t-lg hover:from-green-600 hover:to-green-500 transition-all cursor-pointer relative group" 
                                         style="height: {{ max($height, 5) }}%">
                                        <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-gray-800 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-10">
                                            {{ $day['count'] }}
                                        </div>
                                    </div>
                                    @if($index % 6 === 0)
                                        <p class="text-xs text-gray-600 mt-2 font-medium">{{ $day['date'] }}</p>
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- 3 Months Chart -->
                <div x-show="period === '3months'" class="relative h-48">
                    @php $maxCount = $last90Days->max('count') ?: 1; @endphp
                    <div class="flex items-end justify-between h-full space-x-0.5">
                        @foreach($last90Days as $index => $day)
                            @if($index % 7 === 0)
                                @php $height = $maxCount > 0 ? ($day['count'] / $maxCount) * 100 : 0; @endphp
                                <div class="flex-1 flex flex-col items-center">
                                    <div class="w-full bg-gradient-to-t from-purple-500 to-purple-400 rounded-t-lg hover:from-purple-600 hover:to-purple-500 transition-all cursor-pointer relative group" 
                                         style="height: {{ max($height, 5) }}%">
                                        <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-gray-800 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-10">
                                            {{ $day['count'] }}
                                        </div>
                                    </div>
                                    @if($index % 14 === 0)
                                        <p class="text-xs text-gray-600 mt-2 font-medium">{{ $day['date'] }}</p>
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Subscriptions -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-check-circle text-green-600 mr-2"></i>
                    Recent Subscriptions
                </h3>
                <a href="{{ route('admin.subscriptions.index') }}" class="text-red-500 hover:text-red-600 text-sm font-medium">View All →</a>
            </div>
            <div class="space-y-3">
                @php
                    $recentSubscriptions = \App\Models\Subscription::with(['user', 'plan'])
                        ->orderBy('created_at', 'desc')
                        ->take(3)
                        ->get();
                @endphp

                @forelse($recentSubscriptions as $subscription)
                    <div class="flex items-center justify-between p-3 border-l-4 border-green-500 bg-gray-50 rounded hover:bg-gray-100 transition">
                        <div class="flex-1">
                            <p class="font-medium text-gray-800">{{ $subscription->user->name }}</p>
                            <p class="text-sm text-gray-600">{{ $subscription->plan->name }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $subscription->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="text-right">
                            <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded-full">
                                {{ $subscription->remaining_sessions }} left
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-inbox text-gray-300 text-4xl mb-2"></i>
                        <p>No subscriptions yet</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Zoom Meetings Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Total Meetings</h3>
                <i class="fas fa-video text-blue-500 text-xl"></i>
            </div>
            <p class="text-4xl font-bold text-blue-600">{{ $totalMeetings }}</p>
            <p class="text-sm text-gray-500 mt-2">All time meetings</p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Upcoming</h3>
                <i class="fas fa-calendar-check text-green-500 text-xl"></i>
            </div>
            <p class="text-4xl font-bold text-green-600">{{ $upcomingMeetings }}</p>
            <p class="text-sm text-gray-500 mt-2">Scheduled sessions</p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Today's Sessions</h3>
                <i class="fas fa-calendar-day text-red-500 text-xl"></i>
            </div>
            <p class="text-4xl font-bold text-red-600">{{ $todayMeetings }}</p>
            <p class="text-sm text-gray-500 mt-2">Happening today</p>
        </div>
    </div>

    <!-- Quick Actions & Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-bolt text-yellow-500 mr-2"></i>
                Quick Actions
            </h3>
            <div class="space-y-3">
                <a href="{{ route('admin.zoom-meetings.create') }}" class="flex items-center p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition duration-150">
                    <div class="bg-blue-600 rounded-lg p-2 mr-3">
                        <i class="fas fa-video text-white"></i>
                    </div>
                    <span class="text-gray-700 font-medium">Create Zoom Meeting</span>
                </a>

                <a href="{{ route('admin.subscriptions.create') }}" class="flex items-center p-3 bg-green-50 hover:bg-green-100 rounded-lg transition duration-150">
                    <div class="bg-green-600 rounded-lg p-2 mr-3">
                        <i class="fas fa-plus-circle text-white"></i>
                    </div>
                    <span class="text-gray-700 font-medium">Add Subscription</span>
                </a>

                <a href="{{ route('admin.users.create') }}" class="flex items-center p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition duration-150">
                    <div class="bg-purple-600 rounded-lg p-2 mr-3">
                        <i class="fas fa-user-plus text-white"></i>
                    </div>
                    <span class="text-gray-700 font-medium">Add New User</span>
                </a>

                <a href="{{ route('admin.plans.index') }}" class="flex items-center p-3 bg-orange-50 hover:bg-orange-100 rounded-lg transition duration-150">
                    <div class="bg-orange-600 rounded-lg p-2 mr-3">
                        <i class="fas fa-tags text-white"></i>
                    </div>
                    <span class="text-gray-700 font-medium">Manage Plans</span>
                </a>

                <form method="POST" action="{{ route('admin.maintenance.clear-cache') }}" class="flex">
                    @csrf
                    <button type="submit" class="w-full flex items-center p-3 bg-gray-50 hover:bg-gray-100 rounded-lg transition duration-150">
                        <div class="bg-gray-700 rounded-lg p-2 mr-3">
                            <i class="fas fa-broom text-white"></i>
                        </div>
                        <span class="text-gray-700 font-medium">Clear Application Cache</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Upcoming Zoom Meetings -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-video text-blue-600 mr-2"></i>
                    Upcoming Zoom Meetings
                </h3>
                <a href="{{ route('admin.zoom-meetings.index') }}" class="text-red-500 hover:text-red-600 text-sm font-medium">View All →</a>
            </div>
            <div class="space-y-3">
                @php
                    $upcomingZoomMeetings = \App\Models\ZoomMeeting::where('start_time', '>', now())
                        ->orderBy('start_time')
                        ->take(5)
                        ->get();
                @endphp

                @forelse($upcomingZoomMeetings as $meeting)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-150 border-l-4 border-blue-500">
                        <div class="flex items-center flex-1">
                            <div class="bg-blue-100 text-blue-600 rounded-lg p-3 mr-4">
                                <i class="fas fa-video text-xl"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-800">{{ $meeting->topic }}</h4>
                                <p class="text-sm text-gray-600">ID: {{ $meeting->meeting_id }}</p>
                            </div>
                        </div>
                        <div class="text-right ml-4">
                            <p class="text-sm font-medium text-gray-800">{{ $meeting->start_time->format('M d, Y') }}</p>
                            <p class="text-xs text-gray-500">{{ $meeting->start_time->format('h:i A') }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 text-gray-500">
                        <i class="fas fa-video text-gray-300 text-5xl mb-4"></i>
                        <p class="font-medium">No upcoming meetings</p>
                        <a href="{{ route('admin.zoom-meetings.create') }}" class="text-red-500 hover:text-red-600 mt-2 inline-block">Create your first meeting →</a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Pending Plan Requests & Meeting-wise Attendance -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pending Plan Requests -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-clock text-orange-600 mr-2"></i>
                    Pending Plan Requests
                </h3>
                <span class="bg-orange-100 text-orange-800 text-xs font-semibold px-3 py-1 rounded-full">
                    {{ $pendingRequests }}
                </span>
            </div>
            <div class="space-y-3">
                @php
                    $planRequests = \App\Models\PlanRequest::with(['user', 'plan'])
                        ->where('status', 'pending')
                        ->orderBy('created_at', 'desc')
                        ->take(5)
                        ->get();
                @endphp

                @forelse($planRequests as $request)
                    <div class="flex items-center justify-between p-3 border-l-4 border-orange-500 bg-gray-50 rounded hover:bg-gray-100 transition">
                        <div class="flex-1">
                            <p class="font-medium text-gray-800">{{ $request->user->name }}</p>
                            <p class="text-sm text-gray-600">{{ $request->plan->name }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $request->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="bg-orange-100 text-orange-800 text-xs font-semibold px-3 py-1 rounded-full">
                            Pending
                        </span>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-check-double text-gray-300 text-4xl mb-2"></i>
                        <p>No pending requests</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Meeting-wise Attendance -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-user-check text-blue-600 mr-2"></i>
                    Meeting-wise Attendance
                </h3>
                <a href="{{ route('admin.zoom-meetings.index') }}" class="text-red-500 hover:text-red-600 text-sm font-medium">View All →</a>
            </div>
            <div class="space-y-3">
                @forelse($recentMeetingsWithAttendance as $meeting)
                    @php
                        $registrantsCount = $meeting->registrants()->count();
                        $attendancePercentage = $registrantsCount > 0 ? round(($meeting->attended_count / $registrantsCount) * 100) : 0;
                    @endphp
                    <div class="p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex-1">
                                <p class="font-medium text-gray-800 text-sm">{{ Str::limit($meeting->topic, 30) }}</p>
                                <p class="text-xs text-gray-500">{{ $meeting->start_time->format('M d, h:i A') }}</p>
                            </div>
                            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded ml-2">
                                {{ $attendancePercentage }}%
                            </span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <div class="flex-1 bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full transition-all" style="width: {{ $attendancePercentage }}%"></div>
                            </div>
                            <span class="text-xs text-gray-600 whitespace-nowrap">{{ $meeting->attended_count }}/{{ $registrantsCount }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-chart-line text-gray-300 text-4xl mb-2"></i>
                        <p>No meeting data available</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
