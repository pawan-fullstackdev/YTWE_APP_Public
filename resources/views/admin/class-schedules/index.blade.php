@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Class Schedules</h1>
        <a href="{{ route('admin.class-schedules.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            Create New Schedule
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
                        <th class="py-3 px-6 text-center">Duration</th>
                        <th class="py-3 px-6 text-center">Recurring</th>
                        <th class="py-3 px-6 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm">
                    @foreach($classSchedules as $schedule)
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="py-3 px-6 text-left">
                                <div class="font-semibold">{{ config('app.demo_mode') ? 'Yoga Session #' . $schedule->id : ($schedule->class->name ?? 'N/A') }}</div>
                                <div class="text-xs text-gray-500">{{ $schedule->class->level ?? '' }}</div>
                            </td>
                            <td class="py-3 px-6">
                                {{ config('app.demo_mode') ? 'Senior Instructor' : ($schedule->instructor->name ?? 'N/A') }}
                            </td>
                            <td class="py-3 px-6 text-center">
                                <div>{{ $schedule->start_time->format('M d, Y') }}</div>
                                <div class="text-sm text-gray-500">
                                    {{ $schedule->start_time->format('h:i A') }} - {{ $schedule->end_time->format('h:i A') }}
                                </div>
                            </td>
                            <td class="py-3 px-6 text-center">
                                {{ $schedule->start_time->diffInMinutes($schedule->end_time) }} min
                            </td>
                            <td class="py-3 px-6 text-center">
                                @if($schedule->recurring)
                                    <span class="bg-blue-200 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                                        {{ ucfirst($schedule->day_of_week) }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="py-3 px-6 text-center">
                                <div class="flex item-center justify-center space-x-2">
                                    <a href="{{ route('admin.enrollments.show', $schedule->id) }}" 
                                       class="text-blue-600 hover:text-blue-900" title="Manage Enrollments">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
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
            <p class="text-gray-600">No class schedules found. Create your first schedule to get started.</p>
        </div>
    @endif
</div>
@endsection
