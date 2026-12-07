@extends('layouts.app')

@section('title', 'My Profile - CareerBridge')

@section('content')
<h3 class="mb-3">My Profile</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <h5 class="mb-3">Personal Details</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email (read only)</label>
                    <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Avatar</label>
                    <input type="file" name="avatar" class="form-control">
                    @if($user->avatar)
                        <img src="{{ asset('storage/'.$user->avatar) }}" class="mt-2 rounded" width="60" alt="avatar">
                    @endif
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}">
            </div>

            @if($user->isStudent() && $user->student)
                <h5 class="mb-3 mt-3">Academic Details</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Roll Number</label>
                        <input type="text" name="roll_number" class="form-control" value="{{ old('roll_number', $user->student->roll_number) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Course</label>
                        <input type="text" name="course" class="form-control" value="{{ old('course', $user->student->course) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Department</label>
                        <input type="text" name="department" class="form-control" value="{{ old('department', $user->student->department) }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Batch</label>
                        <input type="text" name="batch" class="form-control" value="{{ old('batch', $user->student->batch) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">CGPA</label>
                        <input type="number" step="0.01" name="cgpa" class="form-control" value="{{ old('cgpa', $user->student->cgpa) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Resume (PDF/DOC)</label>
                        <input type="file" name="resume" class="form-control">
                        @if($user->student->resume_path)
                            <a class="small" href="{{ asset('storage/'.$user->student->resume_path) }}" target="_blank">Current resume</a>
                        @endif
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Skills</label>
                    <input type="text" name="skills" class="form-control" value="{{ old('skills', $user->student->skills) }}" placeholder="PHP, Laravel, MySQL">
                </div>
                <div class="mb-3">
                    <label class="form-label">Qualifications</label>
                    <input type="text" name="qualifications" class="form-control" value="{{ old('qualifications', $user->student->qualifications) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">About</label>
                    <textarea name="about" class="form-control" rows="3">{{ old('about', $user->student->about) }}</textarea>
                </div>
            @elseif($user->isCompany() && $user->company)
                <h5 class="mb-3 mt-3">Company Details</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Company Name</label>
                        <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $user->company->name) }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Industry</label>
                        <input type="text" name="industry" class="form-control" value="{{ old('industry', $user->company->industry) }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control" value="{{ old('location', $user->company->location) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Website</label>
                        <input type="text" name="website" class="form-control" value="{{ old('website', $user->company->website) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Company Phone</label>
                        <input type="text" name="company_phone" class="form-control" value="{{ old('company_phone', $user->company->phone) }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Company Address</label>
                    <input type="text" name="company_address" class="form-control" value="{{ old('company_address', $user->company->address) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $user->company->description) }}</textarea>
                </div>
                <p>Verification status:
                    @if($user->company->is_verified)
                        <span class="badge bg-success">Verified</span>
                    @else
                        <span class="badge bg-warning text-dark">Pending</span>
                    @endif
                </p>
            @endif

            <button class="btn btn-primary">Save Profile</button>
        </form>
    </div>
</div>
@endsection