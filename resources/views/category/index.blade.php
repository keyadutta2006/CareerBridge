@extends('layouts.app')

@section('title', $label.' - CareerBridge')

@section('content')
<section class="cb-hero mb-4">
    <span class="cb-kicker">Browse Opportunities</span>
    <h1 class="mt-2">{{ $label }}</h1>
    <p class="lead mt-3">Explore the latest {{ strtolower($label) }} from verified recruiters.</p>
    <form method="GET" action="{{ route('category.show', $slug) }}" class="cb-search mt-4">
        <span class="cb-search-icon">&#128269;</span>
        <input type="text" name="q" value="{{ $q }}" class="form-control cb-search-input" placeholder="Search within {{ strtolower($label) }}">
        <button class="btn btn-cb" type="submit">Search</button>
    </form>
</section>

<div class="d-flex align-items-center gap-2 mb-4">
    <span class="cb-kicker">Categories</span>
    <span class="flex-grow-1" style="height:1px;background:rgba(15,23,42,0.1)"></span>
    @if($q)<a href="{{ route('category.show', $slug) }}" class="small">Clear search</a>@endif
</div>
<div class="row g-3 mb-5">
    @foreach($categories as $cat)
        <div class="col-6 col-md-4 col-lg">
            <a href="{{ route('category.show', $cat['key']) }}" class="cb-cat {{ $slug === $cat['key'] ? 'active' : '' }}">
                <div class="cb-cat-icon">{{ $cat['icon'] }}</div>
                <div class="fw-semibold small">{{ $cat['label'] }}</div>
            </a>
        </div>
    @endforeach
</div>

<div class="d-flex align-items-center gap-2 mb-4">
    <span class="cb-kicker">{{ $label }}</span>
    <span class="flex-grow-1" style="height:1px;background:rgba(15,23,42,0.1)"></span>
    <span class="small text-muted">{{ $paginated->total() }} found</span>
</div>

<div class="row g-4 mb-4">
    @forelse($paginated as $job)
        <div class="col-md-6 col-lg-4">
            <div class="cb-card cb-job h-100 d-flex flex-column p-4">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="cb-badge bg-primary-subtle text-primary">{{ $job['kind'] }}</span>
                    <span class="cb-badge bg-secondary-subtle text-secondary-emphasis">{{ $job['type'] }}</span>
                </div>
                <h5 class="fw-bold mb-1">{{ $job['title'] }}</h5>
                <div class="small text-muted mb-3">{{ $job['company'] ?? 'Confidential' }}</div>
                <ul class="list-unstyled small text-muted mb-3">
                    @if($job['location'])<li>&#128205; {{ $job['location'] }}</li>@endif
                    @if($job['eligibility'])<li>&#127891; {{ Str::limit($job['eligibility'], 70) }}</li>@endif
                    @if($job['deadline'])<li>&#9200; Last Date: {{ $job['deadline']->format('d M Y') }}</li>@endif
                </ul>
                <a href="{{ $job['url'] }}" class="btn btn-cb-outline btn-sm mt-auto align-self-start">View Details &rarr;</a>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="cb-card p-5 text-center">
                <div class="cb-icon mx-auto" style="width:64px;height:64px;font-size:1.8rem">&#128533;</div>
                <h5 class="fw-bold">No opportunities found</h5>
                <p class="text-muted mb-3">Try a different keyword or browse another category.</p>
                <a href="{{ route('category.show', 'all') }}" class="btn btn-cb btn-sm">Show all jobs</a>
            </div>
        </div>
    @endforelse
</div>

@if($paginated->hasPages())
    <div class="pagination-info mb-2">
        Showing {{ $paginated->firstItem() }} to {{ $paginated->lastItem() }} of {{ $paginated->total() }} results
    </div>
    <nav class="mb-5">
        <ul class="pagination justify-content-center flex-wrap gap-1">
            @foreach($paginated->getUrlRange(1, $paginated->lastPage()) as $page => $url)
                <li class="page-item {{ $page == $paginated->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach
        </ul>
    </nav>
@endif
@endsection