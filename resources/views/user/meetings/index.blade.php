@extends('layouts.user')

@section('page-title', 'Upcoming Yoga Sessions')

@section('content')
<div class="space-y-6">
    
    <!-- Header -->
    <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-lg shadow-lg p-8 mb-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-4xl font-bold flex items-center">
                    <i class="fas fa-spa mr-3"></i>
                    Upcoming Yoga Sessions
                </h1>
                <p class="mt-2 text-red-100">Join your scheduled yoga classes</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-lotus text-6xl text-white opacity-20"></i>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Sessions</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-video text-blue-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Upcoming</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['upcoming'] }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-calendar-check text-green-600 text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-gray-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Completed</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['past'] }}</p>
                </div>
                <div class="bg-gray-100 rounded-full p-3">
                    <i class="fas fa-history text-gray-600 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="bg-white rounded-lg shadow-md p-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-gray-800">Sessions List</h2>
            <div class="flex space-x-2">
                <a href="{{ route('user.meetings.index', ['filter' => 'upcoming']) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition {{ $filter === 'upcoming' ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    <i class="far fa-clock mr-1"></i> Upcoming
                </a>
                <a href="{{ route('user.meetings.index', ['filter' => 'past']) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition {{ $filter === 'past' ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    <i class="fas fa-check mr-1"></i> Past
                </a>
                <a href="{{ route('user.meetings.index', ['filter' => 'all']) }}" 
                   class="px-4 py-2 rounded-lg text-sm font-medium transition {{ $filter === 'all' ? 'bg-red-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    <i class="fas fa-list mr-1"></i> All
                </a>
            </div>
        </div>
    </div>

    <!-- Meetings Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Session Details
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Date & Time
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Duration
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($meetings as $meeting)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0 w-12 h-12 rounded-lg {{ $meeting->start_time->isFuture() ? 'bg-green-100' : 'bg-gray-100' }} flex items-center justify-center">
                                        <i class="fas fa-spa {{ $meeting->start_time->isFuture() ? 'text-green-600' : 'text-gray-600' }} text-xl"></i>
                                    </div>
                                    <div>
                                        @php
                                            $autoRecording = data_get($meeting->settings, 'auto_recording') === 'cloud';
                                        @endphp
                                        <p class="font-semibold text-gray-900">
                                            {{ $meeting->topic }}
                                            @if($autoRecording)
                                                <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-red-100 text-red-700">
                                                    <i class="fas fa-circle mr-1 text-[8px]"></i>
                                                    Recording
                                                </span>
                                            @endif
                                        </p>
                                        <p class="text-xs text-gray-500">ID: {{ $meeting->meeting_id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-medium text-gray-900">
                                    <i class="far fa-calendar mr-1 text-gray-400"></i>
                                    {{ $meeting->start_time->format('M d, Y') }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    <i class="far fa-clock mr-1"></i>
                                    {{ $meeting->start_time->format('h:i A') }}
                                </p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                    <i class="fas fa-hourglass-half mr-1"></i>
                                    {{ $meeting->duration }} min
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($meeting->start_time->isFuture())
                                    @if($meeting->start_time->diffInMinutes(now()) <= 15 && $meeting->start_time->diffInMinutes(now()) >= -30)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 animate-pulse">
                                            <i class="fas fa-circle mr-1 text-xs"></i>
                                            Live Now
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            <i class="far fa-clock mr-1"></i>
                                            Upcoming
                                        </span>
                                    @endif
                                @else
                                    @php
                                        $hasRecording = $meeting->recordings->where('status', 'available')->count() > 0;
                                    @endphp

                                    @if(!empty($meeting->is_missed_last_24h) && $meeting->is_missed_last_24h)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 mb-1">
                                            <i class="fas fa-exclamation-circle mr-1"></i>
                                            Missed (last 24h)
                                        </span>
                                        @if($hasRecording)
                                            <div>
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                                    <i class="fas fa-video mr-1"></i>
                                                    Recording available
                                                </span>
                                            </div>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                            <i class="fas fa-check mr-1"></i>
                                            Completed
                                        </span>
                                        @if($hasRecording)
                                            <div class="mt-1">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                                    <i class="fas fa-video mr-1"></i>
                                                    Recording available
                                                </span>
                                            </div>
                                        @endif
                                    @endif
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    @if($meeting->start_time->isFuture())
                                        @if($meeting->start_time->diffInMinutes(now()) <= 15 && $meeting->start_time->diffInMinutes(now()) >= -30)
                                            <a href="{{ $meeting->join_url }}" target="_blank"
                                               class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition text-sm font-medium shadow-md">
                                                <i class="fas fa-play mr-2"></i>
                                                Join Now
                                            </a>
                                        @else
                                            <button disabled
                                                    class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-500 rounded-lg cursor-not-allowed text-sm font-medium">
                                                <i class="fas fa-clock mr-2"></i>
                                                Not Started
                                            </button>
                                        @endif
                                    @endif

                                    <a href="{{ route('user.meetings.show', $meeting) }}"
                                       class="inline-flex items-center px-3 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition text-sm font-medium">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Details
                                    </a>

                                    @php
                                        $availableRecording = $meeting->recordings->where('status', 'available')->first();
                                        $canRequest = !empty($meeting->is_missed_last_24h) && $meeting->is_missed_last_24h && $availableRecording;
                                    @endphp

                                    @if($canRequest)
                                        <form method="POST" action="{{ route('user.recordings.request', [$meeting, $availableRecording]) }}"
                                              onsubmit="return confirm('Requesting this recording will deduct one session from your subscription. Once activated, the recording will be viewable for 24 hours only. Downloading is disabled.');">
                                            @csrf
                                            <button type="submit"
                                                    class="inline-flex items-center px-3 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-xs font-medium">
                                                <i class="fas fa-video mr-1"></i>
                                                Request Recording
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <i class="fas fa-calendar-times text-gray-300 text-6xl mb-4"></i>
                                <h3 class="text-lg font-medium text-gray-900 mb-2">No Sessions Found</h3>
                                <p class="text-gray-500">
                                    @if($filter === 'upcoming')
                                        You don't have any upcoming yoga sessions scheduled.
                                    @elseif($filter === 'past')
                                        You haven't attended any sessions yet.
                                    @else
                                        You don't have any sessions.
                                    @endif
                                </p>
                                @if(!auth()->user()->subscriptions()->where('status', 'active')->exists())
                                    <a href="{{ route('user.plans.index') }}" class="inline-block mt-4 px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-medium">
                                        <i class="fas fa-shopping-bag mr-2"></i>
                                        View Available Plans
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($meetings->hasPages())
            <div class="px-6 py-4 border-t bg-gray-50">
                {{ $meetings->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
