@extends('layouts.app')

@section('title', 'TeamMatch - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">TeamMatch</h3>
    @if(!$profile)
        <a href="{{ route('team-match.create') }}" class="btn btn-cb btn-sm">Create Profile</a>
    @endif
</div>

@if(!$profile)
    <div class="cb-card cb-empty-state">
        <div class="cb-empty-icon">&#128100;</div>
        <h4>No TeamMatch Profile</h4>
        <p class="text-muted">Create your profile to find compatible team members based on personality, work style, and values.</p>
        <a href="{{ route('team-match.create') }}" class="btn btn-cb btn-sm mt-2">Get Started</a>
    </div>
@else
    @if($profile->status === 'matched' && $matches->isNotEmpty())
        <div class="mb-4">
            <h5 class="mb-3">Your Match</h5>
            <div class="row g-4">
                @foreach($matches as $match)
                <div class="col-md-6 col-lg-4">
                    <div class="cb-card cb-job h-100 d-flex flex-column p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="cb-badge bg-success-subtle text-success">Matched</span>
                            <div class="fw-bold text-success">{{ $match->compatibility_score }}% Compatible</div>
                        </div>
                        @if($match->user && $match->user->student)
                            <h5 class="fw-bold mb-1">{{ $match->user->name }}</h5>
                            <div class="small text-muted mb-3">{{ $match->user->student->course }} - {{ $match->user->student->department }}</div>
                        @endif
                        @if($match->bio)
                            <p class="small text-muted mb-3">{{ Str::limit($match->bio, 100) }}</p>
                        @endif
                        <a href="{{ route('team-match.show', $match) }}" class="btn btn-cb-outline btn-sm mt-auto align-self-start">View Profile</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    @elseif($profile->status === 'pending')
        <div class="cb-card p-4 mb-4" style="border-left: 4px solid #f59e0b;">
            <h6 class="text-warning mb-2">Waiting for Match</h6>
            <p class="mb-0">Your profile is complete. An admin will run the matching algorithm soon.</p>
        </div>
    @endif

    <div class="cb-card p-4">
        <h5 class="mb-3">Your Profile</h5>
        <dl class="row mb-0 small">
            <dt class="col-sm-3 text-muted">Status</dt>
            <dd class="col-sm-9">
                <span class="cb-badge 
                    @if($profile->status === 'matched') cb-badge-success
                    @elseif($profile->status === 'declined') cb-badge-danger
                    @else cb-badge-warning @endif">
                    {{ ucfirst($profile->status) }}
                </span>
            </dd>
            
            <dt class="col-sm-3 text-muted">Personality Traits</dt>
            <dd class="col-sm-9">
                <div class="d-flex flex-wrap gap-1">
                    @foreach($profile->personality_traits as $trait)
                        <span class="badge bg-primary-subtle text-primary">{{ $trait }}</span>
                    @endforeach
                </div>
            </dd>
            
            <dt class="col-sm-3 text-muted">Work Preferences</dt>
            <dd class="col-sm-9">
                <div class="d-flex flex-wrap gap-1">
                    @foreach($profile->work_preferences as $pref)
                        <span class="badge bg-info-subtle text-info">{{ $pref }}</span>
                    @endforeach
                </div>
            </dd>
            
            <dt class="col-sm-3 text-muted">Values</dt>
            <dd class="col-sm-9">
                <div class="d-flex flex-wrap gap-1">
                    @foreach($profile->values as $value)
                        <span class="badge bg-success-subtle text-success">{{ $value }}</span>
                    @endforeach
                </div>
            </dd>
            
            <dt class="col-sm-3 text-muted">Communication Style</dt>
            <dd class="col-sm-9">
                <div class="d-flex flex-wrap gap-1">
                    @foreach($profile->communication_style as $style)
                        <span class="badge bg-warning-subtle text-warning">{{ $style }}</span>
                    @endforeach
                </div>
            </dd>
            
            <dt class="col-sm-3 text-muted">Team Roles</dt>
            <dd class="col-sm-9">
                <div class="d-flex flex-wrap gap-1">
                    @foreach($profile->team_role_preferences as $role)
                        <span class="badge bg-secondary-subtle text-secondary">{{ $role }}</span>
                    @endforeach
                </div>
            </dd>
            
            @if($profile->bio)
            <dt class="col-sm-3 text-muted">Bio</dt>
            <dd class="col-sm-9">{{ $profile->bio }}</dd>
            @endif
            
            @if($profile->status === 'matched')
            <dt class="col-sm-3 text-muted">Matched With</dt>
            <dd class="col-sm-9">
                @if($profile->match)
                    {{ $profile->match->name }} ({{ $profile->compatibility_score }}% compatible)
                @endif
            </dd>
            <dt class="col-sm-3 text-muted">Matched On</dt>
            <dd class="col-sm-9">{{ $profile->matched_at->format('d M Y') }}</dd>
            @endif
        </dl>
        
        <div class="mt-3">
            <a href="{{ route('team-match.edit', $profile) }}" class="btn btn-outline-primary btn-sm">Edit Profile</a>
        </div>
    </div>
@endif
@endsection