@extends('layouts.portal')

@section('title', 'Events')

@section('content')
<div class="page-head">
    <div>
        <div class="crumbs"><a href="{{ route('portal.dashboard') }}">Dashboard</a> / Events</div>
        <h1>Events &amp; registrations</h1>
        <p>Register for upcoming events, retreats and training. Fees are paid securely online.</p>
    </div>
</div>

<div class="grid grid-2">
    @forelse ($events as $event)
        @php $rsvp = $rsvps[$event->id] ?? null; @endphp
        <div class="card">
            <div class="card-head">
                <span>{{ $event->title }}</span>
                <span class="badge badge-gold">{{ \App\Models\Event::CATEGORIES[$event->category] ?? ucfirst($event->category) }}</span>
            </div>
            <div class="card-pad">
                <div class="event-row" style="border-bottom:none;padding-top:0">
                    <div class="event-date">
                        <span class="m">{{ $event->starts_at->format('M') }}</span>
                        <span class="d">{{ $event->starts_at->format('d') }}</span>
                    </div>
                    <div class="event-body">
                        <strong>{{ $event->starts_at->format('l, d F Y · H:i') }}</strong>
                        <span>{{ $event->ends_at->format('H:i') }} · {{ $event->location ?? config('church.physical_address') }}</span>
                        @if ($event->description)
                            <p>{{ $event->description }}</p>
                        @endif
                    </div>
                </div>

                <p class="small mb-2">
                    <span class="badge badge-blue">{{ $event->rsvp_count }} attending</span>
                    @if ($event->capacity)
                        <span class="badge badge-gray">{{ max(0, $event->capacity - $event->rsvp_count) }} spaces left</span>
                    @endif
                    @if ($event->requires_rsvp)
                        <span class="badge badge-gold">{{ $event->fee > 0 ? 'MK '.number_format((float) $event->fee, 2).' per person' : 'Free entry' }}</span>
                    @endif
                </p>

                @if ($event->requires_rsvp)
                    @if ($rsvp && $rsvp->status !== 'cancelled')
                        <div class="alert alert-success" style="margin-bottom:0.8rem">
                            You are registered{{ $rsvp->guests > 0 ? ' with '.$rsvp->guests.' guest(s)' : '' }}.
                            @if ((float) $rsvp->amount_paid > 0)
                                Paid MK {{ number_format((float) $rsvp->amount_paid, 2) }}.
                            @endif
                        </div>
                        <form method="POST" action="{{ route('portal.events.cancel', $event) }}">
                            @csrf
                            <button class="btn btn-sm btn-ghost" type="submit">Cancel my RSVP</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('portal.events.rsvp', $event) }}">
                            @csrf
                            <div class="flex gap-1" style="align-items:flex-end;flex-wrap:wrap">
                                <div class="form-group" style="margin-bottom:0;max-width:160px">
                                    <label for="guests-{{ $event->id }}">Guests (max 10)</label>
                                    <input id="guests-{{ $event->id }}" type="number" min="0" max="10" name="guests" value="0">
                                </div>
                                <button class="btn btn-gold" type="submit">
                                    {{ (float) $event->fee > 0 ? 'Register & pay' : 'Register' }}
                                </button>
                            </div>
                        </form>
                    @endif
                @else
                    <span class="badge badge-green">No registration needed — all are welcome</span>
                @endif
            </div>
        </div>
    @empty
        <div class="card card-pad" style="grid-column:1/-1">
            <div class="empty"><strong>No upcoming events</strong>Check back soon for services, small groups and special events.</div>
        </div>
    @endforelse
</div>
@endsection
