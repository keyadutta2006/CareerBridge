@extends('layouts.app')

@section('title', '{{ $interviewMemory->title }} - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">{{ $interviewMemory->title }}</h3>
    <a href="{{ route('interview-memories.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="cb-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <span class="badge bg-primary-subtle text-primary">{{ ucfirst($interviewMemory->interview_type) }}</span>
                    <span class="cb-badge ms-2
                        @if($interviewMemory->status === 'ready') cb-badge-success
                        @elseif($interviewMemory->status === 'shared') cb-badge-info
                        @elseif($interviewMemory->status === 'processing') cb-badge-warning
                        @else cb-badge-secondary @endif">
                        {{ ucfirst($interviewMemory->status) }}
                    </span>
                </div>
                <small class="text-muted">{{ $interviewMemory->interview_date->format('d M Y H:i') }}</small>
            </div>

            @if($interviewMemory->recording_url)
                <div class="mb-3">
                    <h6 class="mb-2">Recording</h6>
                    <video controls class="w-100" style="max-height: 400px;">
                        <source src="{{ asset('storage/' . $interviewMemory->recording_url) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            @endif

            @if($interviewMemory->transcript)
                <div class="mb-3">
                    <h6 class="mb-2">Transcript</h6>
                    <div class="bg-light p-3 rounded" style="max-height: 300px; overflow-y: auto;">
                        {{ $interviewMemory->transcript }}
                    </div>
                </div>
            @endif

            @if($interviewMemory->ai_summary)
                <div class="mb-3">
                    <h6 class="mb-2">AI Summary</h6>
                    <div class="bg-light p-3 rounded">
                        {{ $interviewMemory->ai_summary }}
                    </div>
                </div>
            @endif

            @if($interviewMemory->key_topics && count($interviewMemory->key_topics) > 0)
                <div class="mb-3">
                    <h6 class="mb-2">Key Topics</h6>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($interviewMemory->key_topics as $topic)
                            <span class="badge bg-secondary-subtle text-secondary">{{ $topic }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($interviewMemory->feedback && count($interviewMemory->feedback) > 0)
                <div>
                    <h6 class="mb-2">Feedback</h6>
                    <ul class="list-unstyled">
                        @foreach($interviewMemory->feedback as $fb)
                            <li class="mb-2 p-2 bg-light rounded">{{ $fb }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        @if($interviewMemory->is_shared && $interviewMemory->share_token)
        <div class="cb-card p-4 mb-4" style="border-left: 4px solid #0d9488;">
            <h6 class="text-success mb-2">Shared Link</h6>
            <div class="input-group mb-2">
                <input type="text" class="form-control" value="{{ route('interview-memories.shared', $interviewMemory->share_token) }}" readonly id="shareLink">
                <button class="btn btn-outline-secondary" onclick="copyShareLink()">Copy</button>
            </div>
            <small class="text-muted">Anyone with this link can view the interview memory.</small>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="cb-card p-4 mb-4">
            <h6 class="mb-3">Details</h6>
            <dl class="row mb-0 small">
                <dt class="col-sm-4 text-muted">Application</dt>
                <dd class="col-sm-8">
                    @if($interviewMemory->application)
                        <a href="{{ $interviewMemory->application->internship ? route('internships.show', $interviewMemory->application->internship) : route('placements.show', $interviewMemory->application->placement) }}">
                            {{ $interviewMemory->application->internship ? $interviewMemory->application->internship->title : $interviewMemory->application->placement->title }}
                        </a>
                    @endif
                </dd>
                
                <dt class="col-sm-4 text-muted">Student</dt>
                <dd class="col-sm-8">{{ $interviewMemory->student->user->name }}</dd>
                
                <dt class="col-sm-4 text-muted">Company</dt>
                <dd class="col-sm-8">{{ $interviewMemory->company->name ?? 'N/A' }}</dd>
                
                <dt class="col-sm-4 text-muted">Date</dt>
                <dd class="col-sm-8">{{ $interviewMemory->interview_date->format('d M Y H:i') }}</dd>
                
                <dt class="col-sm-4 text-muted">Type</dt>
                <dd class="col-sm-8">{{ ucfirst($interviewMemory->interview_type) }}</dd>
                
                <dt class="col-sm-4 text-muted">Status</dt>
                <dd class="col-sm-8">
                    <span class="cb-badge 
                        @if($interviewMemory->status === 'ready') cb-badge-success
                        @elseif($interviewMemory->status === 'shared') cb-badge-info
                        @elseif($interviewMemory->status === 'processing') cb-badge-warning
                        @else cb-badge-secondary @endif">
                        {{ ucfirst($interviewMemory->status) }}
                    </span>
                </dd>
            </dl>
        </div>

        @if(auth()->user()->isStudent() && $interviewMemory->student_id === auth()->user()->student->id)
        <div class="cb-card p-4">
            @if(!$interviewMemory->is_shared && $interviewMemory->status === 'ready')
                <form method="POST" action="{{ route('interview-memories.share', $interviewMemory) }}" class="d-grid mb-2">
                    @csrf
                    <button type="submit" class="btn btn-success">Generate Share Link</button>
                </form>
            @elseif($interviewMemory->is_shared)
                <form method="POST" action="{{ route('interview-memories.unshare', $interviewMemory) }}" class="d-grid mb-2" onsubmit="return confirm('Revoke share link?')">
                    @csrf
                    <button type="submit" class="btn btn-warning">Revoke Share Link</button>
                </form>
            @endif
            
            <form method="POST" action="{{ route('interview-memories.destroy', $interviewMemory) }}" class="d-grid" onsubmit="return confirm('Delete this interview memory?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">Delete</button>
            </form>
        </div>
        @endif
    </div>
</div>

<script>
function copyShareLink() {
    const input = document.getElementById('shareLink');
    input.select();
    document.execCommand('copy');
    alert('Link copied to clipboard!');
}
</script>
@endsection