<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Company;
use App\Models\Internship;
use App\Models\Placement;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $applicationCount = Application::count();
        $selectedApplicationCount = Application::where('status', 'selected')->count();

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
            'applications' => $applicationCount,
            'shortlisted' => Application::where('status', 'shortlisted')->count(),
            'selected' => $selectedApplicationCount,
            'placementRate' => $applicationCount > 0
                ? round($selectedApplicationCount / $applicationCount * 100, 1)
                : 0,
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function createAdmin(): View
    {
        return view('admin.create-admin');
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6', 'confirmed'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'admin',
        ]);

        return redirect()->route('admin.create-admin')->with('success', 'New admin account created successfully.');
    }

    public function students(): View
    {
        $students = Student::with('user')->latest()->paginate(20);

        return view('admin.students', compact('students'));
    }

    public function companies(): View
    {
        $companies = Company::with('user')->latest()->paginate(50);

        return view('admin.companies', compact('companies'));
    }

    public function vacancies(Request $request): View
    {
        $location = $request->get('location');
        
        $internships = Internship::with('company')->latest()
            ->when($location, fn($q) => $q->where('location', 'like', "%{$location}%"))
            ->paginate(5, ['*'], 'internship_page');
            
        $placements = Placement::with('company')->latest()
            ->when($location, fn($q) => $q->where('location', 'like', "%{$location}%"))
            ->paginate(5, ['*'], 'placement_page');

        return view('admin.vacancies', compact('internships', 'placements', 'location'));
    }

    public function applications(Request $request): View
    {
        $query = Application::with(['student.user', 'internship', 'placement'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('student.user', function($sq) use ($search) {
                    $sq->where('name', 'like', "%{$search}%")
                       ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhereHas('internship', function($sq) use ($search) {
                    $sq->where('title', 'like', "%{$search}%")
                       ->orWhereHas('company', function($cq) use ($search) {
                           $cq->where('name', 'like', "%{$search}%");
                       });
                })
                ->orWhereHas('placement', function($sq) use ($search) {
                    $sq->where('title', 'like', "%{$search}%")
                       ->orWhereHas('company', function($cq) use ($search) {
                           $cq->where('name', 'like', "%{$search}%");
                       });
                });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            if ($request->type === 'internship') {
                $query->whereNotNull('internship_id');
            } elseif ($request->type === 'placement') {
                $query->whereNotNull('placement_id');
            }
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $applications = $query->paginate(50)->appends($request->query());

        return view('admin.applications', compact('applications'));
    }

    public function toggleUserStatus(User $user): RedirectResponse
    {
        abort_unless($this->user()->id !== $user->id, 422, 'You cannot change your own status.');

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', $user->is_active ? 'Account activated.' : 'Account suspended.');
    }

    public function toggleStudentVerification(Student $student): RedirectResponse
    {
        $student->update(['is_verified' => ! $student->is_verified]);

        return back()->with('success', $student->is_verified ? 'Student verified.' : 'Student verification removed.');
    }

    public function toggleInternship(Internship $internship): RedirectResponse
    {
        $internship->update(['is_published' => ! $internship->is_published]);

        return back()->with('success', $internship->is_published ? 'Internship activated.' : 'Internship deactivated.');
    }

    public function destroyInternship(Internship $internship): RedirectResponse
    {
        $internship->delete();

        return back()->with('success', 'Internship deleted.');
    }

    public function togglePlacement(Placement $placement): RedirectResponse
    {
        $placement->update(['is_published' => ! $placement->is_published]);

        return back()->with('success', $placement->is_published ? 'Placement activated.' : 'Placement deactivated.');
    }

    public function destroyPlacement(Placement $placement): RedirectResponse
    {
        $placement->delete();

        return back()->with('success', 'Placement deleted.');
    }
}