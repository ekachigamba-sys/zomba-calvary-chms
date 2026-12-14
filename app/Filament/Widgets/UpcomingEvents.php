<?php

namespace App\Filament\Widgets;

use App\Models\Event;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class UpcomingEvents extends TableWidget
{
    protected static bool $isLazy = false;

    protected static ?string $heading = 'Upcoming events';

    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(Event::query()->upcoming()->limit(8))
            ->columns([
                Tables\Columns\TextColumn::make('starts_at')
                    ->label('When')
                    ->dateTime('D d M, H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('location')
                    ->placeholder('—')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->formatStateUsing(fn ($state) => Event::CATEGORIES[$state] ?? $state)
                    ->color('gray'),
                Tables\Columns\IconColumn::make('requires_rsvp')
                    ->label('RSVP')
                    ->boolean(),
                Tables\Columns\TextColumn::make('rsvp_count')
                    ->label('Attending')
                    ->numeric()
                    ->alignEnd(),
            ])
            ->paginated(false)
            ->defaultSort('starts_at');
    }
}
