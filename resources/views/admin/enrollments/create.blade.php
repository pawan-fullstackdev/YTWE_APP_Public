@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Enroll Students in a Class</h1>
        <a href="{{ route('admin.enrollments.index') }}" class="text-blue-500 hover:text-blue-700">
            &larr; Back to Enrollments
        </a>
    </div>

    <div class="bg-white shadow-md rounded p-6">
        @if($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.enrollments.store') }}" method="POST">
            @csrf
            
            <div class="mb-6">
                <label for="class_schedule_id" class="block text-gray-700 font-medium mb-2">
                    Select Class Schedule <span class="text-red-500">*</span>
                </label>
                <select name="class_schedule_id" id="class_schedule_id" 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                    required>
                    <option value="">-- Select a class schedule --</option>
                    @foreach($classSchedules as $schedule)
                        <option value="{{ $schedule->id }}">
                            {{ $schedule->class->name }} - {{ $schedule->start_time->format('M d, Y h:i A') }} ({{ $schedule->instructor->name }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">
                    Select Students <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse($users as $user)
                        <div class="flex items-center">
                            <input type="checkbox" name="user_ids[]" id="user_{{ $user->id }}" 
                                value="{{ $user->id }}" 
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="user_{{ $user->id }}" class="ml-2 text-gray-700">
                                {{ $user->name }} ({{ $user->email }})
                            </label>
                        </div>
                    @empty
                        <p class="text-gray-500">No students found. Please add users with 'user' role first.</p>
                    @endforelse
                </div>
            </div>

            <div class="flex items-center justify-end mt-8">
                <button type="button" 
                    onclick="window.location='{{ route('admin.enrollments.index') }}'" 
                    class="mr-4 text-gray-600 hover:text-gray-800">
                    Cancel
                </button>
                <button type="submit" 
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md transition duration-150 ease-in-out">
                    Enroll Students
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // You can add any JavaScript here if needed
    });
</script>
@endpush
@endsection
