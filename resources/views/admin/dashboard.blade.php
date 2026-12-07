@extends('layouts.app')

@section('title', 'Admin Dashboard - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Admin Dashboard</h3>
</div>

<div class="row g-3">
    @foreach($stats as $label => $value)
        <div class="col-md-4 col-lg-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted">{{ ucwords(preg_replace('/(?=[A-Z])/', ' ', $label)) }}</h6>
                    <p class="display-6 mb-0">{{ $value }}</p>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="mt-4 d-flex gap-2 flex-wrap">
    <a href="{{ route('admin.students') }}" class="btn btn-cb btn-sm">Manage Students</a>
    <a href="{{ route('admin.companies') }}" class="btn btn-cb btn-sm">Manage Companies</a>
    <a href="{{ route('admin.vacancies') }}" class="btn btn-cb btn-sm">Manage Vacancies</a>
    <a href="{{ route('admin.applications') }}" class="btn btn-cb btn-sm">Manage Applications</a>
</div>

<div class="card shadow-sm mt-4">
    <div class="card-body">
        <h5>Recent Applications</h5>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Student</th><th>Vacancy</th><th>Status</th><th>Applied</th></tr>
                </thead>
                <tbody>
                    @forelse($recentApplications as $application)
                        <tr>
                            <td>{{ $application->student?->user?->name ?? 'Student #'.$application->student_id }}</td>
                            <td>{{ $application->internship->title ?? $application->placement->title ?? '-' }}</td>
                            <td><span class="badge bg-secondary">{{ ucfirst($application->status) }}</span></td>
                            <td>{{ $application->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">No applications yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection