<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\InterviewMemory;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InterviewMemoryController extends Controller
{
    public function index()
    {
        $user = $this->user();
        
        if ($user->isStudent()) {
            $student = $user->student;
            $memories = InterviewMemory::where('student_id', $student->id)
                ->with(['application.internship.company', 'application.placement.company', 'company'])
                ->latest('interview_date')
                ->paginate(10);
        } elseif ($user->isCompany()) {
            $company = $user->company;
            $memories = InterviewMemory::where('company_id', $company->id)
                ->with(['student.user', 'application'])
                ->latest('interview_date')
                ->paginate(20);
        } else {
            abort(403);
        }

        return view('interview-memories.index', compact('memories'));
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
            ->with(['internship.company', 'placement.company'])
            ->get();

        return view('interview-memories.create', compact('applications'));
    }

    public function store(Request $request)
    {
        $user = $this->user();
        
        if (!$user->isStudent()) {
            abort(403);
        }

        $validated = $request->validate([
            'application_id' => 'required|exists:applications,id',
            'title' => 'required|string|max:255',
            'interview_date' => 'required|date',
            'interview_type' => 'required|in:phone,video,onsite,technical,hr,final',
            'recording' => 'nullable|file|mimes:mp4,webm,mov,mp3,wav,m4a|max:102400',
        ]);

        $student = $user->student;
        $application = Application::with(['internship.company', 'placement.company'])->findOrFail($validated['application_id']);
        
        if ($application->student_id !== $student->id) {
            abort(403);
        }

        $company = $application->internship?->company ?? $application->placement?->company;

        $data = [
            'application_id' => $application->id,
            'student_id' => $student->id,
            'company_id' => $company?->id,
            'title' => $validated['title'],
            'interview_date' => $validated['interview_date'],
            'interview_type' => $validated['interview_type'],
            'status' => 'recorded',
        ];

        if ($request->hasFile('recording')) {
            $path = $request->file('recording')->store('interview-recordings', 'public');
            $data['recording_url'] = $path;
            $data['status'] = 'processing';
        }

        $memory = InterviewMemory::create($data);

        if ($memory->recording_url) {
            $this->processRecording($memory);
        }

        return redirect()->route('interview-memories.show', $memory)
            ->with('success', 'Interview memory recorded.');
    }

    public function show(InterviewMemory $interviewMemory)
    {
        $user = $this->user();
        
        if ($user->isStudent() && $interviewMemory->student_id !== $user->student->id) {
            abort(403);
        }
        
        if ($user->isCompany() && $interviewMemory->company_id !== $user->company->id) {
            abort(403);
        }

        $interviewMemory->load(['student.user', 'company', 'application.internship', 'application.placement']);

        return view('interview-memories.show', compact('interviewMemory'));
    }

    public function share(InterviewMemory $interviewMemory)
    {
        $user = $this->user();
        
        if ($user->isStudent() && $interviewMemory->student_id !== $user->student->id) {
            abort(403);
        }

        $token = $interviewMemory->generateShareToken();
        $interviewMemory->update([
            'share_token' => $token,
            'shared_at' => now(),
            'is_shared' => true,
            'status' => 'shared',
        ]);

        $shareUrl = route('interview-memories.shared', $token);

        return back()->with('success', 'Share link generated: ' . $shareUrl);
    }

    public function shared($token)
    {
        $memory = InterviewMemory::where('share_token', $token)
            ->where('is_shared', true)
            ->with(['student.user', 'company', 'application.internship', 'application.placement'])
            ->firstOrFail();

        return view('interview-memories.shared', compact('memory'));
    }

    public function unshare(InterviewMemory $interviewMemory)
    {
        $user = $this->user();
        
        if ($user->isStudent() && $interviewMemory->student_id !== $user->student->id) {
            abort(403);
        }

        $interviewMemory->update([
            'share_token' => null,
            'shared_at' => null,
            'is_shared' => false,
            'status' => 'ready',
        ]);

        return back()->with('success', 'Share link revoked.');
    }

    public function destroy(InterviewMemory $interviewMemory)
    {
        $user = $this->user();
        
        if ($user->isStudent() && $interviewMemory->student_id !== $user->student->id) {
            abort(403);
        }

        if ($interviewMemory->recording_url) {
            Storage::disk('public')->delete($interviewMemory->recording_url);
        }

        $interviewMemory->delete();

        return redirect()->route('interview-memories.index')
            ->with('success', 'Interview memory deleted.');
    }

    private function processRecording(InterviewMemory $memory)
    {
        $memory->update([
            'transcript' => '[AI Transcript: This is a placeholder. In production, integrate with Whisper/AssemblyAI/Deepgram.]',
            'ai_summary' => '[AI Summary: This is a placeholder. In production, integrate with OpenAI/Claude to generate summary from transcript.]',
            'key_topics' => ['Technical Questions', 'Behavioral Questions', 'Company Culture'],
            'feedback' => [],
            'status' => 'ready',
        ]);
    }
}