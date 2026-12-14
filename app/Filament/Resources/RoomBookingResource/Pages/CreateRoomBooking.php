<?php

namespace App\Filament\Resources\RoomBookingResource\Pages;

use App\Filament\Resources\RoomBookingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRoomBooking extends CreateRecord
{
    protected static string $resource = RoomBookingResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['booked_by'] = auth()->id();

        return $data;
    }
}
