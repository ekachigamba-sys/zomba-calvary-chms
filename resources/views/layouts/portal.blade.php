<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Member Portal') â€” {{ config('church.short_name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/chms.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v={{ filemtime(public_path('images/favicon.png')) }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}?v={{ filemtime(public_path('images/apple-touch-icon.png')) }}">
</head>
<body>
<div class="portal-shell">
    <header class="site-header">
        <div class="container">
            <a href="{{ route('portal.dashboard') }}" class="brand">
                <img src="{{ asset('images/logo.png') }}?v={{ filemtime(public_path('images/logo.png')) }}" alt="{{ config('church.short_name') }} logo" class="brand-logo">
                <span class="brand-text">
                    <strong>Member Portal</strong>
                    <span>Zomba Calvary Family Church</span>
                </span>
            </a>
            <nav class="nav">
                <a href="{{ route('portal.dashboard') }}" class="{{ request()->routeIs('portal.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('portal.giving') }}" class="{{ request()->routeIs('portal.giving') ? 'active' : '' }}">Giving</a>
                <a href="{{ route('portal.events') }}" class="{{ request()->routeIs('portal.events') ? 'active' : '' }}">Events</a>
                <a href="{{ route('portal.schedule') }}" class="{{ request()->routeIs('portal.schedule') ? 'active' : '' }}">My schedule</a>
                <a href="{{ route('portal.children') }}" class="{{ request()->routeIs('portal.children*') ? 'active' : '' }}">Children</a>
                <a href="{{ route('portal.lists') }}" class="{{ request()->routeIs('portal.lists') ? 'active' : '' }}">Notifications</a>
                <a href="{{ route('portal.profile') }}" class="{{ request()->routeIs('portal.profile') ? 'active' : '' }}">Profile</a>
                @if (auth()->user()->canAccessAdminPanel())
                    <a href="{{ route('filament.admin.pages.dashboard') }}">Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit" class="btn btn-gold btn-sm">Sign out</button>
                </form>
            </nav>
        </div>
    </header>

    <main class="portal-main">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if (session('info'))
                <div class="alert alert-info">{{ session('info') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Please check the form:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="site-footer">
        <div class="container footer-bottom" style="border-top:none;margin-top:0;padding-top:0">
            <span>{{ config('church.name') }} Â· {{ config('church.phone') }}</span>
            <span>Need help? Email {{ config('church.email') }}</span>
        </div>
    </footer>
</div>
</body>
</html>
