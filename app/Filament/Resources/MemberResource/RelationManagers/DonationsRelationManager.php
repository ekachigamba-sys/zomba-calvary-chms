<?php

namespace App\Filament\Resources\MemberResource\RelationManagers;

use App\Models\Donation;
use App\Models\Fund;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class DonationsRelationManager extends RelationManager
{
    protected static string $relationship = 'donations';

    protected static ?string $title = 'Giving history';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('fund_id')->label('Fund')
                ->options(fn () => Fund::where('is_active', true)->pluck('name', 'id'))
                ->required(),
            Forms\Components\TextInput::make('amount')->numeric()->prefix('MK')->required(),
            Forms\Components\Select::make('method')->options(Donation::METHODS)->default('cash')->required(),
            Forms\Components\DatePicker::make('donated_at')->default(today())->required(),
            Forms\Components\TextInput::make('reference')->maxLength(100),
            Forms\Components\Textarea::make('notes')->rows(2)->columnSpanFull(),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('donated_at')->date('d M Y')->sortable(),
                Tables\Columns\TextColumn::make('fund.name')->label('Fund'),
                Tables\Columns\TextColumn::make('amount')->money('MWK')->sortable(),
                Tables\Columns\TextColumn::make('method')->badge()->formatStateUsing(fn ($state) => Donation::METHODS[$state] ?? $state),
                Tables\Columns\TextColumn::make('reference')->toggleable(),
            ])
            ->headerActions([Tables\Actions\CreateAction::make()->mutateDataUsing(function (array $data) {
                $data['recorded_by'] = auth()->id();

                return $data;
            })])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
