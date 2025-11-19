@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Class Enrollments</h1>
        <a href="{{ route('admin.enrollments.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            Create New Enrollment
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if($classSchedules->count() > 0)
        <div class="bg-white shadow-md rounded my-6">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                        <th class="py-3 px-6 text-left">Class</th>
                        <th class="py-3 px-6 text-left">Instructor</th>
                        <th class="py-3 px-6 text-center">Date & Time</th>
                        <th class="py-3 px-6 text-center">Enrollments</th>
                        <th class="py-3 px-6 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm">
                    @foreach($classSchedules as $schedule)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="py-3 px-6 text-left">
                                <div class="font-semibold">{{ $schedule->class->name ?? 'N/A' }}</div>
                                <div class="text-xs text-gray-500">{{ $schedule->class->level ?? '' }}</div>
                            </td>
                            <td class="py-3 px-6">
                                {{ $schedule->instructor->name ?? 'N/A' }}
                            </td>
                            <td class="py-3 px-6 text-center">
                                <div>{{ $schedule->start_time->format('M d, Y') }}</div>
                                <div class="text-sm text-gray-500">
                                    {{ $schedule->start_time->format('h:i A') }} - {{ $schedule->end_time->format('h:i A') }}
                                </div>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <span class="bg-blue-200 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                                    {{ $schedule->users_count }} enrolled
                                </span>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <div class="flex item-center justify-center">
                                    <a href="{{ route('admin.enrollments.show', $schedule->id) }}" 
                                       class="w-4 mr-2 transform hover:text-blue-500 hover:scale-110">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $classSchedules->links() }}
        </div>
    @else
        <div class="bg-white p-6 rounded shadow">
            <p class="text-gray-600">No class schedules found. Please create a class schedule first.</p>
        </div>
    @endif
</div>
@endsection
