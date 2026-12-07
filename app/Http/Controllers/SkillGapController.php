<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Internship;
use App\Models\Placement;
use App\Models\SkillGap;
use App\Models\Student;
use Illuminate\Http\Request;

class SkillGapController extends Controller
{
    public function index()
    {
        $user = $this->user();
        
        if ($user->isStudent()) {
            $student = $user->student;
            $skillGaps = SkillGap::where('student_id', $student->id)
                ->latest('analyzed_at')
                ->paginate(10);
        } else {
            abort(403);
        }

        return view('skill-gaps.index', compact('skillGaps'));
    }

    public function analyze()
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

        return view('skill-gaps.analyze', compact('applications'));
    }

    public function store(Request $request)
    {
        $user = $this->user();
        
        if (!$user->isStudent()) {
            abort(403);
        }

        $validated = $request->validate([
            'target_role' => 'required|string|max:255',
            'application_id' => 'nullable|exists:applications,id',
        ]);

        $student = $user->student;
        
        $requiredSkills = [];
        if ($validated['application_id']) {
            $application = Application::with(['internship', 'placement'])->find($validated['application_id']);
            if ($application->internship) {
                $requiredSkills = array_map('trim', explode(',', $application->internship->skills ?? ''));
            } elseif ($application->placement) {
                $requiredSkills = array_map('trim', explode(',', $application->placement->skills ?? ''));
            }
        } else {
            $internships = Internship::where('is_published', true)->get(['skills']);
            $placements = Placement::where('is_published', true)->get(['skills']);
            $vacancies = $internships->concat($placements);
            foreach ($vacancies as $v) {
                $requiredSkills = array_merge($requiredSkills, array_map('trim', explode(',', $v->skills ?? '')));
            }
            $requiredSkills = array_unique($requiredSkills);
        }

        $studentSkills = array_map('trim', explode(',', $student->skills ?? ''));
        $gapSkills = array_values(array_diff($requiredSkills, $studentSkills));
        
        $matchScore = count($requiredSkills) > 0 
            ? round((count($requiredSkills) - count($gapSkills)) / count($requiredSkills) * 100, 2)
            : 0;

        $recommendedResources = $this->getRecommendedResources($gapSkills);

        $skillGap = SkillGap::create([
            'student_id' => $student->id,
            'target_role' => $validated['target_role'],
            'required_skills' => $requiredSkills,
            'student_skills' => $studentSkills,
            'gap_skills' => $gapSkills,
            'recommended_resources' => $recommendedResources,
            'match_score' => $matchScore,
            'analyzed_at' => now(),
        ]);

        return redirect()->route('skill-gaps.show', $skillGap)
            ->with('success', 'Skill gap analysis complete.');
    }

    public function show(SkillGap $skillGap)
    {
        $user = $this->user();
        
        if ($user->isStudent() && $skillGap->student_id !== $user->student->id) {
            abort(403);
        }

        return view('skill-gaps.show', compact('skillGap'));
    }

    private function getRecommendedResources(array $gapSkills): array
    {
        $resources = [];
        
        foreach ($gapSkills as $skill) {
            $skillLower = strtolower($skill);
            
            if (in_array($skillLower, ['php', 'laravel', 'mysql', 'javascript', 'html', 'css'])) {
                $resources[$skill] = [
                    ['title' => "Learn {$skill} - FreeCodeCamp", 'url' => 'https://freecodecamp.org'],
                    ['title' => "{$skill} Documentation", 'url' => 'https://developer.mozilla.org'],
                ];
            } elseif (in_array($skillLower, ['python', 'django', 'sql', 'pandas', 'scikit-learn'])) {
                $resources[$skill] = [
                    ['title' => "Learn {$skill} - Python.org", 'url' => 'https://python.org'],
                    ['title' => "Data Science with {$skill}", 'url' => 'https://kaggle.com/learn'],
                ];
            } elseif (in_array($skillLower, ['react', 'vue', 'angular', 'node.js', 'express'])) {
                $resources[$skill] = [
                    ['title' => "{$skill} Tutorial", 'url' => 'https://react.dev/learn'],
                    ['title' => "Build with {$skill}", 'url' => 'https://github.com'],
                ];
            } else {
                $resources[$skill] = [
                    ['title' => "Learn {$skill} - Coursera", 'url' => 'https://coursera.org'],
                    ['title' => "{$skill} Courses - Udemy", 'url' => 'https://udemy.com'],
                ];
            }
        }

        return $resources;
    }
}