<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Children's check-in â€” {{ config('church.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/chms.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v={{ filemtime(public_path('images/favicon.png')) }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}?v={{ filemtime(public_path('images/apple-touch-icon.png')) }}">
</head>
<body class="kiosk-body">
<header class="kiosk-header">
    <div class="container">
        <div style="display:flex;align-items:center;gap:0.8rem">
            <img src="{{ asset('images/logo.png') }}?v={{ filemtime(public_path('images/logo.png')) }}" alt="{{ config('church.short_name') }} logo" class="brand-logo brand-logo-sm">
            <div>
                <span>Children's ministry</span>
                <h1>Secure check-in</h1>
            </div>
        </div>
        <div class="flex gap-1">
            <span class="badge badge-gold">{{ $roster->whereNull('checked_out_at')->count() }} children in</span>
            <a class="btn btn-sm btn-gold" href="{{ route('portal.dashboard') }}">Portal</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-ghost" style="background:rgba(255,255,255,0.1);border-color:rgba(255,255,255,0.3);color:#fff" type="submit">Sign out</button>
            </form>
        </div>
    </div>
</header>

<main class="container">
    @if (session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif
    @if (session('info'))
        <div class="alert alert-info mt-2">{{ session('info') }}</div>
    @endif

    <form method="GET" class="kiosk-search">
        <input type="search" name="q" value="{{ $search }}" placeholder="Search child, parent or phone numberâ€¦" autofocus>
        <button class="btn" type="submit">Search</button>
    </form>

    <div class="grid grid-2">
        <div>
            <div class="section-head"><div><h2>Children</h2><p class="muted small mb-0">Tap â€œCheck inâ€ to register a child and print a badge.</p></div></div>

            @forelse ($children as $child)
                @php $today = $child->checkIns->first(); @endphp
                <div class="child-card {{ $today ? 'in' : '' }}">
                    <div class="child-avatar">{{ strtoupper(substr($child->first_name, 0, 1)) }}{{ strtoupper(substr($child->last_name, 0, 1)) }}</div>
                    <div class="child-info">
                        <strong>{{ $child->full_name }}</strong>
                        <small>{{ $child->age }} yrs Â· {{ $child->class_group ?? 'No class' }} Â· Parent: {{ $child->parent?->full_name ?? 'Unknown' }}</small>
                        @if ($child->has_allergies)
                            <div><span class="allergy-tag">Allergy: {{ $child->allergies }}</span></div>
                        @endif
                    </div>
                    <div>
                        @if ($today)
                            @if ($today->checked_out_at)
                                <span class="badge badge-gray">Checked out</span>
                            @else
                                <div class="flex gap-1">
                                    <a class="btn btn-sm btn-ghost" href="{{ route('kiosk.badge', $today) }}" target="_blank">Badge</a>
                                    <form method="POST" action="{{ route('kiosk.check-out', $today) }}">
                                        @csrf
                                        <button class="btn btn-sm btn-gold" type="submit">Check out</button>
                                    </form>
                                </div>
                            @endif
                        @else
                            <form method="POST" action="{{ route('kiosk.check-in', $child) }}">
                                @csrf
                                <button class="btn btn-sm" type="submit">Check in</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="card card-pad"><div class="empty"><strong>No children found</strong>Try a different search term.</div></div>
            @endforelse
        </div>

        <div>
            <div class="section-head"><div><h2>Today's roster</h2><p class="muted small mb-0">{{ today()->format('l, d F Y') }}</p></div></div>
            <div class="card">
                <div class="table-wrap">
                    <table class="data">
                        <thead><tr><th>Child</th><th>Code</th><th>In</th><th>Out</th><th></th></tr></thead>
                        <tbody>
                            @forelse ($roster as $entry)
                                <tr>
                                    <td>
                                        <strong>{{ $entry->child?->full_name }}</strong>
                                        @if ($entry->child?->has_allergies)
                                            <div class="allergy-tag">{{ $entry->child->allergies }}</div>
                                        @endif
                                    </td>
                                    <td><span class="badge badge-gold">{{ $entry->security_code }}</span></td>
                                    <td>{{ $entry->checked_in_at?->format('H:i') }}</td>
                                    <td>{{ $entry->checked_out_at?->format('H:i') ?? 'â€”' }}</td>
                                    <td class="right">
                                        @if (! $entry->checked_out_at)
                                            <form method="POST" action="{{ route('kiosk.check-out', $entry) }}">
                                                @csrf
                                                <button class="btn btn-sm btn-ghost" type="submit">Out</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="muted">No children checked in yet today.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
</body>
</html>
