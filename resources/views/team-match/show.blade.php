@extends('layouts.app')

@section('title', 'TeamMatch Profile - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">TeamMatch Profile</h3>
    <a href="{{ route('team-match.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="cb-card p-4 mb-4">
            @if($teamMatchProfile->status === 'matched' && $teamMatchProfile->match)
            <div class="alert alert-success mb-3">
                <strong>Matched!</strong> You are matched with {{ $teamMatchProfile->match->name }} ({{ $teamMatchProfile->compatibility_score }}% compatible).
            </div>
            @elseif($teamMatchProfile->status === 'declined')
            <div class="alert alert-warning mb-3">
                This match was declined.
            </div>
            @endif

            <h5 class="mb-3">{{ $teamMatchProfile->user->name }}</h5>
            @if($teamMatchProfile->user->student)
                <p class="text-muted mb-2">{{ $teamMatchProfile->user->student->course }} - {{ $teamMatchProfile->user->student->department }}</p>
            @endif
            
            @if($teamMatchProfile->bio)
                <p class="mb-3">{{ $teamMatchProfile->bio }}</p>
            @endif

            <div class="mb-4">
                <h6 class="mb-2">Personality Traits</h6>
                <div class="d-flex flex-wrap gap-1">
                    @foreach($teamMatchProfile->personality_traits as $trait)
                        <span class="badge bg-primary-subtle text-primary">{{ $trait }}</span>
                    @endforeach
                </div>
            </div>

            <div class="mb-4">
                <h6 class="mb-2">Work Preferences</h6>
                <div class="d-flex flex-wrap gap-1">
                    @foreach($teamMatchProfile->work_preferences as $pref)
                        <span class="badge bg-info-subtle text-info">{{ $pref }}</span>
                    @endforeach
                </div>
            </div>

            <div class="mb-4">
                <h6 class="mb-2">Values</h6>
                <div class="d-flex flex-wrap gap-1">
                    @foreach($teamMatchProfile->values as $value)
                        <span class="badge bg-success-subtle text-success">{{ $value }}</span>
                    @endforeach
                </div>
            </div>

            <div class="mb-4">
                <h6 class="mb-2">Communication Style</h6>
                <div class="d-flex flex-wrap gap-1">
                    @foreach($teamMatchProfile->communication_style as $style)
                        <span class="badge bg-warning-subtle text-warning">{{ $style }}</span>
                    @endforeach
                </div>
            </div>

            <div>
                <h6 class="mb-2">Team Role Preferences</h6>
                <div class="d-flex flex-wrap gap-1">
                    @foreach($teamMatchProfile->team_role_preferences as $role)
                        <span class="badge bg-secondary-subtle text-secondary">{{ $role }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="cb-card p-4 mb-4">
            <h6 class="mb-3">Match Details</h6>
            <dl class="row mb-0 small">
                <dt class="col-sm-4 text-muted">Status</dt>
                <dd class="col-sm-8">
                    <span class="cb-badge 
                        @if($teamMatchProfile->status === 'matched') cb-badge-success
                        @elseif($teamMatchProfile->status === 'declined') cb-badge-danger
                        @else cb-badge-warning @endif">
                        {{ ucfirst($teamMatchProfile->status) }}
                    </span>
                </dd>
                
                @if($teamMatchProfile->status === 'matched')
                <dt class="col-sm-4 text-muted">Matched With</dt>
                <dd class="col-sm-8">{{ $teamMatchProfile->match->name }}</dd>
                
                <dt class="col-sm-4 text-muted">Compatibility</dt>
                <dd class="col-sm-8">{{ $teamMatchProfile->compatibility_score }}%</dd>
                
                <dt class="col-sm-4 text-muted">Matched On</dt>
                <dd class="col-sm-8">{{ $teamMatchProfile->matched_at->format('d M Y') }}</dd>
                @endif
                
                <dt class="col-sm-4 text-muted">Profile Created</dt>
                <dd class="col-sm-8">{{ $teamMatchProfile->created_at->format('d M Y') }}</dd>
            </dl>
        </div>
    </div>
</div>
@endsection