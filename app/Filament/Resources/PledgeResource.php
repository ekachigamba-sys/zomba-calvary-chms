<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PledgeResource\Pages;
use App\Models\Fund;
use App\Models\Member;
use App\Models\Pledge;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PledgeResource extends Resource
{
    protected static ?string $model = Pledge::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationGroup = 'Giving';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('member_id')->label('Member')
                ->relationship('member', 'first_name')
                ->getOptionLabelFromRecordUsing(fn (Member $record) => $record->full_name)
                ->searchable(['first_name', 'last_name'])->required(),
            Forms\Components\Select::make('fund_id')->label('Fund')
                ->options(fn () => Fund::where('is_active', true)->pluck('name', 'id'))->required(),
            Forms\Components\TextInput::make('amount')->numeric()->prefix('MK')->required(),
            Forms\Components\Select::make('frequency')->options(Pledge::FREQUENCIES)->default('monthly')->required(),
            Forms\Components\DatePicker::make('start_date')->default(today())->required(),
            Forms\Components\DatePicker::make('end_date')->afterOrEqual('start_date'),
            Forms\Components\Textarea::make('notes')->rows(2)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('member.full_name')->label('Member')->searchable(['first_name', 'last_name']),
                Tables\Columns\TextColumn::make('fund.name')->label('Fund'),
                Tables\Columns\TextColumn::make('amount')->money('MWK'),
                Tables\Columns\TextColumn::make('frequency')->badge(),
                Tables\Columns\TextColumn::make('start_date')->date('d M Y'),
                Tables\Columns\TextColumn::make('end_date')->date('d M Y')->placeholder('Open'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('fund_id')->label('Fund')->relationship('fund', 'name'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('start_date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPledges::route('/'),
            'create' => Pages\CreatePledge::route('/create'),
            'edit' => Pages\EditPledge::route('/{record}/edit'),
        ];
    }
}
