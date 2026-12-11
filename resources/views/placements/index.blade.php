@extends('layouts.app')

@section('title', 'Placements - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Placements</h3>
    @if(auth()->user()->isCompany())
        <a href="{{ route('placements.create') }}" class="btn btn-primary">+ Post Placement</a>
    @endif
</div>

@if($placements->isEmpty())
    <div class="alert alert-info">No placements available yet.</div>
@else
    <div class="row g-3">
        @foreach($placements as $placement)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between">
                            <h5 class="card-title">{{ $placement->title }}</h5>
                            @if(auth()->user()->isCompany())
                                <span class="badge bg-{{ $placement->is_published ? 'success' : 'secondary' }}">{{ $placement->is_published ? 'Active' : 'Inactive' }}</span>
                            @endif
                        </div>
                        <h6 class="text-muted">{{ $placement->company?->name }}</h6>
                        <p class="card-text small">{{ Str::limit($placement->description, 80) }}</p>
                        <div class="mt-auto">
                            @if($placement->location)<span class="badge bg-info text-dark">{{ $placement->location }}</span>@endif
                            @if($placement->salary_package)<span class="badge bg-success">{{ number_format($placement->salary_package) }} LPA</span>@endif
                        </div>
                    </div>
                    <div class="card-footer bg-white d-flex gap-1 flex-wrap">
                        <a href="{{ route('placements.show', $placement) }}" class="btn btn-sm btn-outline-primary">View</a>
                        @if(auth()->user()->isCompany() && $placement->company_id === auth()->user()->company?->id)
                            <a href="{{ route('placements.edit', $placement) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form method="POST" action="{{ route('placements.toggle', $placement) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-{{ $placement->is_published ? 'warning' : 'success' }}">
                                    {{ $placement->is_published ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('placements.destroy', $placement) }}" onsubmit="return confirm('Delete this placement?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if($placements->hasPages())
        <div class="pagination-info mb-2 mt-3">
            Showing {{ $placements->firstItem() }} to {{ $placements->lastItem() }} of {{ $placements->total() }} placements
        </div>
        <nav>
            <ul class="pagination justify-content-center flex-wrap gap-1">
                @foreach($placements->getUrlRange(1, $placements->lastPage()) as $page => $url)
                    <li class="page-item {{ $page == $placements->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>
    @endif
@endif
@endsection