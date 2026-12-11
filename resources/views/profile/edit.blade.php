@extends('layouts.app')

@section('title', 'My Profile - CareerBridge')

@section('content')
<h3 class="mb-3">My Profile</h3>
<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <h5 class="mb-3">Personal Details</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" value="{{ old('address') }}">
            </div>

            @if($user->isStudent() && $user->student)
                <h5 class="mb-3 mt-3">Academic Details</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Roll Number</label>
                        <input type="text" name="roll_number" class="form-control" value="{{ old('roll_number') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Course</label>
                        <input type="text" name="course" class="form-control" value="{{ old('course') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Department</label>
                        <input type="text" name="department" class="form-control" value="{{ old('department') }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Batch</label>
                        <input type="text" name="batch" class="form-control" value="{{ old('batch') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">CGPA</label>
                        <input type="number" step="0.01" name="cgpa" class="form-control" value="{{ old('cgpa') }}">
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
                    <input type="text" name="skills" class="form-control" value="{{ old('skills') }}" placeholder="PHP, Laravel, MySQL">
                </div>
                <div class="mb-3">
                    <label class="form-label">Qualifications</label>
                    <input type="text" name="qualifications" class="form-control" value="{{ old('qualifications') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">About</label>
                    <textarea name="about" class="form-control" rows="3">{{ old('about') }}</textarea>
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
                        <input type="text" name="industry" class="form-control" value="{{ old('industry') }}">
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Location</label>
                        <input type="text" name="location" class="form-control" value="{{ old('location') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Website</label>
                        <input type="text" name="website" class="form-control" value="{{ old('website') }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Company Address</label>
                    <input type="text" name="company_address" class="form-control" value="{{ old('company_address') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                </div>
                <p>Verification status:
                    @if($user->company->is_verified)
                        <span class="badge bg-success">Verified</span>
                    @else
                        <span class="badge bg-warning text-dark">Pending</span>
                    @endif
                </p>
            @endif

            <button class="btn btn-cb">Save Profile</button>
        </form>
    </div>
</div>
@endsection