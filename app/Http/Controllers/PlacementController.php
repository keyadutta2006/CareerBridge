<?php

namespace App\Http\Controllers;

use App\Http\Requests\PlacementRequest;
use App\Models\Application;
use App\Models\Placement;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PlacementController extends Controller
{
    public function index(): View
    {
        $user = $this->user();

        if ($user->isCompany()) {
            $placements = Placement::with('company')->where('company_id', $user->company?->id)->latest()->paginate(9);
        } else {
            $placements = Placement::with('company')->where('is_published', true)->latest()->paginate(9);
        }

        return view('placements.index', compact('placements'));
    }

    public function create(): View
    {
        return view('placements.create');
    }

    public function store(PlacementRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Placement::create(array_merge($data, [
            'company_id' => $this->user()->company?->id,
            'is_published' => true,
        ]));

        return redirect()->route('placements.index')->with('success', 'Placement posted successfully.');
    }

    public function show(Placement $placement): View
    {
        $placement->load('company');
        $applied = Application::where('student_id', $this->user()->student?->id)
            ->where('placement_id', $placement->id)->exists();

        return view('placements.show', compact('placement', 'applied'));
    }

    public function edit(Placement $placement): View
    {
        $this->authorizeCompanyOwner($placement);

        return view('placements.edit', compact('placement'));
    }

    public function update(PlacementRequest $request, Placement $placement): RedirectResponse
    {
        $this->authorizeCompanyOwner($placement);

        $placement->update($request->validated());

        return redirect()->route('placements.index')->with('success', 'Placement updated.');
    }

    public function toggle(Placement $placement): RedirectResponse
    {
        $this->authorizeCompanyOwner($placement);
        $isPublished = $this->togglePublished($placement);

        return back()->with('success', $isPublished
            ? 'Placement activated.'
            : 'Placement deactivated.');
    }

    public function destroy(Placement $placement): RedirectResponse
    {
        $this->authorizeCompanyOwner($placement);
        $placement->delete();

        return redirect()->route('placements.index')->with('success', 'Placement deleted.');
    }
}