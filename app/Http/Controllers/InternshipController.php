<?php

namespace App\Http\Controllers;

use App\Http\Requests\InternshipRequest;
use App\Models\Application;
use App\Models\Internship;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InternshipController extends Controller
{
    public function index(): View
    {
        $user = $this->user();

        if ($user->isCompany()) {
            $internships = Internship::with('company')->where('company_id', $user->company?->id)->latest()->paginate(9);
        } else {
            $internships = Internship::with('company')->where('is_published', true)->latest()->paginate(9);
        }

        return view('internships.index', compact('internships'));
    }

    public function create(): View
    {
        return view('internships.create');
    }

    public function store(InternshipRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Internship::create(array_merge($data, [
            'company_id' => $this->user()->company?->id,
            'is_published' => true,
        ]));

        return redirect()->route('internships.index')->with('success', 'Internship posted successfully.');
    }

    public function show(Internship $internship): View
    {
        $internship->load('company');
        $applied = Application::where('student_id', $this->user()->student?->id)
            ->where('internship_id', $internship->id)->exists();

        return view('internships.show', compact('internship', 'applied'));
    }

    public function edit(Internship $internship): View
    {
        $this->authorizeCompanyOwner($internship);

        return view('internships.edit', compact('internship'));
    }

    public function update(InternshipRequest $request, Internship $internship): RedirectResponse
    {
        $this->authorizeCompanyOwner($internship);

        $internship->update($request->validated());

        return redirect()->route('internships.index')->with('success', 'Internship updated.');
    }

    public function toggle(Internship $internship): RedirectResponse
    {
        $this->authorizeCompanyOwner($internship);
        $isPublished = $this->togglePublished($internship);

        return back()->with('success', $isPublished
            ? 'Internship activated.'
            : 'Internship deactivated.');
    }

    public function destroy(Internship $internship): RedirectResponse
    {
        $this->authorizeCompanyOwner($internship);
        $internship->delete();

        return redirect()->route('internships.index')->with('success', 'Internship deleted.');
    }
}