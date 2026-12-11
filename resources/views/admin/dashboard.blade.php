@extends('layouts.app')

@section('title', 'Admin Dashboard - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Admin Dashboard</h3>
</div>

<div class="row g-3">
    @foreach($stats as $label => $value)
        <div class="col-md-4 col-lg-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted">{{ ucwords(preg_replace('/(?=[A-Z])/', ' ', $label)) }}</h6>
                    <p class="display-6 mb-0">{{ $value }}</p>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="mt-4 d-flex gap-2 flex-wrap">
    <a href="{{ route('admin.students') }}" class="btn btn-cb btn-sm">Manage Students</a>
    <a href="{{ route('admin.companies') }}" class="btn btn-cb btn-sm">Manage Companies</a>
    <a href="{{ route('admin.vacancies') }}" class="btn btn-cb btn-sm">Manage Vacancies</a>
    <a href="{{ route('admin.applications') }}" class="btn btn-cb btn-sm">Manage Applications</a>
    <a href="{{ route('admin.create-admin') }}" class="btn btn-cb btn-sm">Create Admin</a>
</div>
@endsection
