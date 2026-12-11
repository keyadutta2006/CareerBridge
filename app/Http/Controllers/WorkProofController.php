<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\WorkProof;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class WorkProofController extends Controller
{
    public function index()
    {
        $user = $this->user();
        
        if ($user->isStudent()) {
            $student = $user->student;
            $workproofs = WorkProof::with('application')
                ->where('student_id', $student->id)
                ->latest()
                ->paginate(10);
        } elseif ($user->isAdmin()) {
            $workproofs = WorkProof::with(['student.user', 'application'])
                ->latest()
                ->paginate(20);
        } else {
            abort(403);
        }

        return view('workproofs.index', compact('workproofs'));
    }

    public function create()
    {
        $user = $this->user();
        
        if (!$user->isStudent() && !$user->isAdmin()) {
            abort(403);
        }

        if ($user->isStudent()) {
            $student = $user->student;
            $applications = Application::where('student_id', $student->id)
                ->whereIn('status', ['shortlisted', 'selected'])
                ->with(['internship.company', 'placement.company'])
                ->get();
            $students = collect([$student]);
        } else {
            $students = \App\Models\Student::with('user')->get();
            $applications = Application::whereIn('status', ['shortlisted', 'selected'])
                ->with(['internship.company', 'placement.company', 'student.user'])
                ->get();
        }

        return view('workproofs.create', compact('applications', 'students'));
    }

    public function store(Request $request)
    {
        $user = $this->user();
        
        if (!$user->isStudent() && !$user->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'application_id' => 'nullable|exists:applications,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'proof_type' => 'required|in:certificate,project,portfolio,letter,other',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        if ($user->isStudent()) {
            $studentId = $user->student->id;
        } else {
            $validated = array_merge($validated, $request->validate([
                'student_id' => 'required|exists:students,id',
            ]));
            $studentId = $validated['student_id'];
        }
        
        $data = [
            'student_id' => $studentId,
            'application_id' => $validated['application_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'proof_type' => $validated['proof_type'],
            'status' => 'pending',
        ];

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('workproofs', 'public');
            $data['file_path'] = $path;
        }

        $workproof = WorkProof::create($data);

        return redirect()->route('workproofs.show', $workproof)
            ->with('success', 'WorkProof submitted for verification.');
    }

    public function show(WorkProof $workproof)
    {
        $user = $this->user();
        
        if ($user->isStudent() && $workproof->student_id !== $user->student->id) {
            abort(403);
        }

        $workproof->load(['student.user', 'application.internship.company', 'application.placement.company', 'verifier']);

        return view('workproofs.show', compact('workproof'));
    }

    public function verify(Request $request, WorkProof $workproof)
    {
        $user = $this->user();
        
        if (!$user->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:verified,rejected',
            'blockchain_hash' => 'nullable|string',
            'blockchain_tx_id' => 'nullable|string',
            'blockchain_network' => 'nullable|string',
        ]);

        $workproof->update([
            'status' => $validated['status'],
            'verified_at' => now(),
            'verified_by' => $user->id,
            'blockchain_hash' => $validated['blockchain_hash'] ?? null,
            'blockchain_tx_id' => $validated['blockchain_tx_id'] ?? null,
            'blockchain_network' => $validated['blockchain_network'] ?? null,
        ]);

        return back()->with('success', 'WorkProof ' . $validated['status'] . '.');
    }

    public function destroy(WorkProof $workproof)
    {
        $user = $this->user();
        
        if ($user->isStudent() && $workproof->student_id !== $user->student->id) {
            abort(403);
        }

        if ($workproof->file_path) {
            Storage::disk('public')->delete($workproof->file_path);
        }

        $workproof->delete();

        return redirect()->route('workproofs.index')
            ->with('success', 'WorkProof deleted.');
    }
}