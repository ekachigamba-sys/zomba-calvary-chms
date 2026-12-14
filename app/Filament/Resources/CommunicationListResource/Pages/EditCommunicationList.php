<?php

namespace App\Filament\Resources\CommunicationListResource\Pages;

use App\Filament\Resources\CommunicationListResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCommunicationList extends EditRecord
{
    protected static string $resource = CommunicationListResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\DeleteAction::make()];
    }
}
