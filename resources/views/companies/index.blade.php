@extends('layouts.app')

@section('title', 'Companies - CareerBridge')

@section('content')
<h3 class="mb-3">Companies</h3>
<div class="row g-3">
    @forelse($companies as $company)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">{{ $company->name }}</h5>
                    <h6 class="text-muted">{{ $company->industry }}</h6>
                    <p class="small">{{ Str::limit($company->description, 80) }}</p>
                    @if($company->is_verified)
                        <span class="badge bg-success">Verified</span>
                    @else
                        <span class="badge bg-warning text-dark">Pending</span>
                    @endif
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('companies.show', $company) }}" class="btn btn-sm btn-outline-primary">View</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info">No companies yet.</div></div>
    @endforelse
</div>

@if($companies->hasPages())
    <div class="pagination-info mb-2 mt-3">
        Showing {{ $companies->firstItem() }} to {{ $companies->lastItem() }} of {{ $companies->total() }} companies
    </div>
    <nav>
        <ul class="pagination justify-content-center flex-wrap gap-1">
            @foreach($companies->getUrlRange(1, $companies->lastPage()) as $page => $url)
                <li class="page-item {{ $page == $companies->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach
        </ul>
    </nav>
@endif
@endsection