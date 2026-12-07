<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\InternshipLog;
use App\Models\User;
use Illuminate\Http\Request;

class InternshipLogController extends Controller
{
    public function index(Request $request)
    {
        $user = $this->user();
        
        if ($user->isStudent()) {
            $student = $user->student;
            $logs = InternshipLog::with('application.internship.company')
                ->where('student_id', $student->id)
                ->orderBy('week_number')
                ->paginate(10);
        } elseif ($user->isCompany()) {
            $company = $user->company;
            $logs = InternshipLog::whereHas('application', function ($q) use ($company) {
                $q->whereHas('internship', function ($q2) use ($company) {
                    $q2->where('company_id', $company->id);
                });
            })->with(['student.user', 'application.internship'])->latest()->paginate(20);
        } else {
            abort(403);
        }

        return view('internship-logs.index', compact('logs'));
    }

    public function create()
    {
        $user = $this->user();
        
        if (!$user->isStudent()) {
            abort(403);
        }

        $student = $user->student;
        $applications = Application::where('student_id', $student->id)
            ->whereIn('status', ['shortlisted', 'selected'])
            ->whereHas('internship')
            ->with('internship.company')
            ->get();

        return view('internship-logs.create', compact('applications'));
    }

    public function store(Request $request)
    {
        $user = $this->user();
        
        if (!$user->isStudent()) {
            abort(403);
        }

        $validated = $request->validate([
            'application_id' => 'required|exists:applications,id',
            'week_number' => 'required|integer|min:1|max:52',
            'week_start_date' => 'required|date',
            'week_end_date' => 'required|date|after_or_equal:week_start_date',
            'activities' => 'required|string',
            'learnings' => 'required|string',
            'challenges' => 'nullable|string',
            'hours_worked' => 'nullable|integer|min:0',
        ]);

        $student = $user->student;
        
        $application = Application::findOrFail($validated['application_id']);
        if ($application->student_id !== $student->id) {
            abort(403);
        }

        $existing = InternshipLog::where('application_id', $application->id)
            ->where('week_number', $validated['week_number'])
            ->first();
        
        if ($existing) {
            return back()->withErrors(['week_number' => 'Log for this week already exists.'])->withInput();
        }

        InternshipLog::create([
            'application_id' => $application->id,
            'student_id' => $student->id,
            'week_number' => $validated['week_number'],
            'week_start_date' => $validated['week_start_date'],
            'week_end_date' => $validated['week_end_date'],
            'activities' => $validated['activities'],
            'learnings' => $validated['learnings'],
            'challenges' => $validated['challenges'] ?? null,
            'hours_worked' => $validated['hours_worked'] ?? 0,
            'status' => 'draft',
        ]);

        return redirect()->route('internship-logs.index')
            ->with('success', 'Weekly log created.');
    }

    public function show(InternshipLog $internshipLog)
    {
        $user = $this->user();
        
        if ($user->isStudent() && $internshipLog->student_id !== $user->student->id) {
            abort(403);
        }

        $internshipLog->load(['student.user', 'application.internship.company', 'mentor']);

        return view('internship-logs.show', compact('internshipLog'));
    }

    public function edit(InternshipLog $internshipLog)
    {
        $user = $this->user();
        
        if (!$user->isStudent() || $internshipLog->student_id !== $user->student->id) {
            abort(403);
        }

        if ($internshipLog->status !== 'draft') {
            return back()->withErrors(['Only draft logs can be edited.']);
        }

        return view('internship-logs.edit', compact('internshipLog'));
    }

    public function update(Request $request, InternshipLog $internshipLog)
    {
        $user = $this->user();
        
        if (!$user->isStudent() || $internshipLog->student_id !== $user->student->id) {
            abort(403);
        }

        if ($internshipLog->status !== 'draft') {
            return back()->withErrors(['Only draft logs can be edited.']);
        }

        $validated = $request->validate([
            'week_start_date' => 'required|date',
            'week_end_date' => 'required|date|after_or_equal:week_start_date',
            'activities' => 'required|string',
            'learnings' => 'required|string',
            'challenges' => 'nullable|string',
            'hours_worked' => 'nullable|integer|min:0',
        ]);

        $internshipLog->update($validated);

        return redirect()->route('internship-logs.show', $internshipLog)
            ->with('success', 'Log updated.');
    }

    public function submit(InternshipLog $internshipLog)
    {
        $user = $this->user();
        
        if (!$user->isStudent() || $internshipLog->student_id !== $user->student->id) {
            abort(403);
        }

        if ($internshipLog->status !== 'draft') {
            return back()->withErrors(['Only draft logs can be submitted.']);
        }

        $internshipLog->update(['status' => 'submitted']);

        return back()->with('success', 'Log submitted for mentor review.');
    }

    public function signOff(Request $request, InternshipLog $internshipLog)
    {
        $user = $this->user();
        
        if (!$user->isCompany()) {
            abort(403);
        }

        $validated = $request->validate([
            'mentor_feedback' => 'nullable|string',
        ]);

        $internshipLog->update([
            'mentor_signed_off' => true,
            'mentor_id' => $user->id,
            'signed_off_at' => now(),
            'mentor_feedback' => $validated['mentor_feedback'] ?? null,
            'status' => 'approved',
        ]);

        return back()->with('success', 'Weekly log signed off.');
    }

    public function destroy(InternshipLog $internshipLog)
    {
        $user = $this->user();
        
        if ($user->isStudent() && $internshipLog->student_id !== $user->student->id) {
            abort(403);
        }

        if ($internshipLog->status !== 'draft') {
            return back()->withErrors(['Only draft logs can be deleted.']);
        }

        $internshipLog->delete();

        return redirect()->route('internship-logs.index')
            ->with('success', 'Log deleted.');
    }
}