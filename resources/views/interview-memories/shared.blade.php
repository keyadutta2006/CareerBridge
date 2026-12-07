@extends('layouts.app')

@section('title', 'Shared Interview - CareerBridge')

@section('content')
<div class="cb-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">{{ $memory->title }}</h3>
        <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm">Back to Home</a>
    </div>

    <div class="mb-4">
        <span class="badge bg-primary-subtle text-primary">{{ ucfirst($memory->interview_type) }}</span>
        <span class="cb-badge ms-2 cb-badge-success">Shared</span>
    </div>

    @if($memory->recording_url)
        <div class="mb-4">
            <h6 class="mb-2">Recording</h6>
            <video controls class="w-100" style="max-height: 400px;">
                <source src="{{ asset('storage/' . $memory->recording_url) }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
    @endif

    @if($memory->transcript)
        <div class="mb-4">
            <h6 class="mb-2">Transcript</h6>
            <div class="bg-light p-3 rounded" style="max-height: 300px; overflow-y: auto;">
                {{ $memory->transcript }}
            </div>
        </div>
    @endif

    @if($memory->ai_summary)
        <div class="mb-4">
            <h6 class="mb-2">AI Summary</h6>
            <div class="bg-light p-3 rounded">
                {{ $memory->ai_summary }}
            </div>
        </div>
    @endif

    @if($memory->key_topics && count($memory->key_topics) > 0)
        <div class="mb-4">
            <h6 class="mb-2">Key Topics</h6>
            <div class="d-flex flex-wrap gap-2">
                @foreach($memory->key_topics as $topic)
                    <span class="badge bg-secondary-subtle text-secondary">{{ $topic }}</span>
                @endforeach
            </div>
        </div>
    @endif

    <div class="mb-4">
        <h6 class="mb-2">Interview Details</h6>
        <dl class="row mb-0 small">
            <dt class="col-sm-3 text-muted">Date</dt>
            <dd class="col-sm-9">{{ $memory->interview_date->format('d M Y H:i') }}</dd>
            
            <dt class="col-sm-3 text-muted">Type</dt>
            <dd class="col-sm-9">{{ ucfirst($memory->interview_type) }}</dd>
            
            <dt class="col-sm-3 text-muted">Candidate</dt>
            <dd class="col-sm-9">{{ $memory->student->user->name }}</dd>
            
            <dt class="col-sm-3 text-muted">Company</dt>
            <dd class="col-sm-9">{{ $memory->company->name ?? 'N/A' }}</dd>
        </dl>
    </div>
</div>
@endsection