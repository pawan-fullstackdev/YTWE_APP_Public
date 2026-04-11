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
                @if(config('app.demo_mode'))
                <button type="button" onclick="alert('No API allowed on demo'); return false;"
                        class="bg-blue-600 text-white px-4 py-3 rounded-lg shadow-md flex items-center space-x-2 opacity-50 cursor-not-allowed">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    <span>Sync Meetings</span>
                </button>
                @else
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
                @endif
                @if(session('show_deduction_report'))
                <button onclick="openDeductionReport()" 
                        class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-3 rounded-lg shadow-md transition duration-150 flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>View Session Report</span>
                </button>
                @endif
                @if(config('app.demo_mode'))
                <button type="button" onclick="alert('No API allowed on demo'); return false;"
                   class="bg-red-600 text-white px-6 py-3 rounded-lg shadow-md flex items-center space-x-2 opacity-50 cursor-not-allowed">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Create New Meeting</span>
                </button>
                @else
                <a href="{{ route('admin.zoom-meetings.create') }}" 
                   class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-lg shadow-md transition duration-150 flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Create New Meeting</span>
                </a>
                @endif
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

    <!-- Bulk Actions & Pagination Controls -->
    <div class="bg-white shadow-md rounded-lg mb-4 p-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <!-- Bulk Delete -->
            <div class="flex items-center space-x-4">
                @if(config('app.demo_mode'))
                    <button type="button" disabled onclick="alert('No API allowed on demo'); return false;"
                            class="bg-gray-400 cursor-not-allowed text-white px-4 py-2 rounded-lg shadow-md flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        <span>Delete Selected (Disabled in Demo)</span>
                    </button>
                @else
                <form id="bulkDeleteForm" action="{{ route('admin.zoom-meetings.bulk-destroy') }}" method="POST" 
                      onsubmit="return confirmBulkDelete()">
                    @csrf
                    <input type="hidden" name="ids" id="bulkDeleteIds" value="">
                    <button type="submit" id="bulkDeleteBtn" disabled
                            class="bg-red-600 hover:bg-red-700 disabled:bg-gray-400 disabled:cursor-not-allowed text-white px-4 py-2 rounded-lg shadow-md transition duration-150 flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        <span>Delete Selected (<span id="selectedCount">0</span>)</span>
                    </button>
                </form>
                @endif
            </div>
            
            <!-- Per Page Selector -->
            <div class="flex items-center space-x-2">
                <label class="text-sm text-gray-600">Show:</label>
                <select id="perPageSelect" onchange="changePerPage(this.value)" 
                        class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500">
                    @foreach([10, 30, 50, 100, 500] as $perPage)
                        <option value="{{ $perPage }}" {{ request('per_page', 15) == $perPage ? 'selected' : '' }}>
                            {{ $perPage }} per page
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Meetings Table -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-center">
                            <input type="checkbox" id="selectAll" onclick="toggleSelectAll()" 
                                   class="w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500">
                        </th>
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
                            <td class="px-4 py-4 text-center">
                                <input type="checkbox" name="meeting_checkbox" value="{{ $meeting->id }}" 
                                       onclick="updateBulkSelection()" 
                                       class="meeting-checkbox w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500">
                            </td>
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
                                            $hasRecordings = ($meeting->recordings_count ?? 0) > 0;
                                        @endphp
                                        <div class="text-sm font-semibold text-gray-900">
                                            {{ $meeting->topic }}
                                            @if($hasRecordings)
                                                <span class="ml-2 inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-semibold bg-green-100 text-green-700" title="Recording available">
                                                    <svg class="w-3 h-3 mr-0.5" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd" />
                                                    </svg>
                                                    Recorded
                                                </span>
                                            @elseif($autoRecording)
                                                <span class="ml-2 inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-semibold bg-red-100 text-red-700" title="Recording scheduled">
                                                    <svg class="w-2 h-2 mr-0.5" fill="currentColor" viewBox="0 0 8 8">
                                                        <circle cx="4" cy="4" r="4" />
                                                    </svg>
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
                                <div class="text-sm text-gray-900">{{ optional($meeting->start_time)->format('M d, Y') ?? 'N/A' }}</div>
                                <div class="text-xs text-gray-500">{{ optional($meeting->start_time)->format('h:i A') ?? 'N/A' }} • {{ $meeting->duration }} min</div>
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
                                    @if(config('app.demo_mode'))
                                        <button type="button" onclick="alert('No API allowed on demo'); return false;" class="text-orange-600 opacity-50 cursor-not-allowed transition" title="Edit (Disabled in Demo)">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </button>
                                        <button type="button" onclick="alert('No API allowed on demo'); return false;" class="text-blue-600 opacity-50 cursor-not-allowed transition" title="View Details (Disabled in Demo)">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </button>
                                        <button type="button" onclick="alert('No API allowed on demo'); return false;" class="text-green-600 opacity-50 cursor-not-allowed transition" title="Join Meeting (Disabled in Demo)">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                            </svg>
                                        </button>
                                        <button type="button" onclick="alert('No API allowed on demo'); return false;" class="text-red-600 opacity-50 cursor-not-allowed transition" title="Delete (Disabled in Demo)">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    @else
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
                                    @endif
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
                                    @if(config('app.demo_mode'))
                                    <button type="button" onclick="alert('No API allowed on demo'); return false;" 
                                       class="inline-flex items-center px-4 py-2 shadow-sm text-sm font-medium rounded-md text-white bg-red-600 opacity-50 cursor-not-allowed">
                                        <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                        Create Meeting
                                    </button>
                                    @else
                                    <a href="{{ route('admin.zoom-meetings.create') }}" 
                                       class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700">
                                        <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                        Create Meeting
                                    </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    </div>
    
    <!-- Pagination with Per Page Info -->
    @if($meetings->hasPages())
        <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
            <div class="text-sm text-gray-600">
                Showing {{ $meetings->firstItem() }} to {{ $meetings->lastItem() }} of {{ $meetings->total() }} meetings
            </div>
            <div>
                {{ $meetings->appends(['per_page' => request('per_page', 15)])->links() }}
            </div>
        </div>
    @endif
</div>

<!-- Session Deduction Report Modal -->
<div id="deductionReportModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-10 mx-auto p-6 border w-11/12 md:w-4/5 lg:w-3/4 shadow-lg rounded-lg bg-white">
        <div class="flex justify-between items-center pb-4 border-b">
            <h3 class="text-2xl font-bold text-gray-900">📊 Session Deduction Report</h3>
            <button onclick="closeDeductionReport()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div class="mt-4">
            <div id="deductionReportContent" class="space-y-4">
                <div class="text-center py-8">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600"></div>
                    <p class="mt-2 text-gray-600">Loading session deduction report...</p>
                </div>
            </div>
        </div>
    </div>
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

// Bulk Delete Functions
function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.meeting-checkbox');
    checkboxes.forEach(cb => cb.checked = selectAll.checked);
    updateBulkSelection();
}

function updateBulkSelection() {
    const checkboxes = document.querySelectorAll('.meeting-checkbox:checked');
    const count = checkboxes.length;
    document.getElementById('selectedCount').textContent = count;
    document.getElementById('bulkDeleteBtn').disabled = count === 0;
    
    // Update hidden input with selected IDs
    const ids = Array.from(checkboxes).map(cb => cb.value);
    document.getElementById('bulkDeleteIds').value = JSON.stringify(ids);
    
    // Update select all checkbox state
    const allCheckboxes = document.querySelectorAll('.meeting-checkbox');
    document.getElementById('selectAll').checked = count > 0 && count === allCheckboxes.length;
    document.getElementById('selectAll').indeterminate = count > 0 && count < allCheckboxes.length;
}

function confirmBulkDelete() {
    const count = document.querySelectorAll('.meeting-checkbox:checked').length;
    if (count === 0) return false;
    return confirm(`Are you sure you want to delete ${count} meeting(s)? This action cannot be undone and will also delete the meetings from Zoom.`);
}

function changePerPage(value) {
    const url = new URL(window.location.href);
    url.searchParams.set('per_page', value);
    url.searchParams.delete('page'); // Reset to first page
    window.location.href = url.toString();
}

