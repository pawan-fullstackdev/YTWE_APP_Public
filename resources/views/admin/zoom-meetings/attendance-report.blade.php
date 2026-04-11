@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Attendance Report</h1>
                <p class="text-gray-600 mt-1">{{ $zoomMeeting->topic }}</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.attendance.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-3 rounded-lg shadow-md">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back
                </a>
                @if(config('app.demo_mode'))
                <button type="button" onclick="alert('No API allowed on demo'); return false;" class="bg-green-600 text-white px-5 py-3 rounded-lg shadow-md opacity-50 cursor-not-allowed">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2m-5-8l-3 3-3-3m3 3V4"></path>
                    </svg>
                    Export CSV
                </button>
                @else
                <a href="{{ route('admin.zoom-meetings.export', [$zoomMeeting->id, 'csv']) }}" class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-lg shadow-md">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2m-5-8l-3 3-3-3m3 3V4"></path>
                    </svg>
                    Export CSV
                </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Zoom Meeting Recording (for past meetings) -->
    <div class="mb-8">
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 px-6 py-4">
                <h2 class="text-xl font-semibold text-white">Zoom Meeting Recording</h2>
            </div>
            <div class="p-6 space-y-3">
                @if($zoomMeeting->is_past)
                    @if(!empty($recordings))
                        <p class="text-sm text-gray-600 mb-2">These recordings are stored on Zoom. You can watch or download directly from Zoom's servers.</p>
                        <div class="space-y-3">
                            @foreach($recordings as $index => $file)
                                <div class="border border-gray-200 rounded-lg p-3 bg-gray-50">
                                    <p class="text-sm font-medium text-gray-900 flex items-center justify-between">
                                        <span>Recording {{ $index + 1 }} ({{ strtoupper($file['file_type'] ?? 'video') }})</span>
                                        @if(!empty($file['recording_start']))
                                            <span class="text-xs text-gray-500">
                                                {{ \Carbon\Carbon::parse($file['recording_start'])->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}
                                            </span>
                                        @endif
                                    </p>
                                    <div class="mt-3 flex flex-wrap gap-2">
                                        @if(!empty($file['play_url']))
                                            @if(config('app.demo_mode'))
                                                <button type="button" onclick="alert('No API allowed on demo'); return false;" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-xs font-medium rounded-lg shadow opacity-50 cursor-not-allowed">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    Watch Recording
                                                </button>
                                            @else
                                                <a href="{{ $file['play_url'] }}" target="_blank"
                                                   class="inline-flex items-center px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg shadow transition">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    Watch Recording
                                                </a>
                                            @endif
                                        @endif
                                        @if(!empty($file['download_url']))
                                            @if(config('app.demo_mode'))
                                                <button type="button" onclick="alert('No API allowed on demo'); return false;" class="inline-flex items-center px-3 py-2 bg-gray-700 text-white text-xs font-medium rounded-lg shadow opacity-50 cursor-not-allowed">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1M8 12l4 4m0 0l4-4m-4 4V4"></path>
                                                    </svg>
                                                    Download from Zoom
                                                </button>
                                            @else
                                                <a href="{{ $file['download_url'] }}" target="_blank"
                                                   class="inline-flex items-center px-3 py-2 bg-gray-700 hover:bg-gray-800 text-white text-xs font-medium rounded-lg shadow transition">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1M8 12l4 4m0 0l4-4m-4 4V4"></path>
                                                    </svg>
                                                    Download from Zoom
                                                </a>
                                            @endif
                                        @endif
                                        @if(!empty($file['id']))
                                            @if(config('app.demo_mode'))
                                                <button type="button" onclick="alert('No API allowed on demo'); return false;" class="inline-flex items-center px-3 py-2 bg-red-600 text-white text-xs font-medium rounded-lg shadow opacity-50 cursor-not-allowed">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                    Delete Recording
                                                </button>
                                            @else
                                                <form action="{{ route('admin.zoom-recordings.destroy', ['zoomMeeting' => $zoomMeeting->id, 'recordingId' => $file['id']]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this recording from Zoom? This action cannot be undone.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="inline-flex items-center px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-lg shadow transition">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                        Delete Recording
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-600">No Zoom cloud recordings were found for this meeting.</p>
                    @endif
                @else
                    <p class="text-sm text-gray-600">Recording information will appear here once the meeting has completed and Zoom has processed the recording.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Analytics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Invited</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $analytics['total_invited'] }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Attended</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $analytics['total_attended'] }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Attendance Rate</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $analytics['attendance_rate'] }}%</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">No-Show Rate</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $analytics['no_show_rate'] }}%</p>
                </div>
                <div class="bg-red-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Avg Duration</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $analytics['avg_duration'] }}<span class="text-lg">min</span></p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Table -->
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-red-50 to-white border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Attendance Details</h2>
            <p class="text-sm text-gray-600 mt-1">Detailed list of all participants</p>
        </div>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Participant</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase">Join Time</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase">Leave Time</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase">Duration</th>
                    <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($attendances as $attendance)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="h-10 w-10 rounded-full bg-red-100 flex items-center justify-center">
                                <span class="text-red-600 font-bold">{{ strtoupper(substr($attendance->display_name ?? 'U', 0, 1)) }}</span>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-semibold text-gray-900">{{ $attendance->display_name }}</div>
                                <div class="text-xs text-gray-500">{{ $attendance->display_email ?? 'N/A' }}</div>
                                <div class="text-xs text-gray-400 mt-1">
                                    <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 inline-block">{{ $attendance->user ? 'Portal User' : 'Guest' }}</span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center text-sm text-gray-700">
                        {{ $attendance->join_time ? $attendance->join_time->format('M d, h:i A') : 'N/A' }}
                    </td>
                    <td class="px-6 py-4 text-center text-sm text-gray-700">
                        {{ $attendance->leave_time ? $attendance->leave_time->format('M d, h:i A') : 'N/A' }}
                    </td>
                    <td class="px-6 py-4 text-center text-sm text-gray-700">
                        {{ $attendance->duration ? round($attendance->duration / 60, 2) . ' min' : 'N/A' }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full 
                            {{ $attendance->status === 'joined' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ ucfirst($attendance->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                        <p class="mt-4 text-gray-500 font-medium">No attendance records found</p>
                        <p class="text-sm text-gray-400">Sync attendance to see participant data</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
