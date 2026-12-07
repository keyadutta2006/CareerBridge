@extends('layouts.auth')

@section('title', 'Forgot Password - CareerBridge')

@section('auth-content')
<h4 class="mb-1">Forgot password</h4>
<p class="text-muted small mb-4">Enter your email and we will send you a reset link.</p>
<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
    </div>
    <button class="btn btn-cb w-100">Send Reset Link</button>
</form>
<p class="text-center mt-3 mb-0 small"><a href="{{ route('login') }}">Back to login</a></p>
@endsection