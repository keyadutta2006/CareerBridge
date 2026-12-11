@extends('layouts.app')

@section('title', 'Create Admin - CareerBridge')

@section('content')
<div class="cb-page-header mb-4">
    <h2 class="cb-page-title mb-1">Create Admin</h2>
    <p class="text-muted mb-0">Create a new administrator account. Only a logged-in admin can access this page.</p>
</div>

<div class="card shadow-sm" style="max-width: 560px;">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.store-admin') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
                @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-cb">Create Admin</button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
        </form>
    </div>
</div>
@endsection
