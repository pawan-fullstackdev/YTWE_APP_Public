@extends('layouts.user')

@section('page-title', 'Meeting Details')

@section('content')
<div class="space-y-6">
    
    <!-- Back Button -->
    <a href="{{ route('user.meetings.index') }}" class="inline-flex items-center text-red-600 hover:text-red-700 font-medium">
        <i class="fas fa-arrow-left mr-2"></i> Back to Meetings
    </a>

    <!-- Meeting Info Card -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-red-600 to-red-700 text-white">
            <h1 class="text-2xl font-bold">{{ $meeting->topic }}</h1>
            <p class="text-red-100 mt-1">Meeting Details</p>
        </div>

        <div class="p-6 space-y-6">
            <!-- Description -->
            @if($meeting->description)
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-2">Description</h3>
                    <p class="text-gray-800">{{ $meeting->description }}</p>
                </div>
            @endif

            <!-- Meeting Details Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-calendar text-blue-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Date</p>
                        <p class="font-semibold text-gray-900">{{ $meeting->start_time->format('l, F d, Y') }}</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-clock text-green-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Time</p>
                        <p class="font-semibold text-gray-900">{{ $meeting->start_time->format('h:i A') }}</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-hourglass-half text-purple-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Duration</p>
                        <p class="font-semibold text-gray-900">{{ $meeting->duration }} minutes</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-info-circle text-yellow-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Status</p>
                        <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium {{ $meeting->start_time->isFuture() ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                            {{ $meeting->start_time->isFuture() ? 'Upcoming' : 'Completed' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Join Meeting Button -->
            @if($meeting->start_time->isFuture())
                <div class="border-t pt-6">
                    @if($meeting->start_time->diffInMinutes(now()) <= 15 && $meeting->start_time->diffInMinutes(now()) >= -30)
                        <a href="{{ $registrant->personalized_join_url ?? $meeting->join_url }}" target="_blank"
                           class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium">
                            <i class="fas fa-play mr-2"></i> Join Meeting Now
                        </a>
                        <p class="text-sm text-gray-500 mt-2">
                            <i class="fas fa-info-circle mr-1"></i>
                            Meeting is available to join
                        </p>
                    @else
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <p class="text-blue-800 font-medium">
                                <i class="fas fa-clock mr-2"></i>
                                Meeting will be available to join 15 minutes before start time
                            </p>
                            <p class="text-sm text-blue-600 mt-1">
                                Starts in {{ $meeting->start_time->diffForHumans() }}
                            </p>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Attendance Status -->
            @if($attendance)
                <div class="border-t pt-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Your Attendance</h3>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-medium text-green-900">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    You attended this meeting
                                </p>
                                @if($attendance->join_time)
                                    <p class="text-sm text-green-700 mt-1">
                                        Joined at: {{ $attendance->join_time->format('h:i A') }}
                                    </p>
                                @endif
                                @if($attendance->duration)
                                    <p class="text-sm text-green-700">
                                        Duration: {{ $attendance->duration }} minutes
                                    </p>
                                @endif
                            </div>
                            <span class="px-4 py-2 bg-green-100 text-green-800 rounded-full font-medium">
                                Attended
                            </span>
                        </div>
                    </div>
                </div>
            @elseif($meeting->start_time->isPast())
                <div class="border-t pt-6">
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <p class="text-gray-600">
                            <i class="fas fa-info-circle mr-2"></i>
                            No attendance record found for this meeting
                        </p>
                    </div>
                </div>
            @endif

            <!-- Meeting Credentials -->
            <div class="border-t pt-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Left Column: Meeting ID & Password -->
                    <div class="space-y-4">
                        <!-- Meeting ID -->
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-2 flex items-center">
                                <i class="fas fa-hashtag text-gray-500 mr-2"></i>
                                Meeting ID
                            </h3>
                            <div class="flex items-center space-x-2">
                                <code class="px-3 py-2 bg-gray-100 rounded text-gray-800 font-mono">{{ $meeting->meeting_id }}</code>
                                <button onclick="navigator.clipboard.writeText('{{ $meeting->meeting_id }}')" 
                                        class="px-3 py-2 bg-gray-200 hover:bg-gray-300 rounded text-gray-700 text-sm transition">
                                    <i class="fas fa-copy mr-1"></i> Copy
                                </button>
                            </div>
                        </div>

                        <!-- Meeting Password -->
                        @if($meeting->password)
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-2 flex items-center">
                                    <i class="fas fa-key text-yellow-500 mr-2"></i>
                                    Meeting Password
                                </h3>
                                <div class="flex items-center space-x-2">
                                    <code class="px-3 py-2 bg-gray-100 rounded text-gray-800 font-mono">{{ $meeting->password }}</code>
                                    <button onclick="navigator.clipboard.writeText('{{ $meeting->password }}')" 
                                            class="px-3 py-2 bg-gray-200 hover:bg-gray-300 rounded text-gray-700 text-sm transition">
                                        <i class="fas fa-copy mr-1"></i> Copy
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Right Column: Meeting Link -->
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 mb-2 flex items-center">
                            <i class="fas fa-link text-blue-500 mr-2"></i>
                            Meeting Link
                        </h3>
                        <div class="flex items-center space-x-2">
                            <code class="flex-1 px-3 py-2 bg-blue-50 border border-blue-200 rounded text-blue-800 font-mono text-sm truncate">
                                {{ $registrant->personalized_join_url ?? $meeting->join_url }}
                            </code>
                            <button onclick="navigator.clipboard.writeText('{{ $registrant->personalized_join_url ?? $meeting->join_url }}')" 
                                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded text-white text-sm transition flex items-center space-x-1">
                                <i class="fas fa-copy"></i>
                                <span>Copy</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
