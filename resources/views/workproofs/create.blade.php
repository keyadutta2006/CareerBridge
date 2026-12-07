@extends('layouts.app')

@section('title', 'Create WorkProof - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Create WorkProof</h3>
    <a href="{{ route('workproofs.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="cb-card p-4">
    <form method="POST" action="{{ route('workproofs.store') }}" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-3">
            <label class="form-label">Application (Optional)</label>
            <select name="application_id" class="form-select">
                <option value="">Select an application...</option>
                @foreach($applications as $app)
                    <option value="{{ $app->id }}">
                        {{ $app->internship ? $app->internship->title : $app->placement->title }} 
                        ({{ $app->internship ? 'Internship' : 'Placement' }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control" required maxlength="255">
        </div>

        <div class="mb-3">
            <label class="form-label">Description <span class="text-danger">*</span></label>
            <textarea name="description" class="form-control" rows="4" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Proof Type <span class="text-danger">*</span></label>
            <select name="proof_type" class="form-select" required>
                <option value="certificate">Certificate</option>
                <option value="project">Project</option>
                <option value="portfolio">Portfolio</option>
                <option value="letter">Recommendation Letter</option>
                <option value="other">Other</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Supporting Document (Optional)</label>
            <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
            <div class="form-text">Max 10MB. PDF, DOC, DOCX, JPG, PNG</div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-cb">Submit for Verification</button>
            <a href="{{ route('workproofs.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection