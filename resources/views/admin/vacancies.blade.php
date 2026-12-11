@extends('layouts.app')

@section('title', 'Manage Vacancies - CareerBridge')

@section('content')
<div class="cb-page-header mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="cb-page-title mb-1">Manage Vacancies</h2>
            <p class="text-muted mb-0">Manage internships and placements</p>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Filter by Location</label>
                <input type="text" name="location" class="form-control" placeholder="Enter location..." value="{{ $location ?? '' }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-cb">Filter</button>
                <a href="{{ route('admin.vacancies') }}" class="btn btn-outline-secondary ms-2">Clear</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Internships</h5>
            <span class="badge bg-primary">Total Internships: {{ $internships->total() }}</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Title</th><th>Company</th><th>Location</th><th>Deadline</th><th>Status</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($internships as $internship)
                        <tr>
                            <td><a href="{{ route('internships.show', $internship) }}" class="text-dark text-decoration-none">{{ $internship->title }}</a></td>
                            <td>{{ $internship->company?->name }}</td>
                            <td>{{ $internship->location }}</td>
                            <td>{{ $internship->deadline?->format('d M Y') ?? '-' }}</td>
                            <td>
                                @if($internship->is_published)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-flex gap-1 justify-content-end">
                                    <form method="POST" action="{{ route('admin.internships.toggle', $internship) }}">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-outline-{{ $internship->is_published ? 'warning' : 'success' }}">
                                            {{ $internship->is_published ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.internships.destroy', $internship) }}" onsubmit="return confirm('Delete this internship?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted text-center py-4">No internships found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($internships->hasPages())
            <div class="pagination-info mt-2">
                Showing {{ $internships->firstItem() }} to {{ $internships->lastItem() }} of {{ $internships->total() }} internships
            </div>
            <nav>
                <ul class="pagination justify-content-center flex-wrap gap-1">
                    @foreach($internships->getUrlRange(1, $internships->lastPage()) as $page => $url)
                        <li class="page-item {{ $page == $internships->currentPage() ? 'active' : '' }}">
                            <a class="page-link" href="{{ $internships->appends(['placement_page' => $placements->currentPage(), 'location' => $location ?? ''])->url($page) }}">{{ $page }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        @endif
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Placements</h5>
            <span class="badge bg-success">Total Placements: {{ $placements->total() }}</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Title</th><th>Company</th><th>Location</th><th>Deadline</th><th>Status</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse($placements as $placement)
                        <tr>
                            <td><a href="{{ route('placements.show', $placement) }}" class="text-dark text-decoration-none">{{ $placement->title }}</a></td>
                            <td>{{ $placement->company?->name }}</td>
                            <td>{{ $placement->location }}</td>
                            <td>{{ $placement->deadline?->format('d M Y') ?? '-' }}</td>
                            <td>
                                @if($placement->is_published)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-flex gap-1 justify-content-end">
                                    <form method="POST" action="{{ route('admin.placements.toggle', $placement) }}">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-outline-{{ $placement->is_published ? 'warning' : 'success' }}">
                                            {{ $placement->is_published ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.placements.destroy', $placement) }}" onsubmit="return confirm('Delete this placement?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted text-center py-4">No placements found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($placements->hasPages())
            <div class="pagination-info mt-2">
                Showing {{ $placements->firstItem() }} to {{ $placements->lastItem() }} of {{ $placements->total() }} placements
            </div>
            <nav>
                <ul class="pagination justify-content-center flex-wrap gap-1">
                    @foreach($placements->getUrlRange(1, $placements->lastPage()) as $page => $url)
                        <li class="page-item {{ $page == $placements->currentPage() ? 'active' : '' }}">
                            <a class="page-link" href="{{ $placements->appends(['internship_page' => $internships->currentPage(), 'location' => $location ?? ''])->url($page) }}">{{ $page }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        @endif
    </div>
</div>
@endsection