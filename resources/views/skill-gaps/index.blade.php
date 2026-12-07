@extends('layouts.app')

@section('title', 'Skill Gap Analysis - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Skill Opportunity Radar</h3>
    <a href="{{ route('skill-gaps.analyze') }}" class="btn btn-cb btn-sm">New Analysis</a>
</div>

@if($skillGaps->isEmpty())
    <div class="cb-card cb-empty-state">
        <div class="cb-empty-icon">&#128293;</div>
        <h4>No analyses yet</h4>
        <p class="text-muted">Analyze your skill gaps against target roles or specific opportunities.</p>
        <a href="{{ route('skill-gaps.analyze') }}" class="btn btn-cb btn-sm mt-2">Run Analysis</a>
    </div>
@else
    <div class="row g-4">
        @foreach($skillGaps as $gap)
        <div class="col-md-6 col-lg-4">
            <div class="cb-card cb-job h-100 d-flex flex-column p-4">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="cb-badge bg-primary-subtle text-primary">{{ $gap->target_role }}</span>
                    <div class="fw-bold text-primary">{{ $gap->match_score }}% Match</div>
                </div>
                <p class="small text-muted mb-3">Analyzed {{ $gap->analyzed_at->format('d M Y') }}</p>
                
                <div class="mb-3">
                    <small class="text-muted">Gap Skills: {{ count($gap->gap_skills) }} | Required: {{ count($gap->required_skills) }}</small>
                </div>
                
                <div class="progress mb-3" style="height: 8px;">
                    <div class="progress-bar bg-danger" style="width: {{ 100 - $gap->match_score }}%"></div>
                    <div class="progress-bar bg-success" style="width: {{ $gap->match_score }}%"></div>
                </div>
                
                <a href="{{ route('skill-gaps.show', $gap) }}" class="btn btn-cb-outline btn-sm mt-auto align-self-start">View Details</a>
            </div>
        </div>
        @endforeach
    </div>

    {{ $skillGaps->links() }}
@endif
@endsection