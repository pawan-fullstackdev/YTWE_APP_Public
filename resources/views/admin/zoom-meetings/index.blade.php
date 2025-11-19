@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Zoom Meetings</h1>
                <p class="text-gray-600 mt-1">Manage your virtual yoga sessions</p>
            </div>
            <div class="flex space-x-4">
                <form action="{{ route('admin.zoom-meetings.sync') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-lg shadow-md transition duration-150 flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        <span>Sync Meetings</span>
                    </button>
                </form>
                <a href="{{ route('admin.zoom-meetings.create') }}" 
                   class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg shadow-md transition duration-150 flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Create New Meeting</span>
                </a>
            </div>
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

    <!-- Stats Cards with Instant Filter -->
    <div x-data="{ filter: 'all' }" class="mb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div @click="filter = 'all'" 
               :class="filter === 'all' ? 'ring-2 ring-red-500' : ''"
               class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500 hover:shadow-lg transition cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Meetings</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalMeetings }}</p>
                    </div>
                    <div class="bg-red-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div @click="filter = 'upcoming'" 
               :class="filter === 'upcoming' ? 'ring-2 ring-blue-500' : ''"
               class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Upcoming</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $upcomingCount }}</p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div @click="filter = 'completed'" 
               :class="filter === 'completed' ? 'ring-2 ring-green-500' : ''"
               class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Completed</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $completedCount }}</p>
                    </div>
                    <div class="bg-green-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <a href="{{ route('admin.zoom-meetings.participants') }}" 
               class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500 hover:shadow-lg transition cursor-pointer">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-medium">Total Participants</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalParticipants }}</p>
                    </div>
                    <div class="bg-orange-100 rounded-full p-3">
                        <svg class="w-8 h-8 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                </div>
            </a>
        </div>

    <!-- Meetings Table -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Meeting Details</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Schedule</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Participants</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($meetings as $meeting)
                        @php
                            $isUpcoming = $meeting->start_time > now();
                            $isPast = $meeting->start_time < now();
                        @endphp
                        <tr class="hover:bg-gray-50 transition duration-150"
                            x-show="filter === 'all' || (filter === 'upcoming' && {{ $isUpcoming ? 'true' : 'false' }}) || (filter === 'completed' && {{ $isPast ? 'true' : 'false' }})">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-red-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        @php
                                            $autoRecording = data_get($meeting->settings, 'auto_recording') === 'cloud';
                                        @endphp
                                        <div class="text-sm font-semibold text-gray-900">
                                            {{ $meeting->topic }}
                                            @if($autoRecording)
                                                <span class="ml-2 inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-semibold bg-red-100 text-red-700">
                                                    <i class="fas fa-circle mr-1 text-[8px]"></i>
                                                    Rec
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-xs text-gray-500">ID: {{ $meeting->meeting_id }}</div>
                                        @if($meeting->description)
                                            <div class="text-xs text-gray-600 mt-1">{{ Str::limit($meeting->description, 50) }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">{{ $meeting->start_time->format('M d, Y') }}</div>
                                <div class="text-xs text-gray-500">{{ $meeting->start_time->format('h:i A') }} • {{ $meeting->duration }} min</div>
                                @if($meeting->is_upcoming)
                                    <div class="text-xs text-blue-600 mt-1">{{ $meeting->start_time->diffForHumans() }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    // For upcoming meetings: show invited count (registrants)
                                    // For past meetings: show attended count (attendance with status=joined)
                                    if ($meeting->start_time > now()) {
                                        $count = $meeting->registrants()->count();
                                        $label = 'Invited';
                                        $bgColor = 'bg-blue-100 text-blue-800';
                                    } else {
                                        $count = $meeting->attendances()->where('status', 'joined')->count();
                                        $label = 'Attended';
                                        $bgColor = 'bg-green-100 text-green-800';
                                    }
                                @endphp
                                <button onclick="showParticipants({{ $meeting->id }}, '{{ $meeting->topic }}', {{ $meeting->start_time > now() ? 'true' : 'false' }})" 
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $bgColor }} hover:opacity-80 transition cursor-pointer">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                                    </svg>
                                    {{ $count }} {{ $label }}
                                </button>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($meeting->is_upcoming)
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                        Scheduled
                                    </span>
                                @elseif($meeting->is_past)
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                        Completed
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        Live
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    @if($meeting->is_upcoming)
                                        <a href="{{ route('admin.zoom-meetings.edit', $meeting) }}" 
                                           class="text-orange-600 hover:text-orange-900 transition" title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.zoom-meetings.show', $meeting) }}" 
                                       class="text-blue-600 hover:text-blue-900 transition" title="View Details">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>
                                    <a href="{{ $meeting->join_url }}" target="_blank" 
                                       class="text-green-600 hover:text-green-900 transition" title="Join Meeting">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.zoom-meetings.destroy', $meeting) }}" method="POST" class="inline" 
                                          onsubmit="return confirm('Are you sure you want to delete this meeting? This action cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 transition" title="Delete">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No meetings</h3>
                                <p class="mt-1 text-sm text-gray-500">Get started by creating a new Zoom meeting.</p>
                                <div class="mt-6">
                                    <a href="{{ route('admin.zoom-meetings.create') }}" 
                                       class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700">
                                        <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                        Create Meeting
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    </div>
    
    <!-- Pagination -->
    @if($meetings->hasPages())
        <div class="mt-6">
            {{ $meetings->links() }}
        </div>
    @endif
