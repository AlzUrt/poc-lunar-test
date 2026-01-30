<?php

namespace App\Filament\Resources\CollectionGroups\Pages;

use App\Filament\Resources\CollectionGroups\CollectionGroupResource;
use App\Models\Collection;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Collection as SupportCollection;

class ManageCollections extends Page implements HasForms
{
    use InteractsWithForms;
    use InteractsWithRecord;

    protected static string $resource = CollectionGroupResource::class;

    public function getView(): string
    {
        return 'filament.resources.collection-groups.pages.manage-collections';
    }

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public function getTitle(): string|Htmlable
    {
        return __('Gérer les collections - :name', ['name' => $this->record->name]);
    }

    public function getBreadcrumbs(): array
    {
        return [
            CollectionGroupResource::getUrl() => 'Collection Groups',
            CollectionGroupResource::getUrl('edit', ['record' => $this->record]) => $this->record->name,
            'Gérer les collections',
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('create')
                ->label('Créer une collection')
                ->icon('heroicon-o-plus')
                ->form([
                    TextInput::make('name')
                        ->label('Nom')
                        ->required(),
                    Select::make('parent_id')
                        ->label('Collection parente')
                        ->options(fn () => $this->getCollectionOptions())
                        ->placeholder('Aucune (racine)')
                        ->searchable(),
                ])
                ->action(function (array $data): void {
                    $collection = new Collection();
                    $collection->collection_group_id = $this->record->id;
                    $collection->attribute_data = ['name' => $data['name']];

                    if (!empty($data['parent_id'])) {
                        $parent = Collection::find($data['parent_id']);
                        $parent->appendNode($collection);
                    } else {
                        $collection->saveAsRoot();
                    }

                    Notification::make()
                        ->title('Collection créée')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function getCollectionOptions(): array
    {
        return Collection::where('collection_group_id', $this->record->id)
            ->get()
            ->mapWithKeys(function (Collection $collection) {
                $prefix = str_repeat('— ', $collection->depth);
                $name = $collection->attribute_data['name'] ?? 'Sans nom';
                return [$collection->id => $prefix . $name];
            })
            ->toArray();
    }

    public function getCollectionsTree(): SupportCollection
    {
        return Collection::where('collection_group_id', $this->record->id)
            ->defaultOrder()
            ->get()
            ->toTree();
    }

    public function deleteCollection(int $collectionId): void
    {
        $collection = Collection::findOrFail($collectionId);
        $collection->delete();

        Notification::make()
            ->title('Collection supprimée')
            ->success()
            ->send();
    }

    public function editCollection(int $collectionId): void
    {
        $this->mountAction('editCollectionAction', [
            'collectionId' => $collectionId,
        ]);
    }

    public function editCollectionAction(): Action
    {
        return Action::make('editCollectionAction')
            ->label('Modifier la collection')
            ->form(fn (array $arguments) => [
                TextInput::make('name')
                    ->label('Nom')
                    ->required(),
                Select::make('parent_id')
                    ->label('Collection parente')
                    ->options($this->getCollectionOptionsExcept($arguments['collectionId'] ?? 0))
                    ->placeholder('Aucune (racine)')
                    ->searchable(),
            ])
            ->fillForm(function (array $arguments): array {
                $collection = Collection::findOrFail($arguments['collectionId']);
                return [
                    'name' => $collection->attribute_data['name'] ?? '',
                    'parent_id' => $collection->parent_id,
                ];
            })
            ->action(function (array $data, array $arguments): void {
                $collection = Collection::findOrFail($arguments['collectionId']);

                $collection->attribute_data = array_merge(
                    $collection->attribute_data ?? [],
                    ['name' => $data['name']]
                );
                $collection->save();

                // Gérer le changement de parent
                if ($data['parent_id'] != $collection->parent_id) {
                    if (empty($data['parent_id'])) {
                        $collection->makeRoot();
                    } else {
                        $newParent = Collection::find($data['parent_id']);
                        $collection->appendToNode($newParent)->save();
                    }
                }

                Notification::make()
                    ->title('Collection modifiée')
                    ->success()
                    ->send();
            });
    }

    protected function getCollectionOptionsExcept(int $excludeId): array
    {
        return Collection::where('collection_group_id', $this->record->id)
            ->where('id', '!=', $excludeId)
            ->get()
            ->filter(fn ($collection) => !$collection->isDescendantOf(Collection::find($excludeId)))
            ->mapWithKeys(function (Collection $collection) {
                $prefix = str_repeat('— ', $collection->depth);
                $name = $collection->attribute_data['name'] ?? 'Sans nom';
                return [$collection->id => $prefix . $name];
            })
            ->toArray();
    }

    public function moveUp(int $collectionId): void
    {
        $collection = Collection::findOrFail($collectionId);
        $collection->up();

        Notification::make()
            ->title('Collection déplacée')
            ->success()
            ->send();
    }

    public function moveDown(int $collectionId): void
    {
        $collection = Collection::findOrFail($collectionId);
        $collection->down();

        Notification::make()
            ->title('Collection déplacée')
            ->success()
            ->send();
    }
}
