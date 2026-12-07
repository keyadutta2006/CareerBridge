@extends('layouts.app')

@section('title', 'Applications - CareerBridge')

@section('content')
<h3 class="mb-3">Applications</h3>

@if($applications->isEmpty())
    <div class="alert alert-info">No applications yet.</div>
@else
    <div class="table-responsive">
        <table class="table table-hover align-middle bg-white shadow-sm">
            <thead class="table-light">
                <tr>
                    @if(auth()->user()->isStudent())
                        <th>Opportunity</th><th>Company</th><th>Status</th><th>Interview</th><th>Applied On</th>
                    @else
                        <th>Student</th><th>Opportunity</th><th>Status</th><th>Applied On</th><th>Action</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $application)
                    <tr>
                        @if(auth()->user()->isStudent())
                            <td>{{ $application->internship->title ?? $application->placement->title ?? '-' }}</td>
                            <td>{{ $application->internship?->company?->name ?? $application->placement?->company?->name }}</td>
                            <td>
                                <span class="badge bg-{{ $application->status === 'selected' ? 'success' : ($application->status === 'rejected' ? 'danger' : ($application->status === 'shortlisted' ? 'warning text-dark' : 'secondary')) }}">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </td>
                            <td>
                                @if($application->interview_date)
                                    {{ $application->interview_date->format('d M Y, H:i') }}
                                    @if($application->interview_location)<br><small>{{ $application->interview_location }}</small>@endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $application->created_at->format('d M Y') }}</td>
                        @else
                            <td>{{ $application->student?->user?->name ?? 'Student #'.$application->student_id }}</td>
                            <td>{{ $application->internship->title ?? $application->placement->title ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $application->status === 'selected' ? 'success' : ($application->status === 'rejected' ? 'danger' : ($application->status === 'shortlisted' ? 'warning text-dark' : 'secondary')) }}">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </td>
                            <td>{{ $application->created_at->format('d M Y') }}</td>
                            <td>
                                <form method="POST" action="{{ route('applications.status', $application) }}" class="row g-1">
                                    @csrf
                                    @method('PATCH')
                                    <div class="col-12 d-flex gap-1">
                                        <select name="status" class="form-select form-select-sm" style="max-width:130px;">
                                            @foreach(['applied','shortlisted','selected','rejected'] as $s)
                                                <option value="{{ $s }}" @selected($application->status === $s)>{{ ucfirst($s) }}</option>
                                            @endforeach
                                        </select>
                                        <button class="btn btn-sm btn-primary">Save</button>
                                    </div>
                                    <div class="col-12">
                                        <details>
                                            <summary class="small">Schedule interview</summary>
                                            <div class="row g-1 mt-1">
                                                <div class="col-md-6">
                                                    <input type="datetime-local" name="interview_date" class="form-control form-control-sm" value="{{ old('interview_date', $application->interview_date?->format('Y-m-d\TH:i')) }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <input type="text" name="interview_location" class="form-control form-control-sm" placeholder="Location / meeting link" value="{{ old('interview_location', $application->interview_location) }}">
                                                </div>
                                                <div class="col-12">
                                                    <input type="text" name="interview_notes" class="form-control form-control-sm" placeholder="Notes" value="{{ old('interview_notes', $application->interview_notes) }}">
                                                </div>
                                            </div>
                                        </details>
                                    </div>
                                </form>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection