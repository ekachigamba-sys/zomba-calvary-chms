<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\FinancialReport;
use App\Filament\Pages\Reports;
use App\Models\CheckIn;
use App\Models\Donation;
use App\Models\Event;
use App\Models\Member;
use App\Models\Pledge;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ChurchStats extends StatsOverviewWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $givingThisMonth = (float) Donation::completed()
            ->whereYear('donated_at', now()->year)
            ->whereMonth('donated_at', now()->month)
            ->sum('amount');

        $givingLastMonth = (float) Donation::completed()
            ->whereYear('donated_at', now()->subMonth()->year)
            ->whereMonth('donated_at', now()->subMonth()->month)
            ->sum('amount');

        $change = $givingLastMonth > 0
            ? round((($givingThisMonth - $givingLastMonth) / $givingLastMonth) * 100, 1)
            : null;

        $givingYearToDate = (float) Donation::completed()
            ->whereYear('donated_at', now()->year)
            ->sum('amount');

        $giftsYearToDate = Donation::completed()
            ->whereYear('donated_at', now()->year)
            ->count();

        $activePledges = Pledge::query()
            ->where('start_date', '<=', today())
            ->where(fn ($query) => $query->whereNull('end_date')->orWhere('end_date', '>=', today()))
            ->get();

        $checkedIn = CheckIn::whereDate('service_date', today())->whereNull('checked_out_at')->count();

        return [
            Stat::make('Active members', Member::active()->count())
                ->description(Member::where('membership_status', 'visitor')->count().' visitors to follow up')
                ->descriptionIcon('heroicon-m-user-plus')
                ->color('primary'),
            Stat::make('Giving this month', 'MK '.number_format($givingThisMonth, 2))
                ->description($change === null ? 'No giving last month' : ($change >= 0 ? "+{$change}% vs last month" : "{$change}% vs last month"))
                ->descriptionIcon($change !== null && $change < 0 ? 'heroicon-m-arrow-trending-down' : 'heroicon-m-arrow-trending-up')
                ->color($change !== null && $change < 0 ? 'danger' : 'success')
                ->url(FinancialReport::getUrl()),
            Stat::make('Giving year to date', 'MK '.number_format($givingYearToDate, 2))
                ->description($giftsYearToDate > 0
                    ? $giftsYearToDate.' gifts · avg MK '.number_format($givingYearToDate / $giftsYearToDate, 2)
                    : 'No gifts recorded yet')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success')
                ->url(FinancialReport::getUrl()),
            Stat::make('Pledges on record', 'MK '.number_format((float) $activePledges->sum('amount'), 2))
                ->description($activePledges->count().' active pledge'.($activePledges->count() === 1 ? '' : 's'))
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color('warning')
                ->url(FinancialReport::getUrl()),
            Stat::make('Upcoming events', Event::upcoming()->count())
                ->description(Event::upcoming()->where('requires_rsvp', true)->count().' taking RSVPs')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('warning')
                ->url(Reports::getUrl()),
            Stat::make('Children checked in', $checkedIn)
                ->description('Currently in children\'s ministry')
                ->descriptionIcon('heroicon-m-face-smile')
                ->color('info'),
        ];
    }
}
