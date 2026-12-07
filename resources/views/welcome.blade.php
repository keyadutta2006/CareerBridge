@extends('layouts.app')

@section('title', 'CareerBridge - Find Jobs, Internships & Placements')

@section('content')
<section class="cb-hero mb-5">
    <span class="cb-kicker">Your Career Starts Here</span>
    <h1 class="mt-2">Find Your <span>Dream Job</span></h1>
    <p class="lead mt-3">Discover the latest internships, placements and career opportunities from verified recruiters &mdash; all in one place.</p>
    <form method="GET" action="{{ url('/category/all') }}" class="cb-search mt-4">
        <span class="cb-search-icon">&#128269;</span>
        <input type="text" name="q" class="form-control cb-search-input" placeholder="Search by job title, company or keyword">
        <button class="btn btn-cb" type="submit">Search</button>
    </form>
    <div class="row g-3 mt-4 justify-content-center">
        <div class="col-6 col-md-3">
            <div class="cb-card p-3 text-center">
                <div class="cb-stat-num">{{ $stats['internships'] }}</div>
                <div class="small text-muted">Internships</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="cb-card p-3 text-center">
                <div class="cb-stat-num">{{ $stats['placements'] }}</div>
                <div class="small text-muted">Placements</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="cb-card p-3 text-center">
                <div class="cb-stat-num">{{ $stats['recruiters'] }}</div>
                <div class="small text-muted">Recruiters</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="cb-card p-3 text-center">
                <div class="cb-stat-num">100%</div>
                <div class="small text-muted">Verified</div>
            </div>
        </div>
    </div>
</section>

<div class="d-flex align-items-center gap-2 mb-4" id="categories">
    <span class="cb-kicker">Explore Categories</span>
    <span class="flex-grow-1" style="height:1px;background:rgba(15,23,42,0.1)"></span>
</div>
<div class="row g-3 mb-5">
    @foreach($categories as $cat)
        <div class="col-6 col-md-4 col-lg">
            <a href="{{ route('category.show', $cat['key']) }}" class="cb-cat">
                <div class="cb-cat-icon">{{ $cat['icon'] }}</div>
                <div class="fw-semibold">{{ $cat['label'] }}</div>
                <div class="small text-muted">{{ $cat['desc'] }}</div>
            </a>
        </div>
    @endforeach
</div>

<section class="cb-card p-4 p-md-5 mb-5" id="about">
    <div class="row g-4 align-items-center">
        <div class="col-lg-7">
            <span class="cb-kicker">About CareerBridge</span>
            <h2 class="cb-section-title mt-2">Bridging students and recruiters</h2>
            <p class="text-muted">CareerBridge is a web-based internship and placement management platform that helps students discover verified opportunities, apply online and track every step &mdash; while recruiters post vacancies, shortlist candidates and schedule interviews in one place.</p>
        </div>
        <div class="col-lg-5">
            <div class="row g-3 text-center">
                <div class="col-6"><div class="cb-card p-3 cb-stat"><div class="cb-stat-num">3</div><div class="small text-muted">Role Types</div></div></div>
                <div class="col-6"><div class="cb-card p-3 cb-stat"><div class="cb-stat-num">4</div><div class="small text-muted">App Stages</div></div></div>
            </div>
        </div>
    </div>
</section>

<section class="cb-card p-4 p-md-5 text-center">
    <h2 class="cb-section-title">Ready to take the next step?</h2>
    <p class="text-muted">Join CareerBridge today and connect with the right opportunity.</p>
    @auth
        <a href="{{ route('dashboard') }}" class="btn btn-cb btn-lg">Open Dashboard</a>
    @else
        <a href="{{ route('register') }}" class="btn btn-cb btn-lg">Create Free Account</a>
    @endauth
</section>
@endsection