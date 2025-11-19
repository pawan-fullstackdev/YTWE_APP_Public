@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Create New Class Schedule</h1>
        <a href="{{ route('admin.class-schedules.index') }}" class="text-blue-500 hover:text-blue-700">
            &larr; Back to Schedules
        </a>
    </div>

    <div class="bg-white shadow-md rounded p-6">
        @if($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.class-schedules.store') }}" class="space-y-6">
            @csrf

            <!-- Class Selection -->
            <div class="mb-6">
                <label for="class_id" class="block text-gray-700 font-medium mb-2">
                    Class <span class="text-red-500">*</span>
                </label>
                <select id="class_id" name="class_id" required 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Select a class --</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-sm text-gray-500">Select the class for this schedule</p>
            </div>

            <!-- Instructor Selection -->
            <div class="mb-6">
                <label for="instructor_id" class="block text-gray-700 font-medium mb-2">
                    Instructor <span class="text-red-500">*</span>
                </label>
                <select id="instructor_id" name="instructor_id" required 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Select an instructor --</option>
                    @foreach($instructors as $instructor)
                        <option value="{{ $instructor->id }}" {{ old('instructor_id') == $instructor->id ? 'selected' : '' }}>
                            {{ $instructor->name }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-sm text-gray-500">Select the instructor for this class</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Start Time -->
                <div class="mb-6">
                    <label for="start_time" class="block text-gray-700 font-medium mb-2">
                        Start Time <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" id="start_time" name="start_time" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           value="{{ old('start_time') }}">
                    <p class="mt-1 text-sm text-gray-500">When the class begins</p>
                </div>

                <!-- End Time -->
                <div class="mb-6">
                    <label for="end_time" class="block text-gray-700 font-medium mb-2">
                        End Time <span class="text-red-500">*</span>
                    </label>
                    <input type="datetime-local" id="end_time" name="end_time" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                           value="{{ old('end_time') }}">
                    <p class="mt-1 text-sm text-gray-500">When the class ends</p>
                </div>
            </div>

            <!-- Recurring -->
            <div class="mb-6">
                <div class="flex items-center">
                    <input type="checkbox" id="recurring" name="recurring" value="1" 
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                           {{ old('recurring') ? 'checked' : '' }}>
                    <label for="recurring" class="ml-2 block text-sm font-medium text-gray-700">
                        Recurring Schedule
                    </label>
                </div>
                <p class="mt-1 text-sm text-gray-500">Check if this is a recurring class</p>
            </div>

            <!-- Day of Week (shown only if recurring is checked) -->
            <div id="dayOfWeekContainer" class="mb-6 {{ old('recurring') ? '' : 'hidden' }}">
                <label for="day_of_week" class="block text-gray-700 font-medium mb-2">
                    Day of Week <span class="text-red-500">*</span>
                </label>
                <select id="day_of_week" name="day_of_week" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">-- Select a day --</option>
                    <option value="monday" {{ old('day_of_week') == 'monday' ? 'selected' : '' }}>Monday</option>
                    <option value="tuesday" {{ old('day_of_week') == 'tuesday' ? 'selected' : '' }}>Tuesday</option>
                    <option value="wednesday" {{ old('day_of_week') == 'wednesday' ? 'selected' : '' }}>Wednesday</option>
                    <option value="thursday" {{ old('day_of_week') == 'thursday' ? 'selected' : '' }}>Thursday</option>
                    <option value="friday" {{ old('day_of_week') == 'friday' ? 'selected' : '' }}>Friday</option>
                    <option value="saturday" {{ old('day_of_week') == 'saturday' ? 'selected' : '' }}>Saturday</option>
                    <option value="sunday" {{ old('day_of_week') == 'sunday' ? 'selected' : '' }}>Sunday</option>
                </select>
                <p class="mt-1 text-sm text-gray-500">Select the day for the recurring class</p>
            </div>

            <div class="flex items-center justify-end space-x-4 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.class-schedules.index') }}" 
                   class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Cancel
                </a>
                <button type="submit" 
                        class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Create Schedule
                </button>
            </div>
                </form>
            </div>
        </div>
@push('scripts')
<script>
    // Show/hide day of week based on recurring checkbox
    document.addEventListener('DOMContentLoaded', function() {
        const recurringCheckbox = document.getElementById('recurring');
        const dayOfWeekContainer = document.getElementById('dayOfWeekContainer');
        const dayOfWeekSelect = document.getElementById('day_of_week');
        
        // Initialize the day of week field based on page load
        if (recurringCheckbox.checked) {
            dayOfWeekContainer.classList.remove('hidden');
            dayOfWeekSelect.required = true;
        } else {
            dayOfWeekContainer.classList.add('hidden');
            dayOfWeekSelect.required = false;
        }

        // Toggle day of week field when checkbox changes
        recurringCheckbox.addEventListener('change', function() {
            if (this.checked) {
                dayOfWeekContainer.classList.remove('hidden');
                dayOfWeekSelect.required = true;
            } else {
                dayOfWeekContainer.classList.add('hidden');
                dayOfWeekSelect.required = false;
            }
        });

        // Set minimum date/time for start time to current date/time
        const now = new Date();
        const timezoneOffset = now.getTimezoneOffset() * 60000; // Convert minutes to milliseconds
        const localISOTime = (new Date(now - timezoneOffset)).toISOString().slice(0, 16);
        document.getElementById('start_time').min = localISOTime;
        document.getElementById('end_time').min = localISOTime;
    });
</script>
@endpush
@endsection
