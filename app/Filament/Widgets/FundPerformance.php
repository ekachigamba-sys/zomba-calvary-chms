<?php

namespace App\Filament\Widgets;

use App\Models\Fund;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class FundPerformance extends TableWidget
{
    protected static bool $isLazy = false;

    protected static ?string $heading = 'Fund performance (year to date)';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $yearStart = now()->startOfYear()->toDateString();
        $yearEnd = today()->toDateString();

        return $table
            ->query(
                Fund::query()
                    ->withSum([
                        'donations as ytd_total' => fn ($query) => $query
                            ->where('status', 'completed')
                            ->whereBetween('donated_at', [$yearStart, $yearEnd]),
                    ], 'amount')
                    ->withCount([
                        'donations as ytd_gifts' => fn ($query) => $query
                            ->where('status', 'completed')
                            ->whereBetween('donated_at', [$yearStart, $yearEnd]),
                    ])
                    ->orderByDesc('ytd_total')
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Fund')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('code')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('ytd_gifts')
                    ->label('Gifts')
                    ->numeric()
                    ->alignEnd(),
                Tables\Columns\TextColumn::make('ytd_total')
                    ->label('Given this year')
                    ->money('MWK')
                    ->alignEnd()
                    ->weight('bold')
                    ->placeholder('MK 0.00'),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
            ])
            ->paginated(false)
            ->defaultSort('ytd_total', 'desc');
    }
}
