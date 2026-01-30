<x-filament-panels::page>
    @php
        $attributes = $this->getAttributes();
    @endphp

    <x-filament::section>
        <x-slot name="heading">
            <div class="flex items-center gap-3">
                <x-filament::icon icon="heroicon-o-tag" class="h-5 w-5 text-gray-400" />
                Attributs
            </div>
        </x-slot>

        <x-slot name="description">
            Gérez les attributs de ce groupe. Vous pouvez les réorganiser, les modifier ou les supprimer.
        </x-slot>

        <x-slot name="headerEnd">
            <x-filament::badge color="primary" size="lg">
                {{ $attributes->count() }} {{ Str::plural('attribut', $attributes->count()) }}
            </x-filament::badge>
        </x-slot>

        @if($attributes->isEmpty())
            <div class="text-center py-12">
                <x-filament::icon icon="heroicon-o-tag" class="mx-auto h-12 w-12 text-gray-400" />
                <h3 class="mt-4 text-base font-semibold text-gray-900 dark:text-white">Aucun attribut</h3>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 max-w-sm mx-auto">
                    Ce groupe ne contient pas encore d'attributs. Commencez par créer un nouvel attribut en cliquant sur le bouton ci-dessus.
                </p>
            </div>
        @else
            <div class="space-y-4">
                @foreach($attributes as $attribute)
                    @include('filament.resources.attribute-groups.partials.attribute-list-item', ['attribute' => $attribute])
                @endforeach
            </div>
        @endif
    </x-filament::section>
</x-filament-panels::page>
