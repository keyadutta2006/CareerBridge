@extends('layouts.app')

@section('title', 'Internship Logs - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Internship Reality Tracker</h3>
    @if(auth()->user()->isStudent())
        <a href="{{ route('internship-logs.create') }}" class="btn btn-cb btn-sm">Add Weekly Log</a>
    @endif
</div>

@if($logs->isEmpty())
    <div class="cb-card cb-empty-state">
        <div class="cb-empty-icon">&#128204;</div>
        <h4>No weekly logs yet</h4>
        <p class="text-muted">Track your internship progress with weekly logs and mentor sign-off.</p>
        @if(auth()->user()->isStudent())
            <a href="{{ route('internship-logs.create') }}" class="btn btn-cb btn-sm mt-2">Create First Log</a>
        @endif
    </div>
@else
    <div class="cb-table-card">
        <table class="table mb-0">
            <thead class="cb-table-head">
                <tr>
                    <th>Week</th>
                    <th>Date Range</th>
                    <th>Application</th>
                    <th>Hours</th>
                    <th>Status</th>
                    <th>Mentor</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                <tr>
                    <td><strong>Week {{ $log->week_number }}</strong></td>
                    <td>{{ $log->week_start_date->format('d M') }} - {{ $log->week_end_date->format('d M Y') }}</td>
                    <td>
                        @if($log->application)
                            <a href="{{ $log->application->internship ? route('internships.show', $log->application->internship) : route('placements.show', $log->application->placement) }}">
                                {{ $log->application->internship ? $log->application->internship->title : $log->application->placement->title }}
                            </a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $log->hours_worked }}</td>
                    <td>
                        <span class="cb-badge 
                            @if($log->status === 'approved') cb-badge-success
                            @elseif($log->status === 'rejected') cb-badge-danger
                            @elseif($log->status === 'submitted') cb-badge-info
                            @else cb-badge-secondary @endif">
                            {{ ucfirst($log->status) }}
                        </span>
                    </td>
                    <td>
                        @if($log->mentor_signed_off)
                            <span class="text-success">&#10004; {{ $log->mentor->name ?? 'Mentor' }}</span>
                            @if($log->signed_off_at)
                                <br><small class="text-muted">{{ $log->signed_off_at->format('d M Y') }}</small>
                            @endif
                        @else
                            <span class="text-muted">Pending</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('internship-logs.show', $log) }}" class="btn btn-sm btn-outline-primary">View</a>
                        @if(auth()->user()->isStudent() && $log->status === 'draft')
                            <a href="{{ route('internship-logs.edit', $log) }}" class="btn btn-sm btn-outline-secondary ms-1">Edit</a>
                            <form method="POST" action="{{ route('internship-logs.submit', $log) }}" class="d-inline ms-1" onsubmit="return confirm('Submit this log for mentor review?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success">Submit</button>
                            </form>
                            <form method="POST" action="{{ route('internship-logs.destroy', $log) }}" class="d-inline ms-1" onsubmit="return confirm('Delete this log?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        @elseif(auth()->user()->isCompany() && $log->status === 'submitted' && !$log->mentor_signed_off)
                            <a href="#" class="btn btn-sm btn-outline-success ms-1" data-bs-toggle="modal" data-bs-target="#signOffModal{{ $log->id }}">Sign Off</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $logs->links() }}
@endif

@if(auth()->user()->isCompany())
    @foreach($logs as $log)
        @if($log->status === 'submitted' && !$log->mentor_signed_off)
        <div class="modal fade" id="signOffModal{{ $log->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Sign Off - Week {{ $log->week_number }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST" action="{{ route('internship-logs.sign-off', $log) }}">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Mentor Feedback (Optional)</label>
                                <textarea name="mentor_feedback" class="form-control" rows="3" placeholder="Your feedback on this week's progress..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-cb">Sign Off</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
    @endforeach
@endif
@endsection