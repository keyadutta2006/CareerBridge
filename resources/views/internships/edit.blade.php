@extends('layouts.app')

@section('title', 'Edit Internship - CareerBridge')

@section('content')
<h3 class="mb-3">Edit Internship</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('internships.update', $internship) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $internship->title) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4" required>{{ old('description', $internship->description) }}</textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" value="{{ old('location', $internship->location) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select">
                        @foreach(['internship','part-time','full-time'] as $t)
                            <option value="{{ $t }}" @selected(old('type', $internship->type) === $t)>{{ ucfirst($t) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Duration</label>
                    <input type="text" name="duration" class="form-control" value="{{ old('duration', $internship->duration) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Stipend</label>
                    <input type="number" step="0.01" name="stipend" class="form-control" value="{{ old('stipend', $internship->stipend) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Deadline</label>
                    <input type="date" name="deadline" class="form-control" value="{{ old('deadline', $internship->deadline?->format('Y-m-d')) }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Eligibility Criteria</label>
                <input type="text" name="eligibility" class="form-control" value="{{ old('eligibility', $internship->eligibility) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Required Skills</label>
                <input type="text" name="skills" class="form-control" value="{{ old('skills', $internship->skills) }}">
            </div>
            <button class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection