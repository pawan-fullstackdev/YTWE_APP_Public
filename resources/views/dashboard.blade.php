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
        // Use UTC for database comparisons since start_time is stored in UTC
        $nowUtc = now()->setTimezone('UTC');
        $todayUtc = now()->setTimezone('UTC')->startOfDay();
        
        // Business Metrics
        $totalUsers = \App\Models\User::where('role', 'user')->count();
        $activeSubscriptions = \App\Models\Subscription::where('status', 'active')
            ->where('valid_until', '>=', now())
            ->where('remaining_sessions', '>', 0)
            ->count();
        
        // Monthly Revenue (This Month)
        $monthlyRevenue = \App\Models\Subscription::join('plans', 'subscriptions.plan_id', '=', 'plans.id')
            ->whereMonth('subscriptions.created_at', now()->month)
            ->whereYear('subscriptions.created_at', now()->year)
            ->sum('plans.price');
            
        $pendingRequests = \App\Models\PlanRequest::where('status', 'pending')->count();
        
        // Zoom Meetings - use UTC for database comparisons
        $totalMeetings = \App\Models\ZoomMeeting::count();
        $upcomingMeetings = \App\Models\ZoomMeeting::where('start_time', '>', $nowUtc)->count();
        $todayMeetings = \App\Models\ZoomMeeting::whereDate('start_time', $todayUtc->toDateString())->count();
        
        // Today's Activity
        $todayAttendance = \App\Models\MeetingAttendance::where('status', 'joined')
            ->whereDate('join_time', today())
            ->count();
            
        // Expiring Subscriptions (next 7 days)
        $expiringSoon = \App\Models\Subscription::where('status', 'active')
            ->where('valid_until', '>', now())
            ->where('valid_until', '<=', now()->addDays(7))
            ->count();
            
        $unusedSessions = \App\Models\Subscription::where('status', 'active')
            ->where('valid_until', '<=', now()->addDays(7))
            ->where('remaining_sessions', '>', 0)
            ->count();
        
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
        
        // Recent Meetings with Attendance - use $nowUtc for proper comparison
        $recentMeetingsWithAttendance = \App\Models\ZoomMeeting::withCount([
            'attendances as attended_count' => function($q) {
                $q->where('status', 'joined');
            }
        ])
        ->where('start_time', '<', $nowUtc)
        ->orderBy('start_time', 'desc')
        ->take(5)
        ->get();
        
        // System Health Checks
        $zoomApiStatus = 'connected'; // You can add actual health check logic
        $emailStatus = 'active';
        $paymentStatus = 'active';
    @endphp

    <!-- Row 1: Key Metrics (5 cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 md:gap-6">
        <!-- Total Users -->
        <a href="{{ route('admin.users.index') }}" class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Users</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalUsers }}</p>
                    <p class="text-xs text-green-600 mt-1 flex items-center">
                        <i class="fas fa-arrow-up mr-1"></i> Registered
                    </p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
            </div>
        </a>

        <!-- Active Subscriptions -->
        <a href="{{ route('admin.subscriptions.filter', 'active') }}" class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Active Plans</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $activeSubscriptions }}</p>
                    <p class="text-xs text-gray-400 mt-1">Currently active</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </a>

        <!-- Monthly Revenue -->
        <a href="{{ route('admin.payments.index') }}" class="bg-white rounded-lg shadow-md p-6 border-l-4 border-emerald-500 hover:shadow-lg transition cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Revenue</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">Rs {{ number_format($monthlyRevenue) }}</p>
                    <p class="text-xs text-gray-400 mt-1">This month</p>
                </div>
                <div class="bg-emerald-100 rounded-full p-3">
                    <i class="fas fa-rupee-sign text-emerald-600 text-xl"></i>
                </div>
            </div>
        </a>

        <!-- Total Meetings -->
        <a href="{{ route('admin.zoom-meetings.index') }}" class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500 hover:shadow-lg transition cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Meetings</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalMeetings }}</p>
                    <p class="text-xs text-gray-400 mt-1">All time</p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <i class="fas fa-video text-purple-600 text-xl"></i>
                </div>
            </div>
        </a>

        <!-- Upcoming Meetings -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Upcoming</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $upcomingMeetings }}</p>
                    <p class="text-xs text-gray-400 mt-1">Scheduled</p>
                </div>
                <div class="bg-orange-100 rounded-full p-3">
                    <i class="fas fa-calendar-check text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2: Quick Actions + Upcoming Meetings + Today's Activity (3 columns) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Quick Actions (3 columns) -->
        <div class="lg:col-span-3 bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-bolt text-yellow-500 mr-2"></i>
                Quick Actions
            </h3>
            <div class="space-y-3">
                <a href="{{ route('admin.zoom-meetings.create') }}" class="flex items-center p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition duration-150">
                    <div class="bg-blue-600 rounded-lg p-2 mr-3">
                        <i class="fas fa-video text-white"></i>
                    </div>
                    <span class="text-gray-700 font-medium text-sm">Create Meeting</span>
                </a>

                <a href="{{ route('admin.users.create') }}" class="flex items-center p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition duration-150">
                    <div class="bg-purple-600 rounded-lg p-2 mr-3">
                        <i class="fas fa-user-plus text-white"></i>
                    </div>
                    <span class="text-gray-700 font-medium text-sm">Add User</span>
                </a>

                <a href="{{ route('admin.subscriptions.create') }}" class="flex items-center p-3 bg-green-50 hover:bg-green-100 rounded-lg transition duration-150">
                    <div class="bg-green-600 rounded-lg p-2 mr-3">
                        <i class="fas fa-plus-circle text-white"></i>
                    </div>
                    <span class="text-gray-700 font-medium text-sm">Add Subscription</span>
                </a>

                <a href="{{ route('admin.reports.index') }}" class="flex items-center p-3 bg-indigo-50 hover:bg-indigo-100 rounded-lg transition duration-150">
                    <div class="bg-indigo-600 rounded-lg p-2 mr-3">
                        <i class="fas fa-chart-bar text-white"></i>
                    </div>
                    <span class="text-gray-700 font-medium text-sm">View Reports</span>
                </a>

                <a href="{{ route('admin.plans.index') }}" class="flex items-center p-3 bg-orange-50 hover:bg-orange-100 rounded-lg transition duration-150">
                    <div class="bg-orange-600 rounded-lg p-2 mr-3">
                        <i class="fas fa-tags text-white"></i>
                    </div>
                    <span class="text-gray-700 font-medium text-sm">Manage Plans</span>
                </a>

                <form method="POST" action="{{ route('admin.maintenance.clear-cache') }}" class="flex">
                    @csrf
                    <button type="submit" class="w-full flex items-center p-3 bg-gray-50 hover:bg-gray-100 rounded-lg transition duration-150">
                        <div class="bg-gray-700 rounded-lg p-2 mr-3">
                            <i class="fas fa-broom text-white"></i>
                        </div>
                        <span class="text-gray-700 font-medium text-sm">Clear Cache</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Upcoming Meetings (6 columns) - Enhanced -->
        <div class="lg:col-span-6 bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-video text-blue-600 mr-2"></i>
                    Upcoming Zoom Meetings
                </h3>
                <a href="{{ route('admin.zoom-meetings.index') }}" class="text-red-500 hover:text-red-600 text-sm font-medium">View All →</a>
            </div>
            <div class="space-y-3">
                @php
                    // Use UTC for database comparison (start_time is stored in UTC)
                    $upcomingZoomMeetings = \App\Models\ZoomMeeting::where('start_time', '>', now()->setTimezone('UTC'))
                        ->orderBy('start_time')
                        ->take(4)
                        ->get();
                @endphp

                @forelse($upcomingZoomMeetings as $meeting)
                    <div class="p-4 bg-gradient-to-r from-blue-50 to-white rounded-lg hover:shadow-md transition duration-150 border border-blue-100">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start space-x-3 flex-1">
                                <div class="bg-blue-100 text-blue-600 rounded-lg p-2.5">
                                    <i class="fas fa-video text-lg"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-semibold text-gray-800 text-sm">{{ $meeting->topic }}</h4>
                                    <div class="mt-1 space-y-1">
                                        <p class="text-xs text-gray-600 flex items-center">
                                            <i class="fas fa-hashtag mr-1.5 text-gray-400"></i>
                                            ID: <span class="font-mono ml-1">{{ $meeting->meeting_id }}</span>
                                        </p>
                                        @if($meeting->password)
                                            <p class="text-xs text-gray-600 flex items-center">
                                                <i class="fas fa-lock mr-1.5 text-gray-400"></i>
                                                Password: <span class="font-mono ml-1">{{ $meeting->password }}</span>
                                            </p>
                                        @endif
                                        <p class="text-xs text-gray-600 flex items-center">
                                            <i class="far fa-clock mr-1.5 text-gray-400"></i>
                                            {{ $meeting->start_time->format('M d, Y • h:i A') }} • {{ $meeting->duration }} min
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col space-y-1.5 ml-3">
                                <a href="{{ $meeting->join_url }}" target="_blank" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold text-white bg-green-600 hover:bg-green-700 rounded-md transition">
                                    <i class="fas fa-play mr-1"></i> Join
                                </a>
                                <a href="{{ route('admin.zoom-meetings.edit', $meeting) }}" class="inline-flex items-center px-3 py-1.5 text-xs font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md transition">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 text-gray-500">
                        <i class="fas fa-video text-gray-300 text-5xl mb-4"></i>
                        <p class="font-medium">No upcoming meetings</p>
                        <a href="{{ route('admin.zoom-meetings.create') }}" class="text-red-500 hover:text-red-600 mt-2 inline-block text-sm">Create your first meeting →</a>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Today's Activity Details (3 columns) -->
        <div class="lg:col-span-3 bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-calendar-day text-indigo-600 mr-2"></i>
                Today's Activity
            </h3>
            <div class="space-y-4">
                <div class="p-3 bg-blue-50 rounded-lg">
                    <p class="text-xs text-blue-600 font-semibold uppercase mb-1">Meetings</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $todayMeetings }}</p>
                    <p class="text-xs text-gray-500 mt-1">Scheduled today</p>
                </div>
                <div class="p-3 bg-green-50 rounded-lg">
                    <p class="text-xs text-green-600 font-semibold uppercase mb-1">Attendance</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $todayAttendance }}</p>
                    <p class="text-xs text-gray-500 mt-1">Users attended</p>
                </div>
                <div class="p-3 bg-orange-50 rounded-lg">
                    <p class="text-xs text-orange-600 font-semibold uppercase mb-1">Pending</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $pendingRequests }}</p>
                    <p class="text-xs text-gray-500 mt-1">Plan requests</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 3: Pending Requests + Recent Subscriptions + Expiring Alert (3 equal columns) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Pending Plan Requests -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-clock text-orange-600 mr-2"></i>
                    Pending Requests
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
                        ->take(3)
                        ->get();
                @endphp

                @forelse($planRequests as $request)
                    <div class="flex items-center justify-between gap-4 p-3 border-l-4 border-orange-500 bg-gray-50 rounded hover:bg-gray-100 transition">
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-gray-800 truncate text-sm">{{ optional($request->user)->name ?? 'Deleted User' }}</p>
                            <p class="text-xs text-gray-600 truncate">{{ optional($request->plan)->name ?? 'Plan #' . ($request->plan_id ?? '0') }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ optional($request->created_at)->diffForHumans() ?? 'Recently' }}</p>
                        </div>
                        <div class="flex gap-2">
                            <button type="button"
                                    class="inline-flex items-center px-3 py-1.5 text-xs font-semibold text-white bg-orange-500 hover:bg-orange-600 rounded-md shadow transition"
                                    onclick="openPlanRequestModal({{ $request->id }})">
                                <i class="fas fa-eye mr-1"></i>
                                Review
                            </button>
                            <button type="button"
                                    class="inline-flex items-center px-3 py-1.5 text-xs font-semibold text-gray-700 bg-gray-200 hover:bg-gray-300 rounded-md shadow transition"
                                    onclick="handlePlanRequestQuick({{ $request->id }}, 'reject')">
                                <i class="fas fa-times mr-1"></i>
                                Reject
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-check-double text-gray-300 text-4xl mb-2"></i>
                        <p class="text-sm">No pending requests</p>
                    </div>
                @endforelse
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
                            <p class="font-medium text-gray-800 text-sm">{{ optional($subscription->user)->name ?? 'Deleted User' }}</p>
                            <p class="text-xs text-gray-600">{{ optional($subscription->plan)->name ?? 'Plan #' . ($subscription->plan_id ?? '0') }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ optional($subscription->created_at)->diffForHumans() ?? 'Recently' }}</p>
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
                        <p class="text-sm">No subscriptions yet</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Expiring Subscriptions Alert -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>
                    Expiring Soon
                </h3>
                <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-3 py-1 rounded-full">
                    {{ $expiringSoon }}
                </span>
            </div>
            <div class="space-y-4">
                <div class="p-4 bg-yellow-50 rounded-lg border border-yellow-200">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm font-semibold text-yellow-800">Next 7 Days</p>
                        <span class="text-2xl font-bold text-yellow-600">{{ $expiringSoon }}</span>
                    </div>
                    <p class="text-xs text-yellow-700">Subscriptions expiring soon</p>
                </div>
                
                <div class="p-4 bg-red-50 rounded-lg border border-red-200">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm font-semibold text-red-800">Unused Sessions</p>
                        <span class="text-2xl font-bold text-red-600">{{ $unusedSessions }}</span>
                    </div>
                    <p class="text-xs text-red-700">Users with remaining sessions</p>
                </div>

                @if($expiringSoon > 0 || $unusedSessions > 0)
                    <a href="{{ route('admin.subscriptions.filter', 'expiring') }}" class="block w-full text-center px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-semibold rounded-lg transition">
                        <i class="fas fa-eye mr-1"></i> View Details
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Row 4: Charts with System Health -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Left Column: Attendance Chart + System Health -->
        <div class="space-y-6">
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

            <!-- System Health Indicators -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-heartbeat text-red-600 mr-2"></i>
                    System Health
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg border border-green-200">
                        <div class="flex items-center space-x-3">
                            <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                            <span class="text-sm font-medium text-gray-700">Zoom API</span>
                        </div>
                        <span class="text-xs font-semibold text-green-700 uppercase">Connected</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg border border-green-200">
                        <div class="flex items-center space-x-3">
                            <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                            <span class="text-sm font-medium text-gray-700">Email Service</span>
                        </div>
                        <span class="text-xs font-semibold text-green-700 uppercase">Active</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg border border-green-200">
                        <div class="flex items-center space-x-3">
                            <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                            <span class="text-sm font-medium text-gray-700">Payment Gateway</span>
                        </div>
                        <span class="text-xs font-semibold text-green-700 uppercase">Active</span>
                    </div>
                </div>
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

 

 

