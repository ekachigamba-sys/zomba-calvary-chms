<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ChildResource\Pages;
use App\Models\Child;
use App\Models\Member;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ChildResource extends Resource
{
    protected static ?string $model = Child::class;

    protected static ?string $navigationIcon = 'heroicon-o-face-smile';

    protected static ?string $navigationGroup = 'Children';

    protected static ?string $navigationLabel = 'Children';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('member_id')->label('Parent / guardian')
                ->relationship('parent', 'first_name')
                ->getOptionLabelFromRecordUsing(fn (Member $record) => $record->full_name)
                ->searchable(['first_name', 'last_name'])
                ->preload()
                ->required(),
            Forms\Components\TextInput::make('first_name')->required(),
            Forms\Components\TextInput::make('last_name')->required(),
            Forms\Components\DatePicker::make('date_of_birth')->required()->maxDate(today()),
            Forms\Components\Select::make('gender')->options(['male' => 'Male', 'female' => 'Female']),
            Forms\Components\TextInput::make('class_group')->placeholder('e.g. Beginners, Primary, Teens'),
            Forms\Components\Textarea::make('allergies')->rows(2)->columnSpanFull()
                ->helperText('Critical: displayed in red on the children\'s roster and check-in badge.'),
            Forms\Components\Textarea::make('medical_notes')->rows(2)->columnSpanFull(),
            Forms\Components\Textarea::make('special_needs')->rows(2)->columnSpanFull(),
            Forms\Components\Toggle::make('photo_consent')->inline(false),
            Forms\Components\Toggle::make('is_active')->default(true)->inline(false),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('full_name')->label('Child')->searchable(['first_name', 'last_name']),
                Tables\Columns\TextColumn::make('parent.full_name')->label('Parent'),
                Tables\Columns\TextColumn::make('age')->suffix(' yrs')->sortable(),
                Tables\Columns\TextColumn::make('class_group'),
                Tables\Columns\TextColumn::make('allergies')->badge()->color('danger')->placeholder('None'),
                Tables\Columns\IconColumn::make('is_active')->boolean()->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('class_group')->options(fn () => Child::query()->whereNotNull('class_group')->distinct()->pluck('class_group', 'class_group')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('last_name');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListChildren::route('/'),
            'create' => Pages\CreateChild::route('/create'),
            'edit' => Pages\EditChild::route('/{record}/edit'),
        ];
    }
}
