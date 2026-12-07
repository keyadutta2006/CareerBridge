@extends('layouts.app')

@section('title', 'Edit Blind Evaluation - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Edit Blind Evaluation</h3>
    <a href="{{ route('blind-evaluations.show', $blindEvaluation) }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="cb-card p-4">
    <form method="POST" action="{{ route('blind-evaluations.update', $blindEvaluation) }}">
        @csrf
        @method('PUT')
        
        <h5 class="mb-3">Scores (1-10)</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label">Technical Skills <span class="text-danger">*</span></label>
                <select name="technical_score" class="form-select" required>
                    @for($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}" {{ $blindEvaluation->technical_score == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Communication <span class="text-danger">*</span></label>
                <select name="communication_score" class="form-select" required>
                    @for($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}" {{ $blindEvaluation->communication_score == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Problem Solving <span class="text-danger">*</span></label>
                <select name="problem_solving_score" class="form-select" required>
                    @for($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}" {{ $blindEvaluation->problem_solving_score == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Cultural Fit <span class="text-danger">*</span></label>
                <select name="cultural_fit_score" class="form-select" required>
                    @for($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}" {{ $blindEvaluation->cultural_fit_score == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Strengths</label>
            <textarea name="strengths" class="form-control" rows="2">{{ $blindEvaluation->strengths }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Weaknesses</label>
            <textarea name="weaknesses" class="form-control" rows="2">{{ $blindEvaluation->weaknesses }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Overall Feedback</label>
            <textarea name="overall_feedback" class="form-control" rows="3">{{ $blindEvaluation->overall_feedback }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Recommendation <span class="text-danger">*</span></label>
            <select name="recommendation" class="form-select" required>
                <option value="strong_hire" {{ $blindEvaluation->recommendation === 'strong_hire' ? 'selected' : '' }}>Strong Hire</option>
                <option value="hire" {{ $blindEvaluation->recommendation === 'hire' ? 'selected' : '' }}>Hire</option>
                <option value="no_hire" {{ $blindEvaluation->recommendation === 'no_hire' ? 'selected' : '' }}>No Hire</option>
                <option value="strong_no_hire" {{ $blindEvaluation->recommendation === 'strong_no_hire' ? 'selected' : '' }}>Strong No Hire</option>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-cb">Update Evaluation</button>
            <a href="{{ route('blind-evaluations.show', $blindEvaluation) }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection