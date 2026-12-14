<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('church.name')) â€” {{ config('church.short_name') }}</title>
    <meta name="description" content="@yield('description', config('church.tagline'))">
    <link rel="stylesheet" href="{{ asset('css/chms.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v={{ filemtime(public_path('images/favicon.png')) }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}?v={{ filemtime(public_path('images/apple-touch-icon.png')) }}">
</head>
<body>
<header class="site-header">
    <div class="container">
        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/logo.png') }}?v={{ filemtime(public_path('images/logo.png')) }}" alt="{{ config('church.short_name') }} logo" class="brand-logo">
            <span class="brand-text">
                <strong>Zomba Calvary Family Church</strong>
                <span>A family of faith Â· Zomba, Malawi</span>
            </span>
        </a>
        <nav class="nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('calendar') }}" class="{{ request()->routeIs('calendar') ? 'active' : '' }}">Calendar</a>
            @auth
                @if (auth()->user()->canAccessAdminPanel())
                    <a href="{{ route('filament.admin.pages.dashboard') }}">Admin</a>
                @endif
                <a href="{{ route('portal.dashboard') }}" class="nav-cta">Member Portal</a>
            @else
                <a href="{{ route('login') }}" class="nav-cta">Sign in</a>
            @endauth
        </nav>
    </div>
</header>

<main>
    @if (session('success'))
        <div class="container mt-2"><div class="alert alert-success">{{ session('success') }}</div></div>
    @endif
    @if (session('error'))
        <div class="container mt-2"><div class="alert alert-error">{{ session('error') }}</div></div>
    @endif
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <strong>{{ config('church.name') }}</strong>
                <p class="mb-1">{{ config('church.tagline') }}</p>
                <p class="mb-0">{{ config('church.physical_address') }}<br>{{ config('church.phone') }} Â· {{ config('church.email') }}</p>
            </div>
            <div>
                <strong>Quick links</strong>
                <a href="{{ route('calendar') }}">Church calendar</a>
                <a href="{{ route('login') }}">Member portal</a>
                @auth
                    <a href="{{ route('portal.giving') }}">My giving</a>
                @else
                    <a href="{{ route('login') }}">Sign in</a>
                @endauth
            </div>
            <div>
                <strong>Service times</strong>
                <p class="mb-0">Sunday Worship Â· 08:00 &amp; 10:30<br>
                Wednesday Prayer Â· 17:30<br>
                Friday Youth Â· 16:00</p>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ now()->year }} {{ config('church.name') }}. All rights reserved.</span>
            <span>Church Management System</span>
        </div>
    </div>
</footer>
</body>
</html>
