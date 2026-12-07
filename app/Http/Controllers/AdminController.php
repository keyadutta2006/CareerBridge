<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Company;
use App\Models\Internship;
use App\Models\Placement;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'students' => Student::count(),
            'verifiedStudents' => Student::where('is_verified', true)->count(),
            'companies' => Company::count(),
            'verifiedCompanies' => Company::where('is_verified', true)->count(),
            'pendingCompanies' => Company::where('is_verified', false)->count(),
            'internships' => Internship::count(),
            'placements' => Placement::count(),
            'activeVacancies' => Internship::where('is_published', true)->count()
                + Placement::where('is_published', true)->count(),
            'applications' => Application::count(),
            'shortlisted' => Application::where('status', 'shortlisted')->count(),
            'selected' => Application::where('status', 'selected')->count(),
            'placementRate' => Application::count() > 0
                ? round(Application::where('status', 'selected')->count() / Application::count() * 100, 1)
                : 0,
        ];

        $recentApplications = Application::with(['student.user', 'internship', 'placement'])
            ->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recentApplications'));
    }

    public function students()
    {
        $students = Student::with('user')->latest()->paginate(20);

        return view('admin.students', compact('students'));
    }

    public function companies()
    {
        $companies = Company::with('user')->latest()->paginate(20);

        return view('admin.companies', compact('companies'));
    }

    public function vacancies()
    {
        $internships = Internship::with('company')->latest()->get();
        $placements = Placement::with('company')->latest()->get();

        return view('admin.vacancies', compact('internships', 'placements'));
    }

    public function applications()
    {
        $applications = Application::with(['student.user', 'internship', 'placement'])->latest()->paginate(20);

        return view('admin.applications', compact('applications'));
    }

    public function toggleUserStatus(User $user)
    {
        abort_unless($this->user()->id !== $user->id, 422, 'You cannot change your own status.');

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', $user->is_active ? 'Account activated.' : 'Account suspended.');
    }

    public function toggleStudentVerification(Student $student)
    {
        $student->update(['is_verified' => ! $student->is_verified]);

        return back()->with('success', $student->is_verified ? 'Student verified.' : 'Student verification removed.');
    }

    public function toggleInternship(Internship $internship)
    {
        $internship->update(['is_published' => ! $internship->is_published]);

        return back()->with('success', $internship->is_published ? 'Internship activated.' : 'Internship deactivated.');
    }

    public function destroyInternship(Internship $internship)
    {
        $internship->delete();

        return back()->with('success', 'Internship deleted.');
    }

    public function togglePlacement(Placement $placement)
    {
        $placement->update(['is_published' => ! $placement->is_published]);

        return back()->with('success', $placement->is_published ? 'Placement activated.' : 'Placement deactivated.');
    }

    public function destroyPlacement(Placement $placement)
    {
        $placement->delete();

        return back()->with('success', 'Placement deleted.');
    }
}