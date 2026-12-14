<?php

namespace App\Http\Controllers;

use App\Models\CheckIn;
use App\Models\Donation;
use App\Models\Member;
use App\Models\Pledge;
use App\Models\ShiftAssignment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function export(Request $request, string $type): StreamedResponse
    {
        abort_unless($request->user()?->canAccessAdminPanel(), 403);

        $from = $request->query('from', now()->startOfYear()->toDateString());
        $to = $request->query('to', today()->toDateString());

        [$filename, $headers, $rows] = match ($type) {
            'members' => $this->membersReport(),
            'volunteer-hours' => $this->volunteerHoursReport(),
            'check-ins' => $this->checkInsReport($from, $to),
            'financial-summary' => $this->financialSummaryReport($from, $to),
            'fund-summary' => $this->fundSummaryReport($from, $to),
            'pledges' => $this->pledgesReport($from, $to),
            default => $this->givingReport($from, $to),
        };

        return response()->streamDownload(function () use ($headers, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    protected function givingReport(string $from, string $to): array
    {
        $donations = Donation::with(['member', 'fund'])
            ->where('status', 'completed')
            ->whereBetween('donated_at', [$from, $to])
            ->orderBy('donated_at')
            ->get();

        return [
            "giving-{$from}-to-{$to}.csv",
            ['Date', 'Member', 'Fund', 'Method', 'Reference', 'Amount (MWK)'],
            $donations->map(fn (Donation $d) => [
                $d->donated_at->toDateString(),
                $d->is_anonymous ? 'Anonymous' : ($d->member?->full_name ?? 'Anonymous'),
                $d->fund?->name,
                Donation::METHODS[$d->method] ?? $d->method,
                $d->reference,
                number_format((float) $d->amount, 2, '.', ''),
            ]),
        ];
    }

    protected function membersReport(): array
    {
        $members = Member::with('household')->orderBy('last_name')->get();

        return [
            'members.csv',
            ['First name', 'Last name', 'Email', 'Phone', 'Status', 'Household', 'Gender', 'Date of birth', 'Joined', 'City'],
            $members->map(fn (Member $m) => [
                $m->first_name,
                $m->last_name,
                $m->email,
                $m->phone,
                Member::STATUSES[$m->membership_status] ?? $m->membership_status,
                $m->household?->name,
                $m->gender,
                $m->date_of_birth?->toDateString(),
                $m->joined_at?->toDateString(),
                $m->city,
            ]),
        ];
    }

    protected function volunteerHoursReport(): array
    {
        $rows = ShiftAssignment::selectRaw('member_id, SUM(hours_logged) as hours, COUNT(*) as shifts')
            ->whereNotNull('hours_logged')
            ->with('member')
            ->groupBy('member_id')
            ->orderByDesc('hours')
            ->get();

        return [
            'volunteer-hours.csv',
            ['Member', 'Email', 'Shifts logged', 'Total hours'],
            $rows->map(fn ($row) => [
                $row->member?->full_name,
                $row->member?->email,
                $row->shifts,
                number_format((float) $row->hours, 2, '.', ''),
            ]),
        ];
    }

    protected function checkInsReport(string $from, string $to): array
    {
        $rows = CheckIn::with('child.parent')
            ->whereBetween('service_date', [$from, $to])
            ->orderBy('service_date')
            ->get();

        return [
            "check-ins-{$from}-to-{$to}.csv",
            ['Service date', 'Child', 'Parent', 'Security code', 'Checked in', 'Checked out', 'Allergies'],
            $rows->map(fn (CheckIn $c) => [
                $c->service_date->toDateString(),
                $c->child?->full_name,
                $c->child?->parent?->full_name,
                $c->security_code,
                $c->checked_in_at?->format('Y-m-d H:i'),
                $c->checked_out_at?->format('Y-m-d H:i'),
                $c->child?->allergies,
            ]),
        ];
    }

    protected function financialSummaryReport(string $from, string $to): array
    {
        $rangeStart = Carbon::parse($from);
        $rangeEnd = Carbon::parse($to);

        $current = Donation::completed()
            ->whereBetween('donated_at', [$rangeStart->toDateString(), $rangeEnd->toDateString()])
            ->selectRaw("DATE_FORMAT(donated_at, '%Y-%m') as month, SUM(amount) as total, COUNT(*) as gifts")
            ->groupBy('month')
            ->get()
            ->keyBy('month');

        $previous = Donation::completed()
            ->whereBetween('donated_at', [
                $rangeStart->copy()->subYear()->startOfMonth()->toDateString(),
                $rangeEnd->copy()->subYear()->endOfMonth()->toDateString(),
            ])
            ->selectRaw("DATE_FORMAT(donated_at, '%Y-%m') as month, SUM(amount) as total")
            ->groupBy('month')
            ->get()
            ->keyBy('month');

        $rows = [];
        $totals = ['gifts' => 0, 'total' => 0.0, 'previous' => 0.0];
        $cursor = $rangeStart->copy()->startOfMonth();
        $lastMonth = $rangeEnd->copy()->startOfMonth();

        while ($cursor->lte($lastMonth)) {
            $key = $cursor->format('Y-m');
            $total = (float) ($current[$key]->total ?? 0);
            $gifts = (int) ($current[$key]->gifts ?? 0);
            $previousTotal = (float) ($previous[$cursor->copy()->subYear()->format('Y-m')]->total ?? 0);
            $change = $previousTotal > 0 ? round((($total - $previousTotal) / $previousTotal) * 100, 1) : null;

            $rows[] = [
                $cursor->format('M Y'),
                $gifts,
                number_format($total, 2, '.', ''),
                number_format($previousTotal, 2, '.', ''),
                $change === null ? '' : $change.'%',
            ];

            $totals['gifts'] += $gifts;
            $totals['total'] += $total;
            $totals['previous'] += $previousTotal;

            $cursor->addMonth();
        }

        $change = $totals['previous'] > 0
            ? round((($totals['total'] - $totals['previous']) / $totals['previous']) * 100, 1)
            : null;

        $rows[] = [
            'Total',
            $totals['gifts'],
            number_format($totals['total'], 2, '.', ''),
            number_format($totals['previous'], 2, '.', ''),
            $change === null ? '' : $change.'%',
        ];

        return [
            "financial-summary-{$from}-to-{$to}.csv",
            ['Month', 'Gifts', 'Income (MWK)', 'Same month last year (MWK)', 'Change'],
            $rows,
        ];
    }

    protected function fundSummaryReport(string $from, string $to): array
    {
        $rows = Donation::completed()
            ->whereBetween('donated_at', [$from, $to])
            ->select('fund_id', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as gifts'))
            ->with('fund')
            ->groupBy('fund_id')
            ->orderByDesc('total')
            ->get();

        $total = (float) $rows->sum('total');

        return [
            "fund-summary-{$from}-to-{$to}.csv",
            ['Fund', 'Code', 'Gifts', 'Total (MWK)', 'Share (%)'],
            $rows->map(fn (Donation $row) => [
                $row->fund?->name ?? 'Unassigned',
                $row->fund?->code,
                $row->gifts,
                number_format((float) $row->total, 2, '.', ''),
                number_format($total > 0 ? ((float) $row->total / $total) * 100 : 0, 2, '.', ''),
            ]),
        ];
    }

    protected function pledgesReport(string $from, string $to): array
    {
        $pledges = Pledge::with(['member', 'fund'])
            ->where('start_date', '<=', $to)
            ->where(fn ($query) => $query->whereNull('end_date')->orWhere('end_date', '>=', $from))
            ->orderBy('start_date')
            ->get();

        return [
            "pledges-{$from}-to-{$to}.csv",
            ['Member', 'Email', 'Fund', 'Pledge amount (MWK)', 'Frequency', 'Starts', 'Ends', 'Expected in period (MWK)'],
            $pledges->map(fn (Pledge $pledge) => [
                $pledge->member?->full_name,
                $pledge->member?->email,
                $pledge->fund?->name,
                number_format((float) $pledge->amount, 2, '.', ''),
                Pledge::FREQUENCIES[$pledge->frequency] ?? $pledge->frequency,
                $pledge->start_date?->toDateString(),
                $pledge->end_date?->toDateString(),
                number_format($this->expectedPledgeValue($pledge, $from, $to), 2, '.', ''),
            ]),
        ];
    }

    protected function expectedPledgeValue(Pledge $pledge, string $from, string $to): float
    {
        $start = Carbon::parse($from);
        $end = Carbon::parse($to);

        if ($pledge->start_date->gt($start)) {
            $start = $pledge->start_date->copy();
        }

        if ($pledge->end_date && $pledge->end_date->lt($end)) {
            $end = $pledge->end_date->copy();
        }

        if ($start->gt($end)) {
            return 0.0;
        }

        if ($pledge->frequency === 'one_time') {
            return (float) $pledge->amount;
        }

        $months = (int) $start->copy()->startOfMonth()->diffInMonths($end->copy()->startOfMonth()) + 1;

        $occurrences = match ($pledge->frequency) {
            'monthly' => $months,
            'quarterly' => (int) ceil($months / 3),
            'annually' => (int) ceil($months / 12),
            default => 1,
        };

        return (float) $pledge->amount * max(1, $occurrences);
    }
}
