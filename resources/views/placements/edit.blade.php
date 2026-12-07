@extends('layouts.app')

@section('title', 'Edit Placement - CareerBridge')

@section('content')
<h3 class="mb-3">Edit Placement</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('placements.update', $placement) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $placement->title) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4" required>{{ old('description', $placement->description) }}</textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" value="{{ old('location', $placement->location) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Salary Package (LPA)</label>
                    <input type="number" step="0.01" name="salary_package" class="form-control" value="{{ old('salary_package', $placement->salary_package) }}">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Eligibility</label>
                    <input type="text" name="eligibility" class="form-control" value="{{ old('eligibility', $placement->eligibility) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Deadline</label>
                    <input type="date" name="deadline" class="form-control" value="{{ old('deadline', $placement->deadline?->format('Y-m-d')) }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Required Skills</label>
                <input type="text" name="skills" class="form-control" value="{{ old('skills', $placement->skills) }}">
            </div>
            <button class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection