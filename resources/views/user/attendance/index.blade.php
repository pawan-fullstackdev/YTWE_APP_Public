@extends('layouts.user')

@section('page-title', 'My Attendance')

@section('content')
<div class="space-y-6">
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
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
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Hours</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_hours'] }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-clock text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">This Month</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['this_month'] }}</p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <i class="fas fa-calendar-check text-purple-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Attendance Rate</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['attendance_rate'] }}%</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <i class="fas fa-chart-line text-yellow-600 text-2xl"></i>
                </div>
            </div>
            <div class="mt-3">
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-yellow-600 h-2 rounded-full transition-all" style="width: {{ $stats['attendance_rate'] }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Chart -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-chart-bar text-red-600 mr-2"></i>
            Attendance Trend (Last 6 Months)
        </h2>
        <div class="flex items-end justify-between h-64 space-x-2">
            @foreach($monthlyData as $data)
                <div class="flex-1 flex flex-col items-center">
                    <div class="w-full bg-red-500 rounded-t-lg hover:bg-red-600 transition relative group" 
                         style="height: {{ $data['count'] > 0 ? ($data['count'] / max(array_column($monthlyData, 'count'))) * 100 : 5 }}%">
                        <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 bg-gray-800 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition whitespace-nowrap">
                            {{ $data['count'] }} sessions
                        </div>
                    </div>
                    <p class="text-xs text-gray-600 mt-2 text-center">{{ $data['month'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Attendance History -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-green-50 to-white border-b">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-800">Attendance History</h2>
                
                <!-- Filter Form -->
                <form method="GET" class="flex items-center space-x-3">
                    <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500">
                        <option value="">All Status</option>
                        <option value="joined" {{ request('status') === 'joined' ? 'selected' : '' }}>Attended</option>
                        <option value="absent" {{ request('status') === 'absent' ? 'selected' : '' }}>Absent</option>
                    </select>
                    
                    <input type="month" name="month" value="{{ request('month') }}" 
                           class="px-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500">
                    
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm font-medium">
                        <i class="fas fa-filter mr-1"></i> Filter
                    </button>
                    
                    @if(request()->hasAny(['status', 'month']))
                        <a href="{{ route('user.attendance.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-sm font-medium">
                            <i class="fas fa-times mr-1"></i> Clear
                        </a>
                    @endif
                </form>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Meeting</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($attendances as $attendance)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0 w-10 h-10 rounded-lg {{ $attendance->status === 'joined' ? 'bg-green-100' : 'bg-gray-100' }} flex items-center justify-center">
                                        <i class="fas {{ $attendance->status === 'joined' ? 'fa-check text-green-600' : 'fa-times text-gray-400' }}"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $attendance->meeting->topic }}</p>
                                        <p class="text-xs text-gray-500">ID: {{ $attendance->meeting->meeting_id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-900">
                                    {{ $attendance->join_time ? $attendance->join_time->format('M d, Y') : 'N/A' }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $attendance->join_time ? $attendance->join_time->format('h:i A') : '' }}
                                </p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($attendance->duration)
                                    <span class="text-sm text-gray-900">{{ $attendance->duration }} min</span>
                                @else
                                    <span class="text-sm text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex px-3 py-1 text-xs font-medium rounded-full {{ $attendance->status === 'joined' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ ucfirst($attendance->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <i class="fas fa-clipboard-list text-gray-300 text-5xl mb-4"></i>
                                <p class="text-gray-500 font-medium">No attendance records found</p>
                                <p class="text-sm text-gray-400 mt-2">Your attendance will appear here after joining meetings</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($attendances->hasPages())
            <div class="px-6 py-4 border-t">
                {{ $attendances->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
