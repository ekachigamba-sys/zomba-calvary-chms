@extends('layouts.public')

@section('title', 'Welcome')
@section('description', 'Zomba Calvary Family Church — a family of faith in Zomba, Malawi. Join us for worship, events and ministry.')

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="eyebrow">Zomba Calvary Family Church</span>
            <h1>A family of faith,<br>growing in <em>Christ</em> together.</h1>
            <p>We are a welcoming church family in the heart of Zomba. Whether you are visiting for the first time or looking for a church home, there is a place for you here.</p>
            <div class="hero-actions">
                <a href="#plan-a-visit" class="btn btn-gold">Plan your visit</a>
                <a href="{{ auth()->check() ? route('portal.dashboard') : route('login') }}" class="btn btn-outline" style="border-color:rgba(255,255,255,0.5);color:#fff">Member portal</a>
            </div>
        </div>
        <div class="hero-card">
            <h3>This week at Calvary</h3>
            @forelse ($events->take(3) as $event)
                <div class="hero-event">
                    <strong>{{ $event->title }}</strong>
                    <span>{{ $event->starts_at->format('D, d M · H:i') }} · {{ $event->location ?? 'Church campus' }}</span>
                </div>
            @empty
                <p class="small" style="color:rgba(255,255,255,0.7)">No upcoming events published yet. Check back soon.</p>
            @endforelse
            <a href="{{ route('calendar') }}" class="small" style="color:var(--gold-soft);font-weight:700">View full calendar →</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <h2>Upcoming gatherings</h2>
                <div class="rule"></div>
                <p>Worship services, small groups, outreach and special events.</p>
            </div>
            <a href="{{ route('calendar') }}" class="btn btn-outline btn-sm">Full calendar</a>
        </div>

        <div class="grid grid-3">
            @forelse ($events as $event)
                <article class="card">
                    <div class="card-pad">
                        <div class="flex-between mb-1">
                            <span class="badge badge-gold">{{ \App\Models\Event::CATEGORIES[$event->category] ?? ucfirst($event->category) }}</span>
                            <span class="small muted">{{ $event->starts_at->format('d M') }}</span>
                        </div>
                        <h3 class="mt-0 mb-1" style="color:var(--navy);font-size:1.05rem">{{ $event->title }}</h3>
                        <p class="small muted mb-2">{{ $event->starts_at->format('l, d F Y · H:i') }}<br>{{ $event->location ?? config('church.physical_address') }}</p>
                        <p class="small mb-2">{{ \Illuminate\Support\Str::limit($event->description, 110) }}</p>
                        @if ($event->requires_rsvp)
                            <a href="{{ auth()->check() ? route('portal.events') : route('login') }}" class="btn btn-sm">RSVP · {{ $event->fee > 0 ? 'MK '.number_format($event->fee, 0) : 'Free' }}</a>
                        @else
                            <span class="badge badge-blue">All are welcome</span>
                        @endif
                    </div>
                </article>
            @empty
                <div class="card card-pad" style="grid-column:1/-1">
                    <div class="empty"><strong>No events scheduled</strong>Please check back soon for upcoming services and gatherings.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<section class="section" style="background:#fff;border-top:1px solid var(--line);border-bottom:1px solid var(--line)">
    <div class="container">
        <div class="grid grid-3">
            <div class="card card-pad" style="border-top:4px solid var(--gold)">
                <h3 class="mt-0" style="color:var(--navy)">Worship with us</h3>
                <p class="small muted">Sunday services at 08:00 and 10:30, with children's ministry and secure check-in for every service.</p>
            </div>
            <div class="card card-pad" style="border-top:4px solid var(--gold)">
                <h3 class="mt-0" style="color:var(--navy)">Grow in community</h3>
                <p class="small muted">Small groups, youth ministry and discipleship classes help every generation grow deeper in faith.</p>
            </div>
            <div class="card card-pad" style="border-top:4px solid var(--gold)">
                <h3 class="mt-0" style="color:var(--navy)">Serve with joy</h3>
                <p class="small muted">From worship and welcome to children's ministry, there is a place to use your gifts. Volunteers are the heart of Calvary.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" id="plan-a-visit">
    <div class="container">
        <div class="grid grid-2" style="align-items:center">
            <div>
                <span class="badge badge-gold">First-time visitors</span>
                <h2 style="color:var(--navy);font-size:1.7rem;margin:0.7rem 0 0.4rem">We would love to meet you.</h2>
                <div class="rule" style="margin-bottom:0.8rem"></div>
                <p class="muted">Let us know you are coming and our welcome team will look out for you. We will send you a short welcome note with everything you need to know for your first Sunday.</p>
                <p class="small muted"><strong>{{ $memberCount }}</strong> active members and friends call Calvary home.</p>
            </div>
            <div class="card">
                <div class="card-head">Plan your visit</div>
                <div class="card-pad">
                    <form method="POST" action="{{ route('visit.store') }}">
                        @csrf
                        <div class="form-grid">
                            <div class="form-group">
                                <label>First name</label>
                                <input type="text" name="first_name" value="{{ old('first_name') }}" required>
                            </div>
                            <div class="form-group">
                                <label>Last name</label>
                                <input type="text" name="last_name" value="{{ old('last_name') }}" required>
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" value="{{ old('email') }}">
                            </div>
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" name="phone" value="{{ old('phone') }}">
                            </div>
                        </div>
                        <button class="btn btn-gold" type="submit">Send my details</button>
                        <p class="small muted mt-1 mb-0">We will never share your information. You can update your preferences at any time.</p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