// Session Deduction Report Functions
async function openDeductionReport() {
    document.getElementById('deductionReportModal').classList.remove('hidden');
    document.getElementById('deductionReportContent').innerHTML = `
        <div class="text-center py-8">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600"></div>
            <p class="mt-2 text-gray-600">Loading session deduction report...</p>
        </div>
    `;
    
    try {
        const response = await fetch('{{ route('admin.zoom-meetings.deduction-report') }}');
        const data = await response.json();
        
        if (!data.success) {
            throw new Error(data.message || 'Failed to load report');
        }
        
        if (!data.grouped_deductions || data.grouped_deductions.length === 0) {
            document.getElementById('deductionReportContent').innerHTML = `
                <div class="text-center py-12">
                    <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <h3 class="mt-4 text-lg font-medium text-gray-900">No Session Deductions Found</h3>
                    <p class="mt-2 text-sm text-gray-500">No sessions were deducted in the last sync. This could mean:</p>
                    <ul class="mt-2 text-sm text-gray-500 list-disc list-inside">
                        <li>No new attendance records were processed</li>
                        <li>All attendees were guests (not portal users)</li>
                        <li>Sync was run more than 5 minutes ago</li>
                    </ul>
                </div>
            `;
            return;
        }
        
        let html = `
            <div class="bg-purple-50 border border-purple-200 rounded-lg p-4 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-lg font-semibold text-purple-900">Total Synchronized Deductions</h4>
                        <p class="text-sm text-purple-700">From the most recent sync session</p>
                    </div>
                    <div class="text-4xl font-bold text-purple-600">${data.total_deducted}</div>
                </div>
            </div>
            <div class="space-y-4">
        `;
        
        data.grouped_deductions.forEach((group, index) => {
            const isFirst = index === 0;
            const contentClass = isFirst ? '' : 'hidden';
            const iconRotation = isFirst ? 'rotate-180' : '';
            
            html += `
                <div class="border border-gray-200 rounded-xl overflow-hidden shadow-sm">
                    <!-- Meeting Header Toggle -->
                    <button onclick="toggleDeductionGroup('group-${group.meeting_id}')" 
                            class="w-full flex items-center justify-between px-6 py-4 bg-gray-50 hover:bg-gray-100 transition-colors">
                        <div class="flex items-center text-left">
                            <div class="h-8 w-8 rounded-lg bg-purple-600 flex items-center justify-center mr-3">
                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h5 class="text-sm font-bold text-gray-900">${group.meeting_title}</h5>
                                <p class="text-xs text-gray-500">${group.deductions.length} participants deducted • Total: ${group.meeting_total}</p>
                            </div>
                        </div>
                        <svg id="icon-group-${group.meeting_id}" class="h-5 w-5 text-gray-400 transform transition-transform ${iconRotation}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <!-- Meeting Deductions Table -->
                    <div id="group-${group.meeting_id}" class="${contentClass} border-t border-gray-200 transition-all duration-300">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50/50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">User</th>
                                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Plan</th>
                                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Sessions</th>
                                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase">Remaining</th>
                                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Time</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
            `;

            group.deductions.forEach(d => {
                const remainingColor = d.remaining_sessions <= 5 ? 'text-red-500 font-bold' : 'text-emerald-600';
                html += `
                    <tr>
                        <td class="px-6 py-3">
                            <div class="flex items-center">
                                <div class="h-8 w-8 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-700 font-bold text-xs">
                                    ${d.user_name.charAt(0)}
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-semibold text-gray-900">${d.user_name}</div>
                                    <div class="text-[10px] text-gray-400">${d.email}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-3">
                            <span class="px-2 py-0.5 text-[10px] font-medium rounded-full bg-gray-100 text-gray-600 border border-gray-200">
                                ${d.plan_name}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-center">
                            <span class="text-sm font-bold text-orange-600">-${d.sessions_deducted}</span>
                        </td>
                        <td class="px-6 py-3 text-center">
                            <span class="text-sm ${remainingColor}">${d.remaining_sessions}</span>
                        </td>
                        <td class="px-6 py-3 text-right text-[11px] text-gray-400">
                            ${d.deducted_at}
                        </td>
                    </tr>
                `;
            });

            html += `
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            `;
        });
        
        html += `</div>`;
        
        document.getElementById('deductionReportContent').innerHTML = html;
    } catch (error) {
        console.error('Error loading deduction report:', error);
        document.getElementById('deductionReportContent').innerHTML = `
            <div class="text-center py-12 text-red-500">
                <svg class="mx-auto h-16 w-16 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="mt-4 text-lg font-medium">Error Loading Report</h3>
                <p class="mt-2 text-sm">${error.message}</p>
            </div>
        `;
    }
}

function toggleDeductionGroup(groupId) {
    const content = document.getElementById(groupId);
    const icon = document.getElementById('icon-' + groupId);
    
    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        icon.classList.add('rotate-180');
    } else {
        content.classList.add('hidden');
        icon.classList.remove('rotate-180');
    }
}

function closeDeductionReport() {
    document.getElementById('deductionReportModal').classList.add('hidden');
}

document.getElementById('deductionReportModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeductionReport();
    }
});

// Bulk Delete Functions
function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.meeting-checkbox');
    checkboxes.forEach(cb => cb.checked = selectAll.checked);
    updateBulkSelection();
}

function updateBulkSelection() {
    const checkboxes = document.querySelectorAll('.meeting-checkbox:checked');
    const count = checkboxes.length;
    const ids = Array.from(checkboxes).map(cb => parseInt(cb.value));
    
    // Update button state
    const btn = document.getElementById('bulkDeleteBtn');
    btn.disabled = count === 0;
    document.getElementById('selectedCount').textContent = count;
    
    // Update hidden field with array of IDs
    document.getElementById('bulkDeleteIds').value = JSON.stringify(ids);
    
    // Update select all checkbox
    const allCheckboxes = document.querySelectorAll('.meeting-checkbox');
    const selectAll = document.getElementById('selectAll');
    selectAll.checked = count === allCheckboxes.length && count > 0;
}

// Handle bulk delete form submission
document.getElementById('bulkDeleteForm')?.addEventListener('submit', function(e) {
    const ids = JSON.parse(document.getElementById('bulkDeleteIds').value || '[]');
    
    // For Laravel, we need to send as ids[] array
    // Clear the JSON value and add individual inputs
    const form = this;
    document.getElementById('bulkDeleteIds').remove();
    
    ids.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'ids[]';
        input.value = id;
        form.appendChild(input);
    });
});
</script>
@endpush

@endsection
