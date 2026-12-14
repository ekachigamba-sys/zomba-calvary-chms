@extends('layouts.public')

@section('title', 'Church Calendar')

@section('content')
<section style="background:var(--navy);color:#fff;padding:2.6rem 0;border-bottom:5px solid var(--gold)">
    <div class="container">
        <span class="eyebrow">What's happening</span>
        <h1 style="margin:0.4rem 0 0.4rem;font-size:2rem">Church calendar</h1>
        <p class="mb-0" style="color:rgba(255,255,255,0.75);max-width:60ch">Services, small groups, outreach and special events at Zomba Calvary Family Church.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        @forelse ($events as $event)
            <article class="card mb-2">
                <div class="card-pad" style="display:flex;gap:1.2rem;align-items:flex-start;flex-wrap:wrap">
                    <div class="event-date">
                        <span class="m">{{ $event->starts_at->format('M') }}</span>
                        <span class="d">{{ $event->starts_at->format('d') }}</span>
                    </div>
                    <div style="flex:1;min-width:220px">
                        <div class="flex-between">
                            <h3 class="mt-0 mb-0" style="color:var(--navy)">{{ $event->title }}</h3>
                            <span class="badge badge-gold">{{ \App\Models\Event::CATEGORIES[$event->category] ?? ucfirst($event->category) }}</span>
                        </div>
                        <p class="small muted mb-1">{{ $event->starts_at->format('l, d F Y · H:i') }} – {{ $event->ends_at->format('H:i') }}<br>
                            {{ $event->location ?? config('church.physical_address') }}</p>
                        <p class="small mb-0">{{ $event->description }}</p>
                    </div>
                    <div style="text-align:right;min-width:150px">
                        @if ($event->requires_rsvp)
                            <span class="badge badge-blue">RSVP required</span>
                            <p class="small money mt-1 mb-1">{{ $event->fee > 0 ? 'MK '.number_format($event->fee, 0) : 'Free' }}</p>
                            <a href="{{ auth()->check() ? route('portal.events') : route('login') }}" class="btn btn-sm">Register</a>
                        @else
                            <span class="badge badge-green">Open to all</span>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="card card-pad">
                <div class="empty"><strong>Nothing on the calendar yet</strong>Check back soon, or contact the church office for this week's activities.</div>
            </div>
        @endforelse
    </div>
</section>
@endsection
