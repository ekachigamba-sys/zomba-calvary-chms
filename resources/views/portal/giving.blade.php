@extends('layouts.portal')

@section('title', 'My giving')

@section('content')
<div class="page-head">
    <div>
        <div class="crumbs"><a href="{{ route('portal.dashboard') }}">Dashboard</a> / Giving</div>
        <h1>My giving</h1>
        <p>Give securely online, review your history and download year-end statements.</p>
    </div>
    <a class="btn btn-outline btn-sm" href="{{ route('portal.statements.download', now()->year) }}">Year-end statement {{ now()->year }}</a>
</div>

<div class="grid grid-3 mb-3">
    @forelse ($yearTotals as $total)
        <div class="stat {{ $loop->first ? 'stat-gold' : '' }}">
            <small>Total given in {{ $total->year }}</small>
            <strong>MK {{ number_format((float) $total->total, 2) }}</strong>
            <span>{{ $total->gifts }} gift{{ $total->gifts === 1 ? '' : 's' }} · <a href="{{ route('portal.statements.download', $total->year) }}" style="color:inherit;text-decoration:underline">PDF statement</a></span>
        </div>
    @empty
        <div class="stat stat-gold">
            <small>Total given</small>
            <strong>MK 0.00</strong>
            <span>Your giving history will appear here.</span>
        </div>
    @endforelse
    <div class="stat">
        <small>Methods accepted</small>
        <strong style="font-size:1.1rem">Airtel Money · TNM Mpamba · Card</strong>
        <span>Payments are processed by our secure giving gateway.</span>
    </div>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-head">Give online</div>
        <div class="card-pad">
            <form method="POST" action="{{ route('portal.giving.store') }}">
                @csrf
                <div class="form-group">
                    <label for="fund_id">Give towards</label>
                    <select id="fund_id" name="fund_id" required>
                        @foreach ($funds as $fund)
                            <option value="{{ $fund->id }}">{{ $fund->name }}{{ $fund->description ? ' ? '.$fund->description : '' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="amount">Amount (MWK)</label>
                    <input id="amount" type="number" step="0.01" min="100" name="amount" value="{{ old('amount') }}" placeholder="e.g. 5000" required>
                    <span class="hint">Minimum gift MK 100. A simulated payment gateway is used in this demo.</span>
                </div>
                <div class="form-group">
                    <label for="notes">Note (optional)</label>
                    <input id="notes" type="text" name="notes" maxlength="255" value="{{ old('notes') }}" placeholder="e.g. Tithe for December">
                </div>
                <button class="btn btn-gold btn-block" type="submit">Give now</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-head">Giving history</div>
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr><th>Date</th><th>Fund</th><th>Method</th><th>Reference</th><th class="right">Amount</th></tr>
                </thead>
                <tbody>
                    @forelse ($donations as $gift)
                        <tr>
                            <td>{{ $gift->donated_at->format('d M Y') }}</td>
                            <td>{{ $gift->fund?->name ?? 'General' }}</td>
                            <td><span class="badge badge-gray">{{ \App\Models\Donation::METHODS[$gift->method] ?? ucfirst($gift->method) }}</span></td>
                            <td class="small muted">{{ $gift->reference ?? '—' }}</td>
                            <td class="right money">MK {{ number_format((float) $gift->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="muted">No gifts recorded yet. Your online giving will appear here.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($donations->hasPages())
            <div class="card-pad">
                <div class="pagination">
                    {{ $donations->links('pagination::simple-default') }}
                </div>
            </div>
        @endif
    </div>
</div>

<div class="card mt-2">
    <div class="card-pad">
        <div class="flex-between">
            <div>
                <strong>Need a tax statement?</strong>
                <p class="small muted mb-0">Download a PDF summary of your giving for any year, or email the office for a signed copy.</p>
            </div>
            <div class="flex gap-1" style="flex-wrap:wrap">
                @foreach ($yearTotals as $total)
                    <a class="btn btn-sm btn-ghost" href="{{ route('portal.statements.download', $total->year) }}">{{ $total->year }} statement</a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
