<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Check-in badge â€” {{ $checkIn->child?->full_name }}</title>
    <link rel="stylesheet" href="{{ asset('css/chms.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}?v={{ filemtime(public_path('images/favicon.png')) }}">
</head>
<body class="badge-page">
    <div class="badge-card">
        <div class="top">
            <img src="{{ asset('images/logo.png') }}?v={{ filemtime(public_path('images/logo.png')) }}" alt="{{ config('church.short_name') }} logo" class="badge-logo">
            <strong>{{ config('church.name') }}</strong>
            <span>Children's ministry</span>
        </div>
        <div class="name">{{ $checkIn->child?->full_name }}</div>
        <div class="class">{{ $checkIn->child?->class_group ?? 'Children\'s church' }} Â· {{ $checkIn->child?->age }} yrs</div>
        @if ($checkIn->child?->has_allergies)
            <div class="allergy">ALLERGY: {{ $checkIn->child->allergies }}</div>
        @endif
        <div class="code">
            Pickup security code
            <b>{{ $checkIn->security_code }}</b>
        </div>
        <div class="parent">
            Parent: {{ $checkIn->child?->parent?->full_name ?? 'â€”' }}<br>
            {{ $checkIn->service_date->format('l, d F Y') }} Â· Checked in {{ $checkIn->checked_in_at?->format('H:i') }}
        </div>
    </div>

    <div class="no-print flex gap-1">
        <button class="btn" onclick="window.print()">Print badge</button>
        <a class="btn btn-ghost" href="{{ route('kiosk.index') }}">Back to check-in</a>
    </div>
</body>
</html>