</div>

<!-- Participants Modal -->
<div id="participantsModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center pb-3 border-b">
            <h3 class="text-xl font-semibold text-gray-900" id="modalTitle">Participants</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div class="mt-4">
            <div id="participantsList" class="space-y-2 max-h-96 overflow-y-auto">
                <!-- Participants will be loaded here -->
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
async function showParticipants(meetingId, meetingTopic, isUpcoming) {
    document.getElementById('modalTitle').textContent = meetingTopic + ' - Participants';
    document.getElementById('participantsModal').classList.remove('hidden');
    document.getElementById('participantsList').innerHTML = '<div class="text-center py-4">Loading...</div>';
    
    try {
        const response = await fetch(`{{ url('/admin/zoom-meetings-get-participants') }}/${meetingId}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        
        if (!response.ok) {
            throw new Error('HTTP ' + response.status);
        }
        
        const data = await response.json();
        console.log('Data:', data);
        
        if (!data.participants || data.participants.length === 0) {
            document.getElementById('participantsList').innerHTML = '<div class="text-center py-8 text-gray-500">No participants</div>';
            return;
        }
        
        let html = '';
        data.participants.forEach(p => {
            const statusColor = p.status === 'joined' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800';
            const typeColor = p.type === 'Portal User' ? 'bg-indigo-100 text-indigo-800' : 'bg-gray-200 text-gray-700';
            html += `
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="h-10 w-10 rounded-full bg-red-100 flex items-center justify-center">
                            <span class="text-red-600 font-bold">${p.name[0].toUpperCase()}</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">${p.name}</p>
                            <p class="text-xs text-gray-500">${p.email}</p>
                            <span class="inline-flex mt-1 px-2 py-0.5 text-[11px] font-medium rounded-full ${typeColor}">${p.type}</span>
                        </div>
                    </div>
                    <span class="px-2 py-1 text-xs font-medium rounded-full ${statusColor}">${p.status}</span>
                </div>
            `;
        });
        document.getElementById('participantsList').innerHTML = html;
    } catch (error) {
        console.error('Error:', error);
        document.getElementById('participantsList').innerHTML = '<div class="text-center py-8 text-red-500">Error: ' + error.message + '</div>';
    }
}

function closeModal() {
    document.getElementById('participantsModal').classList.add('hidden');
}

document.getElementById('participantsModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});
</script>
@endpush

@endsection
