@extends('layouts.app')

@section('title', 'Post Internship - CareerBridge')

@section('content')
<h3 class="mb-3">Post Internship</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('internships.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" value="{{ old('location') }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select">
                        <option value="internship">Internship</option>
                        <option value="part-time">Part-time</option>
                        <option value="full-time">Full-time</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Duration</label>
                    <input type="text" name="duration" class="form-control" value="{{ old('duration') }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Stipend</label>
                    <input type="number" step="0.01" name="stipend" class="form-control" value="{{ old('stipend') }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Deadline</label>
                    <input type="date" name="deadline" class="form-control" value="{{ old('deadline') }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Eligibility Criteria</label>
                <input type="text" name="eligibility" class="form-control" value="{{ old('eligibility') }}" placeholder="e.g. CGPA >= 6.5, final year">
            </div>
            <div class="mb-3">
                <label class="form-label">Required Skills</label>
                <input type="text" name="skills" class="form-control" value="{{ old('skills') }}" placeholder="PHP, Laravel, MySQL">
            </div>
            <button class="btn btn-primary">Post Internship</button>
        </form>
    </div>
</div>
@endsection