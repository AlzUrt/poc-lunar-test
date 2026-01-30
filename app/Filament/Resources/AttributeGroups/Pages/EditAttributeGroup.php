<?php

namespace App\Filament\Resources\AttributeGroups\Pages;

use App\Filament\Resources\AttributeGroups\AttributeGroupResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAttributeGroup extends EditRecord
{
    protected static string $resource = AttributeGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('manage_attributes')
                ->label('Gérer les attributs')
                ->icon('heroicon-o-tag')
                ->url(fn () => AttributeGroupResource::getUrl('attributes', ['record' => $this->record])),
            DeleteAction::make(),
        ];
    }
}
