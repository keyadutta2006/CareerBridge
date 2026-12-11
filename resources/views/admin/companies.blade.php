    @extends('layouts.app')

@section('title', 'Manage Companies - CareerBridge')

@section('content')
<div class="cb-page-header mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="cb-page-title mb-1">Registered Companies</h2>
            <p class="text-muted mb-0">Manage and verify company registrations</p>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="cb-stat-badge">
                <span class="cb-stat-number">{{ $companies->total() }}</span>
                <span class="cb-stat-label">Total Companies</span>
            </span>
        </div>
    </div>
</div>

<div class="cb-table-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="cb-table-head">
                <tr>
                    <th>Company</th>
                    <th>Email</th>
                    <th>Verification</th>
                    <th>Account Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($companies as $company)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="cb-company-avatar">
                                    {{ strtoupper($company->name[0]) }}
                                </div>
                                <div>
                                    <strong class="cb-company-name">{{ $company->name }}</strong>
                                    @if($company->industry || $company->location)
                                        <div class="cb-company-meta">
                                            @if($company->industry)
                                                <span class="cb-meta-item">{{ $company->industry }}</span>
                                            @endif
                                            @if($company->location)
                                                <span class="cb-meta-separator">|</span>
                                                <span class="cb-meta-item">{{ $company->location }}</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="cb-email-cell">{{ $company->user?->email }}</td>
                        <td>
                            @if($company->is_verified)
                                <span class="cb-badge cb-badge-success">
                                    <svg class="cb-badge-icon" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    Verified
                                </span>
                            @else
                                <span class="cb-badge cb-badge-warning">
                                    <svg class="cb-badge-icon" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                    Pending
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($company->user?->is_active)
                                <span class="cb-badge cb-badge-success">
                                    <svg class="cb-badge-icon" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    Active
                                </span>
                            @else
                                <span class="cb-badge cb-badge-secondary">
                                    <svg class="cb-badge-icon" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    Suspended
                                </span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="cb-action-group">
                                <form method="POST" action="{{ route('admin.companies.verify', $company) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="cb-btn-action {{ $company->is_verified ? 'cb-btn-danger' : 'cb-btn-success' }}">
                                        {{ $company->is_verified ? 'Unverify' : 'Verify' }}
                                    </button>
                                </form>
                                @if($company->user)
                                    <form method="POST" action="{{ route('admin.users.toggle', $company->user) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="cb-btn-action {{ $company->user->is_active ? 'cb-btn-danger' : 'cb-btn-success' }}">
                                            {{ $company->user->is_active ? 'Suspend' : 'Activate' }}
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="cb-empty-state">
                            <svg class="cb-empty-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <h4>No Companies Found</h4>
                            <p>No company registrations have been made yet.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($companies->hasPages())
        <div class="pagination-info mb-2 mt-3">
            Showing {{ $companies->firstItem() }} to {{ $companies->lastItem() }} of {{ $companies->total() }} companies
        </div>
        <nav>
            <ul class="pagination justify-content-center flex-wrap gap-1">
                @foreach($companies->getUrlRange(1, $companies->lastPage()) as $page => $url)
                    <li class="page-item {{ $page == $companies->currentPage() ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                @endforeach
            </ul>
        </nav>
    @endif
</div>
@endsection