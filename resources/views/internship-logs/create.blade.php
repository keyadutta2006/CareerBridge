@extends('layouts.app')

@section('title', 'Create Weekly Log - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Create Weekly Log</h3>
    <a href="{{ route('internship-logs.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="cb-card p-4">
    <form method="POST" action="{{ route('internship-logs.store') }}">
        @csrf
        
        <div class="mb-3">
            <label class="form-label">Application <span class="text-danger">*</span></label>
            <select name="application_id" class="form-select" required>
                <option value="">Select an application...</option>
                @foreach($applications as $app)
                    <option value="{{ $app->id }}">
                        {{ $app->internship->title }} ({{ $app->internship->company->name }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <label class="form-label">Week Number <span class="text-danger">*</span></label>
                <input type="number" name="week_number" class="form-control" min="1" max="52" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Week Start Date <span class="text-danger">*</span></label>
                <input type="date" name="week_start_date" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Week End Date <span class="text-danger">*</span></label>
                <input type="date" name="week_end_date" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Activities This Week <span class="text-danger">*</span></label>
            <textarea name="activities" class="form-control" rows="3" required placeholder="What did you work on this week?"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Key Learnings <span class="text-danger">*</span></label>
            <textarea name="learnings" class="form-control" rows="3" required placeholder="What did you learn?"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Challenges Faced</label>
            <textarea name="challenges" class="form-control" rows="2" placeholder="Any blockers or challenges?"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Hours Worked</label>
            <input type="number" name="hours_worked" class="form-control" min="0" value="0">
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-cb">Create Log</button>
            <a href="{{ route('internship-logs.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection