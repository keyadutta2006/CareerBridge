<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\BlindEvaluation;
use Illuminate\Http\Request;

class BlindEvaluationController extends Controller
{
    public function index(Request $request)
    {
        $user = $this->user();
        
        if ($user->isCompany()) {
            $company = $user->company;
            $evaluations = BlindEvaluation::whereHas('application', function ($q) use ($company) {
                $q->whereHas('internship', function ($q2) use ($company) {
                    $q2->where('company_id', $company->id);
                })->orWhereHas('placement', function ($q2) use ($company) {
                    $q2->where('company_id', $company->id);
                });
            })->with(['application.student.user', 'application.internship', 'application.placement', 'evaluator'])
            ->latest()->paginate(20);
        } elseif ($user->isAdmin()) {
            $evaluations = BlindEvaluation::with(['application.student.user', 'application.internship.company', 'application.placement.company', 'evaluator'])
                ->latest()->paginate(20);
        } else {
            abort(403);
        }

        return view('blind-evaluations.index', compact('evaluations'));
    }

    public function create(Application $application)
    {
        $user = $this->user();
        
        if (!$user->isCompany()) {
            abort(403);
        }

        $company = $user->company;
        
        $canEvaluate = $application->internship?->company_id === $company->id 
            || $application->placement?->company_id === $company->id;
        
        if (!$canEvaluate) {
            abort(403);
        }

        $existing = BlindEvaluation::where('application_id', $application->id)
            ->where('evaluator_id', $user->id)
            ->first();

        if ($existing) {
            return redirect()->route('blind-evaluations.edit', $existing)
                ->with('info', 'You have already evaluated this application.');
        }

        $application->load(['student.user', 'internship.company', 'placement.company']);

        return view('blind-evaluations.create', compact('application'));
    }

    public function store(Request $request, Application $application)
    {
        $user = $this->user();
        
        if (!$user->isCompany()) {
            abort(403);
        }

        $company = $user->company;
        
        $canEvaluate = $application->internship?->company_id === $company->id 
            || $application->placement?->company_id === $company->id;
        
        if (!$canEvaluate) {
            abort(403);
        }

        $validated = $request->validate([
            'technical_score' => 'required|integer|min:1|max:10',
            'communication_score' => 'required|integer|min:1|max:10',
            'problem_solving_score' => 'required|integer|min:1|max:10',
            'cultural_fit_score' => 'required|integer|min:1|max:10',
            'strengths' => 'nullable|string',
            'weaknesses' => 'nullable|string',
            'overall_feedback' => 'nullable|string',
            'recommendation' => 'required|in:strong_hire,hire,no_hire,strong_no_hire',
        ]);

        BlindEvaluation::create([
            'application_id' => $application->id,
            'evaluator_id' => $user->id,
            'technical_score' => $validated['technical_score'],
            'communication_score' => $validated['communication_score'],
            'problem_solving_score' => $validated['problem_solving_score'],
            'cultural_fit_score' => $validated['cultural_fit_score'],
            'strengths' => $validated['strengths'] ?? null,
            'weaknesses' => $validated['weaknesses'] ?? null,
            'overall_feedback' => $validated['overall_feedback'] ?? null,
            'recommendation' => $validated['recommendation'],
            'is_anonymous' => true,
        ]);

        return redirect()->route('blind-evaluations.index')
            ->with('success', 'Blind evaluation submitted.');
    }

    public function show(BlindEvaluation $blindEvaluation)
    {
        $user = $this->user();
        
        if ($user->isCompany()) {
            $company = $user->company;
            $canView = $blindEvaluation->application->internship?->company_id === $company->id
                || $blindEvaluation->application->placement?->company_id === $company->id;
            
            if (!$canView && !$user->isAdmin()) {
                abort(403);
            }
        } elseif (!$user->isAdmin()) {
            abort(403);
        }

        $blindEvaluation->load(['application.student.user', 'application.internship', 'application.placement', 'evaluator']);

        return view('blind-evaluations.show', compact('blindEvaluation'));
    }

    public function edit(BlindEvaluation $blindEvaluation)
    {
        $user = $this->user();
        
        if ($blindEvaluation->evaluator_id !== $user->id) {
            abort(403);
        }

        $blindEvaluation->load(['application.student.user', 'application.internship', 'application.placement']);

        return view('blind-evaluations.edit', compact('blindEvaluation'));
    }

    public function update(Request $request, BlindEvaluation $blindEvaluation)
    {
        $user = $this->user();
        
        if ($blindEvaluation->evaluator_id !== $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'technical_score' => 'required|integer|min:1|max:10',
            'communication_score' => 'required|integer|min:1|max:10',
            'problem_solving_score' => 'required|integer|min:1|max:10',
            'cultural_fit_score' => 'required|integer|min:1|max:10',
            'strengths' => 'nullable|string',
            'weaknesses' => 'nullable|string',
            'overall_feedback' => 'nullable|string',
            'recommendation' => 'required|in:strong_hire,hire,no_hire,strong_no_hire',
        ]);

        $blindEvaluation->update($validated);

        return redirect()->route('blind-evaluations.show', $blindEvaluation)
            ->with('success', 'Evaluation updated.');
    }

    public function aggregate(Application $application)
    {
        $user = $this->user();
        
        if (!$user->isCompany() && !$user->isAdmin()) {
            abort(403);
        }

        $evaluations = BlindEvaluation::where('application_id', $application->id)
            ->with('evaluator')
            ->get();

        $avgScores = [
            'technical' => $evaluations->avg('technical_score'),
            'communication' => $evaluations->avg('communication_score'),
            'problem_solving' => $evaluations->avg('problem_solving_score'),
            'cultural_fit' => $evaluations->avg('cultural_fit_score'),
        ];

        $recommendations = $evaluations->pluck('recommendation')->countBy()->toArray();

        return view('blind-evaluations.aggregate', compact('application', 'evaluations', 'avgScores', 'recommendations'));
    }
}