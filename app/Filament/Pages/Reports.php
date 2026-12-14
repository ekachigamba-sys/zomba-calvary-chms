<?php

namespace App\Filament\Pages;

use App\Models\CheckIn;
use App\Models\Donation;
use App\Models\Event;
use App\Models\Household;
use App\Models\Member;
use App\Models\Pledge;
use App\Models\ShiftAssignment;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

class Reports extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar-square';

    protected static ?string $navigationGroup = 'Reports';

    protected static ?string $title = 'Reports & statements';

    protected static ?string $navigationLabel = 'Reports & statements';

    protected static string $view = 'filament.pages.reports';

    public function getViewData(): array
    {
        $from = request('from', now()->startOfYear()->toDateString());
        $to = request('to', today()->toDateString());
        $year = (int) request('statement_year', now()->year);

        $givingQuery = Donation::completed()->whereBetween('donated_at', [$from, $to]);

        $byFund = (clone $givingQuery)
            ->select('fund_id', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as gifts'))
            ->with('fund')
            ->groupBy('fund_id')
            ->orderByDesc('total')
            ->get();

        $byMethod = (clone $givingQuery)
            ->select('method', DB::raw('SUM(amount) as total'))
            ->groupBy('method')
            ->orderByDesc('total')
            ->get();

        $monthly = (clone $givingQuery)
            ->select(DB::raw("DATE_FORMAT(donated_at, '%Y-%m') as month"), DB::raw('SUM(amount) as total'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $membersByStatus = Member::query()
            ->select('membership_status', DB::raw('COUNT(*) as total'))
            ->groupBy('membership_status')
            ->pluck('total', 'membership_status');

        $volunteerHours = ShiftAssignment::query()
            ->select('member_id', DB::raw('SUM(hours_logged) as hours'), DB::raw('COUNT(*) as shifts'))
            ->whereNotNull('hours_logged')
            ->with('member')
            ->groupBy('member_id')
            ->orderByDesc('hours')
            ->limit(15)
            ->get();

        $statements = Member::query()
            ->whereHas('donations', fn ($q) => $q->where('status', 'completed')->whereYear('donated_at', $year))
            ->withSum(['donations as year_total' => fn ($q) => $q->where('status', 'completed')->whereYear('donated_at', $year)], 'amount')
            ->orderBy('last_name')
            ->get();

        return [
            'from' => $from,
            'to' => $to,
            'year' => $year,
            'totalGiving' => (clone $givingQuery)->sum('amount'),
            'giftCount' => (clone $givingQuery)->count(),
            'byFund' => $byFund,
            'byMethod' => $byMethod,
            'monthly' => $monthly,
            'membersByStatus' => $membersByStatus,
            'households' => Household::count(),
            'newMembers' => Member::whereBetween('created_at', [$from.' 00:00:00', $to.' 23:59:59'])->count(),
            'pledged' => Pledge::where('start_date', '<=', $to)->where(fn ($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', $from))->sum('amount'),
            'pledgeCount' => Pledge::count(),
            'volunteerHours' => $volunteerHours,
            'totalVolunteerHours' => ShiftAssignment::sum('hours_logged'),
            'checkedInToday' => CheckIn::whereDate('service_date', today())->count(),
            'allergyCount' => CheckIn::whereDate('service_date', today())->whereHas('child', fn ($q) => $q->whereNotNull('allergies'))->count(),
            'upcomingEvents' => Event::upcoming()->limit(5)->get(),
            'statements' => $statements,
        ];
    }
}
