@extends('layouts.app')

@section('title', 'Edit TeamMatch Profile - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Edit TeamMatch Profile</h3>
    <a href="{{ route('team-match.show', $teamMatchProfile) }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="cb-card p-4">
    <form method="POST" action="{{ route('team-match.update', $teamMatchProfile) }}">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label class="form-label">Personality Traits <span class="text-danger">*</span></label>
            <select name="personality_traits[]" class="form-select" multiple required>
                @foreach(['introvert', 'extrovert', 'analytical', 'creative', 'detail-oriented', 'big-picture', 'empathetic', 'competitive', 'collaborative', 'adaptable', 'structured', 'spontaneous'] as $trait)
                    <option value="{{ $trait }}" {{ in_array($trait, $teamMatchProfile->personality_traits ?? []) ? 'selected' : '' }}>{{ ucfirst(str_replace('-', ' ', $trait)) }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Work Preferences <span class="text-danger">*</span></label>
            <select name="work_preferences[]" class="form-select" multiple required>
                @foreach(['remote', 'hybrid', 'office', 'flexible-hours', 'fixed-hours', 'async', 'sync', 'independent', 'team-based'] as $pref)
                    <option value="{{ $pref }}" {{ in_array($pref, $teamMatchProfile->work_preferences ?? []) ? 'selected' : '' }}>{{ ucfirst(str_replace('-', ' ', $pref)) }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Values <span class="text-danger">*</span></label>
            <select name="values[]" class="form-select" multiple required>
                @foreach(['innovation', 'stability', 'growth', 'impact', 'work-life-balance', 'autonomy', 'transparency', 'quality', 'speed'] as $value)
                    <option value="{{ $value }}" {{ in_array($value, $teamMatchProfile->values ?? []) ? 'selected' : '' }}>{{ ucfirst(str_replace('-', ' ', $value)) }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Communication Style <span class="text-danger">*</span></label>
            <select name="communication_style[]" class="form-select" multiple required>
                @foreach(['direct', 'diplomatic', 'written', 'verbal', 'concise', 'detailed', 'visual', 'listener'] as $style)
                    <option value="{{ $style }}" {{ in_array($style, $teamMatchProfile->communication_style ?? []) ? 'selected' : '' }}>{{ ucfirst($style) }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Team Role Preferences <span class="text-danger">*</span></label>
            <select name="team_role_preferences[]" class="form-select" multiple required>
                @foreach(['leader', 'contributor', 'coordinator', 'mentor', 'innovator', 'executor', 'analyst', 'designer', 'researcher'] as $role)
                    <option value="{{ $role }}" {{ in_array($role, $teamMatchProfile->team_role_preferences ?? []) ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Bio (Optional)</label>
            <textarea name="bio" class="form-control" rows="3">{{ $teamMatchProfile->bio }}</textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-cb">Update Profile</button>
            <a href="{{ route('team-match.show', $teamMatchProfile) }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection