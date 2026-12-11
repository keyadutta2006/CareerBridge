<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Placement;
use Illuminate\Http\Request;

class PlacementController extends Controller
{
    public function index()
    {
        $user = $this->user();

        if ($user->isCompany()) {
            $placements = Placement::with('company')->where('company_id', $user->company?->id)->latest()->paginate(9);
        } else {
            $placements = Placement::with('company')->where('is_published', true)->latest()->paginate(9);
        }

        return view('placements.index', compact('placements'));
    }

    public function create()
    {
        return view('placements.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'salary_package' => ['nullable', 'numeric', 'min:0'],
            'eligibility' => ['nullable', 'string', 'max:255'],
            'skills' => ['nullable', 'string', 'max:1000'],
            'deadline' => ['nullable', 'date'],
        ]);

        Placement::create(array_merge($data, [
            'company_id' => $this->user()->company?->id,
            'is_published' => true,
        ]));

        return redirect()->route('placements.index')->with('success', 'Placement posted successfully.');
    }

    public function show(Placement $placement)
    {
        $placement->load('company');
        $applied = Application::where('student_id', $this->user()->student?->id)
            ->where('placement_id', $placement->id)->exists();

        return view('placements.show', compact('placement', 'applied'));
    }

    public function edit(Placement $placement)
    {
        abort_unless($placement->company_id === $this->user()->company?->id, 403);

        return view('placements.edit', compact('placement'));
    }

    public function update(Request $request, Placement $placement)
    {
        abort_unless($placement->company_id === $this->user()->company?->id, 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'salary_package' => ['nullable', 'numeric', 'min:0'],
            'eligibility' => ['nullable', 'string', 'max:255'],
            'skills' => ['nullable', 'string', 'max:1000'],
            'deadline' => ['nullable', 'date'],
        ]);

        $placement->update($data);

        return redirect()->route('placements.index')->with('success', 'Placement updated.');
    }

    public function toggle(Placement $placement)
    {
        abort_unless($placement->company_id === $this->user()->company?->id, 403);

        $placement->update(['is_published' => ! $placement->is_published]);

        return back()->with('success', $placement->is_published
            ? 'Placement activated.'
            : 'Placement deactivated.');
    }

    public function destroy(Placement $placement)
    {
        abort_unless($placement->company_id === $this->user()->company?->id, 403);
        $placement->delete();

        return redirect()->route('placements.index')->with('success', 'Placement deleted.');
    }
}