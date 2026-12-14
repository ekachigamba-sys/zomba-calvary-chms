<?php

namespace App\Filament\Pages;

use App\Models\Donation;
use App\Models\Pledge;
use Carbon\Carbon;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

class FinancialReport extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationGroup = 'Reports';

    protected static ?string $navigationLabel = 'Financial report';

    protected static ?string $title = 'Financial report';

    protected static ?string $slug = 'reports/financial';

    protected static ?int $navigationSort = 2;

    protected static string $view = 'filament.pages.financial-report';

    public function getViewData(): array
    {
        $from = $this->parseDate(request('from'), now()->startOfYear())->startOfDay();
        $to = $this->parseDate(request('to'), today())->endOfDay();

        if ($from->gt($to)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }

        $fromDate = $from->toDateString();
        $toDate = $to->toDateString();

        $incomeQuery = Donation::completed()->whereBetween('donated_at', [$fromDate, $toDate]);

        $totalIncome = (float) (clone $incomeQuery)->sum('amount');
        $giftCount = (clone $incomeQuery)->count();
        $averageGift = $giftCount > 0 ? $totalIncome / $giftCount : 0.0;
        $largestGift = (float) (clone $incomeQuery)->max('amount');
        $uniqueDonors = (clone $incomeQuery)->whereNotNull('member_id')->distinct()->count('member_id');
        $anonymousTotal = (float) (clone $incomeQuery)->where('is_anonymous', true)->sum('amount');

        $previousFrom = $from->copy()->subYear()->toDateString();
        $previousTo = $to->copy()->subYear()->toDateString();
        $previousIncome = (float) Donation::completed()
            ->whereBetween('donated_at', [$previousFrom, $previousTo])
            ->sum('amount');
        $incomeChange = $previousIncome > 0
            ? round((($totalIncome - $previousIncome) / $previousIncome) * 100, 1)
            : null;

        $byFund = (clone $incomeQuery)
            ->select('fund_id', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as gifts'))
            ->with('fund')
            ->groupBy('fund_id')
            ->orderByDesc('total')
            ->get()
            ->each(function ($row) use ($totalIncome) {
                $row->share = $totalIncome > 0 ? ((float) $row->total / $totalIncome) * 100 : 0.0;
            });

        $byMethod = (clone $incomeQuery)
            ->select('method', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as gifts'))
            ->groupBy('method')
            ->orderByDesc('total')
            ->get();

        $topDonors = (clone $incomeQuery)
            ->whereNotNull('member_id')
            ->select('member_id', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as gifts'))
            ->with('member:id,first_name,last_name,email')
            ->groupBy('member_id')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        $currentMonthly = (clone $incomeQuery)
            ->selectRaw("DATE_FORMAT(donated_at, '%Y-%m') as month, SUM(amount) as total, COUNT(*) as gifts")
            ->groupBy('month')
            ->pluck('total', 'month');

        $previousMonthly = Donation::completed()
            ->whereBetween('donated_at', [
                $from->copy()->subYear()->startOfMonth()->toDateString(),
                $to->copy()->subYear()->endOfMonth()->toDateString(),
            ])
            ->selectRaw("DATE_FORMAT(donated_at, '%Y-%m') as month, SUM(amount) as total")
            ->groupBy('month')
            ->pluck('total', 'month');

        $monthly = collect();
        $cursor = $from->copy()->startOfMonth();
        $lastMonth = $to->copy()->startOfMonth();

        while ($cursor->lte($lastMonth)) {
            $key = $cursor->format('Y-m');

            $monthly->push([
                'key' => $key,
                'label' => $cursor->format('M Y'),
                'total' => (float) ($currentMonthly[$key] ?? 0),
                'previous' => (float) ($previousMonthly[$cursor->copy()->subYear()->format('Y-m')] ?? 0),
            ]);

            $cursor->addMonth();
        }

        $pledges = Pledge::query()
            ->with(['member:id,first_name,last_name', 'fund:id,name,code'])
            ->where('start_date', '<=', $toDate)
            ->where(fn ($query) => $query->whereNull('end_date')->orWhere('end_date', '>=', $fromDate))
            ->orderBy('start_date')
            ->get();

        $pledgeCommitment = $pledges->sum(fn (Pledge $pledge) => $this->expectedCommitment($pledge, $from, $to));
        $pledgedFundIds = $pledges->pluck('fund_id')->unique()->values();

        $givenToPledgedFunds = $pledgedFundIds->isEmpty()
            ? 0.0
            : (float) Donation::completed()
                ->whereBetween('donated_at', [$fromDate, $toDate])
                ->whereIn('fund_id', $pledgedFundIds)
                ->sum('amount');

        $pledgeFulfilment = $pledgeCommitment > 0
            ? min(100, round(($givenToPledgedFunds / $pledgeCommitment) * 100, 1))
            : null;

        $fundPledges = $pledges
            ->groupBy('fund_id')
            ->map(function ($fundPledges) use ($from, $to, $fromDate, $toDate) {
                $expected = $fundPledges->sum(fn (Pledge $pledge) => $this->expectedCommitment($pledge, $from, $to));
                $received = (float) Donation::completed()
                    ->whereBetween('donated_at', [$fromDate, $toDate])
                    ->where('fund_id', $fundPledges->first()->fund_id)
                    ->sum('amount');

                return [
                    'fund' => $fundPledges->first()->fund,
                    'pledges' => $fundPledges->count(),
                    'expected' => $expected,
                    'received' => $received,
                    'percent' => $expected > 0 ? min(100, round(($received / $expected) * 100, 1)) : null,
                ];
            })
            ->sortByDesc('expected')
            ->values();

        return [
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'totalIncome' => $totalIncome,
            'giftCount' => $giftCount,
            'averageGift' => $averageGift,
            'largestGift' => $largestGift,
            'uniqueDonors' => $uniqueDonors,
            'anonymousTotal' => $anonymousTotal,
            'previousIncome' => $previousIncome,
            'incomeChange' => $incomeChange,
            'byFund' => $byFund,
            'byMethod' => $byMethod,
            'topDonors' => $topDonors,
            'monthly' => $monthly,
            'pledges' => $pledges,
            'pledgeCommitment' => $pledgeCommitment,
            'pledgeCount' => $pledges->count(),
            'givenToPledgedFunds' => $givenToPledgedFunds,
            'pledgeFulfilment' => $pledgeFulfilment,
            'fundPledges' => $fundPledges,
        ];
    }

    protected function parseDate(?string $value, Carbon $fallback): Carbon
    {
        if (! $value) {
            return $fallback->copy();
        }

        try {
            return Carbon::parse($value);
        } catch (\Exception) {
            return $fallback->copy();
        }
    }

    protected function expectedCommitment(Pledge $pledge, Carbon $from, Carbon $to): float
    {
        $start = $pledge->start_date->lt($from) ? $from->copy() : $pledge->start_date->copy();
        $end = $pledge->end_date && $pledge->end_date->lt($to) ? $pledge->end_date->copy() : $to->copy();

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
