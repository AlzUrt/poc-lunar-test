<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Collections Tree --}}
        <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10">
            <div class="p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-950 dark:text-white mb-4">
                    Collections
                </h3>

                @if($this->getCollectionsTree()->isEmpty())
                    <div class="text-center py-12">
                        <x-filament::icon icon="heroicon-o-folder-open" class="mx-auto h-12 w-12 text-gray-400" />
                        <h3 class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">Aucune collection</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Commencez par créer une nouvelle collection.
                        </p>
                    </div>
                @else
                    <div class="space-y-1" wire:sortable="reorder">
                        @foreach($this->getCollectionsTree() as $collection)
                            @include('filament.resources.collection-groups.partials.collection-tree-item', ['collection' => $collection, 'level' => 0])
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-filament-panels::page>
