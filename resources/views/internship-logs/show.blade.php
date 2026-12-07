@extends('layouts.app')

@section('title', 'Week {{ $internshipLog->week_number }} Log - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Week {{ $internshipLog->week_number }} Log</h3>
    <a href="{{ route('internship-logs.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="cb-card p-4 mb-4">
            <div class="d-flex align-items-center gap-3 mb-3">
                <span class="cb-badge 
                    @if($internshipLog->status === 'approved') cb-badge-success
                    @elseif($internshipLog->status === 'rejected') cb-badge-danger
                    @elseif($internshipLog->status === 'submitted') cb-badge-info
                    @else cb-badge-secondary @endif">
                    {{ ucfirst($internshipLog->status) }}
                </span>
                <small class="text-muted">{{ $internshipLog->week_start_date->format('d M Y') }} - {{ $internshipLog->week_end_date->format('d M Y') }}</small>
            </div>
            
            <h6 class="mb-2">Activities</h6>
            <p class="text-muted">{{ $internshipLog->activities }}</p>
            
            <h6 class="mb-2 mt-3">Key Learnings</h6>
            <p class="text-muted">{{ $internshipLog->learnings }}</p>
            
            @if($internshipLog->challenges)
            <h6 class="mb-2 mt-3">Challenges</h6>
            <p class="text-muted">{{ $internshipLog->challenges }}</p>
            @endif
            
            <div class="mt-3">
                <strong>Hours Worked:</strong> {{ $internshipLog->hours_worked }}
            </div>
        </div>

        @if($internshipLog->mentor_signed_off)
        <div class="cb-card p-4 mb-4" style="border-left: 4px solid #059669;">
            <h6 class="text-success mb-2">Mentor Sign-Off</h6>
            <p class="mb-1"><strong>Signed by:</strong> {{ $internshipLog->mentor->name ?? 'Mentor' }}</p>
            <p class="mb-1"><strong>Date:</strong> {{ $internshipLog->signed_off_at->format('d M Y H:i') }}</p>
            @if($internshipLog->mentor_feedback)
                <p class="mb-0"><strong>Feedback:</strong> {{ $internshipLog->mentor_feedback }}</p>
            @endif
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="cb-card p-4">
            <h6 class="mb-3">Details</h6>
            <dl class="row mb-0 small">
                <dt class="col-sm-4 text-muted">Application</dt>
                <dd class="col-sm-8">
                    @if($internshipLog->application)
                        <a href="{{ $internshipLog->application->internship ? route('internships.show', $internshipLog->application->internship) : route('placements.show', $internshipLog->application->placement) }}">
                            {{ $internshipLog->application->internship ? $internshipLog->application->internship->title : $internshipLog->application->placement->title }}
                        </a>
                    @endif
                </dd>
                
                <dt class="col-sm-4 text-muted">Student</dt>
                <dd class="col-sm-8">{{ $internshipLog->student->user->name }}</dd>
                
                <dt class="col-sm-4 text-muted">Status</dt>
                <dd class="col-sm-8">
                    <span class="cb-badge 
                        @if($internshipLog->status === 'approved') cb-badge-success
                        @elseif($internshipLog->status === 'rejected') cb-badge-danger
                        @elseif($internshipLog->status === 'submitted') cb-badge-info
                        @else cb-badge-secondary @endif">
                        {{ ucfirst($internshipLog->status) }}
                    </span>
                </dd>
                
                <dt class="col-sm-4 text-muted">Created</dt>
                <dd class="col-sm-8">{{ $internshipLog->created_at->format('d M Y') }}</dd>
            </dl>
        </div>
    </div>
</div>
@endsection