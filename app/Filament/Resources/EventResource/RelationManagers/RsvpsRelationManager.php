<?php

namespace App\Filament\Resources\EventResource\RelationManagers;

use App\Models\Member;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class RsvpsRelationManager extends RelationManager
{
    protected static string $relationship = 'rsvps';

    protected static ?string $title = 'RSVPs & payments';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('member_id')->label('Member')
                ->relationship('member', 'first_name')
                ->getOptionLabelFromRecordUsing(fn (Member $record) => $record->full_name)
                ->searchable(['first_name', 'last_name'])->required(),
            Forms\Components\TextInput::make('guests')->numeric()->default(0),
            Forms\Components\Select::make('status')->options([
                'confirmed' => 'Confirmed', 'pending' => 'Pending', 'cancelled' => 'Cancelled',
            ])->default('confirmed'),
            Forms\Components\TextInput::make('amount_paid')->numeric()->prefix('MK')->default(0),
            Forms\Components\TextInput::make('payment_reference'),
            Forms\Components\Textarea::make('notes')->columnSpanFull(),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('member.full_name')->label('Member'),
                Tables\Columns\TextColumn::make('guests')->badge(),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn ($state) => $state === 'confirmed' ? 'success' : 'warning'),
                Tables\Columns\TextColumn::make('amount_paid')->money('MWK'),
                Tables\Columns\TextColumn::make('created_at')->dateTime('d M Y H:i')->label('RSVP date'),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
