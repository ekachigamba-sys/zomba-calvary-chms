<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CommunicationListResource\Pages;
use App\Models\CommunicationList;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CommunicationListResource extends Resource
{
    protected static ?string $model = CommunicationList::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationGroup = 'Communication';

    protected static ?string $navigationLabel = 'Mailing lists';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
            Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
            Forms\Components\Textarea::make('description')->rows(2)->columnSpanFull(),
            Forms\Components\Toggle::make('is_public')
                ->label('Members can subscribe themselves')
                ->inline(false)
                ->default(true),
            Forms\Components\Select::make('members')
                ->relationship('members', 'first_name')
                ->getOptionLabelFromRecordUsing(fn ($record) => $record->full_name)
                ->multiple()
                ->searchable(['first_name', 'last_name'])
                ->preload()
                ->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('members_count')->counts('members')->label('Subscribers')->badge(),
                Tables\Columns\IconColumn::make('is_public')->label('Self-subscribe')->boolean(),
                Tables\Columns\TextColumn::make('description')->limit(50)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCommunicationLists::route('/'),
            'create' => Pages\CreateCommunicationList::route('/create'),
            'edit' => Pages\EditCommunicationList::route('/{record}/edit'),
        ];
    }
}
