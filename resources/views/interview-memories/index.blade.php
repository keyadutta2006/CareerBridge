@extends('layouts.app')

@section('title', 'Interview Memories - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Interview Memory</h3>
    @if(auth()->user()->isStudent())
        <a href="{{ route('interview-memories.create') }}" class="btn btn-cb btn-sm">Record Interview</a>
    @endif
</div>

@if($memories->isEmpty())
    <div class="cb-card cb-empty-state">
        <div class="cb-empty-icon">&#127916;</div>
        <h4>No interview memories yet</h4>
        <p class="text-muted">Record, store, and share your interview experiences.</p>
        @if(auth()->user()->isStudent())
            <a href="{{ route('interview-memories.create') }}" class="btn btn-cb btn-sm mt-2">Record First Interview</a>
        @endif
    </div>
@else
    <div class="cb-table-card">
        <table class="table mb-0">
            <thead class="cb-table-head">
                <tr>
                    <th>Title</th>
                    <th>Application</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Shared</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($memories as $memory)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $memory->title }}</div>
                        <div class="small text-muted">{{ Str::limit($memory->ai_summary ?? 'No summary yet', 80) }}</div>
                    </td>
                    <td>
                        @if($memory->application)
                            <a href="{{ $memory->application->internship ? route('internships.show', $memory->application->internship) : route('placements.show', $memory->application->placement) }}">
                                {{ $memory->application->internship ? $memory->application->internship->title : $memory->application->placement->title }}
                            </a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $memory->interview_date->format('d M Y H:i') }}</td>
                    <td><span class="badge bg-primary-subtle text-primary">{{ ucfirst($memory->interview_type) }}</span></td>
                    <td>
                        <span class="cb-badge 
                            @if($memory->status === 'ready') cb-badge-success
                            @elseif($memory->status === 'shared') cb-badge-info
                            @elseif($memory->status === 'processing') cb-badge-warning
                            @else cb-badge-secondary @endif">
                            {{ ucfirst($memory->status) }}
                        </span>
                    </td>
                    <td>
                        @if($memory->is_shared)
                            <span class="text-success">&#10004;</span>
                        @else
                            <span class="text-muted">No</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('interview-memories.show', $memory) }}" class="btn btn-sm btn-outline-primary">View</a>
                        @if(auth()->user()->isStudent())
                            @if(!$memory->is_shared && $memory->status === 'ready')
                                <form method="POST" action="{{ route('interview-memories.share', $memory) }}" class="d-inline ms-1">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success">Share</button>
                                </form>
                            @elseif($memory->is_shared)
                                <form method="POST" action="{{ route('interview-memories.unshare', $memory) }}" class="d-inline ms-1" onsubmit="return confirm('Revoke share link?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-warning">Unshare</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('interview-memories.destroy', $memory) }}" class="d-inline ms-1" onsubmit="return confirm('Delete this memory?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $memories->links() }}
@endif
@endsection