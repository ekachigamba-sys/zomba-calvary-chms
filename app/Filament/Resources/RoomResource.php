<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoomResource\Pages;
use App\Models\Room;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RoomResource extends Resource
{
    protected static ?string $model = Room::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-library';

    protected static ?string $navigationGroup = 'Events & Facilities';

    protected static ?string $navigationLabel = 'Rooms & resources';

    public const RESOURCES = [
        'projector' => 'Projector',
        'sound_system' => 'Sound system',
        'microphones' => 'Microphones',
        'chairs' => 'Extra chairs',
        'tables' => 'Tables',
        'piano' => 'Piano / keyboard',
        'livestream' => 'Livestream kit',
    ];

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required(),
            Forms\Components\TextInput::make('capacity')->numeric(),
            Forms\Components\CheckboxList::make('resources')->options(self::RESOURCES)->columns(3)->columnSpanFull(),
            Forms\Components\Textarea::make('notes')->rows(2)->columnSpanFull(),
            Forms\Components\Toggle::make('is_active')->default(true)->inline(false),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('capacity')->suffix(' seats'),
                Tables\Columns\TextColumn::make('resources')
                    ->formatStateUsing(fn ($state) => collect($state ?? [])->map(fn ($r) => self::RESOURCES[$r] ?? $r)->join(', '))
                    ->wrap()
                    ->toggleable(),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRooms::route('/'),
            'create' => Pages\CreateRoom::route('/create'),
            'edit' => Pages\EditRoom::route('/{record}/edit'),
        ];
    }
}
