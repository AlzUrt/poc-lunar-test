<?php

namespace App\Filament\Resources\CollectionGroups\Pages;

use App\Filament\Resources\CollectionGroups\CollectionGroupResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCollectionGroups extends ListRecords
{
    protected static string $resource = CollectionGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
