<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Attributes List --}}
        <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10">
            <div class="p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-950 dark:text-white mb-4">
                    Attributs
                </h3>

                @php
                    $attributes = $this->getAttributes();
                @endphp

                @if($attributes->isEmpty())
                    <div class="text-center py-12">
                        <x-filament::icon icon="heroicon-o-tag" class="mx-auto h-12 w-12 text-gray-400" />
                        <h3 class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">Aucun attribut</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Commencez par créer un nouvel attribut.
                        </p>
                    </div>
                @else
                    <div class="space-y-1">
                        @foreach($attributes as $attribute)
                            @include('filament.resources.attribute-groups.partials.attribute-list-item', ['attribute' => $attribute])
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-filament-panels::page>
