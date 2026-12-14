<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $year }} Giving Statement — {{ $church['name'] }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; margin: 0; padding: 32px 40px; }
        .header { width: 100%; border-bottom: 4px solid #c9a227; padding-bottom: 14px; margin-bottom: 22px; }
        .header table { width: 100%; border-collapse: collapse; }
        .brand { font-size: 19px; font-weight: bold; color: #0b1f3a; }
        .brand small { display: block; font-size: 9px; letter-spacing: 2px; text-transform: uppercase; color: #8a6d12; font-weight: normal; margin-top: 3px; }
        .doc-title { text-align: right; font-size: 14px; font-weight: bold; color: #0b1f3a; }
        .doc-title span { display: block; font-weight: normal; font-size: 10px; color: #64748b; }
        .meta { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .meta td { vertical-align: top; padding: 0; width: 50%; }
        .meta .label { font-size: 8px; text-transform: uppercase; letter-spacing: 1px; color: #64748b; }
        .meta .value { font-size: 12px; font-weight: bold; color: #0b1f3a; }
        .summary { background: #0b1f3a; color: #ffffff; border-radius: 6px; padding: 12px 16px; margin-bottom: 18px; }
        .summary table { width: 100%; border-collapse: collapse; }
        .summary td { padding: 2px 0; }
        .summary .total { font-size: 20px; font-weight: bold; color: #e7d491; text-align: right; }
        table.gifts { width: 100%; border-collapse: collapse; }
        table.gifts th { background: #f1f5f9; color: #334155; font-size: 8.5px; text-transform: uppercase; letter-spacing: 0.6px; padding: 7px 8px; text-align: left; border-bottom: 1px solid #cbd5e1; }
        table.gifts td { padding: 6px 8px; border-bottom: 1px solid #e5e7eb; }
        table.gifts tr:nth-child(even) td { background: #fafbfc; }
        .right { text-align: right; }
        .fund { color: #64748b; }
        .totals td { font-weight: bold; border-top: 2px solid #0b1f3a; padding-top: 8px; }
        .footer { margin-top: 26px; font-size: 8.5px; color: #64748b; border-top: 1px solid #e5e7eb; padding-top: 10px; line-height: 1.5; }
        .signature { margin-top: 30px; width: 60%; }
        .signature .line { border-top: 1px solid #94a3b8; padding-top: 4px; font-size: 9px; color: #475569; }
        .empty { padding: 18px; text-align: center; color: #64748b; border: 1px dashed #cbd5e1; border-radius: 6px; }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td style="width:64px; padding-right:12px; vertical-align:middle">
                    <img src="{{ public_path('images/logo.png') }}" alt="{{ $church['short_name'] }} logo" style="height:56px; width:auto;">
                </td>
                <td>
                    <div class="brand">
                        {{ $church['name'] }}
                        <small>{{ $church['tagline'] }}</small>
                    </div>
                </td>
                <td class="doc-title">
                    Official giving statement
                    <span>Tax year {{ $year }}</span>
                </td>
            </tr>
        </table>
    </div>

    <table class="meta">
        <tr>
            <td>
                <div class="label">Issued to</div>
                <div class="value">{{ $member->full_name }}</div>
                {{ $member->address ? $member->address.'<br>' : '' }}
                {{ $member->city ? $member->city.'<br>' : '' }}
                {{ $member->email ?? '' }}
            </td>
            <td style="text-align:right">
                <div class="label">Issued by</div>
                <div class="value">{{ $church['name'] }}</div>
                {{ $church['physical_address'] }}<br>
                {{ $church['phone'] }} · {{ $church['email'] }}<br>
                {{ $church['tax_id'] }}
            </td>
        </tr>
    </table>

    <div class="summary">
        <table>
            <tr>
                <td>
                    <div style="font-size:9px;text-transform:uppercase;letter-spacing:1px;color:#cbd5e1">Total contributions {{ $year }}</div>
                    <div style="font-size:9px;color:#cbd5e1">{{ $donations->count() }} gift{{ $donations->count() === 1 ? '' : 's' }} · Statement generated {{ $generatedAt->format('d M Y') }}</div>
                </td>
                <td class="total">{{ $church['currency_symbol'] }} {{ number_format((float) $total, 2) }}</td>
            </tr>
        </table>
    </div>

    @if ($donations->isEmpty())
        <div class="empty">No completed contributions were recorded for {{ $year }}.</div>
    @else
        <table class="gifts">
            <thead>
                <tr>
                    <th style="width:14%">Date</th>
                    <th style="width:30%">Fund</th>
                    <th style="width:16%">Method</th>
                    <th style="width:24%">Reference</th>
                    <th class="right" style="width:16%">Amount ({{ $church['currency'] }})</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($donations as $donation)
                    <tr>
                        <td>{{ $donation->donated_at->format('d M Y') }}</td>
                        <td class="fund">{{ $donation->fund?->name ?? 'General giving' }}</td>
                        <td>{{ \App\Models\Donation::METHODS[$donation->method] ?? ucfirst($donation->method) }}</td>
                        <td class="fund">{{ $donation->reference ?? '—' }}</td>
                        <td class="right">{{ number_format((float) $donation->amount, 2) }}</td>
                    </tr>
                @endforeach
                <tr class="totals">
                    <td colspan="4">Total</td>
                    <td class="right">{{ number_format((float) $total, 2) }}</td>
                </tr>
            </tbody>
        </table>
    @endif

    <div class="signature">
        <div style="margin-bottom:24px">{{ $church['pastor'] }}<br><span class="fund">Senior Pastor</span></div>
        <div class="line">Authorised signature</div>
    </div>

    <div class="footer">
        {{ $church['giving_statement_footer'] }}
        <br>{{ $church['name'] }} · {{ $church['address'] }} · {{ $church['tax_id'] }}
    </div>
</body>
</html>
