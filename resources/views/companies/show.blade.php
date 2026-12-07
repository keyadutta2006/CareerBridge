@extends('layouts.app')

@section('title', $company->name.' - CareerBridge')

@section('content')
<a href="{{ route('companies.index') }}" class="btn btn-sm btn-outline-secondary mb-3">&larr; Back</a>
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <h3>{{ $company->name }}</h3>
        <h6 class="text-muted">{{ $company->industry }} &middot; {{ $company->location }}</h6>
        @if($company->is_verified)
            <span class="badge bg-success">Verified Recruiter</span>
        @else
            <span class="badge bg-warning text-dark">Pending Verification</span>
        @endif
        <hr>
        <p class="white-space-pre-wrap">{{ $company->description }}</p>
        @if($company->website)<p><strong>Website:</strong> {{ $company->website }}</p>@endif
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5>Internships ({{ $company->internships->count() }})</h5>
                <ul class="list-unstyled mb-0">
                    @forelse($company->internships as $internship)
                        <li><a href="{{ route('internships.show', $internship) }}">{{ $internship->title }}</a></li>
                    @empty
                        <li class="text-muted">None posted.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5>Placements ({{ $company->placements->count() }})</h5>
                <ul class="list-unstyled mb-0">
                    @forelse($company->placements as $placement)
                        <li><a href="{{ route('placements.show', $placement) }}">{{ $placement->title }}</a></li>
                    @empty
                        <li class="text-muted">None posted.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection