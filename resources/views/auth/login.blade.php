@extends('layouts.auth')

@section('title', 'Login - CareerBridge')

@section('auth-content')
<h4 class="mb-1">Welcome back</h4>
<p class="text-muted small mb-3">Login to your CareerBridge account.</p>
<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="mb-2">
        <label class="form-label small">Email</label>
        <input type="email" name="email" class="form-control form-control-sm" value="{{ old('email') }}" required autofocus>
    </div>
    <div class="mb-2">
        <label class="form-label small">Password</label>
        <input type="password" name="password" class="form-control form-control-sm" required>
    </div>
    <div class="mb-2 d-flex justify-content-between align-items-center">
        <div class="form-check">
            <input type="checkbox" name="remember" class="form-check-input" id="remember">
            <label class="form-check-label small" for="remember">Remember me</label>
        </div>
        <a href="{{ route('password.request') }}" class="small">Forgot password?</a>
    </div>
    <button class="btn btn-cb w-100 py-2">Login</button>
</form>
<p class="text-center mt-2 mb-0 small">No account? <a href="{{ route('register') }}" class="text-dark text-decoration-none">Register</a></p>
@endsection