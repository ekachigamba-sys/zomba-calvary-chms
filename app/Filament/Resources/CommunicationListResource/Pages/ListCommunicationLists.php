<?php

namespace App\Filament\Resources\CommunicationListResource\Pages;

use App\Filament\Resources\CommunicationListResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\EditRecord;
use Filament\Resources\Pages\ListRecords;

class ListCommunicationLists extends ListRecords
{
    protected static string $resource = CommunicationListResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
