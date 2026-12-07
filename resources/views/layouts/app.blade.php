<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CareerBridge')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
</head>
<body class="cb-body">
<nav class="navbar navbar-expand-lg cb-nav">
    <div class="container">
        <a class="navbar-brand cb-brand" href="{{ url('/') }}">CareerBridge</a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#cbNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="cbNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="{{ url('/about') }}">About</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">Contact</a></li>
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->is('dashboard') || request()->is('internships*') || request()->is('placements*') || request()->is('applications*') || request()->is('companies*') || request()->is('admin*') || request()->is('profile*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Menu</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
                            @if(auth()->user()->isAdmin())
                                <li><a class="dropdown-item" href="{{ route('admin.students') }}">Students</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.companies') }}">Companies</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.vacancies') }}">Vacancies</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.applications') }}">Applications</a></li>
                            @endif
                            <li><a class="dropdown-item {{ request()->is('internships*') ? 'active' : '' }}" href="{{ route('internships.index') }}">Internships</a></li>
                            <li><a class="dropdown-item {{ request()->is('placements*') ? 'active' : '' }}" href="{{ route('placements.index') }}">Placements</a></li>
                            <li><a class="dropdown-item {{ request()->is('applications*') ? 'active' : '' }}" href="{{ route('applications.index') }}">Applications</a></li>
                            @if(!auth()->user()->isAdmin())
                                <li><a class="dropdown-item {{ request()->is('companies*') ? 'active' : '' }}" href="{{ route('companies.index') }}">Companies</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li><h6 class="dropdown-header">CareerBridge 2.0</h6></li>
                            @if(auth()->user()->isStudent())
                                <li><a class="dropdown-item {{ request()->is('workproofs*') ? 'active' : '' }}" href="{{ route('workproofs.index') }}">WorkProof</a></li>
                                <li><a class="dropdown-item {{ request()->is('internship-logs*') ? 'active' : '' }}" href="{{ route('internship-logs.index') }}">Internship Tracker</a></li>
                                <li><a class="dropdown-item {{ request()->is('skill-gaps*') ? 'active' : '' }}" href="{{ route('skill-gaps.index') }}">Skill Radar</a></li>
                                <li><a class="dropdown-item {{ request()->is('team-match*') ? 'active' : '' }}" href="{{ route('team-match.index') }}">TeamMatch</a></li>
                                <li><a class="dropdown-item {{ request()->is('interview-memories*') ? 'active' : '' }}" href="{{ route('interview-memories.index') }}">Interview Memory</a></li>
                            @elseif(auth()->user()->isCompany())
                                <li><a class="dropdown-item {{ request()->is('blind-evaluations*') ? 'active' : '' }}" href="{{ route('blind-evaluations.index') }}">Blind Evaluations</a></li>
                                <li><a class="dropdown-item {{ request()->is('team-match*') ? 'active' : '' }}" href="{{ route('team-match.index') }}">TeamMatch</a></li>
                            @elseif(auth()->user()->isAdmin())
                                <li><a class="dropdown-item {{ request()->is('workproofs*') ? 'active' : '' }}" href="{{ route('workproofs.index') }}">WorkProof</a></li>
                                <li><a class="dropdown-item {{ request()->is('blind-evaluations*') ? 'active' : '' }}" href="{{ route('blind-evaluations.index') }}">Blind Evaluations</a></li>
                                <li><a class="dropdown-item {{ request()->is('team-match*') ? 'active' : '' }}" href="{{ route('team-match.index') }}">TeamMatch</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item {{ request()->is('profile*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">My Profile</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
            <ul class="navbar-nav">
                @auth
                    <li class="nav-item">
                        <a class="btn btn-cb btn-sm" href="{{ route('profile.edit') }}">
                            {{ auth()->user()->name }} <span class="badge bg-light text-dark ms-1">{{ auth()->user()->role }}</span>
                        </a>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="btn btn-cb btn-sm ms-lg-2" href="{{ route('register') }}">Register</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="cb-main">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success rounded-3 shadow-sm">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger rounded-3 shadow-sm">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</main>

<footer class="cb-footer">
    <div class="container">
        <div class="row gy-4">
            <div class="col-md-4">
                <div class="cb-brand mb-2" style="font-size:1.3rem;">CareerBridge</div>
                <p class="small mb-0">A Web-Based Student Internship and Placement Management System connecting students and recruiters.</p>
            </div>
            <div class="col-md-4">
                <h6 class="text-white">Quick Links</h6>
                <ul class="list-unstyled small mb-0">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('/about') }}">About</a></li>
                    <li><a href="{{ url('/contact') }}">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="text-white">Get Started</h6>
                <ul class="list-unstyled small mb-0">
                    @auth
                        <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Login</a></li>
                        <li><a href="{{ route('register') }}">Register</a></li>
                    @endauth
                </ul>
            </div>
        </div>
        <hr class="border-secondary opacity-25 my-3">
        <p class="small text-center mb-0">&copy; {{ date('Y') }} CareerBridge. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>