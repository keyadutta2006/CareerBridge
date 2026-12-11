<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::with('user')->latest()->paginate(50);

        return view('companies.index', compact('companies'));
    }

    public function show(Company $company)
    {
        $company->load('user', 'internships', 'placements');

        return view('companies.show', compact('company'));
    }

    public function toggleVerification(Company $company)
    {
        abort_unless($this->user()->isAdmin(), 403);

        $company->update(['is_verified' => ! $company->is_verified]);

        return back()->with('success', $company->is_verified
            ? 'Company verified.'
            : 'Company verification removed.');
    }
}