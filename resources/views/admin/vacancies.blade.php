@extends('layouts.app')

@section('title', 'Manage Vacancies - CareerBridge')

@section('content')
<h3 class="mb-3">Manage Vacancies</h3>

<h5 class="mt-4 mb-3">Internships <span class="badge bg-primary">{{ $internships->count() }}</span></h5>
<div class="table-responsive mb-4">
    <table class="table table-sm table-hover align-middle bg-white shadow-sm">
        <thead class="table-light">
            <tr><th>Title</th><th>Company</th><th>Location</th><th>Deadline</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($internships as $internship)
                <tr>
                    <td><a href="{{ route('internships.show', $internship) }}">{{ $internship->title }}</a></td>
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
                    <td class="d-flex gap-1">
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
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted">No internships.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<h5 class="mt-4 mb-3">Placements <span class="badge bg-success">{{ $placements->count() }}</span></h5>
<div class="table-responsive">
    <table class="table table-sm table-hover align-middle bg-white shadow-sm">
        <thead class="table-light">
            <tr><th>Title</th><th>Company</th><th>Location</th><th>Deadline</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($placements as $placement)
                <tr>
                    <td><a href="{{ route('placements.show', $placement) }}">{{ $placement->title }}</a></td>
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
                    <td class="d-flex gap-1">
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
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted">No placements.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection