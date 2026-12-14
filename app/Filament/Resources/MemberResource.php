<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MemberResource\Pages;
use App\Filament\Resources\MemberResource\RelationManagers;
use App\Models\Household;
use App\Models\Member;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;

class MemberResource extends Resource
{
    protected static ?string $model = Member::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'People';

    protected static ?string $recordTitleAttribute = 'full_name';

    /**
     * `full_name` is an accessor, so global search must target real columns.
     *
     * @return array<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['first_name', 'last_name', 'email', 'phone'];
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Personal information')->schema([
                Forms\Components\TextInput::make('first_name')->required()->maxLength(100),
                Forms\Components\TextInput::make('last_name')->required()->maxLength(100),
                Forms\Components\Select::make('gender')->options(['male' => 'Male', 'female' => 'Female']),
                Forms\Components\DatePicker::make('date_of_birth')->maxDate(now()),
                Forms\Components\Select::make('marital_status')->options([
                    'single' => 'Single', 'married' => 'Married', 'widowed' => 'Widowed', 'divorced' => 'Divorced',
                ]),
                Forms\Components\TextInput::make('occupation')->maxLength(150),
            ])->columns(3),

            Forms\Components\Section::make('Contact & household')->schema([
                Forms\Components\TextInput::make('email')->email()->maxLength(255),
                Forms\Components\TextInput::make('phone')->tel()->maxLength(50),
                Forms\Components\Select::make('household_id')
                    ->label('Household')
                    ->relationship('household', 'name')
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        Forms\Components\TextInput::make('name')->required(),
                        Forms\Components\TextInput::make('phone'),
                    ]),
                Forms\Components\TextInput::make('address')->maxLength(255)->columnSpan(2),
                Forms\Components\TextInput::make('city')->default('Zomba')->maxLength(100),
                Forms\Components\TextInput::make('emergency_contact_name')->maxLength(150),
                Forms\Components\TextInput::make('emergency_contact_phone')->tel()->maxLength(50),
            ])->columns(3),

            Forms\Components\Section::make('Church membership')->schema([
                Forms\Components\Select::make('membership_status')
                    ->options(Member::STATUSES)
                    ->default('attendee')
                    ->required()
                    ->native(false),
                Forms\Components\DatePicker::make('joined_at'),
                Forms\Components\DatePicker::make('baptized_at'),
                Forms\Components\Toggle::make('is_first_time_visitor')
                    ->label('First-time visitor')
                    ->helperText('Turning this on sends the automated welcome email.')
                    ->inline(false),
                Forms\Components\Textarea::make('notes')->rows(3)->columnSpanFull(),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Member')
                    ->description(fn (Member $record) => $record->email)
                    ->searchable(['first_name', 'last_name', 'email'])
                    ->sortable(['last_name', 'first_name']),
                Tables\Columns\TextColumn::make('phone')->searchable()->toggleable(),
                Tables\Columns\TextColumn::make('household.name')->label('Household')->toggleable(),
                Tables\Columns\TextColumn::make('membership_status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => Member::STATUSES[$state] ?? ucfirst($state))
                    ->color(fn ($state) => match ($state) {
                        'member' => 'success',
                        'attendee' => 'info',
                        'visitor' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\IconColumn::make('is_first_time_visitor')->label('New')->boolean()->toggleable(),
                Tables\Columns\TextColumn::make('joined_at')->date('d M Y')->sortable()->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('membership_status')->options(Member::STATUSES),
                Tables\Filters\SelectFilter::make('household_id')->label('Household')
                    ->options(fn () => Household::orderBy('name')->pluck('name', 'id')),
                Tables\Filters\TernaryFilter::make('is_first_time_visitor')->label('First-time visitors'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('statement')
                    ->label('Giving statement')
                    ->icon('heroicon-o-document-arrow-down')
                    ->url(fn (Member $record) => route('admin.statements.download', [$record, now()->year]))
                    ->openUrlInNewTab(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('last_name');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\DonationsRelationManager::class,
            RelationManagers\PledgesRelationManager::class,
            RelationManagers\ChildrenRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMembers::route('/'),
            'create' => Pages\CreateMember::route('/create'),
            'edit' => Pages\EditMember::route('/{record}/edit'),
        ];
    }
}
