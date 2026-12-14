<x-filament-panels::page>
    <style>
        .fin { --navy:#0b1f3a; --navy-soft:#152c4d; --gold:#c9a227; --line:#e5e7eb; }
        .fin-toolbar { display:flex; flex-wrap:wrap; gap:.75rem; align-items:end; background:#fff; border:1px solid var(--line); border-radius:.9rem; padding:1rem 1.25rem; margin-bottom:1.25rem; }
        .dark .fin-toolbar { background:#111827; border-color:#374151; }
        .fin-field { display:flex; flex-direction:column; gap:.3rem; font-size:.78rem; font-weight:600; color:#4b5563; }
        .dark .fin-field { color:#d1d5db; }
        .fin-field input { border:1px solid #d1d5db; border-radius:.5rem; padding:.45rem .6rem; font-size:.85rem; background:#fff; color:#111827; }
        .dark .fin-field input { background:#1f2937; color:#f9fafb; border-color:#4b5563; }
        .fin-btn { display:inline-flex; align-items:center; gap:.35rem; background:var(--navy); color:#fff; border-radius:.5rem; padding:.5rem .9rem; font-size:.82rem; font-weight:600; border:none; cursor:pointer; text-decoration:none; }
        .fin-btn:hover { background:var(--navy-soft); }
        .fin-btn-gold { background:var(--gold); color:#1f2937; }
        .fin-btn-gold:hover { background:#b8931f; }
        .fin-btn-outline { background:transparent; border:1px solid var(--navy); color:var(--navy); }
        .dark .fin-btn-outline { border-color:#93c5fd; color:#93c5fd; }
        .fin-cards { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:.9rem; margin-bottom:1.5rem; }
        .fin-card { background:linear-gradient(135deg,var(--navy),#17345c); color:#fff; border-radius:.9rem; padding:1rem 1.1rem; border-bottom:4px solid var(--gold); }
        .fin-card small { display:block; text-transform:uppercase; letter-spacing:.08em; font-size:.65rem; opacity:.75; margin-bottom:.35rem; }
        .fin-card strong { font-size:1.4rem; line-height:1.1; }
        .fin-card span { display:block; font-size:.72rem; opacity:.8; margin-top:.35rem; }
        .fin-up { color:#6ee7b7; }
        .fin-down { color:#fda4af; }
        .fin-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(340px,1fr)); gap:1.25rem; margin-bottom:1.5rem; }
        .fin-panel { background:#fff; border:1px solid var(--line); border-radius:.9rem; overflow:hidden; }
        .dark .fin-panel { background:#111827; border-color:#374151; }
        .fin-panel h3 { margin:0; padding:.85rem 1.1rem; font-size:.9rem; font-weight:700; color:#fff; background:var(--navy); border-bottom:3px solid var(--gold); display:flex; justify-content:space-between; align-items:center; gap:.5rem; }
        .fin-panel h3 small { font-size:.68rem; font-weight:500; opacity:.75; }
        .fin-panel table { width:100%; border-collapse:collapse; font-size:.82rem; }
        .fin-panel th { text-align:left; padding:.55rem 1rem; font-size:.68rem; text-transform:uppercase; letter-spacing:.05em; color:#6b7280; border-bottom:1px solid var(--line); }
        .fin-panel td { padding:.55rem 1rem; border-bottom:1px solid #f3f4f6; vertical-align:middle; }
        .dark .fin-panel td { border-color:#1f2937; color:#e5e7eb; }
        .dark .fin-panel th { color:#9ca3af; border-color:#374151; }
        .fin-panel tr:last-child td { border-bottom:none; }
        .fin-total { font-weight:700; color:var(--navy); }
        .dark .fin-total { color:#f9fafb; }
        .fin-note { font-size:.75rem; color:#6b7280; margin:.25rem 0 1rem; }
        .dark .fin-note { color:#9ca3af; }
        .fin-pill { display:inline-block; padding:.15rem .5rem; border-radius:999px; font-size:.68rem; font-weight:700; background:#f3f4f6; color:#374151; }
        .fin-pill-good { background:#d1fae5; color:#065f46; }
        .fin-pill-warn { background:#fef3c7; color:#92400e; }
        .fin-share { display:flex; align-items:center; gap:.5rem; }
        .fin-share .track { flex:1; height:7px; border-radius:999px; background:#eef2f7; overflow:hidden; min-width:50px; }
        .fin-share .track span { display:block; height:100%; background:linear-gradient(90deg,var(--navy),var(--gold)); }
        .fin-bars { padding:1rem 1.1rem; display:flex; flex-direction:column; gap:.6rem; }
        .fin-bar-row { display:grid; grid-template-columns:70px 1fr 105px 105px 62px; align-items:center; gap:.5rem; font-size:.76rem; }
        .fin-bar { background:#eef2f7; border-radius:999px; height:9px; overflow:hidden; }
        .dark .fin-bar { background:#1f2937; }
        .fin-bar span { display:block; height:100%; background:linear-gradient(90deg,var(--navy),var(--gold)); }
        .fin-muted { color:#9ca3af; }
        .fin-print-hint { font-size:.72rem; color:#6b7280; }
        @media (max-width: 720px) {
            .fin-bar-row { grid-template-columns:60px 1fr 90px; }
            .fin-bar-row .fin-prev, .fin-bar-row .fin-delta { display:none; }
        }
        @media print {
            .fi-sidebar, .fi-topbar, .fi-header, .fi-breadcrumbs, .fin-toolbar, .fin-print-hint { display:none !important; }
            .fi-main { padding:0 !important; }
            .fin-card { break-inside:avoid; }
            .fin-panel { break-inside:avoid; }
        }
    </style>

    <div class="fin">
        <form method="GET" class="fin-toolbar">
            <div class="fin-field">
                <label>From</label>
                <input type="date" name="from" value="{{ $from }}">
            </div>
            <div class="fin-field">
                <label>To</label>
                <input type="date" name="to" value="{{ $to }}">
            </div>
            <button type="submit" class="fin-btn">Apply filters</button>
            <a class="fin-btn fin-btn-outline" href="{{ route('admin.reports.export', ['type' => 'financial-summary', 'from' => $from, 'to' => $to]) }}">Export summary CSV</a>
            <a class="fin-btn fin-btn-outline" href="{{ route('admin.reports.export', ['type' => 'fund-summary', 'from' => $from, 'to' => $to]) }}">Export funds CSV</a>
            <a class="fin-btn fin-btn-outline" href="{{ route('admin.reports.export', ['type' => 'pledges', 'from' => $from, 'to' => $to]) }}">Export pledges CSV</a>
            <a class="fin-btn fin-btn-gold" href="{{ \App\Filament\Pages\Reports::getUrl() }}">Reports &amp; statements</a>
            <button type="button" class="fin-btn fin-btn-outline" onclick="window.print()">Print</button>
        </form>

        <p class="fin-note">
            Showing completed giving from <strong>{{ \Carbon\Carbon::parse($from)->format('d M Y') }}</strong>
            to <strong>{{ \Carbon\Carbon::parse($to)->format('d M Y') }}</strong>.
            Comparisons use the same calendar dates one year earlier.
        </p>

        <div class="fin-cards">
            <div class="fin-card">
                <small>Total income</small>
                <strong>MK {{ number_format($totalIncome, 2) }}</strong>
                <span>
                    @if ($incomeChange === null)
                        No giving in the comparison period
                    @else
                        <b class="{{ $incomeChange >= 0 ? 'fin-up' : 'fin-down' }}">{{ $incomeChange >= 0 ? '+' : '' }}{{ number_format($incomeChange, 1) }}%</b>
                        vs same period last year
                    @endif
                </span>
            </div>
            <div class="fin-card">
                <small>Gifts received</small>
                <strong>{{ number_format($giftCount) }}</strong>
                <span>Average MK {{ number_format($averageGift, 2) }} per gift</span>
            </div>
            <div class="fin-card">
                <small>Generous donors</small>
                <strong>{{ number_format($uniqueDonors) }}</strong>
                <span>{{ number_format($anonymousTotal, 2) }} MK given anonymously</span>
            </div>
            <div class="fin-card">
                <small>Largest gift</small>
                <strong>MK {{ number_format($largestGift, 2) }}</strong>
                <span>Highest single completed gift</span>
            </div>
            <div class="fin-card">
                <small>Pledge commitment</small>
                <strong>MK {{ number_format($pledgeCommitment, 2) }}</strong>
                <span>{{ $pledgeCount }} active pledge{{ $pledgeCount === 1 ? '' : 's' }} in this period</span>
            </div>
            <div class="fin-card">
                <small>Pledge fulfilment</small>
                <strong>{{ $pledgeFulfilment === null ? '—' : number_format($pledgeFulfilment, 1).'%' }}</strong>
                <span>MK {{ number_format($givenToPledgedFunds, 2) }} given to pledged funds</span>
            </div>
        </div>

        <div class="fin-grid">
            <div class="fin-panel">
                <h3>Income by fund</h3>
                <table>
                    <thead><tr><th>Fund</th><th>Gifts</th><th>Share</th><th style="text-align:right">Total (MK)</th></tr></thead>
                    <tbody>
                        @forelse ($byFund as $row)
                            <tr>
                                <td>
                                    <strong>{{ $row->fund?->name ?? 'Unassigned' }}</strong>
                                    @if ($row->fund?->code)
                                        <div class="fin-muted" style="font-size:.7rem">{{ $row->fund->code }}</div>
                                    @endif
                                </td>
                                <td>{{ number_format((int) $row->gifts) }}</td>
                                <td>
                                    <div class="fin-share">
                                        <div class="track"><span style="width: {{ max(2, $row->share) }}%"></span></div>
                                        <span>{{ number_format($row->share, 1) }}%</span>
                                    </div>
                                </td>
                                <td style="text-align:right" class="fin-total">{{ number_format((float) $row->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4">No giving recorded in this period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="fin-panel">
                <h3>Income by method</h3>
                <table>
                    <thead><tr><th>Method</th><th>Gifts</th><th style="text-align:right">Total (MK)</th></tr></thead>
                    <tbody>
                        @forelse ($byMethod as $row)
                            <tr>
                                <td>{{ \App\Models\Donation::METHODS[$row->method] ?? $row->method }}</td>
                                <td>{{ number_format((int) $row->gifts) }}</td>
                                <td style="text-align:right" class="fin-total">{{ number_format((float) $row->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3">No giving recorded in this period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="fin-grid">
            <div class="fin-panel" style="grid-column: span 2;">
                <h3>Monthly income <small>Current period vs same month last year</small></h3>
                <div class="fin-bars">
                    @php
                        $months = $monthly->slice(-12)->values();
                        $maxMonthly = max(1, (float) $months->max('total'), (float) $months->max('previous'));
                    @endphp
                    @forelse ($months as $row)
                        @php
                            $delta = $row['previous'] > 0 ? (($row['total'] - $row['previous']) / $row['previous']) * 100 : null;
                        @endphp
                        <div class="fin-bar-row">
                            <span>{{ $row['label'] }}</span>
                            <div class="fin-bar"><span style="width: {{ max(2, ($row['total'] / $maxMonthly) * 100) }}%"></span></div>
                            <span style="text-align:right">MK {{ number_format($row['total'], 0) }}</span>
                            <span class="fin-prev fin-muted" style="text-align:right">prev {{ number_format($row['previous'], 0) }}</span>
                            <span class="fin-delta" style="text-align:right">
                                @if ($delta === null)
                                    <span class="fin-muted">—</span>
                                @else
                                    <span class="fin-pill {{ $delta >= 0 ? 'fin-pill-good' : 'fin-pill-warn' }}">{{ $delta >= 0 ? '+' : '' }}{{ number_format($delta, 0) }}%</span>
                                @endif
                            </span>
                        </div>
                    @empty
                        <p class="fin-note">No monthly data for this period.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="fin-grid">
            <div class="fin-panel">
                <h3>Top donors</h3>
                <table>
                    <thead><tr><th>Donor</th><th>Gifts</th><th style="text-align:right">Total (MK)</th></tr></thead>
                    <tbody>
                        @forelse ($topDonors as $row)
                            <tr>
                                <td>
                                    <strong>{{ $row->member?->full_name ?? 'Unknown donor' }}</strong>
                                    @if ($row->member?->email)
                                        <div class="fin-muted" style="font-size:.7rem">{{ $row->member->email }}</div>
                                    @endif
                                </td>
                                <td>{{ number_format((int) $row->gifts) }}</td>
                                <td style="text-align:right" class="fin-total">{{ number_format((float) $row->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3">No identified donors in this period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="fin-panel">
                <h3>Pledge tracker <small>Expected vs received</small></h3>
                <table>
                    <thead><tr><th>Fund</th><th>Pledges</th><th>Progress</th><th style="text-align:right">Expected (MK)</th></tr></thead>
                    <tbody>
                        @forelse ($fundPledges as $row)
                            <tr>
                                <td><strong>{{ $row['fund']?->name ?? 'Unassigned' }}</strong></td>
                                <td>{{ $row['pledges'] }}</td>
                                <td>
                                    <div class="fin-share">
                                        <div class="track"><span style="width: {{ max(2, $row['percent'] ?? 0) }}%"></span></div>
                                        <span>{{ $row['percent'] === null ? '—' : number_format($row['percent'], 1).'%' }}</span>
                                    </div>
                                </td>
                                <td style="text-align:right" class="fin-total">{{ number_format($row['expected'], 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4">No active pledges in this period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="fin-panel" style="margin-bottom:1.5rem">
            <h3>Pledge register <small>{{ $pledges->count() }} active pledge{{ $pledges->count() === 1 ? '' : 's' }}</small></h3>
            <table>
                <thead><tr><th>Member</th><th>Fund</th><th>Frequency</th><th>Starts</th><th>Ends</th><th style="text-align:right">Pledge (MK)</th></tr></thead>
                <tbody>
                    @forelse ($pledges as $pledge)
                        <tr>
                            <td>{{ $pledge->member?->full_name ?? 'Unknown' }}</td>
                            <td>{{ $pledge->fund?->name ?? '—' }}</td>
                            <td>{{ \App\Models\Pledge::FREQUENCIES[$pledge->frequency] ?? $pledge->frequency }}</td>
                            <td>{{ $pledge->start_date?->format('d M Y') }}</td>
                            <td>{{ $pledge->end_date?->format('d M Y') ?? 'Open-ended' }}</td>
                            <td style="text-align:right" class="fin-total">{{ number_format((float) $pledge->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6">No pledges overlap this period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="fin-print-hint">
            Pledge totals are projected from each pledge's frequency across the selected dates. Giving to a pledged fund may include gifts from other donors.
        </p>
    </div>
</x-filament-panels::page>
