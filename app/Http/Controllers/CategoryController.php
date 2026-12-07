<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use App\Models\Placement;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class CategoryController extends Controller
{
    private const LABELS = [
        'all' => 'All Jobs',
        'internship' => 'Internships',
        'placement' => 'Placements',
        'full-time' => 'Full Time',
        'part-time' => 'Part Time',
    ];

    public function index(Request $request, string $slug = 'all')
    {
        abort_unless(array_key_exists($slug, self::LABELS), 404);

        $q = trim((string) $request->query('q', ''));
        $perPage = 9;

        $showInternships = in_array($slug, ['all', 'internship', 'full-time', 'part-time'], true);
        $showPlacements = in_array($slug, ['all', 'placement', 'full-time'], true);

        $jobs = collect();

        if ($showInternships) {
            $internships = Internship::with('company')
                ->where('is_published', true)
                ->when($slug === 'full-time', fn ($query) => $query->where('type', 'full-time'))
                ->when($slug === 'part-time', fn ($query) => $query->where('type', 'part-time'))
                ->when($q, fn ($query) => $query->where(function ($w) use ($q) {
                    $w->where('title', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%")
                        ->orWhereHas('company', fn ($c) => $c->where('name', 'like', "%{$q}%"));
                }))
                ->latest()->get();

            foreach ($internships as $i) {
                $jobs->push([
                    'kind' => 'Internship',
                    'type' => $this->typeLabel($i->type),
                    'id' => $i->id,
                    'title' => $i->title,
                    'company' => $i->company?->name,
                    'location' => $i->location,
                    'eligibility' => $i->eligibility,
                    'deadline' => $i->deadline,
                    'created_at' => $i->created_at,
                    'url' => route('internships.show', $i),
                ]);
            }
        }

        if ($showPlacements) {
            $placements = Placement::with('company')
                ->where('is_published', true)
                ->when($q, fn ($query) => $query->where(function ($w) use ($q) {
                    $w->where('title', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%")
                        ->orWhereHas('company', fn ($c) => $c->where('name', 'like', "%{$q}%"));
                }))
                ->latest()->get();

            foreach ($placements as $p) {
                $jobs->push([
                    'kind' => 'Placement',
                    'type' => 'Full Time',
                    'id' => $p->id,
                    'title' => $p->title,
                    'company' => $p->company?->name,
                    'location' => $p->location,
                    'eligibility' => $p->eligibility,
                    'deadline' => $p->deadline,
                    'created_at' => $p->created_at,
                    'url' => route('placements.show', $p),
                ]);
            }
        }

        $jobs = $jobs->sortByDesc('created_at')->values();

        $page = LengthAwarePaginator::resolveCurrentPage();
        $items = $jobs->slice(($page - 1) * $perPage, $perPage)->values();

        $paginated = new LengthAwarePaginator(
            $items,
            $jobs->count(),
            $perPage,
            $page,
            ['path' => url('/category/'.$slug), 'query' => $request->query()]
        );

        $categories = [
            ['key' => 'all', 'icon' => '🌟', 'label' => 'All Jobs'],
            ['key' => 'internship', 'icon' => '🎓', 'label' => 'Internship'],
            ['key' => 'full-time', 'icon' => '💼', 'label' => 'Full Time'],
            ['key' => 'part-time', 'icon' => '⏱️', 'label' => 'Part Time'],
            ['key' => 'placement', 'icon' => '🏢', 'label' => 'Placement'],
        ];

        $label = self::LABELS[$slug];

        return view('category.index', compact('paginated', 'categories', 'q', 'slug', 'label'));
    }

    private function typeLabel(string $type): string
    {
        return match ($type) {
            'full-time' => 'Full Time',
            'part-time' => 'Part Time',
            default => 'Internship',
        };
    }
}