@extends('layouts.app')

@section('title', 'Edit Yoga Session')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-edit"></i> Edit Yoga Session
                    </h4>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('zoom.update', $meeting) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Topic -->
                        <div class="mb-3">
                            <label for="topic" class="form-label">Session Topic <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('topic') is-invalid @enderror" 
                                   id="topic" 
                                   name="topic" 
                                   value="{{ old('topic', $meeting->topic) }}"
                                   required>
                            @error('topic')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="3">{{ old('description', $meeting->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <!-- Start Time -->
                            <div class="col-md-6 mb-3">
                                <label for="start_time" class="form-label">Start Date & Time <span class="text-danger">*</span></label>
                                <input type="datetime-local" 
                                       class="form-control @error('start_time') is-invalid @enderror" 
                                       id="start_time" 
                                       name="start_time" 
                                       value="{{ old('start_time', $meeting->start_time->format('Y-m-d\TH:i')) }}"
                                       min="{{ now()->format('Y-m-d\TH:i') }}"
                                       required>
                                @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Duration -->
                            <div class="col-md-6 mb-3">
                                <label for="duration" class="form-label">Duration (minutes) <span class="text-danger">*</span></label>
                                <select class="form-select @error('duration') is-invalid @enderror" 
                                        id="duration" 
                                        name="duration" 
                                        required>
                                    <option value="30" {{ old('duration', $meeting->duration) == 30 ? 'selected' : '' }}>30 minutes</option>
                                    <option value="45" {{ old('duration', $meeting->duration) == 45 ? 'selected' : '' }}>45 minutes</option>
                                    <option value="60" {{ old('duration', $meeting->duration) == 60 ? 'selected' : '' }}>60 minutes</option>
                                    <option value="90" {{ old('duration', $meeting->duration) == 90 ? 'selected' : '' }}>90 minutes</option>
                                    <option value="120" {{ old('duration', $meeting->duration) == 120 ? 'selected' : '' }}>120 minutes</option>
                                </select>
                                @error('duration')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Select Students -->
                        <div class="mb-4">
                            <label class="form-label">Select Students <span class="text-danger">*</span></label>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="selectAll" {{ count($students) === count($selectedUsers) ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="selectAll">
                                    Select All Students
                                </label>
                            </div>
                            <div class="border rounded p-3" style="max-height: 300px; overflow-y: auto;">
                                @forelse($students as $student)
                                    <div class="form-check">
                                        <input class="form-check-input student-checkbox" 
                                               type="checkbox" 
                                               name="user_ids[]" 
                                               value="{{ $student->id }}" 
                                               id="student{{ $student->id }}"
                                               {{ in_array($student->id, old('user_ids', $selectedUsers)) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="student{{ $student->id }}">
                                            {{ $student->name }} 
                                            <small class="text-muted">({{ $student->email }})</small>
                                        </label>
                                    </div>
                                @empty
                                    <p class="text-muted mb-0">No active students found. Please add students first.</p>
                                @endforelse
                            </div>
                            @error('user_ids')
                                <div class="text-danger mt-2"><small>{{ $message }}</small></div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('zoom.show', $meeting) }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Save Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Select All functionality
    document.addEventListener('DOMContentLoaded', function() {
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.student-checkbox');
        
        // Select/Deselect all checkboxes when the "Select All" checkbox is clicked
        if (selectAll) {
            selectAll.addEventListener('change', function() {
                checkboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
            });
            
            // Update the "Select All" checkbox when individual checkboxes are clicked
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const allChecked = Array.from(checkboxes).every(cb => cb.checked);
                    selectAll.checked = allChecked;
                });
            });
        }
    });
</script>
@endpush
