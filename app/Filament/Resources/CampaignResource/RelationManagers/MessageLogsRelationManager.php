<?php

namespace App\Filament\Resources\CampaignResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class MessageLogsRelationManager extends RelationManager
{
    protected static string $relationship = 'logs';

    protected static ?string $title = 'Delivery log';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('recipient'),
                Tables\Columns\TextColumn::make('channel')->badge(),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn ($state) => $state === 'sent' ? 'success' : 'danger'),
                Tables\Columns\TextColumn::make('sent_at')->dateTime('d M Y H:i'),
                Tables\Columns\TextColumn::make('error')->limit(40)->toggleable(),
            ])
            ->actions([]);
    }
}
