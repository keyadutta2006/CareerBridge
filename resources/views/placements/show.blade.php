@extends('layouts.app')

@section('title', $placement->title.' - CareerBridge')

@section('content')
<a href="{{ route('placements.index') }}" class="btn btn-sm btn-outline-secondary mb-3">&larr; Back</a>
<div class="card shadow-sm">
    <div class="card-body">
        <h3>{{ $placement->title }}</h3>
        <h6 class="text-muted">{{ $placement->company?->name }} &middot; {{ $placement->company?->industry }}</h6>
        <hr>
        <p class="white-space-pre-wrap">{{ $placement->description }}</p>
        <ul class="list-unstyled">
            @if($placement->location)<li><strong>Location:</strong> {{ $placement->location }}</li>@endif
            @if($placement->salary_package)<li><strong>Salary Package:</strong> {{ number_format($placement->salary_package) }} LPA</li>@endif
            @if($placement->eligibility)<li><strong>Eligibility:</strong> {{ $placement->eligibility }}</li>@endif
            @if($placement->skills)<li><strong>Required Skills:</strong> {{ $placement->skills }}</li>@endif
            @if($placement->deadline)<li><strong>Deadline:</strong> {{ $placement->deadline->format('d M Y') }}</li>@endif
        </ul>

        @if(auth()->user()->isStudent())
            @if($applied)
                <button class="btn btn-success" disabled>Already Applied</button>
            @else
                <form method="POST" action="{{ route('applications.store') }}">
                    @csrf
                    <input type="hidden" name="placement_id" value="{{ $placement->id }}">
                    <div class="mb-3">
                        <label class="form-label">Cover Letter (optional)</label>
                        <textarea name="cover_letter" class="form-control" rows="3"></textarea>
                    </div>
                    <button class="btn btn-primary">Apply Now</button>
                </form>
            @endif
        @endif
    </div>
</div>
@endsection