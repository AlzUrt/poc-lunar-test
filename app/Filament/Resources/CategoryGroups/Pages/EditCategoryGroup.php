<?php

namespace App\Filament\Resources\CategoryGroups\Pages;

use App\Filament\Resources\CategoryGroups\CategoryGroupResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCategoryGroup extends EditRecord
{
    protected static string $resource = CategoryGroupResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('manage_categories')
                ->label('Gérer les catégories')
                ->icon('heroicon-o-folder-open')
                ->url(fn () => CategoryGroupResource::getUrl('categories', ['record' => $this->record])),
            DeleteAction::make(),
        ];
    }
}
