@extends('layouts.app')

@section('title', 'Yoga Session Details')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        @if($meeting->is_past)
                            <i class="fas fa-history text-muted"></i>
                        @else
                            <i class="fas fa-video text-primary"></i>
                        @endif
                        {{ $meeting->topic }}
                    </h4>
                    <div>
                        @if(!$meeting->is_past)
                            <a href="{{ $meeting->start_url }}" 
                               class="btn btn-success btn-sm" 
                               target="_blank"
                               title="Start Meeting">
                                <i class="fas fa-play"></i> Start
                            </a>
                        @endif
                        <a href="{{ route('zoom.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Session Details</h5>
                            <dl class="row">
                                <dt class="col-sm-4">Status</dt>
                                <dd class="col-sm-8">
                                    @if($meeting->is_past)
                                        <span class="badge bg-secondary">Completed</span>
                                    @else
                                        <span class="badge bg-primary">Upcoming</span>
                                    @endif
                                </dd>

                                <dt class="col-sm-4">Date & Time</dt>
                                <dd class="col-sm-8">{{ $meeting->formatted_start_time }}</dd>

                                <dt class="col-sm-4">Duration</dt>
                                <dd class="col-sm-8">{{ $meeting->duration }} minutes</dd>

                                <dt class="col-sm-4">Meeting ID</dt>
                                <dd class="col-sm-8">{{ $meeting->meeting_id }}</dd>

                                <dt class="col-sm-4">Password</dt>
                                <dd class="col-sm-8">{{ $meeting->password ?? 'None' }}</dd>

                                @if($meeting->is_past)
                                    <dt class="col-sm-4">Attendance</dt>
                                    <dd class="col-sm-8">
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
                                                {{ $attended }}/{{ $total }} ({{ $percentage }}%)
                                            </div>
                                        </div>
                                    </dd>
                                @endif
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <h5>Meeting Links</h5>
                            <div class="mb-3">
                                <label class="form-label">Join URL</label>
                                <div class="input-group">
                                    <input type="text" 
                                           class="form-control" 
                                           value="{{ $meeting->join_url }}" 
                                           readonly>
                                    <button class="btn btn-outline-secondary copy-btn" 
                                            type="button" 
                                            data-clipboard-text="{{ $meeting->join_url }}"
                                            title="Copy to clipboard">
                                        <i class="far fa-copy"></i>
                                    </button>
                                </div>
                            </div>

                            @if(!$meeting->is_past)
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i> 
                                    Share the join URL with your students. The meeting will be available 15 minutes before the scheduled time.
                                </div>
                            @endif
                        </div>
                    </div>

                    @if($meeting->description)
                        <div class="mb-4">
                            <h5>Description</h5>
                            <div class="p-3 bg-light rounded">
                                {!! nl2br(e($meeting->description)) !!}
                            </div>
                        </div>
                    @endif

                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Participants ({{ $meeting->attendances->count() }})</h5>
                            @if(!$meeting->is_past)
                                <a href="{{ route('zoom.edit', $meeting) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-user-edit"></i> Edit Participants
                                </a>
                            @else
                                <a href="{{ route('zoom.export', $meeting) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-file-export"></i> Export Attendance
                                </a>
                            @endif
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Status</th>
                                            @if($meeting->is_past)
                                                <th>Join Time</th>
                                                <th>Duration</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($meeting->attendances as $attendance)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $attendance->user->name }}</td>
                                                <td>{{ $attendance->user->email }}</td>
                                                <td>{!! $attendance->status_badge !!}</td>
                                                @if($meeting->is_past)
                                                    <td>
                                                        @if($attendance->join_time)
                                                            {{ $attendance->join_time->format('M j, Y g:i A') }}
                                                        @else
                                                            <span class="text-muted">N/A</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $attendance->formatted_duration }}</td>
                                                @endif
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="{{ $meeting->is_past ? '6' : '4' }}" class="text-center py-4">
                                                    No participants found for this session.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <div>
                        @if(!$meeting->is_past)
                            <form action="{{ route('zoom.sync', $meeting) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-sync-alt"></i> Sync Attendance
                                </button>
                            </form>
                        @endif
                    </div>
                    <div>
                        @if(!$meeting->is_past)
                            <a href="{{ route('zoom.edit', $meeting) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        @endif
                        <form action="{{ route('zoom.destroy', $meeting) }}" method="POST" class="d-inline" 
                              onsubmit="return confirm('Are you sure you want to delete this session? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.8/clipboard.min.js"></script>
<script>
    // Initialize clipboard.js
    document.addEventListener('DOMContentLoaded', function() {
        // Copy to clipboard functionality
        new ClipboardJS('.copy-btn');
        
        // Show tooltip on copy
        const copyButtons = document.querySelectorAll('.copy-btn');
        copyButtons.forEach(button => {
            button.addEventListener('click', function() {
                const originalTitle = this.getAttribute('title');
                this.setAttribute('title', 'Copied!');
                const tooltip = new bootstrap.Tooltip(this, {
                    trigger: 'manual'
                });
                tooltip.show();
                
                setTimeout(() => {
                    tooltip.hide();
                    this.setAttribute('title', originalTitle);
                }, 2000);
            });
        });
    });
</script>
@endpush
