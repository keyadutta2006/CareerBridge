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
<body class="cb-body cb-auth">
<div class="cb-auth-wrap">
    <div class="cb-auth-top">
        <a class="cb-brand" href="{{ url('/') }}">CareerBridge</a>
        <a href="{{ url('/') }}" class="small text-muted text-decoration-none">&larr; Back to Home</a>
    </div>

    <div class="cb-auth-card-wrap">
        <div class="cb-auth-card">
            @if(session('success'))
                <div class="alert alert-success rounded-3 py-2">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger rounded-3 py-2">
                    <ul class="mb-0 small">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('auth-content')
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>