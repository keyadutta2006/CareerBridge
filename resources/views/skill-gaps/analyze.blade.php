@extends('layouts.app')

@section('title', 'Run Skill Analysis - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Run Skill Gap Analysis</h3>
    <a href="{{ route('skill-gaps.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="cb-card p-4">
    <form method="POST" action="{{ route('skill-gaps.store') }}">
        @csrf
        
        <div class="mb-3">
            <label class="form-label">Target Role <span class="text-danger">*</span></label>
            <input type="text" name="target_role" class="form-control" required placeholder="e.g., Full Stack Developer, Data Analyst, Frontend Engineer">
        </div>

        <div class="mb-3">
            <label class="form-label">Analyze Against Specific Application (Optional)</label>
            <select name="application_id" class="form-select">
                <option value="">Select an application to analyze against its requirements...</option>
                @foreach($applications as $app)
                    <option value="{{ $app->id }}">
                        {{ $app->internship ? $app->internship->title : $app->placement->title }} 
                        at {{ $app->internship ? $app->internship->company->name : $app->placement->company->name }}
                    </option>
                @endforeach
            </select>
            <div class="form-text">If left blank, analysis will run against all published opportunities.</div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-cb">Analyze Skill Gaps</button>
            <a href="{{ route('skill-gaps.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection