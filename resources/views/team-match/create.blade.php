@extends('layouts.app')

@section('title', 'Create TeamMatch Profile - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Create TeamMatch Profile</h3>
    <a href="{{ route('team-match.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="cb-card p-4">
    <form method="POST" action="{{ route('team-match.store') }}">
        @csrf
        
        <div class="mb-3">
            <label class="form-label">Personality Traits <span class="text-danger">*</span></label>
            <select name="personality_traits[]" class="form-select" multiple required>
                <option value="introvert">Introvert</option>
                <option value="extrovert">Extrovert</option>
                <option value="analytical">Analytical</option>
                <option value="creative">Creative</option>
                <option value="detail-oriented">Detail-Oriented</option>
                <option value="big-picture">Big Picture Thinker</option>
                <option value="empathetic">Empathetic</option>
                <option value="competitive">Competitive</option>
                <option value="collaborative">Collaborative</option>
                <option value="adaptable">Adaptable</option>
                <option value="structured">Structured</option>
                <option value="spontaneous">Spontaneous</option>
            </select>
            <div class="form-text">Hold Ctrl/Cmd to select multiple</div>
        </div>

        <div class="mb-3">
            <label class="form-label">Work Preferences <span class="text-danger">*</span></label>
            <select name="work_preferences[]" class="form-select" multiple required>
                <option value="remote">Remote</option>
                <option value="hybrid">Hybrid</option>
                <option value="office">Office</option>
                <option value="flexible-hours">Flexible Hours</option>
                <option value="fixed-hours">Fixed Hours</option>
                <option value="async">Async Communication</option>
                <option value="sync">Real-time Communication</option>
                <option value="independent">Independent Work</option>
                <option value="team-based">Team-Based Work</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Values <span class="text-danger">*</span></label>
            <select name="values[]" class="form-select" multiple required>
                <option value="innovation">Innovation</option>
                <option value="stability">Stability</option>
                <option value="growth">Growth & Learning</option>
                <option value="impact">Social Impact</option>
                <option value="work-life-balance">Work-Life Balance</option>
                <option value="autonomy">Autonomy</option>
                <option value="transparency">Transparency</option>
                <option value="quality">Quality</option>
                <option value="speed">Speed</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Communication Style <span class="text-danger">*</span></label>
            <select name="communication_style[]" class="form-select" multiple required>
                <option value="direct">Direct</option>
                <option value="diplomatic">Diplomatic</option>
                <option value="written">Written-First</option>
                <option value="verbal">Verbal</option>
                <option value="concise">Concise</option>
                <option value="detailed">Detailed</option>
                <option value="visual">Visual</option>
                <option value="listener">Active Listener</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Team Role Preferences <span class="text-danger">*</span></label>
            <select name="team_role_preferences[]" class="form-select" multiple required>
                <option value="leader">Leader</option>
                <option value="contributor">Individual Contributor</option>
                <option value="coordinator">Coordinator</option>
                <option value="mentor">Mentor</option>
                <option value="innovator">Innovator</option>
                <option value="executor">Executor</option>
                <option value="analyst">Analyst</option>
                <option value="designer">Designer</option>
                <option value="researcher">Researcher</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Bio (Optional)</label>
            <textarea name="bio" class="form-control" rows="3" placeholder="Tell us about yourself..."></textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-cb">Create Profile</button>
            <a href="{{ route('team-match.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection