@extends('layouts.portal')

@section('title', 'Communication preferences')

@section('content')
<div class="page-head">
    <div>
        <div class="crumbs"><a href="{{ route('portal.dashboard') }}">Dashboard</a> / Notifications</div>
        <h1>Communication preferences</h1>
        <p>Choose which church mailing lists you would like to receive.</p>
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-head">My subscriptions</div>
        <div class="card-pad">
            <form method="POST" action="{{ route('portal.lists.update') }}">
                @csrf
                @method('PUT')
                @forelse ($lists as $list)
                    <label class="check-row" style="cursor:pointer">
                        <input type="checkbox" name="lists[]" value="{{ $list->id }}" @checked(in_array($list->id, $subscribed))>
                        <span>
                            <strong>{{ $list->name }}</strong>
                            <span>{{ $list->description ?? 'Church updates and announcements.' }}</span>
                        </span>
                    </label>
                @empty
                    <div class="empty"><strong>No public lists yet</strong>The church office has not published any subscription lists.</div>
                @endforelse
                <button class="btn mt-2" type="submit">Save preferences</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-head">How we communicate</div>
        <div class="card-pad">
            <ul class="list-clean">
                <li><div><strong>Email</strong><small>Weekly bulletins, giving statements and ministry updates.</small></div><span class="badge badge-blue">Email</span></li>
                <li><div><strong>SMS</strong><small>Urgent reminders, service changes and volunteer shift reminders.</small></div><span class="badge badge-green">SMS</span></li>
                <li><div><strong>Privacy</strong><small>Your details are only used for church communication and are never sold.</small></div><span class="badge badge-gray">Safe</span></li>
            </ul>
            <p class="small muted mt-2 mb-0">To update your email or phone number, visit <a href="{{ route('portal.profile') }}">your profile</a>.</p>
        </div>
    </div>
</div>
@endsection
