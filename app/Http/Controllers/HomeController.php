<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Internship;
use App\Models\Placement;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = [
            ['key' => 'all', 'icon' => '🌟', 'label' => 'All Jobs', 'desc' => 'Browse every opportunity'],
            ['key' => 'internship', 'icon' => '🎓', 'label' => 'Internship', 'desc' => 'Paid & learning internships'],
            ['key' => 'full-time', 'icon' => '💼', 'label' => 'Full Time', 'desc' => 'Full-time roles & placements'],
            ['key' => 'part-time', 'icon' => '⏱️', 'label' => 'Part Time', 'desc' => 'Part-time internships'],
            ['key' => 'placement', 'icon' => '🏢', 'label' => 'Placement', 'desc' => 'Campus placement drives'],
        ];

        $stats = [
            'internships' => Internship::where('is_published', true)->count(),
            'placements' => Placement::where('is_published', true)->count(),
            'recruiters' => Company::count(),
        ];

        return view('welcome', compact('categories', 'stats'));
    }
}