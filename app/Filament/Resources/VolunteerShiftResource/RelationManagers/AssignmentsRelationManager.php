<?php

namespace App\Filament\Resources\VolunteerShiftResource\RelationManagers;

use App\Models\Member;
use App\Services\VolunteerNotifier;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class AssignmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'assignments';

    protected static ?string $title = 'Volunteer roster';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('member_id')->label('Volunteer')
                ->relationship('member', 'first_name')
                ->getOptionLabelFromRecordUsing(fn (Member $record) => $record->full_name)
                ->searchable(['first_name', 'last_name'])
                ->required(),
            Forms\Components\Select::make('status')->options([
                'pending' => 'Pending', 'accepted' => 'Accepted', 'declined' => 'Declined',
            ])->default('pending')->required(),
            Forms\Components\TextInput::make('hours_logged')->numeric()->suffix('hrs'),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('member.full_name')->label('Volunteer')->searchable(['first_name', 'last_name']),
                Tables\Columns\TextColumn::make('member.phone')->label('Phone'),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn ($state) => match ($state) {
                    'accepted' => 'success', 'declined' => 'danger', default => 'warning',
                }),
                Tables\Columns\TextColumn::make('hours_logged')->suffix(' hrs')->placeholder('—'),
                Tables\Columns\TextColumn::make('reminder_sent_at')->dateTime('d M Y H:i')->label('Reminded')->placeholder('No'),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([
                Tables\Actions\Action::make('remind')
                    ->label('Send reminder')
                    ->icon('heroicon-o-bell')
                    ->color('warning')
                    ->visible(fn ($record) => $record->status !== 'declined')
                    ->action(function ($record) {
                        app(VolunteerNotifier::class)->remind($record);
                        Notification::make()->title('Reminder sent')->success()->send();
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
