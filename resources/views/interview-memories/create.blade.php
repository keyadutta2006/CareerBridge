@extends('layouts.app')

@section('title', 'Record Interview - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Record Interview Memory</h3>
    <a href="{{ route('interview-memories.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="cb-card p-4">
    <form method="POST" action="{{ route('interview-memories.store') }}" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-3">
            <label class="form-label">Application <span class="text-danger">*</span></label>
            <select name="application_id" class="form-select" required>
                <option value="">Select an application...</option>
                @foreach($applications as $app)
                    <option value="{{ $app->id }}">
                        {{ $app->internship ? $app->internship->title : $app->placement->title }} 
                        at {{ $app->internship ? $app->internship->company->name : $app->placement->company->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control" required maxlength="255" placeholder="e.g., Technical Round with TechNova">
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Interview Date <span class="text-danger">*</span></label>
                <input type="datetime-local" name="interview_date" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Interview Type <span class="text-danger">*</span></label>
                <select name="interview_type" class="form-select" required>
                    <option value="phone">Phone Screen</option>
                    <option value="video">Video Call</option>
                    <option value="onsite">On-site</option>
                    <option value="technical">Technical</option>
                    <option value="hr">HR/Behavioral</option>
                    <option value="final">Final Round</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Recording (Optional)</label>
            <input type="file" name="recording" class="form-control" accept=".mp4,.webm,.mov,.mp3,.wav,.m4a">
            <div class="form-text">Max 100MB. Video: MP4, WebM, MOV. Audio: MP3, WAV, M4A</div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-cb">Record Interview</button>
            <a href="{{ route('interview-memories.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection