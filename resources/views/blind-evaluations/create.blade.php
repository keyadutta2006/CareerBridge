@extends('layouts.app')

@section('title', 'Blind Evaluation - CareerBridge')

@section('content')
<div class "d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Evaluate Application</h3>
    <a href="{{ route('blind-evaluations.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="cb-card p-4 mb-4">
            <div class="alert alert-info">
                <strong>Blind Evaluation:</strong> Your identity will be hidden from other evaluators. The candidate's name is shown only to you.
            </div>
            
            @if($application)
                <h5 class="mb-2">{{ $application->internship ? $application->internship->title : $application->placement->title }}</h5>
                <p class="text-muted mb-1"><strong>Company:</strong> {{ $application->internship ? $application->internship->company->name : $application->placement->company->name }}</p>
                <p class="text-muted mb-1"><strong>Candidate:</strong> {{ $application->student->user->name }} ({{ $application->student->user->email }})</p>
                <p class="text-muted"><strong>Status:</strong> {{ ucfirst($application->status) }}</p>
            @endif
        </div>

        <div class="cb-card p-4">
            <form method="POST" action="{{ route('blind-evaluations.store', $application) }}">
                @csrf
                
                <h5 class="mb-3">Scores (1-10)</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Technical Skills <span class="text-danger">*</span></label>
                        <select name="technical_score" class="form-select" required>
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Communication <span class="text-danger">*</span></label>
                        <select name="communication_score" class="form-select" required>
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Problem Solving <span class="text-danger">*</span></label>
                        <select name="problem_solving_score" class="form-select" required>
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Cultural Fit <span class="text-danger">*</span></label>
                        <select name="cultural_fit_score" class="form-select" required>
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Strengths</label>
                    <textarea name="strengths" class="form-control" rows="2"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Weaknesses</label>
                    <textarea name="weaknesses" class="form-control" rows="2"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Overall Feedback</label>
                    <textarea name="overall_feedback" class="form-control" rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Recommendation <span class="text-danger">*</span></label>
                    <select name="recommendation" class="form-select" required>
                        <option value="strong_hire">Strong Hire</option>
                        <option value="hire" selected>Hire</option>
                        <option value="no_hire">No Hire</option>
                        <option value="strong_no_hire">Strong No Hire</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-cb">Submit Evaluation</button>
                    <a href="{{ route('blind-evaluations.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        @if($application && $application->student)
        <div class="cb-card p-4">
            <h6 class="mb-3">Candidate Profile</h6>
            <dl class="row mb-0 small">
                <dt class="col-sm-4 text-muted">Name</dt>
                <dd class="col-sm-8">{{ $application->student->user->name }}</dd>
                
                <dt class="col-sm-4 text-muted">Email</dt>
                <dd class="col-sm-8">{{ $application->student->user->email }}</dd>
                
                <dt class="col-sm-4 text-muted">Course</dt>
                <dd class="col-sm-8">{{ $application->student->course }}</dd>
                
                <dt class="col-sm-4 text-muted">Department</dt>
                <dd class="col-sm-8">{{ $application->student->department }}</dd>
                
                <dt class="col-sm-4 text-muted">CGPA</dt>
                <dd class="col-sm-8">{{ $application->student->cgpa }}</dd>
                
                <dt class="col-sm-4 text-muted">Skills</dt>
                <dd class="col-sm-8">{{ $application->student->skills }}</dd>
            </dl>
        </div>
        @endif
    </div>
</div>
@endsection