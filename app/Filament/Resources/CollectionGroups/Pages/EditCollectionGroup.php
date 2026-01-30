<?php

namespace App\Filament\Resources\CollectionGroups\Pages;

use App\Filament\Resources\CollectionGroups\CollectionGroupResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCollectionGroup extends EditRecord
{
    protected static string $resource = CollectionGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('manage_collections')
                ->label('Gérer les collections')
                ->icon('heroicon-o-folder-open')
                ->url(fn () => CollectionGroupResource::getUrl('collections', ['record' => $this->record])),
            DeleteAction::make(),
        ];
    }
}
