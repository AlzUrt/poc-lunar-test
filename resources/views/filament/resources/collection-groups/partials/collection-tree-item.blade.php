<div 
    class="collection-tree-item"
    wire:key="collection-{{ $collection->id }}"
>
    <div 
        class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 group transition-colors"
        style="margin-left: {{ $level * 24 }}px"
    >
        {{-- Expand/Collapse Icon --}}
        @if($collection->children->isNotEmpty())
            <x-filament::icon icon="heroicon-o-chevron-down" class="h-4 w-4 text-gray-400" />
        @else
            <div class="w-4"></div>
        @endif

        {{-- Collection Icon --}}

        <span class="flex-1 text-sm font-medium text-gray-900 dark:text-white">
            {{ $collection->attribute_data['name'] ?? 'Sans nom' }}
        </span>

        {{-- Actions --}}
        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
            {{-- Delete --}}
            <button 
                wire:click="deleteCollection({{ $collection->id }})"
                wire:confirm="Êtes-vous sûr de vouloir supprimer cette collection ?"
                class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-900/50 rounded-lg"
                title="Supprimer"
            >
                <x-filament::icon icon="heroicon-o-trash" class="h-4 w-4" />
            </button>
        </div>
    </div>

    {{-- Children --}}
    @if($collection->children->isNotEmpty())
        <div class="children">
            @foreach($collection->children as $child)
                @include('filament.resources.collection-groups.partials.collection-tree-item', ['collection' => $child, 'level' => $level + 1])
            @endforeach
        </div>
    @endif
</div>
