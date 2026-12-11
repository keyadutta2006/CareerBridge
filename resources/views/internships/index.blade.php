@extends('layouts.app')

@section('title', 'Internships - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Internships</h3>
    @if(auth()->user()->isCompany())
        <a href="{{ route('internships.create') }}" class="btn btn-primary">+ Post Internship</a>
    @endif
</div>

@if($internships->isEmpty())
    <div class="alert alert-info">No internships available yet.</div>
@else
    <div class="row g-3">
        @foreach($internships as $internship)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between">
                            <h5 class="card-title">{{ $internship->title }}</h5>
                            @if(auth()->user()->isCompany())
                                <span class="badge bg-{{ $internship->is_published ? 'success' : 'secondary' }}">{{ $internship->is_published ? 'Active' : 'Inactive' }}</span>
                            @endif
                        </div>
                        <h6 class="text-muted">{{ $internship->company?->name }}</h6>
                        <p class="card-text small">{{ Str::limit($internship->description, 80) }}</p>
                        <div class="mt-auto">
                            <span class="badge bg-secondary">{{ ucfirst($internship->type) }}</span>
                            @if($internship->location)<span class="badge bg-info text-dark">{{ $internship->location }}</span>@endif
                            @if($internship->stipend)<span class="badge bg-success">Rs. {{ number_format($internship->stipend) }}</span>@endif
                        </div>
                    </div>
                    <div class="card-footer bg-white d-flex gap-1 flex-wrap">
                        <a href="{{ route('internships.show', $internship) }}" class="btn btn-sm btn-outline-primary">View</a>
                        @if(auth()->user()->isCompany() && $internship->company_id === auth()->user()->company?->id)
                            <a href="{{ route('internships.edit', $internship) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form method="POST" action="{{ route('internships.toggle', $internship) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-{{ $internship->is_published ? 'warning' : 'success' }}">
                                    {{ $internship->is_published ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('internships.destroy', $internship) }}" onsubmit="return confirm('Delete this internship?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if($internships->hasPages())
        <div class="pagination-info mb-2 mt-3">
            Showing {{ $internships->firstItem() }} to {{ $internships->lastItem() }} of {{ $internships->total() }} internships
        </div>
        <nav>
            <ul class="pagination justify-content-center flex-wrap gap-1">
                @foreach($internships->getUrlRange(1, $internships->lastPage()) as $page => $url)
                    <li class="page-item {{ $page == $internships->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>
    @endif
@endif
@endsection