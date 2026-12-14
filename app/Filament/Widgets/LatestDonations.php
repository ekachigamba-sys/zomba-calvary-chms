<?php

namespace App\Filament\Widgets;

use App\Models\Donation;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestDonations extends TableWidget
{
    protected static bool $isLazy = false;

    protected static ?string $heading = 'Latest giving';

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(Donation::completed()->latest('donated_at')->limit(8))
            ->columns([
                Tables\Columns\TextColumn::make('donated_at')->date('d M Y')->label('Date'),
                Tables\Columns\TextColumn::make('member.full_name')->label('Member')->placeholder('Anonymous'),
                Tables\Columns\TextColumn::make('fund.name')->label('Fund')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('method')->badge(),
                Tables\Columns\TextColumn::make('amount')->money('MWK')->weight('bold'),
            ]);
    }
}
