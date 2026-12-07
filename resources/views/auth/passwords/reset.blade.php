@extends('layouts.auth')

@section('title', 'Reset Password - CareerBridge')

@section('auth-content')
<h4 class="mb-1">Reset password</h4>
<p class="text-muted small mb-4">Choose a new password for your account.</p>
<form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $email) }}" required autofocus>
    </div>
    <div class="mb-3">
        <label class="form-label">New Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Confirm New Password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
    </div>
    <button class="btn btn-cb w-100">Reset Password</button>
</form>