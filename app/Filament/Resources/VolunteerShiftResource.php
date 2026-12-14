<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VolunteerShiftResource\Pages;
use App\Filament\Resources\VolunteerShiftResource\RelationManagers;
use App\Models\VolunteerShift;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VolunteerShiftResource extends Resource
{
    protected static ?string $model = VolunteerShift::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Volunteers';

    protected static ?string $navigationLabel = 'Rota & shifts';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('ministry_id')->label('Ministry')
                ->relationship('ministry', 'name')->required()->searchable()->preload(),
            Forms\Components\TextInput::make('title')->required(),
            Forms\Components\DateTimePicker::make('starts_at')->required()->seconds(false),
            Forms\Components\DateTimePicker::make('ends_at')->required()->after('starts_at')->seconds(false),
            Forms\Components\TextInput::make('slots')->numeric()->default(1)->required(),
            Forms\Components\TextInput::make('location'),
            Forms\Components\Select::make('status')->options([
                'open' => 'Open', 'filled' => 'Filled', 'cancelled' => 'Cancelled',
            ])->default('open')->required(),
            Forms\Components\Textarea::make('notes')->rows(2)->columnSpanFull(),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable()->description(fn (VolunteerShift $record) => $record->ministry?->name),
                Tables\Columns\TextColumn::make('starts_at')->dateTime('D, d M Y H:i')->sortable(),
                Tables\Columns\TextColumn::make('slots')->label('Slots')->badge(),
                Tables\Columns\TextColumn::make('filled_slots')->label('Confirmed')->badge()->color('success'),
                Tables\Columns\TextColumn::make('open_slots')->label('Open')->badge()->color(fn ($state) => $state > 0 ? 'warning' : 'gray'),
                Tables\Columns\TextColumn::make('status')->badge(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('ministry_id')->label('Ministry')->relationship('ministry', 'name'),
                Tables\Filters\Filter::make('upcoming')->label('Upcoming')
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
        return [RelationManagers\AssignmentsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVolunteerShifts::route('/'),
            'create' => Pages\CreateVolunteerShift::route('/create'),
            'edit' => Pages\EditVolunteerShift::route('/{record}/edit'),
        ];
    }
}
