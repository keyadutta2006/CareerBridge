<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\BlindEvaluationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InterviewMemoryController;
use App\Http\Controllers\InternshipController;
use App\Http\Controllers\InternshipLogController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PlacementController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SkillGapController;
use App\Http\Controllers\TeamMatchController;
use App\Http\Controllers\WorkProofController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/category/{slug}', [CategoryController::class, 'index'])->name('category.show');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact', function (Illuminate\Http\Request $request) {
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email'],
        'message' => ['required', 'string'],
    ]);

    return back()->with('success', 'Thanks! Your message has been received.');
})->name('contact.send');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/forgot-password', [PasswordController::class, 'showLinkRequest'])->name('password.request');
    Route::post('/forgot-password', [PasswordController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordController::class, 'reset'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/internships', [InternshipController::class, 'index'])->name('internships.index');
    Route::get('/internships/create', [InternshipController::class, 'create'])->middleware('role:company')->name('internships.create');
    Route::post('/internships', [InternshipController::class, 'store'])->middleware('role:company')->name('internships.store');
    Route::get('/internships/{internship}', [InternshipController::class, 'show'])->name('internships.show');
    Route::get('/internships/{internship}/edit', [InternshipController::class, 'edit'])->middleware('role:company')->name('internships.edit');
    Route::put('/internships/{internship}', [InternshipController::class, 'update'])->middleware('role:company')->name('internships.update');
    Route::patch('/internships/{internship}/toggle', [InternshipController::class, 'toggle'])->middleware('role:company')->name('internships.toggle');
    Route::delete('/internships/{internship}', [InternshipController::class, 'destroy'])->middleware('role:company')->name('internships.destroy');

    Route::get('/placements', [PlacementController::class, 'index'])->name('placements.index');
    Route::get('/placements/create', [PlacementController::class, 'create'])->middleware('role:company')->name('placements.create');
    Route::post('/placements', [PlacementController::class, 'store'])->middleware('role:company')->name('placements.store');
    Route::get('/placements/{placement}', [PlacementController::class, 'show'])->name('placements.show');
    Route::get('/placements/{placement}/edit', [PlacementController::class, 'edit'])->middleware('role:company')->name('placements.edit');
    Route::put('/placements/{placement}', [PlacementController::class, 'update'])->middleware('role:company')->name('placements.update');
    Route::patch('/placements/{placement}/toggle', [PlacementController::class, 'toggle'])->middleware('role:company')->name('placements.toggle');
    Route::delete('/placements/{placement}', [PlacementController::class, 'destroy'])->middleware('role:company')->name('placements.destroy');

    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::post('/applications', [ApplicationController::class, 'store'])->middleware('role:student')->name('applications.store');
    Route::patch('/applications/{application}/status', [ApplicationController::class, 'updateStatus'])->name('applications.status');

    Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
    Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('companies.show');

    // WorkProof (Module 1)
    Route::get('/workproofs', [WorkProofController::class, 'index'])->name('workproofs.index');
    Route::get('/workproofs/create', [WorkProofController::class, 'create'])->middleware('role:student,admin')->name('workproofs.create');
    Route::post('/workproofs', [WorkProofController::class, 'store'])->middleware('role:student,admin')->name('workproofs.store');
    Route::get('/workproofs/{workproof}', [WorkProofController::class, 'show'])->name('workproofs.show');
    Route::patch('/workproofs/{workproof}/verify', [WorkProofController::class, 'verify'])->middleware('role:admin')->name('workproofs.verify');
    Route::delete('/workproofs/{workproof}', [WorkProofController::class, 'destroy'])->name('workproofs.destroy');

    // Internship Reality Tracker (Module 2)
    Route::get('/internship-logs', [InternshipLogController::class, 'index'])->name('internship-logs.index');
    Route::get('/internship-logs/create', [InternshipLogController::class, 'create'])->middleware('role:student')->name('internship-logs.create');
    Route::post('/internship-logs', [InternshipLogController::class, 'store'])->middleware('role:student')->name('internship-logs.store');
    Route::get('/internship-logs/{internshipLog}', [InternshipLogController::class, 'show'])->name('internship-logs.show');
    Route::get('/internship-logs/{internshipLog}/edit', [InternshipLogController::class, 'edit'])->middleware('role:student')->name('internship-logs.edit');
    Route::put('/internship-logs/{internshipLog}', [InternshipLogController::class, 'update'])->middleware('role:student')->name('internship-logs.update');
    Route::patch('/internship-logs/{internshipLog}/submit', [InternshipLogController::class, 'submit'])->middleware('role:student')->name('internship-logs.submit');
    Route::patch('/internship-logs/{internshipLog}/sign-off', [InternshipLogController::class, 'signOff'])->middleware('role:company')->name('internship-logs.sign-off');
    Route::delete('/internship-logs/{internshipLog}', [InternshipLogController::class, 'destroy'])->name('internship-logs.destroy');

    // Skill Opportunity Radar (Module 3)
    Route::get('/skill-gaps', [SkillGapController::class, 'index'])->name('skill-gaps.index');
    Route::get('/skill-gaps/analyze', [SkillGapController::class, 'analyze'])->middleware('role:student')->name('skill-gaps.analyze');
    Route::post('/skill-gaps', [SkillGapController::class, 'store'])->middleware('role:student')->name('skill-gaps.store');
    Route::get('/skill-gaps/{skillGap}', [SkillGapController::class, 'show'])->name('skill-gaps.show');

    // Blind Recruiter Evaluation (Module 4)
    Route::get('/blind-evaluations', [BlindEvaluationController::class, 'index'])->name('blind-evaluations.index');
    Route::get('/applications/{application}/blind-evaluations/create', [BlindEvaluationController::class, 'create'])->middleware('role:company')->name('blind-evaluations.create');
    Route::post('/applications/{application}/blind-evaluations', [BlindEvaluationController::class, 'store'])->middleware('role:company')->name('blind-evaluations.store');
    Route::get('/blind-evaluations/{blindEvaluation}', [BlindEvaluationController::class, 'show'])->name('blind-evaluations.show');
    Route::get('/blind-evaluations/{blindEvaluation}/edit', [BlindEvaluationController::class, 'edit'])->middleware('role:company')->name('blind-evaluations.edit');
    Route::put('/blind-evaluations/{blindEvaluation}', [BlindEvaluationController::class, 'update'])->middleware('role:company')->name('blind-evaluations.update');
    Route::get('/applications/{application}/blind-evaluations/aggregate', [BlindEvaluationController::class, 'aggregate'])->middleware('role:company')->name('blind-evaluations.aggregate');

    // TeamMatch (Module 5)
    Route::get('/team-match', [TeamMatchController::class, 'index'])->name('team-match.index');
    Route::get('/team-match/create', [TeamMatchController::class, 'create'])->middleware('role:student')->name('team-match.create');
    Route::post('/team-match', [TeamMatchController::class, 'store'])->middleware('role:student')->name('team-match.store');
    Route::get('/team-match/{teamMatchProfile}', [TeamMatchController::class, 'show'])->name('team-match.show');
    Route::get('/team-match/{teamMatchProfile}/edit', [TeamMatchController::class, 'edit'])->middleware('role:student')->name('team-match.edit');
    Route::put('/team-match/{teamMatchProfile}', [TeamMatchController::class, 'update'])->middleware('role:student')->name('team-match.update');
    Route::post('/team-match/match', [TeamMatchController::class, 'match'])->middleware('role:admin')->name('team-match.match');

    // Interview Memory (Module 6)
    Route::get('/interview-memories', [InterviewMemoryController::class, 'index'])->name('interview-memories.index');
    Route::get('/interview-memories/create', [InterviewMemoryController::class, 'create'])->middleware('role:student')->name('interview-memories.create');
    Route::post('/interview-memories', [InterviewMemoryController::class, 'store'])->middleware('role:student')->name('interview-memories.store');
    Route::get('/interview-memories/{interviewMemory}', [InterviewMemoryController::class, 'show'])->name('interview-memories.show');
    Route::post('/interview-memories/{interviewMemory}/share', [InterviewMemoryController::class, 'share'])->middleware('role:student')->name('interview-memories.share');
    Route::get('/interview-memories/shared/{token}', [InterviewMemoryController::class, 'shared'])->name('interview-memories.shared');
    Route::post('/interview-memories/{interviewMemory}/unshare', [InterviewMemoryController::class, 'unshare'])->middleware('role:student')->name('interview-memories.unshare');
    Route::delete('/interview-memories/{interviewMemory}', [InterviewMemoryController::class, 'destroy'])->name('interview-memories.destroy');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/students', [AdminController::class, 'students'])->name('students');
        Route::patch('/students/{student}/verify', [AdminController::class, 'toggleStudentVerification'])->name('students.verify');
        Route::get('/companies', [AdminController::class, 'companies'])->name('companies');
        Route::patch('/companies/{company}/verify', [CompanyController::class, 'toggleVerification'])->name('companies.verify');
        Route::get('/vacancies', [AdminController::class, 'vacancies'])->name('vacancies');
        Route::patch('/internships/{internship}/toggle', [AdminController::class, 'toggleInternship'])->name('internships.toggle');
        Route::delete('/internships/{internship}', [AdminController::class, 'destroyInternship'])->name('internships.destroy');
        Route::patch('/placements/{placement}/toggle', [AdminController::class, 'togglePlacement'])->name('placements.toggle');
        Route::delete('/placements/{placement}', [AdminController::class, 'destroyPlacement'])->name('placements.destroy');
        Route::get('/applications', [AdminController::class, 'applications'])->name('applications');
        Route::get('/create-admin', [AdminController::class, 'createAdmin'])->name('create-admin');
        Route::post('/create-admin', [AdminController::class, 'storeAdmin'])->name('store-admin');
        Route::patch('/users/{user}/toggle', [AdminController::class, 'toggleUserStatus'])->name('users.toggle');
    });
});