<div 
    class="attribute-list-item"
    wire:key="attribute-{{ $attribute->id }}"
>
    <div class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 group transition-colors">
        {{-- Drag Handle / Position --}}
        <div class="flex items-center gap-2">
            <span class="text-xs text-gray-400 font-mono w-6 text-center">{{ $attribute->position }}</span>
        </div>

        {{-- Attribute Icon based on type --}}
        <div class="flex-shrink-0">
            @switch($attribute->type)
                @case('text')
                    <x-filament::icon icon="heroicon-o-document-text" class="h-5 w-5 text-gray-400" />
                    @break
                @case('richtext')
                    <x-filament::icon icon="heroicon-o-bars-3-bottom-left" class="h-5 w-5 text-gray-400" />
                    @break
                @case('number')
                    <x-filament::icon icon="heroicon-o-hashtag" class="h-5 w-5 text-gray-400" />
                    @break
                @case('toggle')
                    <x-filament::icon icon="heroicon-o-check-circle" class="h-5 w-5 text-gray-400" />
                    @break
                @case('select')
                    <x-filament::icon icon="heroicon-o-chevron-up-down" class="h-5 w-5 text-gray-400" />
                    @break
                @case('date')
                @case('datetime')
                    <x-filament::icon icon="heroicon-o-calendar" class="h-5 w-5 text-gray-400" />
                    @break
                @default
                    <x-filament::icon icon="heroicon-o-tag" class="h-5 w-5 text-gray-400" />
            @endswitch
        </div>

        {{-- Attribute Name --}}
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2">
                <span class="text-sm font-medium text-gray-900 dark:text-white truncate">
                    {{ $attribute->name['default'] ?? $attribute->name ?? 'Sans nom' }}
                </span>
                @if($attribute->required)
                    <span class="inline-flex items-center rounded-md bg-red-50 dark:bg-red-900/50 px-2 py-1 text-xs font-medium text-red-700 dark:text-red-300 ring-1 ring-inset ring-red-600/10">
                        Requis
                    </span>
                @endif
                @if($attribute->system)
                    <span class="inline-flex items-center rounded-md bg-blue-50 dark:bg-blue-900/50 px-2 py-1 text-xs font-medium text-blue-700 dark:text-blue-300 ring-1 ring-inset ring-blue-600/10">
                        Système
                    </span>
                @endif
            </div>
            <div class="flex items-center gap-2 mt-0.5">
                <span class="text-xs text-gray-500 dark:text-gray-400 font-mono">{{ $attribute->handle }}</span>
                <span class="text-xs text-gray-400">•</span>
                <span class="text-xs text-gray-500 dark:text-gray-400 capitalize">{{ $attribute->type }}</span>
                <span class="text-xs text-gray-400">•</span>
                <span class="text-xs text-gray-500 dark:text-gray-400">{{ $attribute->section }}</span>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
            {{-- Move Up --}}
            <button 
                wire:click="moveUp({{ $attribute->id }})"
                class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg"
                title="Monter"
            >
                <x-filament::icon icon="heroicon-o-chevron-up" class="h-4 w-4" />
            </button>

            {{-- Move Down --}}
            <button 
                wire:click="moveDown({{ $attribute->id }})"
                class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg"
                title="Descendre"
            >
                <x-filament::icon icon="heroicon-o-chevron-down" class="h-4 w-4" />
            </button>

            {{-- Delete --}}
            <button 
                wire:click="deleteAttribute({{ $attribute->id }})"
                wire:confirm="Êtes-vous sûr de vouloir supprimer cet attribut ?"
                class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/50 rounded-lg"
                title="Supprimer"
            >
                <x-filament::icon icon="heroicon-o-trash" class="h-4 w-4" />
            </button>
        </div>
    </div>
</div>
