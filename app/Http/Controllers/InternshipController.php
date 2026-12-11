<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Internship;
use Illuminate\Http\Request;

class InternshipController extends Controller
{
    public function index()
    {
        $user = $this->user();

        if ($user->isCompany()) {
            $internships = Internship::with('company')->where('company_id', $user->company?->id)->latest()->paginate(9);
        } else {
            $internships = Internship::with('company')->where('is_published', true)->latest()->paginate(9);
        }

        return view('internships.index', compact('internships'));
    }

    public function create()
    {
        return view('internships.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'in:internship,part-time,full-time'],
            'duration' => ['nullable', 'string', 'max:255'],
            'stipend' => ['nullable', 'numeric', 'min:0'],
            'eligibility' => ['nullable', 'string', 'max:255'],
            'skills' => ['nullable', 'string', 'max:1000'],
            'deadline' => ['nullable', 'date'],
        ]);

        Internship::create(array_merge($data, [
            'company_id' => $this->user()->company?->id,
            'is_published' => true,
        ]));

        return redirect()->route('internships.index')->with('success', 'Internship posted successfully.');
    }

    public function show(Internship $internship)
    {
        $internship->load('company');
        $applied = Application::where('student_id', $this->user()->student?->id)
            ->where('internship_id', $internship->id)->exists();

        return view('internships.show', compact('internship', 'applied'));
    }

    public function edit(Internship $internship)
    {
        abort_unless($internship->company_id === $this->user()->company?->id, 403);

        return view('internships.edit', compact('internship'));
    }

    public function update(Request $request, Internship $internship)
    {
        abort_unless($internship->company_id === $this->user()->company?->id, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'in:internship,part-time,full-time'],
            'duration' => ['nullable', 'string', 'max:255'],
            'stipend' => ['nullable', 'numeric', 'min:0'],
            'eligibility' => ['nullable', 'string', 'max:255'],
            'skills' => ['nullable', 'string', 'max:1000'],
            'deadline' => ['nullable', 'date'],
        ]);

        $internship->update($data);

        return redirect()->route('internships.index')->with('success', 'Internship updated.');
    }

    public function toggle(Internship $internship)
    {
        abort_unless($internship->company_id === $this->user()->company?->id, 403);

        $internship->update(['is_published' => ! $internship->is_published]);

        return back()->with('success', $internship->is_published
            ? 'Internship activated.'
            : 'Internship deactivated.');
    }

    public function destroy(Internship $internship)
    {
        abort_unless($internship->company_id === $this->user()->company?->id, 403);
        $internship->delete();

        return redirect()->route('internships.index')->with('success', 'Internship deleted.');
    }
}