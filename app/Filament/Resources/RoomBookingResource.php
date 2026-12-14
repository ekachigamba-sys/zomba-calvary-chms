<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoomBookingResource\Pages;
use App\Models\Room;
use App\Models\RoomBooking;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RoomBookingResource extends Resource
{
    protected static ?string $model = RoomBooking::class;

    protected static ?string $navigationIcon = 'heroicon-o-key';

    protected static ?string $navigationGroup = 'Events & Facilities';

    protected static ?string $navigationLabel = 'Room bookings';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('room_id')->label('Room')
                ->options(fn () => Room::where('is_active', true)->pluck('name', 'id'))
                ->required()
                ->live(),
            Forms\Components\TextInput::make('title')->required(),
            Forms\Components\Select::make('event_id')->label('Linked event (optional)')
                ->relationship('event', 'title')->searchable()->preload(),
            Forms\Components\DateTimePicker::make('starts_at')->required()->seconds(false),
            Forms\Components\DateTimePicker::make('ends_at')
                ->required()
                ->seconds(false)
                ->rule(function (Forms\Get $get) {
                    return function (string $attribute, $value, \Closure $fail) use ($get) {
                        $roomId = $get('room_id');
                        $startsAt = $get('starts_at');

                        if (! $roomId || ! $startsAt || ! $value) {
                            return;
                        }

                        if (Carbon::parse($value)->lte(Carbon::parse($startsAt))) {
                            $fail('The end time must be after the start time.');

                            return;
                        }

                        $routeRecord = request()->route('record');
                        $ignoreId = $routeRecord instanceof RoomBooking ? $routeRecord->id : (is_numeric($routeRecord) ? (int) $routeRecord : null);

                        if (RoomBooking::conflicting((int) $roomId, $startsAt, $value, $ignoreId)->exists()) {
                            $fail('That room is already booked during this time. Please choose another time or room.');
                        }
                    };
                }),
            Forms\Components\Select::make('status')->options([
                'confirmed' => 'Confirmed', 'pending' => 'Pending', 'cancelled' => 'Cancelled',
            ])->default('confirmed')->required(),
            Forms\Components\Textarea::make('notes')->rows(2)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('room.name')->label('Room'),
                Tables\Columns\TextColumn::make('starts_at')->dateTime('D, d M Y H:i')->sortable(),
                Tables\Columns\TextColumn::make('ends_at')->dateTime('H:i'),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn ($state) => match ($state) {
                    'confirmed' => 'success', 'cancelled' => 'danger', default => 'warning',
                }),
                Tables\Columns\TextColumn::make('event.title')->label('Event')->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('room_id')->label('Room')->relationship('room', 'name'),
                Tables\Filters\Filter::make('upcoming')->label('Upcoming only')
                    ->query(fn ($query) => $query->where('ends_at', '>=', now())),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('starts_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRoomBookings::route('/'),
            'create' => Pages\CreateRoomBooking::route('/create'),
            'edit' => Pages\EditRoomBooking::route('/{record}/edit'),
        ];
    }
}
