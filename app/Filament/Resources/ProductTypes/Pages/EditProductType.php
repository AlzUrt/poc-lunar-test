<?php

namespace App\Filament\Resources\ProductTypes\Pages;

use App\Filament\Resources\ProductTypes\ProductTypeResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProductType extends EditRecord
{
    protected static string $resource = ProductTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('manageAttributes')
                ->label('Gérer les attributs')
                ->icon('heroicon-o-tag')
                ->url(fn () => ProductTypeResource::getUrl('attributes', ['record' => $this->record])),
            DeleteAction::make(),
        ];
    }
}
