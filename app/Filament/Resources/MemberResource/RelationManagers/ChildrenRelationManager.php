<?php

namespace App\Filament\Resources\MemberResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ChildrenRelationManager extends RelationManager
{
    protected static string $relationship = 'children';

    protected static ?string $title = 'Children';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('first_name')->required(),
            Forms\Components\TextInput::make('last_name')->required(),
            Forms\Components\DatePicker::make('date_of_birth')->required()->maxDate(today()),
            Forms\Components\Select::make('gender')->options(['male' => 'Male', 'female' => 'Female']),
            Forms\Components\TextInput::make('class_group')->placeholder('e.g. Beginners, Teens'),
            Forms\Components\Textarea::make('allergies')->rows(2)->columnSpanFull()->helperText('Shown in red on the check-in roster.'),
            Forms\Components\Textarea::make('medical_notes')->rows(2)->columnSpanFull(),
            Forms\Components\Textarea::make('special_needs')->rows(2)->columnSpanFull(),
            Forms\Components\Toggle::make('photo_consent')->inline(false),
            Forms\Components\Toggle::make('is_active')->default(true)->inline(false),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('full_name')->label('Child'),
                Tables\Columns\TextColumn::make('age')->suffix(' yrs'),
                Tables\Columns\TextColumn::make('class_group'),
                Tables\Columns\TextColumn::make('allergies')->badge()->color('danger')->placeholder('None'),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
