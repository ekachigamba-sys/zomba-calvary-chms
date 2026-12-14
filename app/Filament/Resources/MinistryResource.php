<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MinistryResource\Pages;
use App\Models\Member;
use App\Models\Ministry;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MinistryResource extends Resource
{
    protected static ?string $model = Ministry::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';

    protected static ?string $navigationGroup = 'Volunteers';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required(),
            Forms\Components\Select::make('leader_id')->label('Ministry leader')
                ->relationship('leader', 'first_name')
                ->getOptionLabelFromRecordUsing(fn (Member $record) => $record->full_name)
                ->searchable(['first_name', 'last_name'])
                ->preload(),
            Forms\Components\Select::make('meeting_day')->options([
                'Sunday' => 'Sunday', 'Monday' => 'Monday', 'Tuesday' => 'Tuesday',
                'Wednesday' => 'Wednesday', 'Thursday' => 'Thursday', 'Friday' => 'Friday', 'Saturday' => 'Saturday',
            ]),
            Forms\Components\TextInput::make('meeting_time')->placeholder('e.g. 14:00'),
            Forms\Components\Textarea::make('description')->rows(3)->columnSpanFull(),
            Forms\Components\Toggle::make('is_active')->default(true)->inline(false),
            Forms\Components\Select::make('members')->label('Ministry members')
                ->relationship('members', 'first_name')
                ->getOptionLabelFromRecordUsing(fn (Member $record) => $record->full_name)
                ->multiple()
                ->searchable(['first_name', 'last_name'])
                ->preload()
                ->columnSpanFull(),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('leader.full_name')->label('Leader')->placeholder('Unassigned'),
                Tables\Columns\TextColumn::make('members_count')->counts('members')->label('Members')->badge(),
                Tables\Columns\TextColumn::make('shifts_count')->counts('shifts')->label('Shifts')->badge(),
                Tables\Columns\TextColumn::make('meeting_day'),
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
            'index' => Pages\ListMinistries::route('/'),
            'create' => Pages\CreateMinistry::route('/create'),
            'edit' => Pages\EditMinistry::route('/{record}/edit'),
        ];
    }
}
