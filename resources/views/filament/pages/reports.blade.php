<x-filament-panels::page>
    <style>
        .rpt { --navy:#0b1f3a; --navy-soft:#152c4d; --gold:#c9a227; --line:#e5e7eb; }
        .rpt-toolbar { display:flex; flex-wrap:wrap; gap:.75rem; align-items:end; background:#fff; border:1px solid var(--line); border-radius:.9rem; padding:1rem 1.25rem; margin-bottom:1.25rem; }
        .dark .rpt-toolbar { background:#111827; border-color:#374151; }
        .rpt-field { display:flex; flex-direction:column; gap:.3rem; font-size:.78rem; font-weight:600; color:#4b5563; }
        .dark .rpt-field { color:#d1d5db; }
        .rpt-field input, .rpt-field select { border:1px solid #d1d5db; border-radius:.5rem; padding:.45rem .6rem; font-size:.85rem; background:#fff; color:#111827; }
        .dark .rpt-field input { background:#1f2937; color:#f9fafb; border-color:#4b5563; }
        .rpt-btn { background:var(--navy); color:#fff; border-radius:.5rem; padding:.5rem .9rem; font-size:.82rem; font-weight:600; border:none; cursor:pointer; }
        .rpt-btn:hover { background:var(--navy-soft); }
        .rpt-btn-gold { background:var(--gold); color:#1f2937; }
        .rpt-btn-outline { background:transparent; border:1px solid var(--navy); color:var(--navy); }
        .dark .rpt-btn-outline { border-color:#93c5fd; color:#93c5fd; }
        .rpt-cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(170px,1fr)); gap:.9rem; margin-bottom:1.5rem; }
        .rpt-card { background:linear-gradient(135deg,var(--navy),#17345c); color:#fff; border-radius:.9rem; padding:1rem 1.1rem; border-bottom:4px solid var(--gold); }
        .rpt-card small { display:block; text-transform:uppercase; letter-spacing:.08em; font-size:.65rem; opacity:.75; margin-bottom:.35rem; }
        .rpt-card strong { font-size:1.5rem; line-height:1.1; }
        .rpt-card span { display:block; font-size:.72rem; opacity:.75; margin-top:.3rem; }
        .rpt-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(340px,1fr)); gap:1.25rem; margin-bottom:1.5rem; }
        .rpt-panel { background:#fff; border:1px solid var(--line); border-radius:.9rem; overflow:hidden; }
        .dark .rpt-panel { background:#111827; border-color:#374151; }
        .rpt-panel h3 { margin:0; padding:.85rem 1.1rem; font-size:.9rem; font-weight:700; color:#fff; background:var(--navy); border-bottom:3px solid var(--gold); }
        .rpt-panel table { width:100%; border-collapse:collapse; font-size:.82rem; }
        .rpt-panel th { text-align:left; padding:.55rem 1rem; font-size:.68rem; text-transform:uppercase; letter-spacing:.05em; color:#6b7280; border-bottom:1px solid var(--line); }
        .rpt-panel td { padding:.55rem 1rem; border-bottom:1px solid #f3f4f6; }
        .dark .rpt-panel td { border-color:#1f2937; color:#e5e7eb; }
        .rpt-panel tr:last-child td { border-bottom:none; }
        .rpt-total { font-weight:700; color:var(--navy); }
        .dark .rpt-total { color:#f9fafb; }
        .rpt-note { font-size:.75rem; color:#6b7280; margin:.25rem 0 1rem; }
        .rpt-pill { display:inline-block; padding:.15rem .5rem; border-radius:999px; font-size:.68rem; font-weight:700; background:#f3f4f6; color:#374151; }
        .rpt-actions { display:flex; gap:.4rem; flex-wrap:wrap; }
        .rpt-link { color:var(--navy); font-weight:600; text-decoration:underline; cursor:pointer; }
        .dark .rpt-link { color:#93c5fd; }
        .rpt-bars { padding:1rem 1.1rem; display:flex; flex-direction:column; gap:.5rem; }
        .rpt-bar-row { display:grid; grid-template-columns:90px 1fr 110px; align-items:center; gap:.5rem; font-size:.78rem; }
        .rpt-bar { background:#eef2f7; border-radius:999px; height:10px; overflow:hidden; }
        .rpt-bar span { display:block; height:100%; background:linear-gradient(90deg,var(--navy),var(--gold)); }
        .rpt-form-inline { display:flex; gap:.4rem; align-items:center; }
        .rpt-form-inline input { width:90px; }
    </style>

    <div class="rpt">
        <form method="GET" class="rpt-toolbar">
            <div class="rpt-field">
                <label>From</label>
                <input type="date" name="from" value="{{ $from }}">
            </div>
            <div class="rpt-field">
                <label>To</label>
                <input type="date" name="to" value="{{ $to }}">
            </div>
            <button type="submit" class="rpt-btn">Apply filters</button>
            <a class="rpt-btn rpt-btn-gold" href="{{ \App\Filament\Pages\FinancialReport::getUrl() }}">Financial report</a>
            <a class="rpt-btn rpt-btn-outline" href="{{ route('admin.reports.export', ['type' => 'giving', 'from' => $from, 'to' => $to]) }}">Export giving CSV</a>
            <a class="rpt-btn rpt-btn-outline" href="{{ route('admin.reports.export', ['type' => 'fund-summary', 'from' => $from, 'to' => $to]) }}">Export fund summary</a>
            <a class="rpt-btn rpt-btn-outline" href="{{ route('admin.reports.export', ['type' => 'members']) }}">Export members CSV</a>
            <a class="rpt-btn rpt-btn-outline" href="{{ route('admin.reports.export', ['type' => 'volunteer-hours']) }}">Export volunteer hours</a>
            <a class="rpt-btn rpt-btn-outline" href="{{ route('admin.reports.export', ['type' => 'check-ins', 'from' => $from, 'to' => $to]) }}">Export check-ins</a>
        </form>

        <div class="rpt-cards">
            <div class="rpt-card">
                <small>Total giving</small>
                <strong>MK {{ number_format((float) $totalGiving, 2) }}</strong>
                <span>{{ $giftCount }} gifts in period</span>
            </div>
            <div class="rpt-card">
                <small>Pledges recorded</small>
                <strong>MK {{ number_format((float) $pledged, 2) }}</strong>
                <span>{{ $pledgeCount }} pledges</span>
            </div>
            <div class="rpt-card">
                <small>Active members</small>
                <strong>{{ ($membersByStatus['member'] ?? 0) + ($membersByStatus['attendee'] ?? 0) }}</strong>
                <span>{{ $households }} households</span>
            </div>
            <div class="rpt-card">
                <small>New profiles</small>
                <strong>{{ $newMembers }}</strong>
                <span>Created in selected period</span>
            </div>
            <div class="rpt-card">
                <small>Volunteer hours</small>
                <strong>{{ number_format((float) $totalVolunteerHours, 1) }}</strong>
                <span>All-time logged hours</span>
            </div>
            <div class="rpt-card">
                <small>Children today</small>
                <strong>{{ $checkedInToday }}</strong>
                <span>{{ $allergyCount }} with allergy alerts</span>
            </div>
        </div>

        <div class="rpt-grid">
            <div class="rpt-panel">
                <h3>Giving by fund</h3>
                <table>
                    <thead><tr><th>Fund</th><th>Gifts</th><th style="text-align:right">Total (MK)</th></tr></thead>
                    <tbody>
                        @forelse ($byFund as $row)
                            <tr>
                                <td>{{ $row->fund?->name ?? 'Unassigned' }}</td>
                                <td>{{ $row->gifts }}</td>
                                <td style="text-align:right" class="rpt-total">{{ number_format((float) $row->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3">No giving recorded in this period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="rpt-panel">
                <h3>Giving by method</h3>
                <table>
                    <thead><tr><th>Method</th><th style="text-align:right">Total (MK)</th></tr></thead>
                    <tbody>
                        @forelse ($byMethod as $row)
                            <tr>
                                <td>{{ \App\Models\Donation::METHODS[$row->method] ?? $row->method }}</td>
                                <td style="text-align:right" class="rpt-total">{{ number_format((float) $row->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2">No giving recorded in this period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="rpt-panel">
                <h3>Membership status</h3>
                <table>
                    <thead><tr><th>Status</th><th style="text-align:right">People</th></tr></thead>
                    <tbody>
                        @foreach (\App\Models\Member::STATUSES as $key => $label)
                            <tr><td>{{ $label }}</td><td style="text-align:right" class="rpt-total">{{ $membersByStatus[$key] ?? 0 }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="rpt-panel">
                <h3>Monthly giving</h3>
                <div class="rpt-bars">
                    @php $max = max(1, (float) ($monthly->max('total') ?? 1)); @endphp
                    @forelse ($monthly as $row)
                        <div class="rpt-bar-row">
                            <span>{{ \Carbon\Carbon::parse($row->month.'-01')->format('M Y') }}</span>
                            <div class="rpt-bar"><span style="width: {{ max(2, ($row->total / $max) * 100) }}%"></span></div>
                            <span style="text-align:right">MK {{ number_format((float) $row->total, 0) }}</span>
                        </div>
                    @empty
                        <p class="rpt-note">No monthly data for this period.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="rpt-panel" style="margin-bottom:1.5rem">
            <h3>Top volunteer hours</h3>
            <table>
                <thead><tr><th>Volunteer</th><th>Shifts logged</th><th style="text-align:right">Hours</th></tr></thead>
                <tbody>
                    @forelse ($volunteerHours as $row)
                        <tr>
                            <td>{{ $row->member?->full_name ?? 'Unknown' }}</td>
                            <td>{{ $row->shifts }}</td>
                            <td style="text-align:right" class="rpt-total">{{ number_format((float) $row->hours, 1) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3">No volunteer hours logged yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="rpt-panel">
            <h3>Year-end giving statements — {{ $year }}</h3>
            <div style="padding:.9rem 1.1rem; display:flex; flex-wrap:wrap; gap:.75rem; align-items:center; border-bottom:1px solid #f3f4f6;">
                <form method="GET" class="rpt-form-inline">
                    <input type="hidden" name="from" value="{{ $from }}">
                    <input type="hidden" name="to" value="{{ $to }}">
                    <label class="rpt-field" style="flex-direction:row; align-items:center; gap:.4rem;">Statement year
                        <input type="number" name="statement_year" min="2000" max="{{ now()->year }}" value="{{ $year }}">
                    </label>
                    <button class="rpt-btn" type="submit">Load</button>
                </form>
                <form method="POST" action="{{ route('admin.statements.email-all', ['year' => $year]) }}" onsubmit="return confirm('Email {{ $year }} giving statements to all {{ $statements->count() }} members with giving?')">
                    @csrf
                    <button class="rpt-btn rpt-btn-gold" type="submit">Email all statements</button>
                </form>
                <span class="rpt-note" style="margin:0">Emails are queued through the configured mailer (log driver in local development).</span>
            </div>
            <table>
                <thead><tr><th>Member</th><th>Email</th><th style="text-align:right">Total given</th><th style="text-align:right">Actions</th></tr></thead>
                <tbody>
                    @forelse ($statements as $statement)
                        <tr>
                            <td>{{ $statement->full_name }}</td>
                            <td>{{ $statement->email ?? '—' }}</td>
                            <td style="text-align:right" class="rpt-total">MK {{ number_format((float) $statement->year_total, 2) }}</td>
                            <td>
                                <div class="rpt-actions" style="justify-content:flex-end">
                                    <a class="rpt-link" href="{{ route('admin.statements.download', [$statement, $year]) }}" target="_blank">PDF</a>
                                    @if ($statement->email)
                                        <form method="POST" action="{{ route('admin.statements.email', [$statement, $year]) }}">
                                            @csrf
                                            <button type="submit" class="rpt-link" style="background:none;border:none;padding:0">Email</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">No completed giving for {{ $year }}.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-filament-panels::page>
