@extends('layouts.auth')

@section('title', 'Register - CareerBridge')

@section('auth-content')
<h4 class="mb-1">Create account</h4>
<p class="text-muted small mb-3">Join CareerBridge as a student, recruiter, or admin (college administrator).</p>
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
            <option value="admin" @selected(old('role') === 'admin')>Admin / College Administrator</option>
        </select>
    </div>
    <div class="mb-2 d-none" id="admin-code-wrap">
        <label class="form-label small">Admin Registration Code</label>
        <input type="password" name="admin_code" class="form-control form-control-sm" placeholder="Enter admin registration code" autocomplete="off">
        @error('admin_code')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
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
<p class="text-center mt-2 mb-0 small">Already registered? <a href="{{ route('login') }}" class="text-dark text-decoration-none">Login</a></p>
<script>
(function () {
    var roleSelect = document.querySelector('select[name="role"]');
    var adminCodeWrap = document.getElementById('admin-code-wrap');
    function toggleAdminCode() {
        adminCodeWrap.classList.toggle('d-none', roleSelect.value !== 'admin');
    }
    roleSelect.addEventListener('change', toggleAdminCode);
    toggleAdminCode();
})();
</script>
@endsection