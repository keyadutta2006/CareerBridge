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
                                <form method="POST" action="{{ route('applications.status', $application) }}" class="d-flex gap-1">
                                    @csrf @method('PATCH')
                                    <select name="status" class="form-select form-select-sm auto-submit" style="max-width:130px;" data-url="{{ route('applications.status', $application) }}">
                                        @foreach(['applied','shortlisted','selected','rejected'] as $s)
                                            <option value="{{ $s }}" @selected($application->status === $s)>{{ ucfirst($s) }}</option>
                                        @endforeach
                                    </select>
                                </form>
                                <details class="mt-2">
                                    <summary class="small text-muted">Schedule Interview</summary>
                                    <form method="POST" action="{{ route('applications.status', $application) }}" class="row g-1 mt-1">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $application->status }}">
                                        <div class="col-md-6">
                                            <input type="datetime-local" name="interview_date" class="form-control form-control-sm" value="{{ old('interview_date', $application->interview_date?->format('Y-m-d\TH:i')) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="interview_location" class="form-control form-control-sm" placeholder="Location / meeting link" value="{{ old('interview_location', $application->interview_location) }}">
                                        </div>
                                        <div class="col-12">
                                            <input type="text" name="interview_notes" class="form-control form-control-sm" placeholder="Notes" value="{{ old('interview_notes', $application->interview_notes) }}">
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-sm btn-outline-primary">Save Interview</button>
                                        </div>
                                    </form>
                                </details>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($applications->hasPages())
        <div class="pagination-info mb-2 mt-3">
            Showing {{ $applications->firstItem() }} to {{ $applications->lastItem() }} of {{ $applications->total() }} applications
        </div>
        <nav aria-label="Applications pagination">
            <ul class="pagination justify-content-center flex-wrap gap-1">
                @foreach($applications->getUrlRange(1, $applications->lastPage()) as $page => $url)
                    <li class="page-item {{ $page == $applications->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>
    @endif
@endif
@endsection

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.auto-submit').forEach(function(select) {
        select.addEventListener('change', function() {
            var url = this.dataset.url;
            var status = this.value;
            
            // Show loading state
            this.disabled = true;
            
            // Submit via fetch
            fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status: status })
            })
            .then(function(response) {
                if (response.ok) {
                    // Update badge color based on new status
                    var badge = select.closest('tr').querySelector('td:nth-child(3) .badge');
                    if (badge) {
                        badge.className = 'badge bg-' + 
                            (status === 'selected' ? 'success' : 
                             (status === 'rejected' ? 'danger' : 
                              (status === 'shortlisted' ? 'warning text-dark' : 'secondary')));
                        badge.textContent = status.charAt(0).toUpperCase() + status.slice(1);
                    }
                    // Show success toast
                    showToast('Application status updated to ' + status.charAt(0).toUpperCase() + status.slice(1));
                } else {
                    // Revert on error
                    select.value = select.dataset.originalValue;
                    showToast('Failed to update status', 'error');
                }
            })
            .catch(function() {
                select.value = select.dataset.originalValue;
                showToast('Error updating status', 'error');
            })
            .finally(function() {
                select.disabled = false;
            });
        });
        
        // Store original value for revert on error
        select.addEventListener('focus', function() {
            this.dataset.originalValue = this.value;
        });
    });
    
    function showToast(message, type = 'success') {
        var toast = document.createElement('div');
        toast.className = 'toast align-items-center text-white bg-' + (type === 'success' ? 'success' : 'danger') + ' border-0 position-fixed bottom-0 end-0 m-3';
        toast.setAttribute('role', 'alert');
        toast.innerHTML = '<div class="d-flex"><div class="toast-body">' + message + '</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>';
        document.body.appendChild(toast);
        var bsToast = new bootstrap.Toast(toast);
        bsToast.show();
        toast.addEventListener('hidden.bs.toast', function() { toast.remove(); });
    }
});
</script>