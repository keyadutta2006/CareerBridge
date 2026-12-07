<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Company;
use App\Models\Internship;
use App\Models\Placement;
use App\Models\Student;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $this->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $stats = [];

        if ($user->isStudent()) {
            $student = $user->student;
            $stats = [
                'applications' => Application::where('student_id', $student?->id)->count(),
                'shortlisted' => Application::where('student_id', $student?->id)->where('status', 'shortlisted')->count(),
                'selected' => Application::where('student_id', $student?->id)->where('status', 'selected')->count(),
                'openInternships' => Internship::where('is_published', true)->count(),
                'openPlacements' => Placement::where('is_published', true)->count(),
            ];
        } elseif ($user->isCompany()) {
            $company = $user->company;
            $stats = [
                'internships' => Internship::where('company_id', $company?->id)->count(),
                'placements' => Placement::where('company_id', $company?->id)->count(),
                'applications' => Application::whereHas('internship', fn ($q) => $q->where('company_id', $company?->id))
                    ->orWhereHas('placement', fn ($q) => $q->where('company_id', $company?->id))->count(),
                'shortlisted' => Application::whereHas('internship', fn ($q) => $q->where('company_id', $company?->id))
                    ->orWhereHas('placement', fn ($q) => $q->where('company_id', $company?->id))
                    ->where('status', 'shortlisted')->count(),
            ];
        }

        return view('dashboard', compact('stats'));
    }
}