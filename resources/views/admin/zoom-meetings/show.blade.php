@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">{{ $zoomMeeting->topic }}</h1>
                <p class="text-gray-600 mt-1">Meeting Details</p>
            </div>
            <a href="{{ route('admin.zoom-meetings.index') }}" 
               class="text-red-600 hover:text-red-700 font-medium flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Back to Meetings</span>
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
        <!-- Main Meeting Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Meeting Details Card -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">Meeting Information</h2>
                </div>

                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Meeting ID</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $zoomMeeting->meeting_id }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Password</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $zoomMeeting->password ?? 'None' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Start Time</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $zoomMeeting->start_time->format('M d, Y') }}</p>
                            <p class="text-sm text-gray-600">{{ $zoomMeeting->start_time->format('h:i A') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Duration</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $zoomMeeting->duration }} minutes</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Status</p>
                            <div class="mt-1">
                                @if($zoomMeeting->is_upcoming)
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                        Scheduled
                                    </span>
                                @elseif($zoomMeeting->is_past)
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                        Completed
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        Live
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Created By</p>
                            <p class="text-lg font-semibold text-gray-900">{{ $zoomMeeting->creator->name ?? 'System' }}</p>
                        </div>
                    </div>

                    @if($zoomMeeting->description)
                        <div class="pt-4 border-t border-gray-200">
                            <p class="text-sm text-gray-500 mb-2">Description</p>
                            <p class="text-gray-900">{{ $zoomMeeting->description }}</p>
                        </div>
                    @endif

                    <div class="pt-4 border-t border-gray-200 flex flex-wrap gap-3">
                        @if(config('app.demo_mode'))
                        <button onclick="alert('No API allowed on demo'); return false;" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg shadow opacity-50 cursor-not-allowed">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                            </svg>
                            Start Meeting (Host)
                        </button>
                        <button onclick="alert('No API allowed on demo'); return false;" class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg shadow opacity-50 cursor-not-allowed">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Join Meeting
                        </button>
                        <button onclick="alert('No API allowed on demo'); return false;" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg shadow opacity-50 cursor-not-allowed">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                            </svg>
                            Copy Link
                        </button>
                        @else
                        <a href="{{ $zoomMeeting->start_url }}" target="_blank" 
                           class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                            </svg>
                            Start Meeting (Host)
                        </a>
                        <a href="{{ $zoomMeeting->join_url }}" target="_blank" 
                           class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg shadow transition">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Join Meeting
                        </a>
                        <button onclick="copyToClipboard('{{ $zoomMeeting->join_url }}')"
                           class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg shadow transition">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                            </svg>
                            Copy Link
                        </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Participants Card -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gradient-to-r from-orange-600 to-orange-700 px-6 py-4 flex justify-between items-center">
                    @if($zoomMeeting->start_time->isFuture())
                        <h2 class="text-xl font-semibold text-white">Invited Participants ({{ $registrants->count() }})</h2>
                        @if(config('app.demo_mode'))
                        <button onclick="alert('No API allowed on demo'); return false;" class="px-3 py-1 bg-white text-orange-600 rounded text-sm font-semibold shadow opacity-50 cursor-not-allowed">
                            + Add Participant
                        </button>
                        @else
                        <button onclick="document.getElementById('addParticipantModal').classList.remove('hidden')" 
                                class="px-3 py-1 bg-white text-orange-600 rounded text-sm font-semibold hover:bg-orange-50 transition shadow">
                            + Add Participant
                        </button>
                        @endif
                    @else
                        <h2 class="text-xl font-semibold text-white">Participants ({{ $zoomMeeting->attendances->count() }})</h2>
                    @endif
                </div>

    <!-- Add Participant Modal -->
    <div id="addParticipantModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 text-center sm:p-0">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-gray-900 bg-opacity-60 transition-opacity backdrop-blur-sm" aria-hidden="true" onclick="document.getElementById('addParticipantModal').classList.add('hidden')"></div>

            <!-- Modal Panel -->
            <div class="relative inline-block bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-md sm:w-full border border-gray-100">
                <form action="{{ route('admin.zoom-meetings.add-participant', $zoomMeeting) }}" method="POST">
                    @csrf
                    
                    <!-- Header -->
                    <div class="bg-gray-50 px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="bg-orange-100 p-2 rounded-full">
                                <svg class="h-6 w-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg leading-6 font-bold text-gray-900" id="modal-title">
                                Add Participant
                            </h3>
                        </div>
                        <button type="button" class="text-gray-400 hover:text-gray-500 transition-colors" onclick="document.getElementById('addParticipantModal').classList.add('hidden')">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Body -->
                    <div class="px-6 py-6">
                        <p class="text-sm text-gray-600 mb-6 bg-orange-50 text-orange-800 p-4 rounded-xl border border-orange-100 flex items-start">
                            <svg class="w-5 h-5 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Manually add a guest to the meeting. They will receive an email invitation instantly.</span>
                        </p>
                        
                        <div class="space-y-5">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
                                <input type="text" name="name" id="name" required 
                                    class="block w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all duration-200"
                                    placeholder="e.g. YTWP">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email Address</label>
                                <input type="email" name="email" id="email" required 
                                    class="block w-full px-4 py-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-900 placeholder-gray-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 transition-all duration-200"
                                    placeholder="admin@yogatimewithprachi.com">
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="bg-gray-50 px-6 py-4 flex flex-row-reverse gap-3">
                        @if(config('app.demo_mode'))
                        <button type="button" onclick="alert('No API allowed on demo'); return false;" class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-2.5 bg-orange-600 text-white font-semibold rounded-xl shadow-lg opacity-50 cursor-not-allowed">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                            </svg>
                            Add & Invite
                        </button>
                        @else
                        <button type="submit" class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-2.5 bg-orange-600 hover:bg-orange-700 text-white font-semibold rounded-xl shadow-lg shadow-orange-500/30 hover:shadow-orange-500/40 hover:-translate-y-0.5 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                            </svg>
                            Add & Invite
                        </button>
                        @endif
                        <button type="button" class="mt-3 sm:mt-0 w-full sm:w-auto inline-flex justify-center items-center px-6 py-2.5 bg-white border border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50 hover:text-gray-900 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-200" onclick="document.getElementById('addParticipantModal').classList.add('hidden')">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
                <div class="p-6">
                    @if($zoomMeeting->start_time->isFuture())
                        @if($registrants->count() > 0)
                            <div class="space-y-3 max-h-96 overflow-y-auto pr-1">
                                @foreach($registrants as $registrant)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                        <div class="flex items-center">
                                            <div class="bg-orange-100 rounded-full p-2 mr-3">
                                                <span class="text-orange-600 font-bold">
                                                    {{ strtoupper(substr(($registrant->user->name ?? $registrant->first_name ?? $registrant->email ?? 'G'), 0, 1)) }}
                                                </span>
                                            </div>
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $registrant->user->name ?? ($registrant->first_name ?: 'Guest') }}</p>
                                                <p class="text-sm text-gray-500">{{ $registrant->user->email ?? $registrant->email ?? 'N/A' }}</p>
                                                <div class="text-xs text-gray-400 mt-1">
                                                    <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 inline-block">
                                                        {{ $registrant->user ? 'Portal User' : 'Guest Registrant' }}
                                                    </span>
                                                    <span class="ml-2 text-gray-500">Invited via {{ $registrant->is_manual ? 'Manual Invite' : 'Auto Invite' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-right text-xs text-gray-500">
                                            <div>Invited {{ $registrant->created_at->format('M d, h:i A') }}</div>
                                            @if($registrant->invited_at)
                                                <div>Notified {{ $registrant->invited_at->format('M d, h:i A') }}</div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-8">No participants have been invited yet.</p>
                        @endif
                    @else
                        @if($zoomMeeting->attendances->count() > 0)
                            <div class="space-y-3 max-h-96 overflow-y-auto pr-1">
                                @foreach($zoomMeeting->attendances as $attendance)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                        <div class="flex items-center">
                                            <div class="bg-orange-100 rounded-full p-2 mr-3">
                                                <span class="text-orange-600 font-bold">
                                                    {{ strtoupper(substr($attendance->display_name ?? 'U', 0, 1)) }}
                                                </span>
                                            </div>
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $attendance->display_name }}</p>
                                                <p class="text-sm text-gray-500">{{ $attendance->display_email ?? 'N/A' }}</p>
                                                <div class="text-xs text-gray-400 mt-1">
                                                    <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 inline-block">
                                                        {{ $attendance->user ? 'Portal User' : 'Guest' }}
                                                    </span>
                                                    @if($attendance->join_time)
                                                        <span class="ml-2 text-gray-500">Joined {{ $attendance->join_time->format('M d, h:i A') }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $attendance->status === 'joined' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                                {{ ucfirst($attendance->status ?? 'joined') }}
                                            </span>
                                            <div class="text-xs text-gray-500 mt-2">
                                                Duration: {{ $attendance->duration ? round($attendance->duration / 60, 2) . ' min' : 'N/A' }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-8">No attendance records yet. Sync to pull the latest participants.</p>
                        @endif
                    @endif
                </div>
            </div>
        </div>

        <!-- Actions & Recording Sidebar -->
        <div class="space-y-6">
            <!-- Invitation Status Section -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden mb-6">
                <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white">Invitation Status</h3>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            @include("admin.zoom-meetings.partials.invite-status-badge", ["meeting" => $zoomMeeting])
                        </div>
                        <div>
                            @include("admin.zoom-meetings.partials.retry-invite-button", ["meeting" => $zoomMeeting])
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gradient-to-r from-gray-700 to-gray-800 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">Actions</h2>
                </div>
                <div class="p-6 space-y-3">
                    @if(config('app.demo_mode'))
                        @if($zoomMeeting->is_upcoming)
                            <button onclick="alert('No API allowed on demo'); return false;" class="w-full inline-flex items-center justify-center px-4 py-3 bg-orange-600 text-white rounded-lg shadow opacity-50 cursor-not-allowed">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                Edit Meeting
                            </button>
                        @endif
                        <button onclick="alert('No API allowed on demo'); return false;" class="w-full inline-flex items-center justify-center px-4 py-3 bg-red-600 text-white rounded-lg shadow opacity-50 cursor-not-allowed">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Delete Meeting
                        </button>
                    @else
                        @if($zoomMeeting->is_upcoming)
                            <a href="{{ route('admin.zoom-meetings.edit', $zoomMeeting) }}" 
                               class="w-full inline-flex items-center justify-center px-4 py-3 bg-orange-600 hover:bg-orange-700 text-white rounded-lg shadow transition">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                Edit Meeting
                            </a>
                        @endif
                        <form action="{{ route('admin.zoom-meetings.destroy', $zoomMeeting) }}" method="POST" 
                              onsubmit="return confirm('Are you sure you want to delete this meeting?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="w-full inline-flex items-center justify-center px-4 py-3 bg-red-600 hover:bg-red-700 text-white rounded-lg shadow transition">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                Delete Meeting
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Zoom Meeting Recording (Cloud recordings via DB) -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 px-6 py-4 flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-white">Zoom Meeting Recording</h2>
                    @if($zoomMeeting->is_past)
                        @if(config('app.demo_mode'))
                            <button type="button" onclick="alert('No API allowed on demo'); return false;" class="inline-flex items-center px-3 py-2 bg-white/10 text-white text-xs font-medium rounded-lg border border-white/30 opacity-50 cursor-not-allowed">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582M20 20v-5h-.581M5.5 9A7.5 7.5 0 0119 9M4 14a7.5 7.5 0 0013.5 0"></path>
                                </svg>
                                Sync from Zoom
                            </button>
                        @else
                            <form method="POST" action="{{ route('admin.zoom-meetings.recordings.sync', $zoomMeeting) }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-3 py-2 bg-white/10 hover:bg-white/20 text-white text-xs font-medium rounded-lg border border-white/30">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582M20 20v-5h-.581M5.5 9A7.5 7.5 0 0119 9M4 14a7.5 7.5 0 0013.5 0"></path>
                                    </svg>
                                    Sync from Zoom
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
                <div class="p-6 space-y-3">
                    @if($zoomMeeting->is_past)
                        @php
                            $availableRecordings = $zoomMeeting->recordings->where('status', 'available');
                        @endphp

                        @if($availableRecordings->count() > 0)
                            <p class="text-sm text-gray-600 mb-2">These recordings are stored on Zoom cloud and managed through this panel. Playback is streaming-only.</p>
                            <div class="space-y-3">
                                @foreach($availableRecordings as $index => $recording)
                                    <div class="border border-gray-200 rounded-lg p-3 bg-gray-50">
                                        <p class="text-sm font-medium text-gray-900 flex items-center justify-between">
                                            <span>Recording {{ $index + 1 }}</span>
                                            @if($recording->recorded_at)
                                                <span class="text-xs text-gray-500">
                                                    {{ $recording->recorded_at->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}
                                                </span>
                                            @endif
                                        </p>
                                        <div class="mt-3 flex flex-wrap gap-2">
                                            @if($recording->play_url)
                                                @if(config('app.demo_mode'))
                                                    <button onclick="alert('No API allowed on demo'); return false;" class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-xs font-medium rounded-lg shadow opacity-50 cursor-not-allowed">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                        Watch Recording
                                                    </button>
                                                @else
                                                    <a href="{{ $recording->play_url }}" target="_blank"
                                                       class="inline-flex items-center px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg shadow transition">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                        Watch Recording
                                                    </a>
                                                @endif
                                            @endif

                                            @if(config('app.demo_mode'))
                                                <button type="button" onclick="alert('No API allowed on demo'); return false;" class="inline-flex items-center px-3 py-2 bg-red-600 text-white text-xs font-medium rounded-lg shadow opacity-50 cursor-not-allowed">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                    Delete Recording
                                                </button>
                                            @else
                                                <form action="{{ route('admin.zoom-meetings.recordings.destroy', [$zoomMeeting, $recording]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this recording from Zoom? This action cannot be undone.');">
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
                                        </div>
                                        @if($recording->expires_at)
                                            <p class="mt-2 text-xs text-gray-500">
                                                Auto-deletes after: {{ $recording->expires_at->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}
                                            </p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm text-gray-600">No synced Zoom cloud recordings found yet. Use "Sync from Zoom" after Zoom has processed the recording.</p>
                        @endif
                    @else
                        <p class="text-sm text-gray-600">Recording information will appear here once the meeting has completed and Zoom has processed the recording.</p>
                    @endif
                </div>
            </div>

            <!-- Meeting Stats -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4">
                    <h2 class="text-xl font-semibold text-white">Statistics</h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="text-center">
                        <p class="text-3xl font-bold text-gray-900">{{ $displayParticipantCount }}</p>
                        <p class="text-sm text-gray-500">{{ $zoomMeeting->is_upcoming ? 'Invited Participants' : 'Total Participants' }}</p>
                    </div>
                    @if($zoomMeeting->is_upcoming)
                        <div class="text-center pt-4 border-t border-gray-200">
                            <p class="text-lg font-semibold text-blue-600">{{ $zoomMeeting->start_time->diffForHumans() }}</p>
                            <p class="text-sm text-gray-500">Until meeting starts</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            alert('Meeting link copied to clipboard!');
        }, function(err) {
            console.error('Could not copy text: ', err);
        });
    }
</script>
@endpush

@endsection
