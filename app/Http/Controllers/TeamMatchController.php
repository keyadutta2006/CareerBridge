<?php

namespace App\Http\Controllers;

use App\Models\TeamMatchProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class TeamMatchController extends Controller
{
    public function index()
    {
        $user = $this->user();
        
        if ($user->isStudent()) {
            $profile = TeamMatchProfile::where('user_id', $user->id)->first();
            $matches = [];
            
            if ($profile && $profile->status === 'matched' && $profile->matched_with) {
                $matchProfile = TeamMatchProfile::with('user.student')->find($profile->matched_with);
                if ($matchProfile) {
                    $matches[] = $matchProfile;
                }
            }
            
            return view('team-match.index', compact('profile', 'matches'));
        } elseif ($user->isCompany()) {
            $company = $user->company;
            $students = User::where('role', 'student')
                ->whereHas('student', function ($q) use ($company) {
                    $q->whereHas('applications', function ($q2) use ($company) {
                        $q2->whereHas('internship', function ($q3) use ($company) {
                            $q3->where('company_id', $company->id);
                        })->orWhereHas('placement', function ($q3) use ($company) {
                            $q3->where('company_id', $company->id);
                        });
                    });
                })
                ->with('student', 'teamMatchProfile')
                ->get();
            
            return view('team-match.company-index', compact('students'));
        } elseif ($user->isAdmin()) {
            $profiles = TeamMatchProfile::with(['user.student', 'match.user.student'])
                ->latest()
                ->paginate(20);
            
            return view('team-match.admin-index', compact('profiles'));
        } else {
            abort(403);
        }
    }

    public function create()
    {
        $user = $this->user();
        
        if (!$user->isStudent()) {
            abort(403);
        }

        $existing = TeamMatchProfile::where('user_id', $user->id)->first();
        
        if ($existing) {
            return redirect()->route('team-match.edit', $existing)
                ->with('info', 'You already have a profile. Edit it instead.');
        }

        return view('team-match.create');
    }

    public function store(Request $request)
    {
        $user = $this->user();
        
        if (!$user->isStudent()) {
            abort(403);
        }

        $validated = $request->validate([
            'personality_traits' => 'required|array',
            'work_preferences' => 'required|array',
            'values' => 'required|array',
            'communication_style' => 'required|array',
            'team_role_preferences' => 'required|array',
            'bio' => 'nullable|string',
        ]);

        TeamMatchProfile::create([
            'user_id' => $user->id,
            'personality_traits' => $validated['personality_traits'],
            'work_preferences' => $validated['work_preferences'],
            'values' => $validated['values'],
            'communication_style' => $validated['communication_style'],
            'team_role_preferences' => $validated['team_role_preferences'],
            'bio' => $validated['bio'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('team-match.index')
            ->with('success', 'TeamMatch profile created. We will find your match soon.');
    }

    public function show(TeamMatchProfile $teamMatchProfile)
    {
        $user = $this->user();
        
        if ($user->isStudent() && $teamMatchProfile->user_id !== $user->id) {
            abort(403);
        }

        $teamMatchProfile->load(['user.student', 'match.user.student']);

        return view('team-match.show', compact('teamMatchProfile'));
    }

    public function edit(TeamMatchProfile $teamMatchProfile)
    {
        $user = $this->user();
        
        if ($teamMatchProfile->user_id !== $user->id) {
            abort(403);
        }

        return view('team-match.edit', compact('teamMatchProfile'));
    }

    public function update(Request $request, TeamMatchProfile $teamMatchProfile)
    {
        $user = $this->user();
        
        if ($teamMatchProfile->user_id !== $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'personality_traits' => 'required|array',
            'work_preferences' => 'required|array',
            'values' => 'required|array',
            'communication_style' => 'required|array',
            'team_role_preferences' => 'required|array',
            'bio' => 'nullable|string',
        ]);

        $teamMatchProfile->update([
            'personality_traits' => $validated['personality_traits'],
            'work_preferences' => $validated['work_preferences'],
            'values' => $validated['values'],
            'communication_style' => $validated['communication_style'],
            'team_role_preferences' => $validated['team_role_preferences'],
            'bio' => $validated['bio'] ?? null,
        ]);

        return redirect()->route('team-match.show', $teamMatchProfile)
            ->with('success', 'Profile updated.');
    }

    public function match(Request $request)
    {
        $user = $this->user();
        
        if (!$user->isAdmin()) {
            abort(403);
        }

        $profiles = TeamMatchProfile::where('status', 'pending')
            ->whereNotNull('personality_traits')
            ->get();

        $matched = $this->performMatching($profiles);

        return back()->with('success', "Matched {$matched} student pairs.");
    }

    private function performMatching(Collection $profiles): int
    {
        $matched = 0;
        $unmatched = $profiles->filter(fn($p) => $p->status === 'pending')->values();

        foreach ($unmatched as $index => $profile) {
            if ($profile->status !== 'pending') continue;
            
            $bestMatch = null;
            $bestScore = 0;

            foreach ($unmatched->slice($index + 1) as $candidate) {
                if ($candidate->status !== 'pending') continue;
                
                $score = $this->calculateCompatibility($profile, $candidate);
                
                if ($score > $bestScore && $score >= 60) {
                    $bestScore = $score;
                    $bestMatch = $candidate;
                }
            }

            if ($bestMatch) {
                $profile->update([
                    'matched_with' => $bestMatch->user_id,
                    'compatibility_score' => $bestScore,
                    'matched_at' => now(),
                    'status' => 'matched',
                ]);
                
                $bestMatch->update([
                    'matched_with' => $profile->user_id,
                    'compatibility_score' => $bestScore,
                    'matched_at' => now(),
                    'status' => 'matched',
                ]);
                
                $matched += 2;
            }
        }

        return $matched;
    }

    private function calculateCompatibility(TeamMatchProfile $a, TeamMatchProfile $b): float
    {
        $score = 0;
        $factors = 0;

        foreach (['personality_traits', 'work_preferences', 'values', 'communication_style', 'team_role_preferences'] as $field) {
            $arrA = $a->{$field} ?? [];
            $arrB = $b->{$field} ?? [];
            
            if (empty($arrA) || empty($arrB)) continue;
            
            $intersection = array_intersect($arrA, $arrB);
            $union = array_unique(array_merge($arrA, $arrB));
            
            if (count($union) > 0) {
                $score += (count($intersection) / count($union)) * 100;
                $factors++;
            }
        }

        return $factors > 0 ? round($score / $factors, 2) : 0;
    }
}