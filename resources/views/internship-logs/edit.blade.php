@extends('layouts.app')

@section('title', 'Edit Weekly Log - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Edit Weekly Log</h3>
    <a href="{{ route('internship-logs.show', $internshipLog) }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="cb-card p-4">
    <form method="POST" action="{{ route('internship-logs.update', $internshipLog) }}">
        @csrf
        @method('PUT')
        
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label">Week Start Date <span class="text-danger">*</span></label>
                <input type="date" name="week_start_date" class="form-control" value="{{ $internshipLog->week_start_date->format('Y-m-d') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Week End Date <span class="text-danger">*</span></label>
                <input type="date" name="week_end_date" class="form-control" value="{{ $internshipLog->week_end_date->format('Y-m-d') }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Activities This Week <span class="text-danger">*</span></label>
            <textarea name="activities" class="form-control" rows="3" required>{{ $internshipLog->activities }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Key Learnings <span class="text-danger">*</span></label>
            <textarea name="learnings" class="form-control" rows="3" required>{{ $internshipLog->learnings }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Challenges Faced</label>
            <textarea name="challenges" class="form-control" rows="2">{{ $internshipLog->challenges }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Hours Worked</label>
            <input type="number" name="hours_worked" class="form-control" min="0" value="{{ $internshipLog->hours_worked }}">
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-cb">Update Log</button>
            <a href="{{ route('internship-logs.show', $internshipLog) }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection