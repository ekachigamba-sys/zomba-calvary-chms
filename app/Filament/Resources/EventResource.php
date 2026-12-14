<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EventResource\Pages;
use App\Filament\Resources\EventResource\RelationManagers;
use App\Models\Event;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Events & Facilities';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Event details')->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
                Forms\Components\Select::make('category')->options(Event::CATEGORIES)->default('service')->required(),
                Forms\Components\Textarea::make('description')->rows(4)->columnSpanFull(),
                Forms\Components\DateTimePicker::make('starts_at')->required()->seconds(false),
                Forms\Components\DateTimePicker::make('ends_at')->required()->after('starts_at')->seconds(false),
                Forms\Components\TextInput::make('location')->maxLength(255),
                Forms\Components\Select::make('room_id')->label('Room / venue')
                    ->relationship('room', 'name')
                    ->searchable()
                    ->preload(),
            ])->columns(3),

            Forms\Components\Section::make('Registration & visibility')->schema([
                Forms\Components\Toggle::make('is_public')->label('Show on public calendar')->default(true)->inline(false),
                Forms\Components\Toggle::make('requires_rsvp')->label('Requires RSVP')->default(false)->live()->inline(false),
                Forms\Components\TextInput::make('fee')->numeric()->prefix('MK')->default(0)->visible(fn (Forms\Get $get) => $get('requires_rsvp')),
                Forms\Components\TextInput::make('capacity')->numeric()->visible(fn (Forms\Get $get) => $get('requires_rsvp')),
            ])->columns(4),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable()->description(fn (Event $record) => $record->location),
                Tables\Columns\TextColumn::make('starts_at')->dateTime('D, d M Y H:i')->sortable(),
                Tables\Columns\TextColumn::make('category')->badge()->formatStateUsing(fn ($state) => Event::CATEGORIES[$state] ?? $state),
                Tables\Columns\IconColumn::make('is_public')->label('Public')->boolean(),
                Tables\Columns\TextColumn::make('rsvp_count')->label('RSVPs')->badge()->color('info'),
                Tables\Columns\TextColumn::make('fee')->money('MWK'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')->options(Event::CATEGORIES),
                Tables\Filters\TernaryFilter::make('is_public')->label('Public'),
                Tables\Filters\Filter::make('upcoming')->label('Upcoming only')
                    ->query(fn ($query) => $query->where('starts_at', '>=', now())),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('starts_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [RelationManagers\RsvpsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEvents::route('/'),
            'create' => Pages\CreateEvent::route('/create'),
            'edit' => Pages\EditEvent::route('/{record}/edit'),
        ];
    }
}
