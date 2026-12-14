@extends('layouts.portal')

@section('title', 'Profile not linked')

@section('content')
<div class="card" style="max-width:640px;margin:2rem auto">
    <div class="card-head">Account not yet linked</div>
    <div class="card-pad">
        <p>Hello {{ $user->name }}, your sign-in works but we have not linked it to a member profile yet.</p>
        <p class="muted">Please contact the church office on {{ config('church.phone') }} or email {{ config('church.email') }} and a staff member will connect your account.</p>
        @if ($user->canAccessAdminPanel())
            <a href="{{ route('filament.admin.pages.dashboard') }}" class="btn">Go to admin panel</a>
        @endif
    </div>
</div>
@endsection
