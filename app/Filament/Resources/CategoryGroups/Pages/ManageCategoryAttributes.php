<?php

namespace App\Filament\Resources\CategoryGroups\Pages;

use App\Filament\Resources\CategoryGroups\CategoryGroupResource;
use App\Models\Attribute;
use App\Models\Category;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Collection as SupportCollection;

class ManageCategoryAttributes extends Page implements HasForms
{
    use InteractsWithForms;
    use InteractsWithRecord;

    protected static string $resource = CategoryGroupResource::class;

    public Category $category;

    public function getView(): string
    {
        return 'filament.resources.category-groups.pages.manage-category-attributes';
    }

    public function mount(int|string $record, int|string $categoryId): void
    {
        $this->record = $this->resolveRecord($record);
        $this->category = Category::findOrFail($categoryId);
    }

    public function getTitle(): string|Htmlable
    {
        $name = $this->category->attribute_data['name'] ?? 'Sans nom';
        return __('Gérer les attributs - :name', ['name' => $name]);
    }

    public function getBreadcrumbs(): array
    {
        $categoryGroup = $this->category->group;
        $categoryName = $this->category->attribute_data['name'] ?? 'Sans nom';

        return [
            CategoryGroupResource::getUrl() => 'Category Groups',
            CategoryGroupResource::getUrl('edit', ['record' => $categoryGroup]) => $categoryGroup->name,
            CategoryGroupResource::getUrl('categories', ['record' => $categoryGroup]) => 'Catégories',
            $categoryName,
            'Gérer les attributs',
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Retour aux catégories')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(CategoryGroupResource::getUrl('categories', ['record' => $this->category->category_group_id])),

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
                                ->whereNotIn('id', $this->category->mappedAttributes()->pluck('attributes.id'))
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
                    $this->category->mappedAttributes()->attach($data['attribute_ids']);

                    Notification::make()
                        ->title('Attributs associés')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function getAttributesByGroup(): SupportCollection
    {
        $attributes = $this->category->mappedAttributes()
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
        $this->category->mappedAttributes()->detach($attributeId);

        Notification::make()
            ->title('Attribut dissocié')
            ->success()
            ->send();
    }
}
