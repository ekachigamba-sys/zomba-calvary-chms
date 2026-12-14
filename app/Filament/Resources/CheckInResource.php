<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CheckInResource\Pages;
use App\Models\CheckIn;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CheckInResource extends Resource
{
    protected static ?string $model = CheckIn::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationGroup = 'Children';

    protected static ?string $navigationLabel = 'Check-in history';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('service_date')->date('D, d M Y')->sortable(),
                Tables\Columns\TextColumn::make('child.full_name')->label('Child')->searchable(['first_name', 'last_name']),
                Tables\Columns\TextColumn::make('child.parent.full_name')->label('Parent'),
                Tables\Columns\TextColumn::make('security_code')->badge()->color('warning'),
                Tables\Columns\TextColumn::make('checked_in_at')->dateTime('H:i')->label('In'),
                Tables\Columns\TextColumn::make('checked_out_at')->dateTime('H:i')->label('Out')->placeholder('Still checked in'),
                Tables\Columns\IconColumn::make('badge_printed')->label('Badge')->boolean(),
            ])
            ->filters([
                Tables\Filters\Filter::make('service_date')
                    ->form([\Filament\Forms\Components\DatePicker::make('date')])
                    ->query(fn ($query, array $data) => $query->when($data['date'], fn ($q, $date) => $q->whereDate('service_date', $date))),
                Tables\Filters\Filter::make('checked_in')->label('Still checked in')
                    ->query(fn ($query) => $query->whereNull('checked_out_at')),
            ])
            ->actions([
                Tables\Actions\Action::make('checkout')
                    ->label('Check out')
                    ->icon('heroicon-o-arrow-right-on-rectangle')
                    ->color('warning')
                    ->visible(fn (CheckIn $record) => $record->checked_out_at === null)
                    ->requiresConfirmation()
                    ->action(fn (CheckIn $record) => $record->update([
                        'checked_out_at' => now(),
                        'checked_out_by' => auth()->id(),
                    ])),
                Tables\Actions\Action::make('badge')
                    ->label('Reprint badge')
                    ->icon('heroicon-o-printer')
                    ->url(fn (CheckIn $record) => route('kiosk.badge', $record))
                    ->openUrlInNewTab(),
            ])
            ->defaultSort('checked_in_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ListCheckIns::route('/')];
    }
}
