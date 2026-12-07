@extends('layouts.app')

@section('title', 'Aggregate Evaluation - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Aggregate Evaluation Results</h3>
    <a href="{{ route('blind-evaluations.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

@if($application)
<div class="cb-card p-4 mb-4">
    <h5 class="mb-2">{{ $application->internship ? $application->internship->title : $application->placement->title }}</h5>
    <p class="text-muted mb-0">Candidate: {{ $application->student->user->name }}</p>
</div>
@endif

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="cb-card p-3 text-center">
            <div class="cb-stat-num text-primary">{{ number_format($avgScores['technical'] ?? 0, 1) }}</div>
            <div class="small text-muted">Technical</div>
            <div class="progress mt-2" style="height: 6px;">
                <div class="progress-bar bg-primary" style="width: {{ ($avgScores['technical'] ?? 0) * 10 }}%"></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="cb-card p-3 text-center">
            <div class="cb-stat-num text-info">{{ number_format($avgScores['communication'] ?? 0, 1) }}</div>
            <div class="small text-muted">Communication</div>
            <div class="progress mt-2" style="height: 6px;">
                <div class="progress-bar bg-info" style="width: {{ ($avgScores['communication'] ?? 0) * 10 }}%"></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="cb-card p-3 text-center">
            <div class="cb-stat-num text-warning">{{ number_format($avgScores['problem_solving'] ?? 0, 1) }}</div>
            <div class="small text-muted">Problem Solving</div>
            <div class="progress mt-2" style="height: 6px;">
                <div class="progress-bar bg-warning" style="width: {{ ($avgScores['problem_solving'] ?? 0) * 10 }}%"></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="cb-card p-3 text-center">
            <div class="cb-stat-num text-success">{{ number_format($avgScores['cultural_fit'] ?? 0, 1) }}</div>
            <div class="small text-muted">Cultural Fit</div>
            <div class="progress mt-2" style="height: 6px;">
                <div class="progress-bar bg-success" style="width: {{ ($avgScores['cultural_fit'] ?? 0) * 10 }}%"></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="cb-card p-4">
            <h5 class="mb-3">Recommendation Distribution</h5>
            @foreach(['strong_hire' => 'Strong Hire', 'hire' => 'Hire', 'no_hire' => 'No Hire', 'strong_no_hire' => 'Strong No Hire'] as $key => $label)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="cb-badge 
                        @if($key === 'strong_hire') cb-badge-success
                        @elseif($key === 'hire') cb-badge-info
                        @elseif($key === 'no_hire') cb-badge-warning
                        @else cb-badge-danger @endif">
                        {{ $label }}
                    </span>
                    <strong>{{ $recommendations[$key] ?? 0 }}</strong>
                </div>
            @endforeach
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="cb-card p-4">
            <h5 class="mb-3">Individual Evaluations</h5>
            @foreach($evaluations as $eval)
            <div class="border-bottom pb-3 mb-3">
                <div class="d-flex justify-content-between">
                    <span>{{ $eval->evaluator->name }}</span>
                    <span class="fw-bold">{{ number_format($eval->averageScore(), 1) }}</span>
                </div>
                <small class="text-muted">{{ str_replace('_', ' ', ucfirst($eval->recommendation)) }}</small>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection