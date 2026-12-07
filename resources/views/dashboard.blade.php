@extends('layouts.app')

@section('title', 'Dashboard - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Dashboard</h3>
    <span class="text-muted">Signed in as <strong>{{ auth()->user()->role }}</strong></span>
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

<div class="mt-4">
    @if(auth()->user()->isStudent())
        <a href="{{ route('internships.index') }}" class="btn btn-primary me-2">Browse Internships</a>
        <a href="{{ route('placements.index') }}" class="btn btn-primary me-2">Browse Placements</a>
        <a href="{{ route('applications.index') }}" class="btn btn-outline-primary">My Applications</a>
    @elseif(auth()->user()->isCompany())
        <a href="{{ route('internships.create') }}" class="btn btn-primary me-2">Post Internship</a>
        <a href="{{ route('placements.create') }}" class="btn btn-primary me-2">Post Placement</a>
        <a href="{{ route('applications.index') }}" class="btn btn-outline-primary">Review Applications</a>
    @else
        <a href="{{ route('internships.index') }}" class="btn btn-primary me-2">Internships</a>
        <a href="{{ route('placements.index') }}" class="btn btn-primary me-2">Placements</a>
        <a href="{{ route('applications.index') }}" class="btn btn-outline-primary">All Applications</a>
    @endif
</div>
@endsection