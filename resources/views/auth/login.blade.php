<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in â€” {{ config('church.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/chms.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v={{ filemtime(public_path('images/favicon.png')) }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}?v={{ filemtime(public_path('images/apple-touch-icon.png')) }}">
</head>
<body>
<div class="auth-wrap">
    <aside class="auth-aside">
        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/logo.png') }}?v={{ filemtime(public_path('images/logo.png')) }}" alt="{{ config('church.short_name') }} logo" class="brand-logo">
            <span class="brand-text">
                <strong style="color:#fff">Zomba Calvary Family Church</strong>
                <span>A family of faith Â· Zomba, Malawi</span>
            </span>
        </a>

        <div>
            <h1>Connected in <em style="color:var(--gold-soft);font-style:normal">faith</em>,<br>serving in love.</h1>
            <p>One place for your giving, event registrations, volunteer rota, children's check-in and communication preferences.</p>
        </div>

        <p style="font-size:0.75rem;opacity:0.6">{{ config('church.physical_address') }}</p>
    </aside>

    <main class="auth-main">
        <div class="auth-card">
            <h2>Welcome back</h2>
            <p class="sub">Sign in to your church account.</p>

            @if ($errors->any())
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="form-group">
                    <label for="email">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password">
                </div>
                <div class="flex-between mb-2">
                    <label class="small muted" style="display:flex;align-items:center;gap:0.4rem">
                        <input type="checkbox" name="remember" value="1"> Remember me
                    </label>
                    <a class="small" href="{{ route('home') }}">Back to website</a>
                </div>
                <button class="btn btn-block" type="submit">Sign in</button>
            </form>

            <div class="demo-box">
                <strong>Demo accounts</strong><br>
                Admin: <code>admin@zcfc.org</code> / <code>password</code><br>
                Member: <code>grace.banda@example.com</code> / <code>password</code><br>
                <span style="font-size:0.72rem">Staff can sign in at <a href="{{ url('/admin/login') }}">/admin/login</a>.</span>
            </div>
        </div>
    </main>
</div>
</body>
</html>