<script>
    const planRequestShowRouteTemplate = @json(route('admin.plan-requests.show', ['plan_request' => '__ID__']));
    const planRequestProcessRouteTemplate = @json(route('admin.plan-requests.process', ['plan_request' => '__ID__']));
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    let currentPlanRequestId = null;
    let currentPlanRequestIsCustomTopUp = false;
    let currentPlanRequestIsValidityExtension = false;

    function openPlanRequestModal(planRequestId) {
        currentPlanRequestId = planRequestId;
        const modal = document.getElementById('planRequestModal');
        const body = document.body;

        resetPlanRequestModal();
        modal.classList.remove('hidden');
        body.classList.add('overflow-hidden');

        const url = planRequestShowRouteTemplate.replace('__ID__', planRequestId);

        fetch(url, {
            headers: { 'Accept': 'application/json' }
        })
            .then((response) => {
                if (!response.ok) {
                    throw new Error('Failed to load plan request details.');
                }
                return response.json();
            })
            .then((data) => populatePlanRequestModal(data))
            .catch((error) => {
                console.error(error);
                closePlanRequestModal();
                alert('Could not load the plan request details. Please try again.');
            });
    }

    function populatePlanRequestModal(data) {
        const userInfo = document.getElementById('planRequestUserInfo');
        const planInfo = document.getElementById('planRequestPlanInfo');
        const messageInfo = document.getElementById('planRequestMessage');
        const requestedAtInfo = document.getElementById('planRequestRequestedAt');
        const planSelect = document.getElementById('planRequestPlanSelect');
        const statusBadge = document.getElementById('planRequestStatus');
        const headerName = document.getElementById('planRequestHeaderName');
        const headerMeta = document.getElementById('planRequestHeaderMeta');
        const initialsBadge = document.getElementById('planRequestInitials');
        const planLabel = document.getElementById('planRequestPlanLabel');
        const assignWrapper = document.getElementById('planRequestAssignWrapper');
        const customDetailCard = document.getElementById('planRequestCustomDetailCard');
        const validityExtensionCard = document.getElementById('planRequestValidityExtensionCard');
        
        const requestedSessionsEl = document.getElementById('planRequestRequestedSessions');
        const currentRemainingEl = document.getElementById('planRequestCurrentRemaining');
        const projectedRemainingEl = document.getElementById('planRequestProjectedRemaining');
        const currentValidityEl = document.getElementById('planRequestCurrentValidity');
        
        const extensionDaysEl = document.getElementById('planRequestExtensionDays');
        const extensionRemainingSessionsEl = document.getElementById('planRequestExtensionRemainingSessions');
        const currentExpiryEl = document.getElementById('planRequestCurrentExpiry');
        const newExpiryEl = document.getElementById('planRequestNewExpiry');
        
        const customError = document.getElementById('planRequestCustomError');
        const approveButton = document.getElementById('planRequestModalApprove');
        const modal = document.getElementById('planRequestModal');

        const userInitials = data.user.name
            .split(' ')
            .map((part) => part.charAt(0))
            .join('')
            .substring(0, 2)
            .toUpperCase();

        currentPlanRequestIsCustomTopUp = Boolean(data.is_custom_top_up);
        currentPlanRequestIsValidityExtension = Boolean(data.is_validity_extension);
        
        modal.dataset.isCustomTopUp = currentPlanRequestIsCustomTopUp ? '1' : '0';
        modal.dataset.isValidityExtension = currentPlanRequestIsValidityExtension ? '1' : '0';
        modal.dataset.hasSubscription = data.subscription ? '1' : '0';

        userInfo.textContent = `${data.user.name} (${data.user.email})`;
        
        if (currentPlanRequestIsCustomTopUp || currentPlanRequestIsValidityExtension) {
            if (planLabel) planLabel.textContent = 'Active Plan';

            if (data.subscription && data.subscription.plan_name) {
                const basePlanSessions = data.subscription.plan_sessions ? ` • ${data.subscription.plan_sessions} sessions` : '';
                planInfo.textContent = `${data.subscription.plan_name}${basePlanSessions}`;
            } else {
                planInfo.textContent = 'No active subscription found';
            }
        } else {
            if (planLabel) planLabel.textContent = 'Original Plan';
            planInfo.textContent = data.plan ? `${data.plan.name} • Rs${Number(data.plan.price).toLocaleString()} • ${data.plan.sessions} sessions` : '—';
        }
        
        messageInfo.textContent = data.request.message || '—';
        requestedAtInfo.textContent = data.request.requested_at ? new Date(data.request.requested_at).toLocaleString() : '—';

        if (statusBadge) {
            statusBadge.textContent = data.request.status.replace(/_/g, ' ').replace(/\b\w/g, (l) => l.toUpperCase());
        }

        if (headerName) headerName.textContent = data.user.name;
        if (headerMeta) headerMeta.textContent = data.user.email;
        if (initialsBadge) initialsBadge.textContent = userInitials || 'U';

        planSelect.innerHTML = '';
        if (!currentPlanRequestIsCustomTopUp && !currentPlanRequestIsValidityExtension) {
            data.available_plans.forEach((plan) => {
                const option = document.createElement('option');
                option.value = plan.id;
                option.textContent = `${plan.name} • Rs${Number(plan.price).toLocaleString()} • ${plan.sessions} sessions`;
                if (data.plan && data.plan.id === plan.id) {
                    option.selected = true;
                }
                planSelect.appendChild(option);
            });

            if (data.plan && !planSelect.value) {
                const preselectedOption = document.createElement('option');
                preselectedOption.value = data.plan.id;
                preselectedOption.textContent = `${data.plan.name} • Rs${Number(data.plan.price).toLocaleString()} • ${data.plan.sessions} sessions`;
                preselectedOption.selected = true;
                planSelect.appendChild(preselectedOption);
            }
        }

        if (assignWrapper) assignWrapper.classList.toggle('hidden', currentPlanRequestIsCustomTopUp || currentPlanRequestIsValidityExtension);

        // Reset cards
        if (customDetailCard) customDetailCard.classList.add('hidden');
        if (validityExtensionCard) validityExtensionCard.classList.add('hidden');

        if (currentPlanRequestIsCustomTopUp) {
            if (customDetailCard) {
                customDetailCard.classList.remove('hidden');

                const requestedSessions = Number(data.request.custom_sessions ?? 0);
                if (requestedSessionsEl) {
                    requestedSessionsEl.textContent = requestedSessions > 0
                        ? `${requestedSessions} session${requestedSessions === 1 ? '' : 's'}`
                        : '—';
                }

                if (data.subscription) {
                    const remainingSessions = Number(data.subscription.remaining_sessions ?? 0);
                    if (currentRemainingEl) currentRemainingEl.textContent = `${remainingSessions} session${remainingSessions === 1 ? '' : 's'}`;

                    if (projectedRemainingEl) {
                        const projected = remainingSessions + (Number(data.request.custom_sessions ?? 0));
                        projectedRemainingEl.textContent = `${projected} session${projected === 1 ? '' : 's'}`;
                    }

                    if (currentValidityEl) {
                        currentValidityEl.textContent = data.subscription.valid_until
                            ? new Date(data.subscription.valid_until).toLocaleDateString()
                            : 'No expiry';
                    }

                    if (customError) {
                        customError.classList.add('hidden');
                        customError.textContent = '';
                    }

                    if (approveButton) {
                        approveButton.disabled = false;
                        approveButton.textContent = 'Approve & Add Sessions';
                    }
                } else {
                    if (currentRemainingEl) currentRemainingEl.textContent = '—';
                    if (projectedRemainingEl) projectedRemainingEl.textContent = '—';
                    if (currentValidityEl) currentValidityEl.textContent = '—';
                    if (customError) {
                        customError.textContent = 'No active subscription found to apply this top-up.';
                        customError.classList.remove('hidden');
                    }
                    if (approveButton) {
                        approveButton.disabled = true;
                        approveButton.textContent = 'Approve & Add Sessions';
                    }
                }
            }
        } else if (currentPlanRequestIsValidityExtension) {
            if (validityExtensionCard) {
                validityExtensionCard.classList.remove('hidden');
                
                const requestedDays = Number(data.request.custom_days ?? 0);
                if (extensionDaysEl) {
                    extensionDaysEl.textContent = `${requestedDays} Day${requestedDays === 1 ? '' : 's'}`;
                }
                
                if (data.subscription) {
                    if (extensionRemainingSessionsEl) {
                        extensionRemainingSessionsEl.textContent = `${data.subscription.remaining_sessions ?? 0} session${data.subscription.remaining_sessions === 1 ? '' : 's'}`;
                    }
                    const currentValidUntil = data.subscription.valid_until ? new Date(data.subscription.valid_until) : new Date();
                    if (currentExpiryEl) currentExpiryEl.textContent = currentValidUntil.toLocaleDateString();
                    
                    const newValidUntil = new Date(currentValidUntil);
                    newValidUntil.setDate(newValidUntil.getDate() + requestedDays);
                    
                    if (newExpiryEl) newExpiryEl.textContent = newValidUntil.toLocaleDateString();
                    
                    if (approveButton) {
                        approveButton.disabled = false;
                        approveButton.textContent = 'Approve & Extend Validity';
                    }
                } else {
                    if (currentExpiryEl) currentExpiryEl.textContent = '—';
                    if (newExpiryEl) newExpiryEl.textContent = '—';
                    
                    if (approveButton) {
                        approveButton.disabled = true;
                        approveButton.textContent = 'Approve & Extend Validity';
                    }
                }
            }
        } else {
            if (approveButton) {
                approveButton.disabled = data.available_plans.length === 0;
                approveButton.textContent = 'Approve & Assign Plan';
            }
        }
    }

    function resetPlanRequestModal() {
        document.getElementById('planRequestUserInfo').textContent = 'Loading…';
        document.getElementById('planRequestPlanInfo').textContent = 'Loading…';
        document.getElementById('planRequestMessage').textContent = 'Loading…';
        document.getElementById('planRequestRequestedAt').textContent = '—';
        document.getElementById('planRequestPlanSelect').innerHTML = '';
        document.getElementById('planRequestNotes').value = '';
        document.getElementById('planRequestMode').value = 'queue';
        document.getElementById('planRequestFeedback').classList.add('hidden');
        const planLabel = document.getElementById('planRequestPlanLabel');
        if (planLabel) planLabel.textContent = 'Original Plan';

        const customDetailCard = document.getElementById('planRequestCustomDetailCard');
        if (customDetailCard) customDetailCard.classList.add('hidden');
        
        const validityExtensionCard = document.getElementById('planRequestValidityExtensionCard');
        if (validityExtensionCard) validityExtensionCard.classList.add('hidden');
        
        const extensionRemainingSessionsEl = document.getElementById('planRequestExtensionRemainingSessions');
        if (extensionRemainingSessionsEl) extensionRemainingSessionsEl.textContent = '—';
        
        const extensionNotesEl = document.getElementById('planRequestExtensionNotes');
        if (extensionNotesEl) extensionNotesEl.value = '';

        const customError = document.getElementById('planRequestCustomError');
        if (customError) {
            customError.classList.add('hidden');
            customError.textContent = '';
        }

        const assignWrapper = document.getElementById('planRequestAssignWrapper');
        if (assignWrapper) assignWrapper.classList.remove('hidden');

        const approveButton = document.getElementById('planRequestModalApprove');
        if (approveButton) {
            approveButton.disabled = false;
            approveButton.textContent = 'Approve & Assign Plan';
        }
    }

    function closePlanRequestModal() {
        document.getElementById('planRequestModal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        currentPlanRequestId = null;
    }

    function handlePlanRequest(action) {
        if (!currentPlanRequestId) {
            return;
        }

        const feedback = document.getElementById('planRequestFeedback');
        feedback.classList.add('hidden');
        
        let notes = '';
        if (currentPlanRequestIsValidityExtension) {
            const extNotesEl = document.getElementById('planRequestExtensionNotes');
            notes = extNotesEl ? extNotesEl.value : '';
        } else {
            notes = document.getElementById('planRequestNotes').value;
        }
        
        if (action === 'reject' && !notes.trim()) {
            feedback.textContent = 'Please provide a reason for rejection in the Admin Notes.';
            feedback.classList.remove('hidden');
            return;
        }

        const payload = {
            action,
            notes: notes,
        };

        if (action === 'approve') {
            if (!currentPlanRequestIsCustomTopUp && !currentPlanRequestIsValidityExtension) {
                payload.plan_id = document.getElementById('planRequestPlanSelect').value;
                payload.mode = document.getElementById('planRequestMode').value;

                if (!payload.plan_id) {
                    feedback.textContent = 'Please select a plan to approve.';
                    feedback.classList.remove('hidden');
                    return;
                }
            }
        }

        const url = planRequestProcessRouteTemplate.replace('__ID__', currentPlanRequestId);

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify(payload),
        })
            .then((response) => response.ok ? response.json() : response.json().then((data) => Promise.reject(data)))
            .then(() => {
                window.location.reload();
            })
            .catch((error) => {
                console.error(error);
                feedback.textContent = error?.message || 'Something went wrong. Please try again.';
                feedback.classList.remove('hidden');
            });
    }

    function handlePlanRequestQuick(planRequestId, action) {
        if (!planRequestId) {
            return;
        }

        if (action === 'reject') {
            const confirmReject = confirm('Reject this plan request? The user will remain on their current plan.');
            if (!confirmReject) {
                return;
            }
        }

        const url = planRequestProcessRouteTemplate.replace('__ID__', planRequestId);

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ action, notes: null }),
        })
            .then((response) => response.ok ? response.json() : response.json().then((data) => Promise.reject(data)))
            .then(() => {
                window.location.reload();
            })
            .catch((error) => {
                console.error(error);
                alert(error?.message || 'Unable to process the request. Please try again.');
            });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const closeBtn = document.getElementById('planRequestModalClose');
        if (closeBtn) closeBtn.addEventListener('click', closePlanRequestModal);
        
        const modal = document.getElementById('planRequestModal');
        if (modal) {
            modal.addEventListener('click', (event) => {
                if (event.target === event.currentTarget) {
                    closePlanRequestModal();
                }
            });
        }
        
        document.addEventListener('keydown', (event) => {
            const modal = document.getElementById('planRequestModal');
            if (event.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                closePlanRequestModal();
            }
        });

        const approveBtn = document.getElementById('planRequestModalApprove');
        if (approveBtn) approveBtn.addEventListener('click', () => handlePlanRequest('approve'));
        
        const rejectBtn = document.getElementById('planRequestModalReject');
        if (rejectBtn) rejectBtn.addEventListener('click', () => handlePlanRequest('reject'));
        
        console.log('Dashboard scripts loaded and listeners attached');
    });
