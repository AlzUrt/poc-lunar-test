<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Attribute;
use App\Models\Category;
use App\Models\ProductType;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations générales')
                    ->schema([
                        Select::make('product_type_id')
                            ->relationship('productType', 'name')
                            ->required()
                            ->live(),
                        TextInput::make('status')
                            ->required(),
                        TextInput::make('brand'),
                    ]),

                Section::make('Catégories')
                    ->schema([
                        Select::make('categories')
                            ->label('Catégories')
                            ->relationship(
                                name: 'categories',
                                titleAttribute: 'id',
                                modifyQueryUsing: fn ($query) => $query->with(['group', 'ancestors']),
                            )
                            ->getOptionLabelFromRecordUsing(function ($record) {
                                $ancestors = $record->ancestors->map(fn ($ancestor) => $ancestor->attribute_data['name'] ?? '')->filter()->toArray();
                                $currentName = $record->attribute_data['name'] ?? "Catégorie #{$record->id}";
                                
                                if (!empty($ancestors)) {
                                    return implode(' → ', $ancestors) . ' → ' . $currentName;
                                }
                                
                                return $currentName;
                            })
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->live(),
                    ]),

                Section::make('Attributs du type de produit')
                    ->schema(fn (Get $get): array => static::getAttributeFields($get('product_type_id')))
                    ->visible(fn (Get $get): bool => static::hasAttributes($get('product_type_id'))),

                Section::make('Attributs des catégories')
                    ->schema(fn (Get $get): array => static::getCategoryAttributeFields($get('categories')))
                    ->visible(fn (Get $get): bool => static::hasCategoryAttributes($get('categories'))),
            ]);
    }

    protected static function hasAttributes(?int $productTypeId): bool
    {
        if (! $productTypeId) {
            return false;
        }

        $productType = ProductType::find($productTypeId);

        return $productType && $productType->mappedAttributes()->count() > 0;
    }

    protected static function hasCategoryAttributes(mixed $categoryIds): bool
    {
        if (empty($categoryIds)) {
            return false;
        }

        $ids = is_array($categoryIds) ? $categoryIds : [$categoryIds];

        return Category::whereIn('id', $ids)
            ->whereHas('mappedAttributes')
            ->exists();
    }

    protected static function getCategoryAttributeFields(mixed $categoryIds): array
    {
        if (empty($categoryIds)) {
            return [];
        }

        $ids = is_array($categoryIds) ? $categoryIds : [$categoryIds];

        $categories = Category::whereIn('id', $ids)
            ->with(['mappedAttributes.attributeGroup'])
            ->get();

        if ($categories->isEmpty()) {
            return [];
        }

        $fields = [];

        foreach ($categories as $category) {
            $attributes = $category->mappedAttributes;

            if ($attributes->isEmpty()) {
                continue;
            }

            $categoryName = $category->attribute_data['name'] ?? "Catégorie #{$category->id}";

            // Grouper les attributs par groupe
            $groupedAttributes = $attributes->groupBy(function (Attribute $attribute) {
                return $attribute->attribute_group_id ?? 0;
            });

            foreach ($groupedAttributes as $groupId => $groupAttributes) {
                $groupFields = [];
                $groupName = $groupAttributes->first()->attributeGroup?->name['fr'] 
                    ?? $groupAttributes->first()->attributeGroup?->name['en'] 
                    ?? 'Sans groupe';

                foreach ($groupAttributes as $attribute) {
                    $field = static::createFieldForAttribute($attribute);
                    if ($field) {
                        $groupFields[] = $field;
                    }
                }

                if (! empty($groupFields)) {
                    $fields[] = Fieldset::make("{$categoryName} → {$groupName}")
                        ->schema($groupFields)
                        ->columns(2);
                }
            }
        }

        return $fields;
    }

    protected static function getAttributeFields(?int $productTypeId): array
    {
        if (! $productTypeId) {
            return [];
        }

        $productType = ProductType::find($productTypeId);

        if (! $productType) {
            return [];
        }

        $attributes = $productType->mappedAttributes()
            ->with('attributeGroup')
            ->orderBy('attribute_group_id')
            ->orderBy('position')
            ->get();

        if ($attributes->isEmpty()) {
            return [];
        }

        // Grouper les attributs par groupe
        $groupedAttributes = $attributes->groupBy(function (Attribute $attribute) {
            return $attribute->attributeGroup?->name['fr'] ?? $attribute->attributeGroup?->name['en'] ?? 'Sans groupe';
        });

        $fields = [];

        foreach ($groupedAttributes as $groupName => $groupAttributes) {
            $groupFields = [];

            foreach ($groupAttributes as $attribute) {
                $field = static::createFieldForAttribute($attribute);
                if ($field) {
                    $groupFields[] = $field;
                }
            }

            if (! empty($groupFields)) {
                $fields[] = Fieldset::make($groupName)
                    ->schema($groupFields)
                    ->columns(2);
            }
        }

        return $fields;
    }

    protected static function createFieldForAttribute(Attribute $attribute): ?Field
    {
        $label = $attribute->name['fr'] ?? $attribute->name['en'] ?? $attribute->handle;
        
        // Gérer les types Lunar TranslatedText
        if (str_contains($attribute->type, 'TranslatedText')) {
            $fieldName = "attribute_data.{$attribute->handle}.value.fr";
            
            $isRichtext = $attribute->configuration['richtext'] ?? false;
            
            if ($isRichtext) {
                $field = RichEditor::make($fieldName)
                    ->label($label)
                    ->required($attribute->required)
                    ->columnSpanFull();
            } else {
                $field = TextInput::make($fieldName)
                    ->label($label)
                    ->required($attribute->required)
                    ->default($attribute->default_value);
            }
            
            $description = $attribute->description['fr'] ?? $attribute->description['en'] ?? null;
            if ($description) {
                $field->helperText($description);
            }
            
            return $field;
        }
        
        $fieldName = "attribute_data.{$attribute->handle}";

        $field = match ($attribute->type) {
            'text' => TextInput::make($fieldName)
                ->label($label)
                ->required($attribute->required)
                ->default($attribute->default_value),

            'richtext' => RichEditor::make($fieldName)
                ->label($label)
                ->required($attribute->required)
                ->columnSpanFull(),

            'number' => TextInput::make($fieldName)
                ->label($label)
                ->numeric()
                ->required($attribute->required)
                ->default($attribute->default_value),

            'toggle' => Toggle::make($fieldName)
                ->label($label)
                ->required($attribute->required)
                ->default((bool) $attribute->default_value),

            'select' => Select::make($fieldName)
                ->label($label)
                ->options(static::getSelectOptions($attribute))
                ->required($attribute->required)
                ->default($attribute->default_value),

            'date' => DatePicker::make($fieldName)
                ->label($label)
                ->required($attribute->required)
                ->default($attribute->default_value),

            'datetime' => DateTimePicker::make($fieldName)
                ->label($label)
                ->required($attribute->required)
                ->default($attribute->default_value),

            default => TextInput::make($fieldName)
                ->label($label)
                ->required($attribute->required)
                ->default($attribute->default_value),
        };

        // Ajouter la description si présente
        $description = $attribute->description['fr'] ?? $attribute->description['en'] ?? null;
        if ($description) {
            $field->helperText($description);
        }

        return $field;
    }

    protected static function getSelectOptions(Attribute $attribute): array
    {
        $config = $attribute->configuration;

        if ($config && isset($config['options'])) {
            return collect($config['options'])->pluck('label', 'value')->toArray();
        }

        return [];
    }
}
