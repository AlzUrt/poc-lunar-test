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
        return __('Gérer les attributs - :name', ['name' => $this->record->name]);
    }

    public function getBreadcrumbs(): array
    {
        return [
            AttributeGroupResource::getUrl() => 'Attribute Groups',
            AttributeGroupResource::getUrl('edit', ['record' => $this->record]) => $this->record->name,
            'Gérer les attributs',
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('create')
                ->label('Créer un attribut')
                ->icon('heroicon-o-plus')
                ->form([
                    TextInput::make('name')
                        ->label('Nom')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(function ($state, callable $set) {
                            $set('handle', Str::slug($state));
                        }),
                    TextInput::make('handle')
                        ->label('Handle')
                        ->required()
                        ->unique('attributes', 'handle'),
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
                    Toggle::make('required')
                        ->label('Requis')
                        ->default(false),
                    Toggle::make('system')
                        ->label('Système')
                        ->default(false),
                ])
                ->action(function (array $data): void {
                    $record = $this->getRecord();
                    $maxPosition = Attribute::where('attribute_group_id', $record->id)
                        ->max('position') ?? 0;

                    Attribute::create([
                        'attribute_group_id' => $record->id,
                        'attribute_type' => $record->attributable_type,
                        'name' => ['default' => $data['name']],
                        'handle' => $data['handle'],
                        'type' => $data['type'],
                        'section' => $data['section'],
                        'required' => $data['required'] ?? false,
                        'system' => $data['system'] ?? false,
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
