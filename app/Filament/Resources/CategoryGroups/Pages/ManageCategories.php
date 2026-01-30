<?php

namespace App\Filament\Resources\CategoryGroups\Pages;

use App\Filament\Resources\CategoryGroups\CategoryGroupResource;
use App\Models\Category;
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

class ManageCategories extends Page implements HasForms
{
    use InteractsWithForms;
    use InteractsWithRecord;

    protected static string $resource = CategoryGroupResource::class;

    public function getView(): string
    {
        return 'filament.resources.category-groups.pages.manage-categories';
    }

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public function getTitle(): string|Htmlable
    {
        return __('Gérer les catégories - :name', ['name' => $this->record->name]);
    }

    public function getBreadcrumbs(): array
    {
        return [
            CategoryGroupResource::getUrl() => 'Category Groups',
            CategoryGroupResource::getUrl('edit', ['record' => $this->record]) => $this->record->name,
            'Gérer les catégories',
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('create')
                ->label('Créer une catégorie')
                ->icon('heroicon-o-plus')
                ->form([
                    TextInput::make('name')
                        ->label('Nom')
                        ->required(),
                    Select::make('parent_id')
                        ->label('Catégorie parente')
                        ->options(fn () => $this->getCategoryOptions())
                        ->placeholder('Aucune (racine)')
                        ->searchable(),
                ])
                ->action(function (array $data): void {
                    $category = new Category();
                    $category->category_group_id = $this->record->id;
                    $category->attribute_data = ['name' => $data['name']];

                    if (!empty($data['parent_id'])) {
                        $parent = Category::find($data['parent_id']);
                        $parent->appendNode($category);
                    } else {
                        $category->saveAsRoot();
                    }

                    Notification::make()
                        ->title('Catégorie créée')
                        ->success()
                        ->send();
                }),
        ];
    }

    public function getCategoryOptions(): array
    {
        return Category::where('category_group_id', $this->record->id)
            ->get()
            ->mapWithKeys(function (Category $category) {
                $prefix = str_repeat('— ', $category->depth);
                $name = $category->attribute_data['name'] ?? 'Sans nom';
                return [$category->id => $prefix . $name];
            })
            ->toArray();
    }

    public function getCategoriesTree(): SupportCollection
    {
        return Category::where('category_group_id', $this->record->id)
            ->defaultOrder()
            ->get()
            ->toTree();
    }

    public function deleteCategory(int $categoryId): void
    {
        $category = Category::findOrFail($categoryId);
        $category->delete();

        Notification::make()
            ->title('Catégorie supprimée')
            ->success()
            ->send();
    }

    public function editCategory(int $categoryId): void
    {
        $this->mountAction('editCategoryAction', [
            'categoryId' => $categoryId,
        ]);
    }

    public function editCategoryAction(): Action
    {
        return Action::make('editCategoryAction')
            ->label('Modifier la catégorie')
            ->form(fn (array $arguments) => [
                TextInput::make('name')
                    ->label('Nom')
                    ->required(),
                Select::make('parent_id')
                    ->label('Catégorie parente')
                    ->options($this->getCategoryOptionsExcept($arguments['categoryId'] ?? 0))
                    ->placeholder('Aucune (racine)')
                    ->searchable(),
            ])
            ->fillForm(function (array $arguments): array {
                $category = Category::findOrFail($arguments['categoryId']);
                return [
                    'name' => $category->attribute_data['name'] ?? '',
                    'parent_id' => $category->parent_id,
                ];
            })
            ->action(function (array $data, array $arguments): void {
                $category = Category::findOrFail($arguments['categoryId']);

                $category->attribute_data = array_merge(
                    $category->attribute_data ?? [],
                    ['name' => $data['name']]
                );
                $category->save();

                // Gérer le changement de parent
                if ($data['parent_id'] != $category->parent_id) {
                    if (empty($data['parent_id'])) {
                        $category->makeRoot();
                    } else {
                        $newParent = Category::find($data['parent_id']);
                        $category->appendToNode($newParent)->save();
                    }
                }

                Notification::make()
                    ->title('Catégorie modifiée')
                    ->success()
                    ->send();
            });
    }

    protected function getCategoryOptionsExcept(int $excludeId): array
    {
        return Category::where('category_group_id', $this->record->id)
            ->where('id', '!=', $excludeId)
            ->get()
            ->filter(fn ($category) => !$category->isDescendantOf(Category::find($excludeId)))
            ->mapWithKeys(function (Category $category) {
                $prefix = str_repeat('— ', $category->depth);
                $name = $category->attribute_data['name'] ?? 'Sans nom';
                return [$category->id => $prefix . $name];
            })
            ->toArray();
    }

    public function moveUp(int $categoryId): void
    {
        $category = Category::findOrFail($categoryId);
        $category->up();

        Notification::make()
            ->title('Catégorie déplacée')
            ->success()
            ->send();
    }

    public function moveDown(int $categoryId): void
    {
        $category = Category::findOrFail($categoryId);
        $category->down();

        Notification::make()
            ->title('Catégorie déplacée')
            ->success()
            ->send();
    }
}