</script>

<div id="planRequestModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b bg-red-50">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Review Plan Request</h3>
                <p class="text-xs text-gray-500">Approve or reject the selected plan request.</p>
            </div>
            <button type="button" class="text-gray-400 hover:text-gray-600" id="planRequestModalClose">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>

        <div class="px-6 py-5 space-y-5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-500 uppercase font-semibold">User</p>
                    <p id="planRequestUserInfo" class="mt-1 text-sm text-gray-800 break-words">Loading…</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p id="planRequestPlanLabel" class="text-xs text-gray-500 uppercase font-semibold">Original Plan</p>
                    <p id="planRequestPlanInfo" class="mt-1 text-sm text-gray-800 break-words">Loading…</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-500 uppercase font-semibold">Requested At</p>
                    <p id="planRequestRequestedAt" class="mt-1 text-sm text-gray-800">—</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-xs text-gray-500 uppercase font-semibold">Message</p>
                    <p id="planRequestMessage" class="mt-1 text-sm text-gray-800 break-words">—</p>
                </div>
            </div>

            <div id="planRequestCustomDetailCard" class="hidden space-y-3">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-xs font-semibold text-red-700 uppercase">Requested Sessions</p>
                        <p id="planRequestRequestedSessions" class="mt-1 text-sm text-red-800 font-semibold">—</p>
                    </div>
                    <div class="p-4 bg-gray-50 border border-gray-200 rounded-lg">
                        <p class="text-xs font-semibold text-gray-700 uppercase">Current Remaining</p>
                        <p id="planRequestCurrentRemaining" class="mt-1 text-sm text-gray-800 font-semibold">—</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                        <p class="text-xs font-semibold text-green-700 uppercase">Projected Remaining</p>
                        <p id="planRequestProjectedRemaining" class="mt-1 text-sm text-green-800 font-semibold">—</p>
                    </div>
                    <div class="p-4 bg-indigo-50 border border-indigo-200 rounded-lg">
                        <p class="text-xs font-semibold text-indigo-700 uppercase">Validity</p>
                        <p id="planRequestCurrentValidity" class="mt-1 text-sm text-indigo-800 font-semibold">—</p>
                    </div>
                </div>
                <p id="planRequestCustomError" class="hidden text-sm text-red-600"></p>
            </div>
            
            <div id="planRequestValidityExtensionCard" class="hidden space-y-3">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div class="p-4 bg-gray-50 border border-gray-200 rounded-lg">
                        <p class="text-xs font-semibold text-gray-700 uppercase">Remaining Sessions</p>
                        <p id="planRequestExtensionRemainingSessions" class="mt-1 text-sm text-gray-800 font-semibold">—</p>
                    </div>
                    <div>
                        <label for="planRequestExtensionNotes" class="block text-xs font-semibold text-gray-500 uppercase">Admin Notes</label>
                        <textarea id="planRequestExtensionNotes" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500" placeholder="Reason for approval/rejection"></textarea>
                    </div>
                </div>
                <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <p class="text-xs font-semibold text-blue-700 uppercase">Requested Extension</p>
                    <p id="planRequestExtensionDays" class="mt-1 text-sm text-blue-800 font-semibold">—</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div class="p-4 bg-gray-50 border border-gray-200 rounded-lg">
                        <p class="text-xs font-semibold text-gray-700 uppercase">Current Expiry</p>
                        <p id="planRequestCurrentExpiry" class="mt-1 text-sm text-gray-800 font-semibold">—</p>
                    </div>
                    <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                        <p class="text-xs font-semibold text-green-700 uppercase">New Expiry</p>
                        <p id="planRequestNewExpiry" class="mt-1 text-sm text-green-800 font-semibold">—</p>
                    </div>
                </div>
                <p id="planRequestExtensionError" class="hidden text-sm text-red-600"></p>
            </div>

            <div id="planRequestAssignWrapper" class="space-y-3">
                <label for="planRequestPlanSelect" class="block text-xs font-semibold text-gray-500 uppercase">Assign Plan</label>
                <select id="planRequestPlanSelect" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500"></select>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label for="planRequestMode" class="block text-xs font-semibold text-gray-500 uppercase">Activation Mode</label>
                        <select id="planRequestMode" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500">
                            <option value="queue">Queue after active plan</option>
                            <option value="upgrade">Upgrade (end current plan)</option>
                            <option value="start_now">Activate immediately</option>
                        </select>
                    </div>
                    <div>
                        <label for="planRequestNotes" class="block text-xs font-semibold text-gray-500 uppercase">Admin Notes</label>
                        <textarea id="planRequestNotes" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-500" placeholder="Add notes for the user or internal tracking (optional)"></textarea>
                    </div>
                </div>
            </div>

            <p id="planRequestFeedback" class="text-sm text-red-600 hidden"></p>
        </div>

        <div class="px-6 py-4 border-t bg-gray-50 flex flex-wrap gap-3 justify-end">
            <button type="button" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg text-sm font-semibold hover:bg-white transition" onclick="closePlanRequestModal()">Cancel</button>
            <button type="button" id="planRequestModalReject" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-semibold hover:bg-gray-300 transition">Reject</button>
            <button type="button" id="planRequestModalApprove" class="px-5 py-2 bg-red-600 text-white rounded-lg text-sm font-semibold hover:bg-red-700 transition">Approve & Assign Plan</button>
        </div>
    </div>
</div>

@endsection
