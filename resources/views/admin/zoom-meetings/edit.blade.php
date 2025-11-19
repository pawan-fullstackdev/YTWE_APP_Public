@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Edit Zoom Meeting</h1>
                <p class="text-gray-600 mt-1">Update meeting details</p>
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

    <!-- Form Card -->
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 py-4">
            <h2 class="text-xl font-semibold text-white">Meeting Information</h2>
        </div>
        
        <div class="p-6">
            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 mb-6 rounded-r-lg" role="alert">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <p class="font-semibold mb-2">Please fix the following errors:</p>
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-4 mb-6 rounded-r-lg" role="alert">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <p class="font-medium">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            <form action="{{ route('admin.zoom-meetings.update', $zoomMeeting) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                
                <!-- Meeting Topic -->
                <div>
                    <label for="topic" class="block text-sm font-medium text-gray-700 mb-2">
                        Meeting Topic <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="topic" id="topic" 
                        value="{{ old('topic', $zoomMeeting->topic) }}" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                        placeholder="e.g., Morning Yoga Session"
                        required>
                    <p class="mt-2 text-sm text-gray-500">Give your meeting a descriptive title</p>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Description (Optional)
                    </label>
                    <textarea name="description" id="description" rows="4"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                        placeholder="Add meeting agenda or description...">{{ old('description', $zoomMeeting->description) }}</textarea>
                    <p class="mt-2 text-sm text-gray-500">Provide additional details about the session</p>
                </div>

                <!-- Date and Time Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Start Time -->
                    <div>
                        <label for="start_time" class="block text-sm font-medium text-gray-700 mb-2">
                            Start Date & Time <span class="text-red-500">*</span>
                        </label>
                        <input type="datetime-local" name="start_time" id="start_time" 
                            value="{{ old('start_time', $zoomMeeting->start_time->format('Y-m-d\TH:i')) }}" 
                            min="{{ now()->addMinutes(30)->format('Y-m-d\TH:i') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                            required>
                        <p class="mt-2 text-sm text-gray-500">When the meeting will start</p>
                    </div>

                    <!-- Duration -->
                    <div>
                        <label for="duration" class="block text-sm font-medium text-gray-700 mb-2">
                            Duration (minutes) <span class="text-red-500">*</span>
                        </label>
                        <select name="duration" id="duration" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                            required>
                            <option value="">Select duration</option>
                            @foreach([15, 30, 45, 60, 90, 120, 180, 240] as $minutes)
                                <option value="{{ $minutes }}" {{ (int) old('duration', $zoomMeeting->duration) === $minutes ? 'selected' : '' }}>
                                    {{ $minutes >= 60 ? ($minutes % 60 === 0 ? ($minutes / 60) . ' hour' . ($minutes > 60 ? 's' : '') : floor($minutes / 60) . ' hr ' . ($minutes % 60) . ' min') : $minutes . ' minutes' }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-2 text-sm text-gray-500">How long the session will last</p>
                    </div>
                </div>

                <!-- Registration Form Required -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-start">
                        <input type="checkbox" name="require_registration" id="require_registration" value="1"
                            {{ old('require_registration', $requiresRegistration) ? 'checked' : '' }}
                            class="h-5 w-5 text-red-600 focus:ring-red-500 border-gray-300 rounded mt-0.5">
                        <div class="ml-3">
                            <label for="require_registration" class="text-sm font-medium text-gray-900 cursor-pointer">
                                Require Registration Form
                            </label>
                            <p class="text-sm text-gray-600 mt-1">
                                If enabled, users must fill a registration form before joining the meeting
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Meeting Type: One-time or Recurring -->
                <div class="bg-white border border-gray-300 rounded-lg p-4">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Meeting Type <span class="text-red-500">*</span></label>
                    <div class="space-y-3">
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="radio" name="meeting_type" value="one-time" 
                                {{ old('meeting_type', $zoomMeeting->meeting_type ?? 'one-time') == 'one-time' ? 'checked' : '' }}
                                class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300">
                            <span class="text-sm font-medium text-gray-900">One-Time Meeting</span>
                        </label>
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="radio" name="meeting_type" value="recurring" 
                                {{ old('meeting_type', $zoomMeeting->meeting_type) == 'recurring' ? 'checked' : '' }}
                                class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300">
                            <span class="text-sm font-medium text-gray-900">Recurring Meeting</span>
                        </label>
                    </div>

                    <!-- Recurring Options (Hidden by default) -->
                    <div id="recurringOptions" class="mt-4 space-y-4 hidden">
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                            <p class="text-sm text-yellow-800">
                                <strong>Note:</strong> For recurring meetings, valid subscribers are checked daily. Guest/demo users will only have one-time access.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Frequency</label>
                                <select name="recurrence_type" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
                                    <option value="daily" {{ old('recurrence_type', data_get($recurrencePattern, 'type')) == 'daily' ? 'selected' : '' }}>Daily</option>
                                    <option value="weekly" {{ old('recurrence_type', data_get($recurrencePattern, 'type')) == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">End Type</label>
                                <select name="recurrence_end_type" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
                                    <option value="date" {{ old('recurrence_end_type', data_get($recurrencePattern, 'end_type')) == 'date' ? 'selected' : '' }}>End Date</option>
                                    <option value="occurrences" {{ old('recurrence_end_type', data_get($recurrencePattern, 'end_type')) == 'occurrences' ? 'selected' : '' }}>Number of Occurrences</option>
                                </select>
                            </div>
                        </div>

                        <div id="endDateField" class="hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                End Date <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="end_date" id="end_date" value="{{ old('end_date', data_get($recurrencePattern, 'end_date')) }}"
                                min="{{ now()->addDay()->format('Y-m-d') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
                            <p class="mt-2 text-sm text-gray-500">When the recurring meeting series will end</p>
                        </div>

                        <div id="occurrencesField" class="hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Number of Occurrences <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="occurrences" id="occurrences" value="{{ old('occurrences', data_get($recurrencePattern, 'occurrences', 10)) }}" min="1" max="50"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
                            <p class="mt-2 text-sm text-gray-500">How many times the meeting will repeat</p>
                        </div>

                        <div id="weeklyDaysField" class="hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Days (for Weekly)</label>
                            <div class="flex flex-wrap gap-2">
                                @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                                @php
                                    $isChecked = in_array($day, old('weekly_days', $weeklyDays ?? []), true);
                                @endphp
                                <label class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                                    <input type="checkbox" name="weekly_days[]" value="{{ $day }}" class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded" {{ $isChecked ? 'checked' : '' }}>
                                    <span class="ml-2 text-sm text-gray-700">{{ $day }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Auto-Invite Summary -->
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-green-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="ml-3 flex-1">
                            <h3 class="text-sm font-semibold text-green-900">Auto-Invite Valid Subscribers</h3>
                            <p class="text-sm text-green-800 mt-1">
                                <strong>{{ $users->count() }}</strong> users with active subscriptions (sessions > 0, valid till today) will be automatically invited.
                                Only these invited users can join via email login on Zoom.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Select Users -->
                @if($users->count() > 0)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">
                        Select Users to Invite
                    </label>
                    <p class="text-sm text-gray-600 mb-3">Check the students you want to invite to this meeting.</p>
                    <div class="border border-gray-300 rounded-lg p-4 max-h-64 overflow-y-auto bg-gray-50">
                        <div class="space-y-2">
                            @foreach($users as $user)
                                <div class="flex items-center py-2 px-3 hover:bg-white rounded transition">
                                    <input type="checkbox" name="user_ids[]" value="{{ $user->id }}" 
                                        id="user_{{ $user->id }}"
                                        class="user-checkbox h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded"
                                        {{ in_array($user->id, old('user_ids', $selectedUsers ?? [])) ? 'checked' : '' }}>
                                    <label for="user_{{ $user->id }}" class="ml-3 flex-1 cursor-pointer">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <span class="text-sm font-medium text-gray-900">{{ $user->name }}</span>
                                                <span class="text-xs text-gray-500 ml-2">{{ $user->email }}</span>
                                            </div>
                                            @if($user->subscription)
                                            <div class="text-xs text-gray-600">
                                                <span class="bg-blue-100 px-2 py-1 rounded">{{ $user->subscription->remaining_sessions }} sessions</span>
                                                <span class="bg-green-100 px-2 py-1 rounded ml-1">Valid till {{ optional($user->subscription->valid_until)->format('M d') }}</span>
                                            </div>
                                            @endif
                                        </div>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Manual Emails (Guest/Demo Users) -->
                <div>
                    <label for="manual_emails" class="block text-sm font-medium text-gray-700 mb-2">
                        Add Guest/Demo Emails (Optional)
                    </label>
                    <textarea name="manual_emails" id="manual_emails" rows="3"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                        placeholder="guest1@example.com, guest2@example.com, demo@example.com">{{ old('manual_emails', $manualEmails) }}</textarea>
                    <p class="mt-2 text-sm text-gray-500">
                        Add comma-separated emails for guests/demos. <strong class="text-orange-600">Note:</strong> For recurring meetings, these users will only have one-time access.
                    </p>
                </div>

                <!-- Recording Toggle -->
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <div class="flex items-start">
                        <input type="checkbox" name="recording_enabled" id="recording_enabled" value="1"
                            {{ old('recording_enabled', $recordingEnabled) ? 'checked' : '' }}
                            class="h-5 w-5 text-red-600 focus:ring-red-500 border-gray-300 rounded mt-0.5">
                        <div class="ml-3">
                            <label for="recording_enabled" class="text-sm font-medium text-gray-900 cursor-pointer">
                                Enable Zoom cloud recording
                            </label>
                            <p class="text-sm text-gray-600 mt-1">
                                When enabled, this meeting will be automatically recorded to Zoom cloud. The video stays on Zoom; only the recording links will be shown in your dashboard.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.zoom-meetings.index') }}" 
                        class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition">
                        Cancel
                    </a>
                    <button type="submit" 
                        class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg shadow-md transition duration-150 flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        <span>Update Meeting</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const meetingTypeRadios = document.querySelectorAll('input[name="meeting_type"]');
    const recurringOptions = document.getElementById('recurringOptions');
    const endDateInput = document.getElementById('end_date');
    const occurrencesInput = document.getElementById('occurrences');
    const endTypeSelect = document.querySelector('select[name="recurrence_end_type"]');
    const endDateField = document.getElementById('endDateField');
    const occurrencesField = document.getElementById('occurrencesField');
    const recurrenceTypeSelect = document.querySelector('select[name="recurrence_type"]');
    const weeklyDaysField = document.getElementById('weeklyDaysField');

    const toggleRecurringOptions = () => {
        const selectedType = document.querySelector('input[name="meeting_type"]:checked');
        const isRecurring = selectedType && selectedType.value === 'recurring';

        if (isRecurring) {
            recurringOptions?.classList.remove('hidden');
        } else {
            recurringOptions?.classList.add('hidden');
            if (endDateInput) endDateInput.required = false;
            if (occurrencesInput) occurrencesInput.required = false;
        }

        return isRecurring;
    };

    meetingTypeRadios.forEach(radio => {
        radio.addEventListener('change', () => {
            const isRecurring = toggleRecurringOptions();
            if (endTypeSelect) {
                endTypeSelect.dispatchEvent(new Event('change'));
            }
            if (isRecurring && recurrenceTypeSelect) {
                recurrenceTypeSelect.dispatchEvent(new Event('change'));
            }
        });
    });

    const applyEndTypeState = () => {
        if (!endTypeSelect) {
            return;
        }

        const isRecurring = document.querySelector('input[name="meeting_type"]:checked')?.value === 'recurring';
        if (endTypeSelect.value === 'date') {
            endDateField?.classList.remove('hidden');
            occurrencesField?.classList.add('hidden');
            if (endDateInput) endDateInput.required = isRecurring;
            if (occurrencesInput) occurrencesInput.required = false;
        } else {
            endDateField?.classList.add('hidden');
            occurrencesField?.classList.remove('hidden');
            if (endDateInput) endDateInput.required = false;
            if (occurrencesInput) occurrencesInput.required = isRecurring;
        }
    };

    const applyRecurrenceTypeState = () => {
        if (!recurrenceTypeSelect || !weeklyDaysField) {
            return;
        }

        if (recurrenceTypeSelect.value === 'weekly') {
            weeklyDaysField.classList.remove('hidden');
        } else {
            weeklyDaysField.classList.add('hidden');
        }
    };

    if (endTypeSelect) {
        endTypeSelect.addEventListener('change', applyEndTypeState);
    }

    if (recurrenceTypeSelect) {
        recurrenceTypeSelect.addEventListener('change', applyRecurrenceTypeState);
    }

    // Initial state
    toggleRecurringOptions();
    applyEndTypeState();
    applyRecurrenceTypeState();
});
</script>
@endpush
@endsection
