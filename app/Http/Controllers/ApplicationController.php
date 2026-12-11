<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index()
    {
        $user = $this->user();

        if ($user->isStudent()) {
            $applications = Application::with(['internship.company', 'placement.company'])
                ->where('student_id', $user->student?->id)->latest()->paginate(50);
        } elseif ($user->isCompany()) {
            $companyId = $user->company?->id;
            $applications = Application::with(['student.user', 'internship', 'placement'])
                ->whereHas('internship', fn ($q) => $q->where('company_id', $companyId))
                ->orWhereHas('placement', fn ($q) => $q->where('company_id', $companyId))
                ->latest()->paginate(50);
        } else {
            $applications = Application::with(['student.user', 'internship', 'placement'])->latest()->paginate(50);
        }

        return view('applications.index', compact('applications'));
    }

    public function store(Request $request)
    {
        $user = $this->user();
        $student = $user->student;

        $data = $request->validate([
            'internship_id' => ['nullable', 'exists:internships,id'],
            'placement_id' => ['nullable', 'exists:placements,id'],
            'cover_letter' => ['nullable', 'string'],
        ]);

        abort_if(empty($data['internship_id']) && empty($data['placement_id']), 422, 'Select an internship or placement.');

        $exists = Application::where('student_id', $student?->id)
            ->when($data['internship_id'] ?? null, fn ($q, $id) => $q->where('internship_id', $id))
            ->when($data['placement_id'] ?? null, fn ($q, $id) => $q->where('placement_id', $id))
            ->exists();

        if ($exists) {
            return back()->withErrors(['application' => 'You have already applied for this vacancy.']);
        }

        Application::create(array_merge($data, [
            'student_id' => $student?->id,
            'status' => 'applied',
        ]));

        return back()->with('success', 'Application submitted successfully.');
    }

    public function updateStatus(Request $request, Application $application)
    {
        $user = $this->user();

        if ($user->isCompany()) {
            $companyId = $user->company?->id;
            $owns = ($application->internship && $application->internship->company_id === $companyId)
                || ($application->placement && $application->placement->company_id === $companyId);
            abort_unless($owns, 403);
        } elseif (! $user->isAdmin()) {
            abort(403);
        }

        $data = $request->validate([
            'status' => ['required', 'in:applied,shortlisted,selected,rejected'],
            'interview_date' => ['nullable', 'date'],
            'interview_location' => ['nullable', 'string', 'max:255'],
            'interview_notes' => ['nullable', 'string'],
        ]);

        $application->update($data);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Application updated successfully.',
                'status' => $application->status
            ]);
        }

        return back()->with('success', 'Application updated successfully.');
    }
}