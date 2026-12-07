@extends('layouts.app')

@section('title', 'Manage Applications - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">All Applications</h3>
    <span class="text-muted small">{{ $applications->total() }} total</span>
</div>
<div class="table-responsive">
    <table class="table table-hover align-middle bg-white shadow-sm">
        <thead class="table-light">
            <tr><th>Student</th><th>Opportunity</th><th>Company</th><th>Status</th><th>Applied</th><th>Update</th></tr>
        </thead>
        <tbody>
            @forelse($applications as $application)
                <tr>
                    <td>{{ $application->student?->user?->name ?? 'Student #'.$application->student_id }}</td>
                    <td>{{ $application->internship->title ?? $application->placement->title ?? '-' }}</td>
                    <td>{{ $application->internship?->company?->name ?? $application->placement?->company?->name }}</td>
                    <td>
                        <span class="badge bg-{{ $application->status === 'selected' ? 'success' : ($application->status === 'rejected' ? 'danger' : ($application->status === 'shortlisted' ? 'warning text-dark' : 'secondary')) }}">
                            {{ ucfirst($application->status) }}
                        </span>
                    </td>
                    <td>{{ $application->created_at->format('d M Y') }}</td>
                    <td>
                        <form method="POST" action="{{ route('applications.status', $application) }}" class="d-flex gap-1">
                            @csrf @method('PATCH')
                            <select name="status" class="form-select form-select-sm" style="max-width:130px;">
                                @foreach(['applied','shortlisted','selected','rejected'] as $s)
                                    <option value="{{ $s }}" @selected($application->status === $s)>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-sm btn-primary">Save</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted">No applications.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $applications->links() }}

<div class="pagination-info mt-2">
    Showing {{ $applications->firstItem() }} to {{ $applications->lastItem() }} of {{ $applications->total() }} results
</div>
@endsection