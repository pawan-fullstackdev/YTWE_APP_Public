@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Subscription Details</h1>
                <p class="text-gray-600 mt-1">Detailed information about {{ $subscription->user->name }}'s subscription</p>
            </div>
            <a href="{{ route('admin.subscriptions.index') }}" 
               class="text-red-600 hover:text-red-700 font-medium flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Back to Subscriptions</span>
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Subscription Details -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">Subscription Details</h2>
                </div>

                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">User</p>
                            <a href="{{ route('admin.users.show', $subscription->user_id) }}" class="text-lg font-semibold text-blue-600 hover:underline">
                                {{ $subscription->user->name }}
                            </a>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Plan</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $subscription->plan->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Status</p>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold 
                                {{ $subscription->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($subscription->status) }}
                            </span>
                        </div>

                        <!-- Row 2 -->
                        <div>
                            <p class="text-sm text-gray-500">Valid Until</p>
                            <p class="text-lg font-semibold text-gray-900">
                                {{ $subscription->valid_until ? \Carbon\Carbon::parse($subscription->valid_until)->format('M d, Y') : '—' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Activated At</p>
                            <p class="text-lg font-semibold text-gray-900">
                                {{ $subscription->activated_at ? \Carbon\Carbon::parse($subscription->activated_at)->format('M d, Y') : '—' }}
                            </p>
                        </div>
                         <div>
                            <p class="text-sm text-gray-500">Created At</p>
                             <p class="text-lg font-semibold text-gray-900">
                                {{ $subscription->created_at->timezone('Asia/Kolkata')->format('M d, Y') }}
                            </p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-200">
                        <p class="text-sm text-gray-500 mb-2">Progress</p>
                        @php
                            $used = $subscription->sessions_used ?? 0;
                            $remaining = $subscription->remaining_sessions ?? 0;
                            $total = $used + $remaining;
                            $percent = $total > 0 ? round(($used / $total) * 100) : 0;
                        @endphp

                        <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                            <div class="h-3 rounded-full bg-green-500 transition-all duration-500" style="width: {{ $percent }}%"></div>
                        </div>
                        <div class="mt-2 text-sm text-gray-600">
                            <span class="font-semibold">{{ $used }}</span> used • <span class="font-semibold">{{ $remaining }}</span> remaining • <span class="font-semibold">{{ $percent }}%</span> used
                        </div>
                    </div>

                    <!-- Actions Footer (Matched to User View) -->
                    <div class="pt-4 border-t border-gray-200 flex flex-wrap gap-3">
                         <a href="{{ route('admin.subscriptions.edit', $subscription) }}" 
                           class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.414 2.586a2 2 0 112.828 2.828L11.828 15H9v-2.828L18.414 2.586z"/>
                            </svg>
                            Edit Subscription
                        </a>
                        
                        <form action="{{ route('admin.subscriptions.destroy', $subscription) }}" method="POST" onsubmit="return confirm('Delete this subscription?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg shadow transition">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11v6m4-6v6M9 7h6"/>
                                </svg>
                                Delete Subscription
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Other Subscriptions History (MOVED UP to match User Order) -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gradient-to-r from-orange-600 to-orange-700 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">Subscription History</h2>
                </div>
                <div class="p-6">
                    @if($history->count() > 0)
                        <div class="space-y-3">
                            @foreach($history as $s)
                                @php
                                    $bgClass = 'bg-gray-50'; // default
                                    if ($s->status === 'active') {
                                        $bgClass = 'bg-green-50 border border-green-200';
                                    } elseif ($s->status === 'upgraded') {
                                        $bgClass = 'bg-gray-100 border border-gray-200';
                                    } elseif ($s->status === 'expired') {
                                        $bgClass = 'bg-red-50 border border-red-200';
                                    }
                                @endphp
                                <a href="{{ route('admin.subscriptions.show', $s) }}" class="block">
                                    <div class="flex items-center justify-between p-3 rounded-lg hover:shadow-sm transition {{ $bgClass }}">
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $s->plan->name }}</p>
                                            <p class="text-sm text-gray-600">
                                                {{ $s->created_at->timezone('Asia/Kolkata')->format('M d, Y') }} • Sessions: {{ $s->remaining_sessions }} • Status: {{ ucfirst($s->status) }}
                                            </p>
                                        </div>
                                        <div class="text-right text-sm text-gray-500">
                                            <div>{{ $s->valid_until ? \Carbon\Carbon::parse($s->valid_until)->format('M d, Y') : '—' }}</div>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No other subscriptions found</p>
                    @endif
                </div>
            </div>

            <!-- Session Usage History (MOVED DOWN to match User Order) -->
             <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">Session Usage History ({{ $redemptions->total() }})</h2>
                </div>

                <div class="p-0">
                    @if($redemptions->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Activity</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
                                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Deduction</th>
                                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Balance After</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($redemptions as $redemption)
                                    @php
                                        $meta = $redemption->meta ?? [];
                                        $topic = 'Unknown Session';
                                        $displayId = '—';
                                        $actualTime = $redemption->created_at;
                                        
                                        if (!empty($meta['zoom_meeting_id'])) {
                                            $zm = \App\Models\ZoomMeeting::find($meta['zoom_meeting_id']);
                                            if ($zm) {
                                                $topic = $zm->topic;
                                                $displayId = $zm->meeting_id;
                                                $actualTime = $zm->start_time; // Always use meeting start time
                                            }
                                        }
                                        if ($topic === 'Unknown Session' && !empty($meta['recording_id'])) {
                                            $rec = \App\Models\Recording::with('meeting')->find($meta['recording_id']);
                                            if ($rec) {
                                                $topic = $rec->meeting->topic ?? 'Recording #' . $rec->id;
                                                $displayId = $rec->meeting->meeting_id ?? $rec->id;
                                                if ($rec->meeting) {
                                                    $actualTime = $rec->meeting->start_time;
                                                }
                                            }
                                        }
                                        if ($topic === 'Unknown Session') {
                                            $topic = $meta['meeting_topic'] ?? ($meta['recording_title'] ?? 'Unknown Session');
                                            $displayId = $meta['meeting_id'] ?? ($meta['zoom_meeting_id'] ?? ($meta['recording_id'] ?? '—'));
                                        }
                                    @endphp
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ \Carbon\Carbon::parse($actualTime)->timezone('Asia/Kolkata')->format('M d, Y h:i A') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($redemption->source === 'zoom_attendance')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    Live Class
                                                </span>
                                            @elseif($redemption->source === 'recording_access')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                    Recording
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    Other
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $topic }}</div>
                                            <div class="text-xs text-gray-500">ID: {{ $displayId }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <span class="text-sm font-bold text-red-600">-{{ $redemption->sessions_used }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <span class="text-sm text-gray-500">{{ $redemption->remaining_after }}</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="px-6 py-4 border-t border-gray-200">
                            {{ $redemptions->links() }}
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-8">No usage history for this subscription</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Sidebar -->
        <div class="space-y-6">
            <!-- Actions -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gradient-to-r from-gray-700 to-gray-800 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">Actions</h2>
                </div>
                <div class="p-6 space-y-3">
                    <a href="{{ route('admin.subscriptions.edit', $subscription) }}" 
                       class="w-full inline-flex items-center justify-center px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.414 2.586a2 2 0 112.828 2.828L11.828 15H9v-2.828L18.414 2.586z"/>
                        </svg>
                        Edit Subscription
                    </a>
                    
                    <a href="{{ route('admin.users.show', $subscription->user_id) }}" 
                       class="w-full inline-flex items-center justify-center px-4 py-3 bg-orange-600 hover:bg-orange-700 text-white rounded-lg shadow transition">
                       View User Profile
                    </a>

                    <form action="{{ route('admin.subscriptions.destroy', $subscription) }}" method="POST" onsubmit="return confirm('Delete this subscription?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full inline-flex items-center justify-center px-4 py-3 bg-red-600 hover:bg-red-700 text-white rounded-lg shadow transition">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11v6m4-6v6M9 7h6"/>
                            </svg>
                            Delete Subscription
                        </button>
                    </form>
                </div>
            </div>

            <!-- Stats -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">Statistics</h2>
                </div>
                <div class="p-6 space-y-4">
                     <div class="grid grid-cols-2 gap-4 text-center">
                        <div>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['attendance_count'] }}</p>
                            <p class="text-xs text-gray-500 mt-1">Live Classes</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['recording_count'] }}</p>
                            <p class="text-xs text-gray-500 mt-1">Recordings</p>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-gray-200 grid grid-cols-2 gap-4 text-center">
                        <div>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['remaining_sessions'] }}</p>
                            <p class="text-sm text-gray-500 mt-1">Remaining Sessions</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-gray-900">{{ $subscription->valid_until ? \Carbon\Carbon::parse($subscription->valid_until)->format('M d, Y') : '—' }}</p>
                            <p class="text-sm text-gray-500 mt-1">Valid Until</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
