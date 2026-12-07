@extends('layouts.app')

@section('title', 'TeamMatch - Candidate Profiles - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">TeamMatch - Candidate Profiles</h3>
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Back to Dashboard</a>
</div>

@if($students->isEmpty())
    <div class="cb-card cb-empty-state">
        <div class="cb-empty-icon">&#128100;</div>
        <h4>No candidates with TeamMatch profiles</h4>
        <p class="text-muted">Students who have applied to your positions and created TeamMatch profiles will appear here.</p>
    </div>
@else
    <div class="row g-4">
        @foreach($students as $studentUser)
            <div class="col-md-6 col-lg-4">
                <div class="cb-card cb-job h-100 d-flex flex-column p-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="cb-badge bg-primary-subtle text-primary">Student</span>
                        @if($studentUser->teamMatchProfile)
                            <span class="cb-badge bg-success-subtle text-success">Profile Complete</span>
                        @else
                            <span class="cb-badge bg-secondary-subtle text-secondary">No Profile</span>
                        @endif
                    </div>
                    
                    <h5 class="fw-bold mb-1">{{ $studentUser->name }}</h5>
                    @if($studentUser->student)
                        <div class="small text-muted mb-2">
                            {{ $studentUser->student->course }} - {{ $studentUser->student->department }}
                            @if($studentUser->student->batch)
                                (Batch {{ $studentUser->student->batch }})
                            @endif
                        </div>
                        <div class="small text-muted mb-3">CGPA: {{ $studentUser->student->cgpa }}</div>
                    @endif
                    
                    @if($studentUser->teamMatchProfile && $studentUser->teamMatchProfile->bio)
                        <p class="small text-muted mb-3">{{ Str::limit($studentUser->teamMatchProfile->bio, 100) }}</p>
                    @endif
                    
                    @if($studentUser->teamMatchProfile)
                        <div class="mb-3">
                            <h6 class="mb-2 small">Traits</h6>
                            <div class="d-flex flex-wrap gap-1">
                                @foreach(array_slice($studentUser->teamMatchProfile->personality_traits ?? [], 0, 3) as $trait)
                                    <span class="badge bg-primary-subtle text-primary">{{ $trait }}</span>
                                @endforeach
                                @if(count($studentUser->teamMatchProfile->personality_traits ?? []) > 3)
                                    <span class="badge bg-secondary-subtle">+{{ count($studentUser->teamMatchProfile->personality_traits) - 3 }} more</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <h6 class="mb-2 small">Team Roles</h6>
                            <div class="d-flex flex-wrap gap-1">
                                @foreach(array_slice($studentUser->teamMatchProfile->team_role_preferences ?? [], 0, 3) as $role)
                                    <span class="badge bg-info-subtle text-info">{{ $role }}</span>
                                @endforeach
                                @if(count($studentUser->teamMatchProfile->team_role_preferences ?? []) > 3)
                                    <span class="badge bg-secondary-subtle">+{{ count($studentUser->teamMatchProfile->team_role_preferences) - 3 }} more</span>
                                @endif
                            </div>
                        </div>
                        
                        <a href="{{ route('team-match.show', $studentUser->teamMatchProfile) }}" class="btn btn-cb-outline btn-sm mt-auto align-self-start">View Full Profile</a>
                    @else
                        <div class="text-muted small mb-3">No TeamMatch profile created yet.</div>
                        <button class="btn btn-outline-secondary btn-sm w-100" disabled>Profile Not Available</button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection