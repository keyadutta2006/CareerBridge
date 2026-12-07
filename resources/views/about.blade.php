@extends('layouts.app')

@section('title', 'About - CareerBridge')

@section('content')
<section class="cb-hero mb-5">
    <span class="cb-kicker">About Us</span>
    <h1 class="mt-2">Bridging the gap between <span>students</span> and <span>opportunities</span></h1>
    <p class="lead mt-3">CareerBridge is a web-based internship and placement management system designed to make campus hiring simple, transparent and efficient.</p>
</section>

<div class="row g-4 mb-5">
    <div class="col-lg-6">
        <div class="cb-card p-4 h-100">
            <h4 class="fw-bold">Our Mission</h4>
            <p class="text-muted">To empower students with a single platform where they can discover verified internships and placements, apply with confidence, and track their progress &mdash; while helping recruiters find the right talent faster.</p>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="cb-card p-4 h-100">
            <h4 class="fw-bold">Why CareerBridge</h4>
            <ul class="text-muted mb-0">
                <li>Verified recruiters and transparent applications</li>
                <li>Resume uploads and complete profile management</li>
                <li>Interview scheduling and real-time status tracking</li>
                <li>Powerful admin dashboard with placement statistics</li>
            </ul>
        </div>
    </div>
</div>

<div class="row g-4 text-center">
    <div class="col-md-3 col-6">
        <div class="cb-card p-4 cb-stat"><div class="cb-stat-num">3</div><div class="small text-muted">Role Types</div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="cb-card p-4 cb-stat"><div class="cb-stat-num">2</div><div class="small text-muted">Vacancy Types</div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="cb-card p-4 cb-stat"><div class="cb-stat-num">4</div><div class="small text-muted">App Stages</div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="cb-card p-4 cb-stat"><div class="cb-stat-num">1</div><div class="small text-muted">Unified Platform</div></div>
    </div>
</div>
@endsection