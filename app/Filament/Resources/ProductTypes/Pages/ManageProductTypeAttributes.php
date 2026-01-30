<?php

namespace App\Filament\Resources\ProductTypes\Pages;

use App\Filament\Resources\ProductTypes\ProductTypeResource;
use App\Models\Attribute;
use App\Models\AttributeGroup;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Collection;

class ManageProductTypeAttributes extends Page implements HasForms
{
    use InteractsWithForms;
    use InteractsWithRecord;

    protected static string $resource = ProductTypeResource::class;

    public function getView(): string
    {
        return 'filament.resources.product-types.pages.manage-product-type-attributes';
    }

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public function getTitle(): string|Htmlable
    {
        return __('Gérer les attributs - :name', ['name' => $this->record->name]);
    }

    public function getBreadcrumbs(): array
    {
        return [
            ProductTypeResource::getUrl() => 'Product Types',
            ProductTypeResource::getUrl('edit', ['record' => $this->record]) => $this->record->name,
            'Gérer les attributs',
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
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
                                ->whereNotIn('id', $this->record->mappedAttributes()->pluck('attributes.id'))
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
                    $this->record->mappedAttributes()->attach($data['attribute_ids']);

                    Notification::make()
                        ->title('Attributs associés')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function getAttributesByGroup(): Collection
    {
        if (! $this->record instanceof \Illuminate\Database\Eloquent\Model) {
            return collect();
        }

        $attributes = $this->record->mappedAttributes()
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
        $this->record->mappedAttributes()->detach($attributeId);

        Notification::make()
            ->title('Attribut dissocié')
            ->success()
            ->send();
    }
}
