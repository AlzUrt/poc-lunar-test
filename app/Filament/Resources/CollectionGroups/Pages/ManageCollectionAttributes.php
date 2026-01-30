<?php

namespace App\Filament\Resources\CollectionGroups\Pages;

use App\Filament\Resources\CollectionGroups\CollectionGroupResource;
use App\Models\Attribute;
use App\Models\Collection;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Collection as SupportCollection;

class ManageCollectionAttributes extends Page implements HasForms
{
    use InteractsWithForms;
    use InteractsWithRecord;

    protected static string $resource = CollectionGroupResource::class;

    public Collection $collection;

    public function getView(): string
    {
        return 'filament.resources.collection-groups.pages.manage-collection-attributes';
    }

    public function mount(int|string $record, int|string $collectionId): void
    {
        $this->record = $this->resolveRecord($record);
        $this->collection = Collection::findOrFail($collectionId);
    }

    public function getTitle(): string|Htmlable
    {
        $name = $this->collection->attribute_data['name'] ?? 'Sans nom';
        return __('Gérer les attributs - :name', ['name' => $name]);
    }

    public function getBreadcrumbs(): array
    {
        $collectionGroup = $this->collection->group;
        $collectionName = $this->collection->attribute_data['name'] ?? 'Sans nom';

        return [
            CollectionGroupResource::getUrl() => 'Collection Groups',
            CollectionGroupResource::getUrl('edit', ['record' => $collectionGroup]) => $collectionGroup->name,
            CollectionGroupResource::getUrl('collections', ['record' => $collectionGroup]) => 'Collections',
            $collectionName,
            'Gérer les attributs',
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Retour aux collections')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(CollectionGroupResource::getUrl('collections', ['record' => $this->collection->collection_group_id])),

            Action::make('attach')
                ->label('Associer des attributs')
                ->icon('heroicon-o-plus')
                ->form([
                    Select::make('attribute_ids')
                        ->label('Attributs')
                        ->multiple()
                        ->options(function () {
                            return Attribute::query()
                                ->with('attributeGroup')
                                ->whereNotIn('id', $this->collection->mappedAttributes()->pluck('attributes.id'))
                                ->get()
                                ->mapWithKeys(function (Attribute $attribute) {
                                    $groupName = $attribute->attributeGroup?->name['fr'] ?? $attribute->attributeGroup?->name['en'] ?? 'Sans groupe';
                                    $attrName = $attribute->name['fr'] ?? $attribute->name['en'] ?? $attribute->handle;
                                    return [$attribute->id => "{$groupName} → {$attrName}"];
                                });
                        })
                        ->searchable()
                        ->preload()
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $this->collection->mappedAttributes()->attach($data['attribute_ids']);

                    Notification::make()
                        ->title('Attributs associés')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function getAttributesByGroup(): SupportCollection
    {
        $attributes = $this->collection->mappedAttributes()
            ->with('attributeGroup')
            ->orderBy('attribute_group_id')
            ->orderBy('position')
            ->get();

        return $attributes->groupBy(function (Attribute $attribute) {
            return $attribute->attributeGroup?->name['fr'] ?? $attribute->attributeGroup?->name['en'] ?? 'Sans groupe';
        });
    }

    public function detachAttribute(int $attributeId): void
    {
        $this->collection->mappedAttributes()->detach($attributeId);

        Notification::make()
            ->title('Attribut dissocié')
            ->success()
            ->send();
    }
}
