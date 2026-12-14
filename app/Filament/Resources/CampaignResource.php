<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CampaignResource\Pages;
use App\Filament\Resources\CampaignResource\RelationManagers;
use App\Models\Campaign;
use App\Services\CampaignSender;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CampaignResource extends Resource
{
    protected static ?string $model = Campaign::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    protected static ?string $navigationGroup = 'Communication';

    protected static ?string $navigationLabel = 'Email & SMS campaigns';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Campaign')->schema([
                Forms\Components\TextInput::make('name')->required()->maxLength(255),
                Forms\Components\Select::make('channel')
                    ->options(Campaign::CHANNELS)
                    ->default('email')
                    ->live()
                    ->required(),
                Forms\Components\Select::make('communication_list_id')
                    ->label('Send to list')
                    ->relationship('list', 'name')
                    ->placeholder('All active members')
                    ->searchable()
                    ->preload(),
                Forms\Components\TextInput::make('subject')
                    ->visible(fn (Forms\Get $get) => $get('channel') === 'email')
                    ->maxLength(255)
                    ->columnSpan(2),
                Forms\Components\Textarea::make('body')
                    ->required()
                    ->rows(10)
                    ->columnSpanFull()
                    ->helperText('SMS messages are best kept under 160 characters.'),
                Forms\Components\Select::make('status')->options(Campaign::STATUSES)->default('draft')->required(),
                Forms\Components\DateTimePicker::make('scheduled_at')
                    ->helperText('Leave blank to send manually. Scheduled campaigns are sent automatically by the scheduler.'),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->description(fn (Campaign $record) => str($record->body)->limit(60)),
                Tables\Columns\TextColumn::make('channel')->badge()->color(fn ($state) => $state === 'email' ? 'info' : 'success'),
                Tables\Columns\TextColumn::make('list.name')->label('List')->placeholder('All active members'),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn ($state) => match ($state) {
                    'sent' => 'success', 'scheduled' => 'warning', 'failed' => 'danger', default => 'gray',
                }),
                Tables\Columns\TextColumn::make('recipients_count')->label('Sent to')->badge(),
                Tables\Columns\TextColumn::make('sent_at')->dateTime('d M Y H:i')->placeholder('—'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('channel')->options(Campaign::CHANNELS),
                Tables\Filters\SelectFilter::make('status')->options(Campaign::STATUSES),
            ])
            ->actions([
                Tables\Actions\Action::make('send')
                    ->label('Send now')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalDescription('This will immediately deliver the campaign to every recipient on the selected list.')
                    ->visible(fn (Campaign $record) => in_array($record->status, ['draft', 'scheduled', 'failed']))
                    ->action(function (Campaign $record) {
                        $count = app(CampaignSender::class)->send($record);
                        Notification::make()
                            ->title('Campaign sent')
                            ->body("Delivered to {$count} recipient(s).")
                            ->success()
                            ->send();
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [RelationManagers\MessageLogsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCampaigns::route('/'),
            'create' => Pages\CreateCampaign::route('/create'),
            'edit' => Pages\EditCampaign::route('/{record}/edit'),
        ];
    }
}
