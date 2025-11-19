@extends('layouts.app')

@section('title', 'Yoga Sessions')

@section('content')
<div class="container">
    <div class="row justify-content-center mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">📅 Yoga Sessions</h4>
                    <a href="{{ route('zoom.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Schedule New Session
                    </a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <ul class="nav nav-tabs mb-4" id="meetingTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="upcoming-tab" data-bs-toggle="tab" 
                                data-bs-target="#upcoming" type="button" role="tab">
                                <i class="fas fa-calendar-day"></i> Upcoming
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="past-tab" data-bs-toggle="tab" 
                                data-bs-target="#past" type="button" role="tab">
                                <i class="fas fa-history"></i> Past Sessions
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="meetingTabsContent">
                        <!-- Upcoming Sessions -->
                        <div class="tab-pane fade show active" id="upcoming" role="tabpanel">
                            @if($meetings->where('start_time', '>', now())->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Topic</th>
                                                <th>Date & Time</th>
                                                <th>Duration</th>
                                                <th>Students</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($meetings->where('start_time', '>', now()) as $meeting)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        <a href="{{ route('zoom.show', $meeting) }}" class="text-decoration-none">
                                                            {{ $meeting->topic }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $meeting->formatted_start_time }}</td>
                                                    <td>{{ $meeting->duration }} minutes</td>
                                                    <td>{{ $meeting->students_count }}</td>
                                                    <td>
                                                        <span class="badge bg-primary">Scheduled</span>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('zoom.show', $meeting) }}" 
                                                           class="btn btn-sm btn-outline-primary" 
                                                           title="View">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('zoom.edit', $meeting) }}" 
                                                           class="btn btn-sm btn-outline-secondary" 
                                                           title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    No upcoming yoga sessions found. Schedule one now!
                                </div>
                            @endif
                        </div>

                        <!-- Past Sessions -->
                        <div class="tab-pane fade" id="past" role="tabpanel">
                            @if($meetings->where('start_time', '<=', now())->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Topic</th>
                                                <th>Date & Time</th>
                                                <th>Duration</th>
                                                <th>Students</th>
                                                <th>Attendance</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($meetings->where('start_time', '<=', now()) as $meeting)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        <a href="{{ route('zoom.show', $meeting) }}" class="text-decoration-none">
                                                            {{ $meeting->topic }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $meeting->formatted_start_time }}</td>
                                                    <td>{{ $meeting->duration }} minutes</td>
                                                    <td>{{ $meeting->students_count }}</td>
                                                    <td>
                                                        @php
                                                            $attended = $meeting->attendances->where('status', 'joined')->count();
                                                            $total = $meeting->attendances->count();
                                                            $percentage = $total > 0 ? round(($attended / $total) * 100) : 0;
                                                        @endphp
                                                        <div class="progress" style="height: 20px;">
                                                            <div class="progress-bar bg-success" role="progressbar" 
                                                                style="width: {{ $percentage }}%" 
                                                                aria-valuenow="{{ $percentage }}" 
                                                                aria-valuemin="0" 
                                                                aria-valuemax="100">
                                                                {{ $percentage }}%
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('zoom.show', $meeting) }}" 
                                                           class="btn btn-sm btn-outline-primary" 
                                                           title="View">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('zoom.export', $meeting) }}" 
                                                           class="btn btn-sm btn-outline-secondary" 
                                                           title="Export Attendance">
                                                            <i class="fas fa-file-export"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    No past yoga sessions found.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                @if($meetings->hasPages())
                    <div class="card-footer">
                        {{ $meetings->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Initialize tab functionality
    document.addEventListener('DOMContentLoaded', function() {
        const tabElms = document.querySelectorAll('button[data-bs-toggle="tab"]');
        tabElms.forEach(tabEl => {
            tabEl.addEventListener('click', function (e) {
                e.preventDefault();
                const tab = new bootstrap.Tab(this);
                tab.show();
            });
        });
    });
</script>
@endpush
