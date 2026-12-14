@extends('layouts.portal')

@section('title', 'My volunteer schedule')

@section('content')
<div class="page-head">
    <div>
        <div class="crumbs"><a href="{{ route('portal.dashboard') }}">Dashboard</a> / Schedule</div>
        <h1>My volunteer schedule</h1>
        <p>Accept or decline shifts and review your logged serving hours.</p>
    </div>
    <span class="badge badge-gold">{{ number_format((float) $assignments->sum('hours_logged'), 1) }} hours logged</span>
</div>

@php
    $upcoming = $assignments->filter(fn ($a) => $a->shift && $a->shift->starts_at->isFuture())->sortBy(fn ($a) => $a->shift->starts_at);
    $past = $assignments->reject(fn ($a) => $a->shift && $a->shift->starts_at->isFuture());
@endphp

<div class="card mb-2">
    <div class="card-head">Upcoming shifts</div>
    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr><th>Shift</th><th>Ministry</th><th>When</th><th>Status</th><th class="right">Respond</th></tr>
            </thead>
            <tbody>
                @forelse ($upcoming as $assignment)
                    <tr>
                        <td>
                            <strong>{{ $assignment->shift->title }}</strong>
                            @if ($assignment->shift->location)
                                <div class="small muted">{{ $assignment->shift->location }}</div>
                            @endif
                        </td>
                        <td>{{ $assignment->shift->ministry?->name ?? '—' }}</td>
                        <td>{{ $assignment->shift->starts_at->format('D, d M Y') }}<div class="small muted">{{ $assignment->shift->starts_at->format('H:i') }}–{{ $assignment->shift->ends_at->format('H:i') }}</div></td>
                        <td>
                            <span class="badge {{ $assignment->status === 'accepted' ? 'badge-green' : ($assignment->status === 'declined' ? 'badge-red' : 'badge-gold') }}">
                                {{ ucfirst($assignment->status) }}
                            </span>
                            @if ($assignment->reminder_sent_at)
                                <div class="small muted">Reminder sent</div>
                            @endif
                        </td>
                        <td class="right">
                            @if ($assignment->status === 'pending')
                                <div class="flex gap-1" style="justify-content:flex-end">
                                    <form method="POST" action="{{ route('portal.schedule.respond', $assignment) }}">
                                        @csrf
                                        <input type="hidden" name="response" value="accepted">
                                        <button class="btn btn-sm" type="submit">Accept</button>
                                    </form>
                                    <form method="POST" action="{{ route('portal.schedule.respond', $assignment) }}">
                                        @csrf
                                        <input type="hidden" name="response" value="declined">
                                        <button class="btn btn-sm btn-ghost" type="submit">Decline</button>
                                    </form>
                                </div>
                            @else
                                <span class="small muted">{{ $assignment->responded_at?->format('d M H:i') ?? '—' }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">No upcoming shifts. Your ministry leader will be in touch when you are scheduled.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-head">Past shifts &amp; hours</div>
    <div class="table-wrap">
        <table class="data">
            <thead>
                <tr><th>Shift</th><th>Ministry</th><th>Date</th><th>Status</th><th class="right">Hours</th></tr>
            </thead>
            <tbody>
                @forelse ($past->sortByDesc(fn ($a) => $a->shift->starts_at) as $assignment)
                    <tr>
                        <td>{{ $assignment->shift->title }}</td>
                        <td>{{ $assignment->shift->ministry?->name ?? '—' }}</td>
                        <td>{{ $assignment->shift->starts_at->format('d M Y') }}</td>
                        <td><span class="badge {{ $assignment->status === 'accepted' ? 'badge-green' : 'badge-gray' }}">{{ ucfirst($assignment->status) }}</span></td>
                        <td class="right money">{{ $assignment->hours_logged !== null ? number_format((float) $assignment->hours_logged, 1) : '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">Your serving history will appear here.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
