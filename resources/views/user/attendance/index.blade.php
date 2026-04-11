@extends('layouts.user')

@section('page-title', 'Session Usage History')

@section('content')
<div class="space-y-6">

    <!-- Plan Summary Card -->
    @if($activeSubscription)
    <div class="bg-gradient-to-r from-red-50 to-white rounded-xl shadow-lg p-6 border border-red-100">
        <div class="flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-4">
                <div class="bg-white p-4 rounded-full shadow-sm">
                    <i class="fas fa-crown text-red-600 text-2xl"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-red-900 uppercase tracking-wide">Current Plan</h2>
                    <p class="text-2xl font-bold text-gray-900">@if(config('app.demo_mode')) Yoga Class Plan #{{ optional($activeSubscription->plan)->id ?? '0' }} @else {{ optional($activeSubscription->plan)->name ?? 'Plan' }} @endif</p>
                    <p class="text-sm text-gray-600">Valid until @if(config('app.demo_mode')) *** @else {{ $activeSubscription->valid_until ? \Carbon\Carbon::parse($activeSubscription->valid_until)->timezone('Asia/Kolkata')->format('M d, Y') : 'N/A' }} @endif</p>
                </div>
            </div>

            <div class="flex gap-8 text-center">
                <div>
                    <p class="text-xs text-gray-500 uppercase font-semibold">Available</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['balance'] }}</p>
                </div>
                <div class="h-12 w-px bg-red-200"></div>
                <div>
                    <p class="text-xs text-gray-500 uppercase font-semibold">Used</p>
                    <p class="text-3xl font-bold text-red-600">{{ $stats['total_used'] }}</p>
                </div>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Stats Row -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-blue-500">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase">Total Redemptions</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['total_used'] }}</p>
                </div>
                <div class="bg-blue-50 p-3 rounded-lg"><i class="fas fa-history text-blue-500"></i></div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-green-500">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase">Live Classes</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['attendance_count'] }}</p>
                </div>
                <div class="bg-green-50 p-3 rounded-lg"><i class="fas fa-video text-green-500"></i></div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-5 border-l-4 border-purple-500">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-xs font-bold uppercase">Recordings Watched</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['recording_count'] }}</p>
                </div>
                <div class="bg-purple-50 p-3 rounded-lg"><i class="fas fa-play-circle text-purple-500"></i></div>
            </div>
        </div>
    </div>

    <!-- Usage History Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-5 border-b bg-gray-50">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Usage Log</h3>
            
            <form method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <!-- Search -->
                <div class="md:col-span-4">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Topic or Meeting ID" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-red-500 focus:border-red-500">
                </div>

                <!-- Method/Type -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Type</label>
                    <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-red-500 focus:border-red-500">
                        <option value="all">All</option>
                        <option value="live" {{ request('type') == 'live' ? 'selected' : '' }}>Live Class</option>
                        <option value="recording" {{ request('type') == 'recording' ? 'selected' : '' }}>Recording</option>
                    </select>
                </div>

                <!-- From Date -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">From</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-red-500 focus:border-red-500">
                </div>

                <!-- To Date -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">To</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-red-500 focus:border-red-500">
                </div>

                <!-- Buttons -->
                <div class="md:col-span-2 flex gap-2">
                    <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700 transition">
                        Filter
                    </button>
                    <a href="{{ route('user.attendance.index') }}" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-50 transition text-center">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Activity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Deduction</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Balance After</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($redemptions as $redemption)
                        @php
                            $meta = $redemption->meta ?? [];
                            $topic = 'N/A';
                            $meetingId = null;
                            $actualTime = $redemption->created_at;
                            
                            if (!empty($meta['zoom_meeting_id'])) {
                                $zm = \App\Models\ZoomMeeting::find($meta['zoom_meeting_id']);
                                if ($zm) {
                                    $topic = $zm->topic;
                                    $meetingId = $zm->meeting_id;
                                    $actualTime = $zm->start_time; // Use original class time
                                }
                            } elseif (!empty($meta['meeting_topic'])) {
                                $topic = $meta['meeting_topic'];
                            }
                        @endphp
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ \Carbon\Carbon::parse($actualTime)->timezone('Asia/Kolkata')->format('M d, Y h:i A') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($redemption->source === 'zoom_attendance')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-video mr-1.5"></i> Live Class
                                    </span>
                                @elseif($redemption->source === 'recording_access')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                        <i class="fas fa-play-circle mr-1.5"></i> Recording
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        {{ ucfirst(str_replace('_', ' ', $redemption->source)) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                <div class="flex flex-col">
                                    <span class="font-medium">@if(config('app.demo_mode')) Yoga Session #{{ $redemption->id }} @else {{ $topic }} @endif</span>
                                    @if($meetingId)
                                        <span class="text-xs text-gray-500">ID: @if(config('app.demo_mode')) *** @else {{ $meetingId }} @endif</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="text-red-600 font-bold">-{{ $redemption->sessions_used }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                {{ $redemption->remaining_after ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-history text-gray-300 text-4xl mb-3"></i>
                                <p>No usage history found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($redemptions->hasPages())
            <div class="px-6 py-4 border-t">
                {{ $redemptions->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
