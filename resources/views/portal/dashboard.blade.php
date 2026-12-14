@extends('layouts.portal')

@section('title', 'Dashboard')

@section('content')
<div class="welcome-strip">
    <div>
        <h2>Welcome back, {{ $member->first_name }}.</h2>
        <p>Here is what is happening in your church family this week.</p>
        <p style="margin-top:0.5rem"><span class="badge badge-gold">{{ \App\Models\Member::STATUSES[$member->membership_status] ?? ucfirst($member->membership_status) }}</span>
            @if ($member->household)
                <span class="badge" style="background:rgba(255,255,255,0.12);color:#fff">Household: {{ $member->household->name }}</span>
            @endif
        </p>
    </div>
    <div class="avatar">{{ $member->initials }}</div>
</div>

<div class="grid grid-3 mb-3">
    <div class="stat">
        <small>Giving this year</small>
        <strong>MK {{ number_format((float) $givingYtd, 2) }}</strong>
        <span>{{ $givingCount }} gift{{ $givingCount === 1 ? '' : 's' }} recorded in {{ now()->year }}</span>
    </div>
    <div class="stat stat-gold">
        <small>Next volunteer shift</small>
        @php $nextShift = $upcomingShifts->first(); @endphp
        <strong style="font-size:1.15rem">{{ $nextShift?->shift?->title ?? 'No shift scheduled' }}</strong>
        <span>{{ $nextShift?->shift ? $nextShift->shift->starts_at->format('D, d M · H:i') : 'We will let you know when you are on the rota.' }}</span>
    </div>
    <div class="stat">
        <small>Children registered</small>
        <strong>{{ $children->count() }}</strong>
        <span>{{ $children->pluck('class_group')->filter()->unique()->join(', ') ?: 'Add your children for secure check-in' }}</span>
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-head">Upcoming events <a href="{{ route('portal.events') }}">View all</a></div>
        <div class="card-pad">
            @forelse ($upcomingEvents as $event)
                <div class="event-row">
                    <div class="event-date">
                        <span class="m">{{ $event->starts_at->format('M') }}</span>
                        <span class="d">{{ $event->starts_at->format('d') }}</span>
                    </div>
                    <div class="event-body">
                        <strong>{{ $event->title }}</strong>
                        <span>{{ $event->starts_at->format('l, H:i') }} · {{ $event->location ?? config('church.physical_address') }}</span>
                        @if ($event->requires_rsvp)
                            <span class="badge badge-blue mt-1">RSVP {{ $event->fee > 0 ? '· MK '.number_format((float) $event->fee, 0) : '· Free' }}</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="empty"><strong>No upcoming events</strong>Check back soon for the next gathering.</div>
            @endforelse
        </div>
    </div>

    <div class="card">
        <div class="card-head">Recent giving <a href="{{ route('portal.giving') }}">Giving history</a></div>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>Date</th><th>Fund</th><th class="right">Amount</th></tr></thead>
                <tbody>
                    @forelse ($recentGiving as $gift)
                        <tr>
                            <td>{{ $gift->donated_at->format('d M Y') }}</td>
                            <td>{{ $gift->fund?->name ?? 'General' }}</td>
                            <td class="right money">MK {{ number_format((float) $gift->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="muted">No giving recorded yet. <a href="{{ route('portal.giving') }}">Give online</a>.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-head">My volunteer schedule <a href="{{ route('portal.schedule') }}">Open schedule</a></div>
        <div class="card-pad">
            @forelse ($upcomingShifts as $assignment)
                <div class="list-clean">
                    <li>
                        <div>
                            <strong>{{ $assignment->shift?->title }}</strong>
                            <small>{{ $assignment->shift?->ministry?->name }} · {{ $assignment->shift?->starts_at?->format('D, d M Y · H:i') }}</small>
                        </div>
                        <span class="badge {{ $assignment->status === 'accepted' ? 'badge-green' : ($assignment->status === 'declined' ? 'badge-red' : 'badge-gold') }}">{{ ucfirst($assignment->status) }}</span>
                    </li>
                </div>
            @empty
                <div class="empty"><strong>No shifts on the rota</strong>Your ministry leader will assign you when needed.</div>
            @endforelse
        </div>
    </div>

    <div class="card">
        <div class="card-head">My children <a href="{{ route('portal.children') }}">Manage</a></div>
        <div class="card-pad">
            @forelse ($children as $child)
                <div class="list-clean">
                    <li>
                        <div>
                            <strong>{{ $child->full_name }}</strong>
                            <small>{{ $child->age }} yrs · {{ $child->class_group ?? 'Class not set' }}</small>
                            @if ($child->has_allergies)
                                <span class="badge badge-red mt-1">Allergy: {{ $child->allergies }}</span>
                            @endif
                        </div>
                        <span class="badge {{ $child->is_active ? 'badge-green' : 'badge-gray' }}">{{ $child->is_active ? 'Active' : 'Inactive' }}</span>
                    </li>
                </div>
            @empty
                <div class="empty"><strong>No children added</strong>Add your children so they can be checked in securely on Sunday.</div>
            @endforelse
        </div>
    </div>
</div>

@if ($lastMessage)
    <div class="card mt-3">
        <div class="card-head">Latest message from church</div>
        <div class="card-pad">
            <strong>{{ $lastMessage->subject ?? 'Church update' }}</strong>
            <p class="small muted mb-1">Sent {{ $lastMessage->sent_at?->format('d M Y H:i') ?? 'recently' }} via {{ strtoupper($lastMessage->channel) }}</p>
            <p class="mb-0">{{ \Illuminate\Support\Str::limit($lastMessage->body, 280) }}</p>
        </div>
    </div>
@endif
@endsection
