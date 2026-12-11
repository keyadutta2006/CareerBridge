@extends('layouts.app')

@section('title', 'Blind Evaluation Details - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Blind Evaluation</h3>
    <a href="{{ route('blind-evaluations.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="cb-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Scores</h5>
                <span class="fw-bold text-primary">{{ number_format($blindEvaluation->averageScore(), 1) }}/10</span>
            </div>
            
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar" style="width: {{ $blindEvaluation->technical_score * 10 }}%">{{ $blindEvaluation->technical_score }}</div>
                    </div>
                    <small class="text-muted">Technical</small>
                </div>
                <div class="col-md-6">
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar" style="width: {{ $blindEvaluation->communication_score * 10 }}%">{{ $blindEvaluation->communication_score }}</div>
                    </div>
                    <small class="text-muted">Communication</small>
                </div>
                <div class="col-md-6">
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar" style="width: {{ $blindEvaluation->problem_solving_score * 10 }}%">{{ $blindEvaluation->problem_solving_score }}</div>
                    </div>
                    <small class="text-muted">Problem Solving</small>
                </div>
                <div class="col-md-6">
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar" style="width: {{ $blindEvaluation->cultural_fit_score * 10 }}%">{{ $blindEvaluation->cultural_fit_score }}</div>
                    </div>
                    <small class="text-muted">Cultural Fit</small>
                </div>
            </div>
            
            <div class="mb-3">
                <strong>Recommendation:</strong>
                <span class="cb-badge ms-2
                    @if($blindEvaluation->recommendation === 'strong_hire') cb-badge-success
                    @elseif($blindEvaluation->recommendation === 'hire') cb-badge-info
                    @elseif($blindEvaluation->recommendation === 'no_hire') cb-badge-warning
                    @else cb-badge-danger @endif">
                    {{ str_replace('_', ' ', ucfirst($blindEvaluation->recommendation)) }}
                </span>
            </div>
        </div>

        @if($blindEvaluation->strengths || $blindEvaluation->weaknesses || $blindEvaluation->overall_feedback)
        <div class="cb-card p-4 mb-4">
            @if($blindEvaluation->strengths)
            <h6 class="mb-2">Strengths</h6>
            <p class="text-muted mb-3">{{ $blindEvaluation->strengths }}</p>
            @endif
            
            @if($blindEvaluation->weaknesses)
            <h6 class="mb-2">Weaknesses</h6>
            <p class="text-muted mb-3">{{ $blindEvaluation->weaknesses }}</p>
            @endif
            
            @if($blindEvaluation->overall_feedback)
            <h6 class="mb-2">Overall Feedback</h6>
            <p class="text-muted mb-0">{{ $blindEvaluation->overall_feedback }}</p>
            @endif
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="cb-card p-4 mb-4">
            <h6 class="mb-3">Details</h6>
            <dl class="row mb-0 small">
                <dt class="col-sm-4 text-muted">Evaluator</dt>
                <dd class="col-sm-8">{{ $blindEvaluation->evaluator->name }}</dd>
                
                <dt class="col-sm-4 text-muted">Anonymous</dt>
                <dd class="col-sm-8">{{ $blindEvaluation->is_anonymous ? 'Yes' : 'No' }}</dd>
                
                <dt class="col-sm-4 text-muted">Date</dt>
                <dd class="col-sm-8">{{ $blindEvaluation->created_at->format('d M Y H:i') }}</dd>
                
                @if($blindEvaluation->application)
                <dt class="col-sm-4 text-muted">Application</dt>
                <dd class="col-sm-8">
                    <a href="{{ $blindEvaluation->application->internship ? route('internships.show', $blindEvaluation->application->internship) : route('placements.show', $blindEvaluation->application->placement) }}" class="text-dark text-decoration-none">
                        {{ $blindEvaluation->application->internship ? $blindEvaluation->application->internship->title : $blindEvaluation->application->placement->title }}
                    </a>
                </dd>
                @endif
            </dl>
        </div>
        
        @if($blindEvaluation->evaluator_id === auth()->id())
        <div class="cb-card p-4">
            <a href="{{ route('blind-evaluations.edit', $blindEvaluation) }}" class="btn btn-outline-primary w-100">Edit Evaluation</a>
        </div>
        @endif
    </div>
</div>
@endsection