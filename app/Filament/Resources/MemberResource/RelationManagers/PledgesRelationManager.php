<?php

namespace App\Filament\Resources\MemberResource\RelationManagers;

use App\Models\Pledge;
use App\Models\Fund;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class PledgesRelationManager extends RelationManager
{
    protected static string $relationship = 'pledges';

    protected static ?string $title = 'Pledges';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('fund_id')->label('Fund')
                ->options(fn () => Fund::where('is_active', true)->pluck('name', 'id'))->required(),
            Forms\Components\TextInput::make('amount')->numeric()->prefix('MK')->required(),
            Forms\Components\Select::make('frequency')->options(Pledge::FREQUENCIES)->default('monthly')->required(),
            Forms\Components\DatePicker::make('start_date')->default(today())->required(),
            Forms\Components\DatePicker::make('end_date'),
            Forms\Components\Textarea::make('notes')->columnSpanFull(),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('fund.name')->label('Fund'),
                Tables\Columns\TextColumn::make('amount')->money('MWK'),
                Tables\Columns\TextColumn::make('frequency')->badge(),
                Tables\Columns\TextColumn::make('start_date')->date('d M Y'),
                Tables\Columns\TextColumn::make('end_date')->date('d M Y')->placeholder('Open-ended'),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
