@extends('layouts.app')

@section('title', 'Blind Evaluations - CareerBridge')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Blind Recruiter Evaluations</h3>
</div>

@if($evaluations->isEmpty())
    <div class="cb-card cb-empty-state">
        <div class="cb-empty-icon">&#128065;</div>
        <h4>No evaluations yet</h4>
        <p class="text-muted">Anonymous evaluations for applications will appear here.</p>
    </div>
@else
    <div class="cb-table-card">
        <table class="table mb-0">
            <thead class="cb-table-head">
                <tr>
                    <th>Application</th>
                    <th>Candidate</th>
                    <th>Scores (T/C/P/C)</th>
                    <th>Avg</th>
                    <th>Recommendation</th>
                    <th>Evaluator</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($evaluations as $eval)
                <tr>
                    <td>
                        @if($eval->application)
                            <a href="{{ $eval->application->internship ? route('internships.show', $eval->application->internship) : route('placements.show', $eval->application->placement) }}" class="text-dark text-decoration-none">
                                {{ $eval->application->internship ? $eval->application->internship->title : $eval->application->placement->title }}
                            </a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($eval->application && $eval->application->student)
                            {{ $eval->application->student->user->name }}
                            @if($eval->is_anonymous)
                                <span class="badge bg-secondary ms-1">Anonymous</span>
                            @endif
                        @endif
                    </td>
                    <td>
                        <small>{{ $eval->technical_score }}/{{ $eval->communication_score }}/{{ $eval->problem_solving_score }}/{{ $eval->cultural_fit_score }}</small>
                    </td>
                    <td class="fw-bold">{{ number_format($eval->averageScore(), 1) }}</td>
                    <td>
                        <span class="cb-badge 
                            @if($eval->recommendation === 'strong_hire') cb-badge-success
                            @elseif($eval->recommendation === 'hire') cb-badge-info
                            @elseif($eval->recommendation === 'no_hire') cb-badge-warning
                            @else cb-badge-danger @endif">
                            {{ str_replace('_', ' ', ucfirst($eval->recommendation)) }}
                        </span>
                    </td>
                    <td>{{ $eval->evaluator->name }}</td>
                    <td class="text-end">
                        <a href="{{ route('blind-evaluations.show', $eval) }}" class="btn btn-sm btn-outline-primary">View</a>
                        @if($eval->evaluator_id === auth()->id())
                            <a href="{{ route('blind-evaluations.edit', $eval) }}" class="btn btn-sm btn-outline-secondary ms-1">Edit</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $evaluations->links() }}
@endif
@endsection