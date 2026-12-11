@extends('layouts.app')

@section('title', 'Manage Students - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Registered Students</h3>
    <span class="text-muted small">{{ $students->total() }} total</span>
</div>
<div class="table-responsive">
    <table class="table table-hover align-middle bg-white shadow-sm">
        <thead class="table-light">
            <tr>
                <th>Name</th><th>Email</th><th>Roll No</th><th>Course</th><th>Department</th><th>CGPA</th>
                <th>Resume</th><th>Profile</th><th>Account</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $student->user?->name }}</td>
                    <td>{{ $student->user?->email }}</td>
                    <td>{{ $student->roll_number }}</td>
                    <td>{{ $student->course }}</td>
                    <td>{{ $student->department }}</td>
                    <td>{{ $student->cgpa }}</td>
                    <td>
                        @if($student->resume_path)
                            <a href="{{ asset('storage/'.$student->resume_path) }}" target="_blank">View</a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($student->is_verified)
                            <span class="badge bg-success">Verified</span>
                        @else
                            <span class="badge bg-warning text-dark">Pending</span>
                        @endif
                    </td>
                    <td>
                        @if($student->user?->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Suspended</span>
                        @endif
                    </td>
                    <td class="d-flex gap-1">
                        <form method="POST" action="{{ route('admin.students.verify', $student) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-{{ $student->is_verified ? 'warning' : 'success' }}">
                                {{ $student->is_verified ? 'Unverify' : 'Verify' }}
                            </button>
                        </form>
                        @if($student->user)
                            <form method="POST" action="{{ route('admin.users.toggle', $student->user) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-{{ $student->user->is_active ? 'danger' : 'success' }}">
                                    {{ $student->user->is_active ? 'Suspend' : 'Activate' }}
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="10" class="text-muted">No students.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@if($students->hasPages())
    <div class="pagination-info mb-2 mt-3">
        Showing {{ $students->firstItem() }} to {{ $students->lastItem() }} of {{ $students->total() }} students
    </div>
    <nav>
        <ul class="pagination justify-content-center flex-wrap gap-1">
            @foreach($students->getUrlRange(1, $students->lastPage()) as $page => $url)
                <li class="page-item {{ $page == $students->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach
        </ul>
    </nav>
@endif
@endsection