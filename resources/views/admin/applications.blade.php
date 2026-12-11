@extends('layouts.app')

@section('title', 'Manage Applications - CareerBridge')

@section('content')
<div class="cb-page-header mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="cb-page-title mb-1">All Applications</h2>
            <p class="text-muted mb-0">Review and update application statuses, schedule interviews</p>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="cb-stat-badge">
                <span class="cb-stat-number">{{ $applications->total() }}</span>
                <span class="cb-stat-label">Total Applications</span>
            </span>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3" id="filterForm">
            <div class="col-md-3">
                <label class="form-label small">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Student, Company, Opportunity..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="applied" {{ request('status') === 'applied' ? 'selected' : '' }}>Applied</option>
                    <option value="shortlisted" {{ request('status') === 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                    <option value="selected" {{ request('status') === 'selected' ? 'selected' : '' }}>Selected</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Type</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="">All Types</option>
                    <option value="internship" {{ request('type') === 'internship' ? 'selected' : '' }}>Internship</option>
                    <option value="placement" {{ request('type') === 'placement' ? 'selected' : '' }}>Placement</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Date From</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Date To</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="submit" class="btn btn-cb btn-sm w-100">Filter</button>
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <a href="{{ route('admin.applications') }}" class="btn btn-outline-secondary btn-sm w-100">Clear</a>
            </div>
        </form>
    </div>
</div>

<div class="cb-table-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="applicationsTable">
            <thead class="cb-table-head">
                <tr>
                    <th data-sort="student">Student</th>
                    <th data-sort="opportunity">Opportunity</th>
                    <th data-sort="company">Company</th>
                    <th data-sort="status">Status</th>
                    <th data-sort="applied">Applied</th>
                    <th data-sort="interview">Interview</th>
                    <th>Action</th>
                </tr>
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
                            @if($application->interview_date)
                                {{ $application->interview_date->format('d M Y, H:i') }}
                                @if($application->interview_location)<br><small>{{ $application->interview_location }}</small>@endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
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
                    </tr>
                @empty
                    <tr><td colspan="7" class="cb-empty-state">
                        <svg class="cb-empty-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 002-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                        <h4>No Applications Found</h4>
                        <p>No applications have been submitted yet.</p>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($applications->hasPages())
        <div class="pagination-info mb-2 mt-3">
            Showing {{ $applications->firstItem() }} to {{ $applications->lastItem() }} of {{ $applications->total() }} applications
        </div>
        <nav>
            <ul class="pagination justify-content-center flex-wrap gap-1">
                @foreach($applications->getUrlRange(1, $applications->lastPage()) as $page => $url)
                    <li class="page-item {{ $page == $applications->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-submit status change
    document.querySelectorAll('.auto-submit').forEach(function(select) {
        select.addEventListener('change', function() {
            var url = this.dataset.url;
            var status = this.value;
            
            this.disabled = true;
            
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
                    var badge = select.closest('tr').querySelector('td:nth-child(4) .badge');
                    if (badge) {
                        badge.className = 'badge bg-' + 
                            (status === 'selected' ? 'success' : 
                             (status === 'rejected' ? 'danger' : 
                              (status === 'shortlisted' ? 'warning text-dark' : 'secondary')));
                        badge.textContent = status.charAt(0).toUpperCase() + status.slice(1);
                    }
                    showToast('Application status updated to ' + status.charAt(0).toUpperCase() + status.slice(1));
                } else {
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
        
        select.addEventListener('focus', function() {
            this.dataset.originalValue = this.value;
        });
    });

    // Client-side table sorting
    const table = document.getElementById('applicationsTable');
    const headers = table.querySelectorAll('th[data-sort]');
    let sortDirection = {};
    
    headers.forEach(function(header) {
        header.style.cursor = 'pointer';
        header.addEventListener('click', function() {
            const column = this.dataset.sort;
            const currentDirection = sortDirection[column] || 'asc';
            const newDirection = currentDirection === 'asc' ? 'desc' : 'asc';
            sortDirection[column] = newDirection;
            
            // Reset other columns
            headers.forEach(h => {
                if (h !== this) {
                    h.classList.remove('sort-asc', 'sort-desc');
                }
            });
            
            this.classList.toggle('sort-asc', newDirection === 'asc');
            this.classList.toggle('sort-desc', newDirection === 'desc');
            
            sortTable(table, column, newDirection);
        });
    });
    
    function sortTable(table, column, direction) {
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        
        const columnIndex = Array.from(table.querySelectorAll('th')).findIndex(th => th.dataset.sort === column);
        if (columnIndex === -1) return;
        
        rows.sort(function(a, b) {
            const aText = a.cells[columnIndex].textContent.trim();
            const bText = b.cells[columnIndex].textContent.trim();
            
            // Try to parse as date for applied column
            if (column === 'applied') {
                const aDate = new Date(aText);
                const bDate = new Date(bText);
                if (!isNaN(aDate) && !isNaN(bDate)) {
                    return direction === 'asc' ? aDate - bDate : bDate - aDate;
                }
            }
            
            // Try numeric comparison
            const aNum = parseFloat(aText);
            const bNum = parseFloat(bText);
            if (!isNaN(aNum) && !isNaN(bNum)) {
                return direction === 'asc' ? aNum - bNum : bNum - aNum;
            }
            
            // String comparison
            return direction === 'asc' 
                ? aText.localeCompare(bText) 
                : bText.localeCompare(aText);
        });
        
        rows.forEach(row => tbody.appendChild(row));
    }
    
    // Filter form auto-submit on Enter
    const filterForm = document.getElementById('filterForm');
    if (filterForm) {
        filterForm.querySelectorAll('input, select').forEach(function(input) {
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    filterForm.submit();
                }
            });
        });
    }
    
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

<style>
.cb-table-head th[data-sort] {
    user-select: none;
}
.cb-table-head th[data-sort]::after {
    content: '';
    display: inline-block;
    width: 0;
    height: 0;
    margin-left: 4px;
    border-left: 4px solid transparent;
    border-right: 4px solid transparent;
    border-bottom: 4px solid currentColor;
    opacity: 0.3;
    vertical-align: middle;
}
.cb-table-head th[data-sort].sort-asc::after {
    border-bottom: none;
    border-top: 4px solid currentColor;
    opacity: 1;
}
.cb-table-head th[data-sort].sort-desc::after {
    opacity: 1;
}
</style>
@endsection