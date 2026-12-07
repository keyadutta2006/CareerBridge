@extends('layouts.auth')

@section('title', 'Register - CareerBridge')

@section('auth-content')
<h4 class="mb-1">Create account</h4>
<p class="text-muted small mb-3">Join CareerBridge as a student or recruiter.</p>
<form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="mb-2">
        <label class="form-label small">Full Name / Company Name</label>
        <input type="text" name="name" class="form-control form-control-sm" value="{{ old('name') }}" required>
    </div>
    <div class="mb-2">
        <label class="form-label small">Email</label>
        <input type="email" name="email" class="form-control form-control-sm" value="{{ old('email') }}" required>
    </div>
    <div class="mb-2">
        <label class="form-label small">I am a</label>
        <select name="role" class="form-select form-select-sm">
            <option value="student" @selected(old('role') === 'student')>Student</option>
            <option value="company" @selected(old('role') === 'company')>Recruiter / Company</option>
        </select>
    </div>
    <div class="mb-2">
        <label class="form-label small">Password</label>
        <input type="password" name="password" class="form-control form-control-sm" required>
    </div>
    <div class="mb-2">
        <label class="form-label small">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control form-control-sm" required>
    </div>
    <button class="btn btn-cb w-100 py-2">Register</button>
</form>
<p class="text-center mt-2 mb-0 small">Already registered? <a href="{{ route('login') }}">Login</a></p>
@endsection