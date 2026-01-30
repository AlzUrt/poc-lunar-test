@php
    $hasChildren = $category->children->isNotEmpty();
    $name = $category->attribute_data['name'] ?? 'Sans nom';
    $childrenCount = $category->children->count();
@endphp

<div 
    class="category-tree-item"
    wire:key="category-{{ $category->id }}"
>
    <div 
        class="flex items-center gap-3 p-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 hover:border-primary-300 dark:hover:border-primary-600 hover:shadow-md group transition-all duration-200"
        style="margin-left: {{ $level * 28 }}px"
    >
        {{-- Drag Handle & Expand Icon --}}
        <div class="flex items-center gap-2">
            @if($hasChildren)
                <div class="p-1 rounded-lg bg-primary-50 dark:bg-primary-900/30">
                    <x-filament::icon icon="heroicon-o-folder-open" class="h-4 w-4 text-primary-500" />
                </div>
            @else
                <div class="p-1 rounded-lg bg-gray-100 dark:bg-gray-700">
                    <x-filament::icon icon="heroicon-o-document" class="h-4 w-4 text-gray-400" />
                </div>
            @endif
        </div>

        {{-- Category Name --}}
        <div class="flex-1 min-w-0">
            <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                {{ $name }}
            </p>
            @if($hasChildren)
                <p class="text-xs text-gray-500 dark:text-gray-400">
                    {{ $childrenCount }} {{ Str::plural('sous-catégorie', $childrenCount) }}
                </p>
            @endif
        </div>

        {{-- Badges --}}
        <div class="hidden sm:flex items-center gap-2">
            @if($category->type !== 'static')
                <x-filament::badge color="info" size="sm">
                    {{ $category->type }}
                </x-filament::badge>
            @endif
            @php
                $attributesCount = $category->mappedAttributes()->count();
            @endphp
            @if($attributesCount > 0)
                <x-filament::badge color="warning" size="sm" icon="heroicon-o-tag">
                    {{ $attributesCount }} {{ Str::plural('attribut', $attributesCount) }}
                </x-filament::badge>
            @endif
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
            {{-- Move Up --}}
            @if(!($isFirst ?? false) || $level > 0)
                <button 
                    wire:click="moveUp({{ $category->id }})"
                    class="p-1.5 text-gray-400 hover:text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-900/50 rounded-lg transition-colors"
                    title="Monter"
                >
                    <x-filament::icon icon="heroicon-o-chevron-up" class="h-4 w-4" />
                </button>
            @endif

            {{-- Move Down --}}
            @if(!($isLast ?? false) || $level > 0)
                <button 
                    wire:click="moveDown({{ $category->id }})"
                    class="p-1.5 text-gray-400 hover:text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-900/50 rounded-lg transition-colors"
                    title="Descendre"
                >
                    <x-filament::icon icon="heroicon-o-chevron-down" class="h-4 w-4" />
                </button>
            @endif

            <div class="w-px h-4 bg-gray-200 dark:bg-gray-600 mx-1"></div>

            {{-- Edit --}}
            <button 
                wire:click="editCategory({{ $category->id }})"
                class="p-1.5 text-gray-400 hover:text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-900/50 rounded-lg transition-colors"
                title="Modifier"
            >
                <x-filament::icon icon="heroicon-o-pencil-square" class="h-4 w-4" />
            </button>

            {{-- Attributes --}}
            <a 
                href="{{ \App\Filament\Resources\CategoryGroups\CategoryGroupResource::getUrl('category-attributes', ['record' => $category->category_group_id, 'categoryId' => $category->id]) }}"
                class="p-1.5 text-gray-400 hover:text-warning-600 hover:bg-warning-50 dark:hover:bg-warning-900/50 rounded-lg transition-colors"
                title="Gérer les attributs"
            >
                <x-filament::icon icon="heroicon-o-tag" class="h-4 w-4" />
            </a>

            {{-- Delete --}}
            <button 
                wire:click="deleteCategory({{ $category->id }})"
                wire:confirm="Êtes-vous sûr de vouloir supprimer cette catégorie{{ $hasChildren ? ' et toutes ses sous-catégories' : '' }} ?"
                class="p-1.5 text-gray-400 hover:text-danger-600 hover:bg-danger-50 dark:hover:bg-danger-900/50 rounded-lg transition-colors"
                title="Supprimer"
            >
                <x-filament::icon icon="heroicon-o-trash" class="h-4 w-4" />
            </button>
        </div>
    </div>

    {{-- Children --}}
    @if($hasChildren)
        <div class="mt-1 space-y-1">
            @foreach($category->children as $child)
                @include('filament.resources.category-groups.partials.category-tree-item', [
                    'category' => $child,
                    'level' => $level + 1,
                    'isFirst' => $loop->first,
                    'isLast' => $loop->last,
                ])
            @endforeach
        </div>
    @endif
</div>
