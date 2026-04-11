@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Meeting-wise Participants</h1>
                <p class="text-gray-600 mt-1">View participants for each meeting</p>
            </div>
            <a href="{{ route('admin.zoom-meetings.index') }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg shadow-md transition duration-150 flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Back to Meetings</span>
            </a>
        </div>
    </div>

    <!-- Meetings Table -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Meeting Details</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Schedule</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Invited</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Attended</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Attendance Rate</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($meetings as $meeting)
                        @php
                            $invitedCount = $meeting->registrants_count;
                            $attendedCount = $meeting->attended_count;
                            $attendanceRate = $invitedCount > 0 ? round(($attendedCount / $invitedCount) * 100) : 0;
                            $isUpcoming = $meeting->start_time > now();
                        @endphp
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-red-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-semibold text-gray-900">{{ $meeting->topic }}</div>
                                        <div class="text-xs text-gray-500">ID: {{ $meeting->meeting_id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">{{ $meeting->start_time->format('M d, Y') }}</div>
                                <div class="text-xs text-gray-500">{{ $meeting->start_time->format('h:i A') }} • {{ $meeting->duration }} min</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($isUpcoming)
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                        Upcoming
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                        Completed
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button onclick="showParticipants({{ $meeting->id }}, '{{ $meeting->topic }}', true)" 
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 hover:bg-blue-200 transition cursor-pointer">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                                    </svg>
                                    {{ $invitedCount }}
                                </button>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if(!$isUpcoming)
                                    <button onclick="showParticipants({{ $meeting->id }}, '{{ $meeting->topic }}', false)" 
                                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 hover:bg-green-200 transition cursor-pointer">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                                        </svg>
                                        {{ $attendedCount }}
                                    </button>
                                @else
                                    <span class="text-gray-400 text-sm">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if(!$isUpcoming && $invitedCount > 0)
                                    <div class="flex items-center justify-center space-x-2">
                                        <div class="w-24 bg-gray-200 rounded-full h-2">
                                            <div class="bg-green-600 h-2 rounded-full" style="width: {{ $attendanceRate }}%"></div>
                                        </div>
                                        <span class="text-sm font-medium text-gray-700">{{ $attendanceRate }}%</span>
                                    </div>
                                @else
                                    <span class="text-gray-400 text-sm">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('admin.zoom-meetings.show', $meeting) }}" 
                                   class="text-blue-600 hover:text-blue-900 transition" title="View Details">
                                    <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No meetings</h3>
                                <p class="mt-1 text-sm text-gray-500">No meetings found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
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
let participantsPollInterval;

function showParticipants(meetingId, meetingTopic, isUpcoming) {
    const label = isUpcoming ? 'Invited' : 'Attended';
    document.getElementById('modalTitle').textContent = meetingTopic + ' - ' + label;
    document.getElementById('participantsModal').classList.remove('hidden');
    
    // Initial loading state
    document.getElementById('participantsList').innerHTML = '<div class="text-center py-4"><svg class="animate-spin h-8 w-8 mx-auto text-red-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><p class="mt-2 text-gray-600">Loading participants...</p></div>';
    
    // Clear any existing poll
    if (participantsPollInterval) clearInterval(participantsPollInterval);

    // Initial fetch
    fetchParticipants(meetingId);

    // Poll every 5 seconds if upcoming (for real-time invite status)
    if (isUpcoming) {
        participantsPollInterval = setInterval(() => {
            fetchParticipants(meetingId, true); // true = silent update (no loading spinner)
        }, 5000);
    }
}

function fetchParticipants(meetingId, silent = false) {
    fetch(`{{ url('/admin/zoom-meetings-get-participants') }}/${meetingId}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        credentials: 'same-origin'
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Failed to load');
            }
            return response.json();
        })
        .then(data => {
            if (data.participants && data.participants.length > 0) {
                let html = '';
                data.participants.forEach(participant => {
                    // Status Badge Coloring logic
                    let statusColor = 'bg-gray-100 text-gray-800'; // Default (unknown)
                    if (participant.status === 'joined') statusColor = 'bg-green-100 text-green-800';
                    else if (participant.status === 'invited') statusColor = 'bg-blue-100 text-blue-800';
                    else if (participant.status === 'registered') statusColor = 'bg-yellow-100 text-yellow-800'; // Pending email
                    
                    // Add label text fix for registered
                    let statusLabel = participant.status.charAt(0).toUpperCase() + participant.status.slice(1);
                    if (participant.status === 'registered') statusLabel = 'Pending Email';

                    html += `
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                            <div class="flex items-center space-x-3">
                                <div class="h-10 w-10 rounded-full bg-red-100 flex items-center justify-center">
                                    <span class="text-red-600 font-bold">${participant.name.charAt(0).toUpperCase()}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">${participant.name}</p>
                                    <p class="text-xs text-gray-500">${participant.email}</p>
                                    ${participant.join_time ? `<p class="text-xs text-gray-400">Joined: ${participant.join_time}</p>` : ''}
                                    ${participant.duration ? `<p class="text-xs text-gray-400">Duration: ${participant.duration} min</p>` : ''}
                                </div>
                            </div>
                            <span class="px-2 py-1 text-xs font-medium rounded-full ${statusColor}">
                                ${statusLabel}
                            </span>
                        </div>
                    `;
                });
                document.getElementById('participantsList').innerHTML = html;
            } else {
                document.getElementById('participantsList').innerHTML = '<div class="text-center py-8 text-gray-500">No participants found</div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            if (!silent) {
                document.getElementById('participantsList').innerHTML = '<div class="text-center py-8 text-red-500">Error loading participants: ' + error.message + '</div>';
            }
        });
}

function closeModal() {
    document.getElementById('participantsModal').classList.add('hidden');
    if (participantsPollInterval) {
        clearInterval(participantsPollInterval);
        participantsPollInterval = null;
    }
}

// Close modal when clicking outside
document.getElementById('participantsModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});
</script>
@endpush

@endsection
