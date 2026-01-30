<?php

namespace App\Filament\Resources\AttributeGroups\Pages;

use App\Filament\Resources\AttributeGroups\AttributeGroupResource;
use App\Models\Attribute;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ManageAttributes extends Page implements HasForms
{
    use InteractsWithForms;
    use InteractsWithRecord;

    protected static string $resource = AttributeGroupResource::class;

    public function getView(): string
    {
        return 'filament.resources.attribute-groups.pages.manage-attributes';
    }

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public function getTitle(): string|Htmlable
    {
        $name = $this->record->name['fr'] ?? $this->record->name['en'] ?? 'Sans nom';
        return __('Gérer les attributs - :name', ['name' => $name]);
    }

    public function getBreadcrumbs(): array
    {
        $name = $this->record->name['fr'] ?? $this->record->name['en'] ?? 'Sans nom';
        return [
            AttributeGroupResource::getUrl() => 'Groupes d\'attributs',
            AttributeGroupResource::getUrl('edit', ['record' => $this->record]) => $name,
            'Gérer les attributs',
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('create')
                ->label('Créer un attribut')
                ->icon('heroicon-o-plus')
                ->form($this->getAttributeFormSchema())
                ->action(function (array $data): void {
                    $record = $this->getRecord();
                    $maxPosition = Attribute::where('attribute_group_id', $record->id)
                        ->max('position') ?? 0;

                    Attribute::create([
                        'attribute_group_id' => $record->id,
                        'attribute_type' => $record->attributable_type,
                        'name' => ['fr' => $data['name'], 'en' => $data['name']],
                        'description' => ['fr' => $data['description'] ?? '', 'en' => $data['description'] ?? ''],
                        'handle' => $data['handle'],
                        'type' => $data['type'],
                        'section' => $data['section'],
                        'required' => $data['required'] ?? false,
                        'system' => $data['system'] ?? false,
                        'searchable' => $data['searchable'] ?? true,
                        'filterable' => $data['filterable'] ?? false,
                        'validation_rules' => $data['validation_rules'] ?? null,
                        'default_value' => $data['default_value'] ?? null,
                        'position' => $maxPosition + 1,
                        'configuration' => [],
                    ]);

                    Notification::make()
                        ->title('Attribut créé')
                        ->success()
                        ->send();
                }),
        ];
    }

    protected function getAttributeFormSchema(): array
    {
        return [
            TextInput::make('name')
                ->label('Nom')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(function ($state, callable $set) {
                    $set('handle', Str::slug($state));
                }),
            TextInput::make('handle')
                ->label('Handle')
                ->required(),
            \Filament\Forms\Components\Textarea::make('description')
                ->label('Description')
                ->rows(2),
            Select::make('type')
                ->label('Type')
                ->options([
                    'text' => 'Texte',
                    'richtext' => 'Texte riche',
                    'number' => 'Nombre',
                    'toggle' => 'Toggle',
                    'select' => 'Select',
                    'date' => 'Date',
                    'datetime' => 'Date et heure',
                ])
                ->required(),
            TextInput::make('section')
                ->label('Section')
                ->default('main')
                ->required(),
            TextInput::make('default_value')
                ->label('Valeur par défaut'),
            TextInput::make('validation_rules')
                ->label('Règles de validation')
                ->placeholder('Ex: max:255|min:3'),
            \Filament\Schemas\Components\Grid::make(2)
                ->schema([
                    Toggle::make('required')
                        ->label('Requis')
                        ->default(false),
                    Toggle::make('system')
                        ->label('Système')
                        ->default(false),
                    Toggle::make('searchable')
                        ->label('Recherchable')
                        ->default(true),
                    Toggle::make('filterable')
                        ->label('Filtrable')
                        ->default(false),
                ]),
        ];
    }

    public function editAttribute(int $attributeId): void
    {
        $attribute = Attribute::findOrFail($attributeId);
        
        $this->mountAction('editAttributeAction', [
            'attributeId' => $attributeId,
        ]);
    }

    public function editAttributeAction(): Action
    {
        return Action::make('editAttributeAction')
            ->label('Modifier l\'attribut')
            ->form($this->getAttributeFormSchema())
            ->fillForm(function (array $arguments): array {
                $attribute = Attribute::findOrFail($arguments['attributeId']);
                return [
                    'name' => $attribute->name['fr'] ?? $attribute->name['en'] ?? '',
                    'handle' => $attribute->handle,
                    'description' => $attribute->description['fr'] ?? $attribute->description['en'] ?? '',
                    'type' => $attribute->type,
                    'section' => $attribute->section,
                    'default_value' => $attribute->default_value,
                    'validation_rules' => $attribute->validation_rules,
                    'required' => $attribute->required,
                    'system' => $attribute->system,
                    'searchable' => $attribute->searchable ?? true,
                    'filterable' => $attribute->filterable ?? false,
                ];
            })
            ->action(function (array $data, array $arguments): void {
                $attribute = Attribute::findOrFail($arguments['attributeId']);
                
                $attribute->update([
                    'name' => ['fr' => $data['name'], 'en' => $data['name']],
                    'description' => ['fr' => $data['description'] ?? '', 'en' => $data['description'] ?? ''],
                    'handle' => $data['handle'],
                    'type' => $data['type'],
                    'section' => $data['section'],
                    'default_value' => $data['default_value'] ?? null,
                    'validation_rules' => $data['validation_rules'] ?? null,
                    'required' => $data['required'] ?? false,
                    'system' => $data['system'] ?? false,
                    'searchable' => $data['searchable'] ?? true,
                    'filterable' => $data['filterable'] ?? false,
                ]);

                Notification::make()
                    ->title('Attribut modifié')
                    ->success()
                    ->send();
            });
    }

    public function getAttributes(): Collection
    {
        if (! $this->record instanceof \Illuminate\Database\Eloquent\Model) {
            return collect();
        }
        
        return Attribute::where('attribute_group_id', $this->record->id)
            ->orderBy('position')
            ->get();
    }

    public function deleteAttribute(int $attributeId): void
    {
        $attribute = Attribute::findOrFail($attributeId);
        $attribute->delete();

        Notification::make()
            ->title('Attribut supprimé')
            ->success()
            ->send();
    }

    public function moveUp(int $attributeId): void
    {
        $attribute = Attribute::findOrFail($attributeId);
        $previous = Attribute::where('attribute_group_id', $this->getRecord()->id)
            ->where('position', '<', $attribute->position)
            ->orderBy('position', 'desc')
            ->first();

        if ($previous) {
            $tempPosition = $attribute->position;
            $attribute->position = $previous->position;
            $previous->position = $tempPosition;
            $attribute->save();
            $previous->save();
        }
    }

    public function moveDown(int $attributeId): void
    {
        $attribute = Attribute::findOrFail($attributeId);
        $next = Attribute::where('attribute_group_id', $this->getRecord()->id)
            ->where('position', '>', $attribute->position)
            ->orderBy('position')
            ->first();

        if ($next) {
            $tempPosition = $attribute->position;
            $attribute->position = $next->position;
            $next->position = $tempPosition;
            $attribute->save();
            $next->save();
        }
    }
}
