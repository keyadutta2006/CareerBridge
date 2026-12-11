@extends('layouts.app')

@section('title', 'WorkProofs - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">WorkProofs</h3>
    <a href="{{ route('workproofs.create') }}" class="btn btn-cb btn-sm">Add WorkProof</a>
</div>

@if($workproofs->isEmpty())
    <div class="cb-card cb-empty-state">
        <div class="cb-empty-icon">&#128274;</div>
        <h4>No WorkProofs yet</h4>
        <p class="text-muted">Submit verified proof of your work, projects, or certifications.</p>
        <a href="{{ route('workproofs.create') }}" class="btn btn-cb btn-sm mt-2">Create Your First WorkProof</a>
    </div>
@else
    <div class="cb-table-card">
        <div class="table-responsive">
            <table class="table mb-0">
            <thead class="cb-table-head">
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Application</th>
                    <th>Status</th>
                    <th>Verified</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($workproofs as $wp)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $wp->title }}</div>
                        <div class="small text-muted">{{ Str::limit($wp->description, 80) }}</div>
                    </td>
                    <td><span class="badge bg-primary-subtle text-primary">{{ ucfirst($wp->proof_type) }}</span></td>
                    <td>
                        @if($wp->application)
                            <a href="{{ $wp->application->internship ? route('internships.show', $wp->application->internship) : route('placements.show', $wp->application->placement) }}" class="text-dark text-decoration-none">
                                {{ $wp->application->internship ? $wp->application->internship->title : $wp->application->placement->title }}
                            </a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <span class="cb-badge 
                            @if($wp->status === 'verified') cb-badge-success
                            @elseif($wp->status === 'rejected') cb-badge-danger
                            @else cb-badge-warning @endif">
                            {{ ucfirst($wp->status) }}
                        </span>
                    </td>
                    <td>
                        @if($wp->verified_at)
                            <span class="text-success">&#10004; {{ $wp->verified_at->format('d M Y') }}</span>
                        @else
                            <span class="text-muted">Pending</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('workproofs.show', $wp) }}" class="btn btn-sm btn-outline-primary">View</a>
                        @if(auth()->user()->isAdmin())
                            <form method="POST" action="{{ route('workproofs.verify', $wp) }}" class="d-inline ms-1">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="{{ $wp->status === 'verified' ? 'rejected' : 'verified' }}">
                                <button type="submit" class="btn btn-sm btn-outline-{{ $wp->status === 'verified' ? 'danger' : 'success' }}">
                                    {{ $wp->status === 'verified' ? 'Reject' : 'Verify' }}
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $workproofs->links() }}
</div>
@endif

@if(auth()->user()->isAdmin())
    @foreach($workproofs as $wp)
        @if($wp->status === 'pending')
        <div class="modal fade" id="verifyModal{{ $wp->id }}" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Verify WorkProof: {{ $wp->title }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST" action="{{ route('workproofs.verify', $wp) }}">
                        @csrf @method('PATCH')
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="verified">Verified</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Blockchain Hash (optional)</label>
                                <input type="text" name="blockchain_hash" class="form-control" placeholder="0x...">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Transaction ID (optional)</label>
                                <input type="text" name="blockchain_tx_id" class="form-control" placeholder="0x...">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Network (optional)</label>
                                <input type="text" name="blockchain_network" class="form-control" placeholder="Ethereum, Polygon, etc.">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-cb">Verify</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
    @endforeach
@endif
@endsection