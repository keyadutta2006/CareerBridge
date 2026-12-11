@extends('layouts.app')

@section('title', 'TeamMatch - Admin - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">TeamMatch - All Profiles</h3>
    <form method="POST" action="{{ route('team-match.match') }}">
        @csrf
        <button type="submit" class="btn btn-cb btn-sm">Run Matching</button>
    </form>
</div>

@if($profiles->isEmpty())
    <div class="cb-card cb-empty-state">
        <div class="cb-empty-icon">&#128100;</div>
        <h4>No TeamMatch profiles yet</h4>
        <p class="text-muted">Students create profiles to find compatible team members.</p>
    </div>
@else
    <div class="cb-table-card">
        <table class="table mb-0">
            <thead class="cb-table-head">
                <tr>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Status</th>
                    <th>Matched With</th>
                    <th>Compatibility</th>
                    <th>Created</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($profiles as $profile)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $profile->user->name }}</div>
                        <div class="small text-muted">{{ $profile->user->email }}</div>
                    </td>
                    <td>
                        @if($profile->user->student)
                            {{ $profile->user->student->course }} - {{ $profile->user->student->department }}
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td>
                        <span class="cb-badge 
                            @if($profile->status === 'matched') cb-badge-success
                            @elseif($profile->status === 'declined') cb-badge-danger
                            @else cb-badge-warning @endif">
                            {{ ucfirst($profile->status) }}
                        </span>
                    </td>
                    <td>
                        @if($profile->status === 'matched' && $profile->match)
                            {{ $profile->match->name }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($profile->compatibility_score)
                            <strong>{{ $profile->compatibility_score }}%</strong>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $profile->created_at->format('d M Y') }}</td>
                    <td class="text-end">
                        <a href="{{ route('team-match.show', $profile) }}" class="btn btn-sm btn-outline-primary">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $profiles->links() }}
@endif
@endsection