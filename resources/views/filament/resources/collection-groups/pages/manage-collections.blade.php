<x-filament-panels::page>
    <x-filament::section>
        <x-slot name="heading">
            <div class="flex items-center gap-3">
                <x-filament::icon icon="heroicon-o-folder" class="h-5 w-5 text-primary-500" />
                Collections
            </div>
        </x-slot>

        <x-slot name="description">
            Organisez vos collections en hiérarchie. Utilisez les flèches pour réorganiser l'ordre.
        </x-slot>

        <x-slot name="headerEnd">
            <x-filament::badge color="primary" size="lg">
                {{ $this->getCollectionsTree()->count() }} {{ Str::plural('collection', $this->getCollectionsTree()->count()) }}
            </x-filament::badge>
        </x-slot>

        @if($this->getCollectionsTree()->isEmpty())
            <div class="text-center py-12">
                <div class="mx-auto h-16 w-16 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center mb-4">
                    <x-filament::icon icon="heroicon-o-folder-open" class="h-8 w-8 text-gray-400" />
                </div>
                <h3 class="text-base font-semibold text-gray-900 dark:text-white">Aucune collection</h3>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 max-w-sm mx-auto">
                    Ce groupe ne contient pas encore de collections. Commencez par en créer une nouvelle.
                </p>
            </div>
        @else
            <div class="space-y-1">
                @foreach($this->getCollectionsTree() as $index => $collection)
                    @include('filament.resources.collection-groups.partials.collection-tree-item', [
                        'collection' => $collection,
                        'level' => 0,
                        'isFirst' => $loop->first,
                        'isLast' => $loop->last,
                    ])
                @endforeach
            </div>
        @endif
    </x-filament::section>
</x-filament-panels::page>
