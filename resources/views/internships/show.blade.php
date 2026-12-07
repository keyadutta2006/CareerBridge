@extends('layouts.app')

@section('title', $internship->title.' - CareerBridge')

@section('content')
<a href="{{ route('internships.index') }}" class="btn btn-sm btn-outline-secondary mb-3">&larr; Back</a>
<div class="card shadow-sm">
    <div class="card-body">
        <h3>{{ $internship->title }}</h3>
        <h6 class="text-muted">{{ $internship->company?->name }} &middot; {{ $internship->company?->industry }}</h6>
        @if(auth()->user()->isCompany())
            <span class="badge bg-{{ $internship->is_published ? 'success' : 'secondary' }}">{{ $internship->is_published ? 'Active' : 'Inactive' }}</span>
        @endif
        <hr>
        <p class="white-space-pre-wrap">{{ $internship->description }}</p>
        <ul class="list-unstyled">
            <li><strong>Type:</strong> {{ ucfirst($internship->type) }}</li>
            @if($internship->location)<li><strong>Location:</strong> {{ $internship->location }}</li>@endif
            @if($internship->duration)<li><strong>Duration:</strong> {{ $internship->duration }}</li>@endif
            @if($internship->stipend)<li><strong>Stipend:</strong> Rs. {{ number_format($internship->stipend) }}</li>@endif
            @if($internship->eligibility)<li><strong>Eligibility:</strong> {{ $internship->eligibility }}</li>@endif
            @if($internship->skills)<li><strong>Required Skills:</strong> {{ $internship->skills }}</li>@endif
            @if($internship->deadline)<li><strong>Deadline:</strong> {{ $internship->deadline->format('d M Y') }}</li>@endif
        </ul>

        @if(auth()->user()->isStudent())
            @if($applied)
                <button class="btn btn-success" disabled>Already Applied</button>
            @else
                <form method="POST" action="{{ route('applications.store') }}">
                    @csrf
                    <input type="hidden" name="internship_id" value="{{ $internship->id }}">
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