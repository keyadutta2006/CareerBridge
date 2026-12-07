@extends('layouts.app')

@section('title', '{{ $skillGap->target_role }} Analysis - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">{{ $skillGap->target_role }}</h3>
    <a href="{{ route('skill-gaps.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="cb-card p-4 mb-4">
            <h5 class="mb-3">Match Score</h5>
            <div class="d-flex align-items-center gap-4">
                <div class="cb-stat-num" style="font-size: 3rem;">{{ $skillGap->match_score }}%</div>
                <div>
                    <div class="progress" style="height: 12px; flex: 1;">
                        <div class="progress-bar bg-success" style="width: {{ $skillGap->match_score }}%"></div>
                        <div class="progress-bar bg-danger" style="width: {{ 100 - $skillGap->match_score }}%"></div>
                    </div>
                </div>
            </div>
            <p class="text-muted mt-3 small">Analyzed {{ $skillGap->analyzed_at->format('d M Y H:i') }}</p>
        </div>

        <div class="cb-card p-4 mb-4">
            <h5 class="mb-3">Your Skills ({{ count($skillGap->student_skills) }})</h5>
            <div class="d-flex flex-wrap gap-2">
                @foreach($skillGap->student_skills as $skill)
                    <span class="badge bg-success-subtle text-success">{{ $skill }}</span>
                @endforeach
                @empty
                    <span class="text-muted">No skills listed</span>
            </div>
        </div>

        <div class="cb-card p-4">
            <h5 class="mb-3">Required Skills ({{ count($skillGap->required_skills) }})</h5>
            <div class="d-flex flex-wrap gap-2">
                @foreach($skillGap->required_skills as $skill)
                    <span class="badge {{ in_array($skill, $skillGap->student_skills) ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                        {{ $skill }} {{ in_array($skill, $skillGap->student_skills) ? '&#10004;' : '' }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="cb-card p-4 mb-4" style="border-left: 4px solid #dc2626;">
            <h5 class="mb-3 text-danger">Skill Gaps ({{ count($skillGap->gap_skills) }})</h5>
            @if(empty($skillGap->gap_skills))
                <p class="text-success mb-0">&#127881; No gaps! You have all required skills.</p>
            @else
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach($skillGap->gap_skills as $skill)
                        <span class="badge bg-danger-subtle text-danger">{{ $skill }}</span>
                    @endforeach
                </div>
            @endif
        </div>

        @if(!empty($skillGap->recommended_resources))
        <div class="cb-card p-4">
            <h5 class="mb-3">Recommended Resources</h5>
            @foreach($skillGap->gap_skills as $skill)
                @if(isset($skillGap->recommended_resources[$skill]))
                <div class="mb-3">
                    <h6 class="mb-2">{{ $skill }}</h6>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($skillGap->recommended_resources[$skill] as $resource)
                            <a href="{{ $resource['url'] }}" target="_blank" class="btn btn-outline-primary btn-sm">{{ $resource['title'] }}</a>
                        @endforeach
                    </div>
                </div>
                @endif
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection