<?php

namespace App\Filament\Widgets;

use App\Models\Donation;
use Filament\Widgets\ChartWidget;

class GivingChart extends ChartWidget
{
    protected static bool $isLazy = false;

    protected static ?string $heading = 'Giving trend — last 8 months vs previous year';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $labels = [];
        $current = [];
        $previous = [];

        for ($i = 7; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $labels[] = $month->format('M Y');

            $current[] = (float) Donation::completed()
                ->whereYear('donated_at', $month->year)
                ->whereMonth('donated_at', $month->month)
                ->sum('amount');

            $previous[] = (float) Donation::completed()
                ->whereYear('donated_at', $month->copy()->subYear()->year)
                ->whereMonth('donated_at', $month->copy()->subYear()->month)
                ->sum('amount');
        }

        return [
            'datasets' => [
                [
                    'label' => 'This year (MWK)',
                    'data' => $current,
                    'backgroundColor' => 'rgba(11, 31, 58, 0.8)',
                    'borderColor' => '#0b1f3a',
                    'borderWidth' => 2,
                    'borderRadius' => 6,
                ],
                [
                    'label' => 'Previous year (MWK)',
                    'data' => $previous,
                    'backgroundColor' => 'rgba(201, 162, 39, 0.55)',
                    'borderColor' => '#c9a227',
                    'borderWidth' => 2,
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['display' => true, 'position' => 'bottom']],
            'scales' => [
                'y' => ['beginAtZero' => true, 'ticks' => ['callback' => null]],
            ],
        ];
    }
}
