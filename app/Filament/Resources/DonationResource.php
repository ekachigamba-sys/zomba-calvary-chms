<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DonationResource\Pages;
use App\Models\Donation;
use App\Models\Fund;
use App\Models\Household;
use App\Models\Member;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DonationResource extends Resource
{
    protected static ?string $model = Donation::class;

    protected static ?string $navigationIcon = 'heroicon-o-hand-raised';

    protected static ?string $navigationGroup = 'Giving';

    protected static ?string $modelLabel = 'Donation';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Gift details')->schema([
                Forms\Components\Select::make('member_id')->label('Member')
                    ->relationship('member', 'first_name')
                    ->getOptionLabelFromRecordUsing(fn (Member $record) => $record->full_name)
                    ->searchable(['first_name', 'last_name'])
                    ->preload(),
                Forms\Components\Select::make('household_id')->label('Household (optional)')
                    ->options(fn () => Household::orderBy('name')->pluck('name', 'id'))
                    ->searchable(),
                Forms\Components\Select::make('fund_id')->label('Fund')
                    ->options(fn () => Fund::where('is_active', true)->pluck('name', 'id'))
                    ->default(fn () => Fund::where('is_active', true)->value('id'))
                    ->required(),
                Forms\Components\TextInput::make('amount')->numeric()->prefix('MK')->required()->minValue(1),
                Forms\Components\Select::make('method')->options(Donation::METHODS)->default('cash')->required(),
                Forms\Components\DatePicker::make('donated_at')->default(today())->required(),
                Forms\Components\TextInput::make('reference')->maxLength(100),
                Forms\Components\Select::make('status')->options([
                    'completed' => 'Completed', 'pending' => 'Pending', 'failed' => 'Failed', 'refunded' => 'Refunded',
                ])->default('completed')->required(),
                Forms\Components\Toggle::make('is_anonymous')->inline(false),
                Forms\Components\Textarea::make('notes')->rows(2)->columnSpanFull(),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('donated_at')->date('d M Y')->sortable(),
                Tables\Columns\TextColumn::make('member.full_name')->label('Member')->placeholder('Anonymous')->searchable(['first_name', 'last_name']),
                Tables\Columns\TextColumn::make('fund.name')->label('Fund')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('amount')->money('MWK')->sortable()->weight('bold'),
                Tables\Columns\TextColumn::make('method')->badge()->formatStateUsing(fn ($state) => Donation::METHODS[$state] ?? $state),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn ($state) => $state === 'completed' ? 'success' : 'warning'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('fund_id')->label('Fund')->relationship('fund', 'name'),
                Tables\Filters\SelectFilter::make('method')->options(Donation::METHODS),
                Tables\Filters\Filter::make('donated_at')
                    ->form([
                        Forms\Components\DatePicker::make('from'),
                        Forms\Components\DatePicker::make('until'),
                    ])
                    ->query(fn ($query, array $data) => $query
                        ->when($data['from'], fn ($q, $date) => $q->whereDate('donated_at', '>=', $date))
                        ->when($data['until'], fn ($q, $date) => $q->whereDate('donated_at', '<=', $date))),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('donated_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDonations::route('/'),
            'create' => Pages\CreateDonation::route('/create'),
            'edit' => Pages\EditDonation::route('/{record}/edit'),
        ];
    }
}
