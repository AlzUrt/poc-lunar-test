<x-filament-panels::page>
    @php
        $attributesByGroup = $this->getAttributesByGroup();
        $totalCount = $attributesByGroup->flatten()->count();
        $collectionName = $this->collection->attribute_data['name'] ?? 'Sans nom';
    @endphp

    <x-filament::section>
        <x-slot name="heading">
            <div class="flex items-center gap-3">
                <x-filament::icon icon="heroicon-o-tag" class="h-5 w-5 text-gray-400" />
                Attributs associés à "{{ $collectionName }}"
            </div>
        </x-slot>

        <x-slot name="description">
            Gérez les attributs associés à cette collection. Ces attributs permettent de définir les caractéristiques des éléments de cette collection.
        </x-slot>

        <x-slot name="headerEnd">
            <x-filament::badge color="primary" size="lg">
                {{ $totalCount }} {{ Str::plural('attribut', $totalCount) }}
            </x-filament::badge>
        </x-slot>

        @if($attributesByGroup->isEmpty())
            <div class="text-center py-12">
                <x-filament::icon icon="heroicon-o-tag" class="mx-auto h-12 w-12 text-gray-400" />
                <h3 class="mt-4 text-base font-semibold text-gray-900 dark:text-white">Aucun attribut associé</h3>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 max-w-sm mx-auto">
                    Cette collection n'a pas encore d'attributs associés. Cliquez sur "Associer des attributs" pour en ajouter.
                </p>
            </div>
        @else
            <div class="space-y-6">
                @foreach($attributesByGroup as $groupName => $attributes)
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                        <div class="bg-gray-50 dark:bg-gray-800 px-4 py-3 border-b border-gray-200 dark:border-gray-700">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $groupName }}
                                </h3>
                                <x-filament::badge color="gray" size="sm">
                                    {{ $attributes->count() }}
                                </x-filament::badge>
                            </div>
                        </div>
                        <div class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($attributes as $attribute)
                                <div class="px-4 py-3 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                                    <div class="flex items-center gap-3">
                                        <div>
                                            <p class="text-sm font-medium text-gray-900 dark:text-white">
                                                {{ $attribute->name['default'] ?? $attribute->handle }}
                                            </p>
                                            <div class="flex items-center gap-2 mt-1">
                                                <x-filament::badge color="gray" size="sm">
                                                    {{ $attribute->handle }}
                                                </x-filament::badge>
                                                <x-filament::badge color="info" size="sm">
                                                    {{ $attribute->type }}
                                                </x-filament::badge>
                                                @if($attribute->required)
                                                    <x-filament::badge color="warning" size="sm">
                                                        Requis
                                                    </x-filament::badge>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <x-filament::icon-button
                                            icon="heroicon-o-x-mark"
                                            color="danger"
                                            size="sm"
                                            wire:click="detachAttribute({{ $attribute->id }})"
                                            wire:confirm="Êtes-vous sûr de vouloir dissocier cet attribut ?"
                                        />
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </x-filament::section>
</x-filament-panels::page>
