@extends('layouts.app')

@section('title', '{{ $workproof->title }} - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">{{ $workproof->title }}</h3>
    <div class="d-flex gap-2">
        @if(auth()->user()->isAdmin())
            <form method="POST" action="{{ route('workproofs.verify', $workproof) }}" class="d-inline">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="{{ $workproof->status === 'verified' ? 'rejected' : 'verified' }}">
                <button type="submit" class="btn btn-sm btn-{{ $workproof->status === 'verified' ? 'danger' : 'success' }}">
                    {{ $workproof->status === 'verified' ? 'Reject' : 'Verify' }}
                </button>
            </form>
        @endif
        <a href="{{ route('workproofs.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="cb-card p-4 mb-4">
            <div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
                <span class="cb-badge bg-primary-subtle text-primary">{{ ucfirst($workproof->proof_type) }}</span>
                <span class="cb-badge 
                    @if($workproof->status === 'verified') cb-badge-success
                    @elseif($workproof->status === 'rejected') cb-badge-danger
                    @else cb-badge-warning @endif">
                    {{ ucfirst($workproof->status) }}
                </span>
            </div>
            <p class="text-muted">{{ $workproof->description }}</p>
            
            @if($workproof->file_path)
                <div class="mt-3">
                    <a href="{{ asset('storage/' . $workproof->file_path) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-file-earmark"></i> View Document
                    </a>
                </div>
            @endif
        </div>

        @if($workproof->verified_at)
        <div class="cb-card p-4 mb-4" style="border-left: 4px solid #059669;">
            <h6 class="text-success mb-2">Verified</h6>
            <p class="mb-1"><strong>Verified by:</strong> {{ $workproof->verifier->name ?? 'Admin' }}</p>
            <p class="mb-1"><strong>Date:</strong> {{ $workproof->verified_at->format('d M Y H:i') }}</p>
            @if($workproof->blockchain_hash)
                <p class="mb-1"><strong>Blockchain Hash:</strong> <code>{{ $workproof->blockchain_hash }}</code></p>
            @endif
            @if($workproof->blockchain_tx_id)
                <p class="mb-1"><strong>Transaction:</strong> <code>{{ $workproof->blockchain_tx_id }}</code></p>
            @endif
            @if($workproof->blockchain_network)
                <p class="mb-0"><strong>Network:</strong> {{ $workproof->blockchain_network }}</p>
            @endif
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="cb-card p-4 h-100 d-flex flex-column">
            <h6 class="mb-3">Details</h6>
            <dl class="row mb-0 small flex-grow-1">
                <dt class="col-sm-4 text-muted">Student</dt>
                <dd class="col-sm-8">{{ $workproof->student->user->name }}</dd>
                
                <dt class="col-sm-4 text-muted">Email</dt>
                <dd class="col-sm-8">{{ $workproof->student->user->email }}</dd>
                
                @if($workproof->application)
                <dt class="col-sm-4 text-muted">Application</dt>
                <dd class="col-sm-8">
                    <a href="{{ $workproof->application->internship ? route('internships.show', $workproof->application->internship) : route('placements.show', $workproof->application->placement) }}" class="text-dark text-decoration-none">
                        {{ $workproof->application->internship ? $workproof->application->internship->title : $workproof->application->placement->title }}
                    </a>
                </dd>
                
                <dt class="col-sm-4 text-muted">Type</dt>
                <dd class="col-sm-8">{{ $workproof->application->internship ? 'Internship' : 'Placement' }}</dd>
                @endif
                
                <dt class="col-sm-4 text-muted">Submitted</dt>
                <dd class="col-sm-8">{{ $workproof->created_at->format('d M Y H:i') }}</dd>
            </dl>
        </div>
    </div>
</div>
@endsection