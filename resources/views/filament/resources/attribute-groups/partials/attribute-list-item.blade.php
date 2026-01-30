@php
    use Illuminate\Support\Str;
    
    $typeConfig = match($attribute->type) {
        'text' => ['icon' => 'heroicon-o-document-text', 'color' => 'info', 'label' => 'Texte'],
        'richtext' => ['icon' => 'heroicon-o-bars-3-bottom-left', 'color' => 'warning', 'label' => 'Texte riche'],
        'number' => ['icon' => 'heroicon-o-hashtag', 'color' => 'success', 'label' => 'Nombre'],
        'toggle' => ['icon' => 'heroicon-o-check-circle', 'color' => 'warning', 'label' => 'Toggle'],
        'select' => ['icon' => 'heroicon-o-chevron-up-down', 'color' => 'primary', 'label' => 'Sélection'],
        'date' => ['icon' => 'heroicon-o-calendar', 'color' => 'danger', 'label' => 'Date'],
        'datetime' => ['icon' => 'heroicon-o-calendar-days', 'color' => 'danger', 'label' => 'Date & heure'],
        default => ['icon' => 'heroicon-o-tag', 'color' => 'gray', 'label' => ucfirst($attribute->type)],
    };
@endphp

<div wire:key="attribute-{{ $attribute->id }}">
    <x-filament::section collapsible>
        <x-slot name="heading">
            <div class="fi-section-header-heading flex items-center gap-3">
                <x-filament::badge color="gray" size="sm">
                    #{{ $attribute->position }}
                </x-filament::badge>
                
                <x-filament::badge :color="$typeConfig['color']" :icon="$typeConfig['icon']">
                    {{ $typeConfig['label'] }}
                </x-filament::badge>
                
                <span class="text-base font-semibold">
                    {{ $attribute->name['fr'] ?? $attribute->name['en'] ?? 'Sans nom' }}
                </span>
                
                <code class="text-xs font-mono px-2 py-0.5 rounded bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400">
                    {{ $attribute->handle }}
                </code>
            </div>
        </x-slot>

        <x-slot name="headerEnd">
            <div class="flex items-center gap-1">
                <x-filament::icon-button 
                    icon="heroicon-o-chevron-up" 
                    wire:click="moveUp({{ $attribute->id }})"
                    label="Monter"
                    size="sm"
                />
                <x-filament::icon-button 
                    icon="heroicon-o-chevron-down" 
                    wire:click="moveDown({{ $attribute->id }})"
                    label="Descendre"
                    size="sm"
                />
                <x-filament::icon-button 
                    icon="heroicon-o-pencil-square" 
                    wire:click="editAttribute({{ $attribute->id }})"
                    label="Modifier"
                    size="sm"
                    color="primary"
                />
                <x-filament::icon-button 
                    icon="heroicon-o-trash" 
                    wire:click="deleteAttribute({{ $attribute->id }})"
                    wire:confirm="Êtes-vous sûr de vouloir supprimer cet attribut ?"
                    label="Supprimer"
                    size="sm"
                    color="danger"
                />
            </div>
        </x-slot>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            {{-- Section --}}
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Section</p>
                <p class="mt-1">
                    <x-filament::badge color="gray">
                        {{ $attribute->section }}
                    </x-filament::badge>
                </p>
            </div>

            {{-- Valeur par défaut --}}
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Valeur par défaut</p>
                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                    @if($attribute->default_value)
                        <code class="text-xs font-mono px-1.5 py-0.5 rounded bg-gray-100 dark:bg-gray-800">
                            {{ Str::limit($attribute->default_value, 30) }}
                        </code>
                    @else
                        <span class="text-gray-400 italic">—</span>
                    @endif
                </p>
            </div>

            {{-- Règles de validation --}}
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Validation</p>
                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                    @if($attribute->validation_rules)
                        <code class="text-xs font-mono px-1.5 py-0.5 rounded bg-gray-100 dark:bg-gray-800">
                            {{ Str::limit($attribute->validation_rules, 30) }}
                        </code>
                    @else
                        <span class="text-gray-400 italic">—</span>
                    @endif
                </p>
            </div>

            {{-- Description --}}
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Description</p>
                <p class="mt-1 text-sm text-gray-900 dark:text-white">
                    @if($attribute->description && ($attribute->description['fr'] ?? $attribute->description['en'] ?? null))
                        {{ Str::limit($attribute->description['fr'] ?? $attribute->description['en'], 50) }}
                    @else
                        <span class="text-gray-400 italic">—</span>
                    @endif
                </p>
            </div>
        </div>

        {{-- Options --}}
        <div class="mt-4 flex flex-wrap items-center gap-2">
            @if($attribute->required)
                <x-filament::badge color="danger" icon="heroicon-s-exclamation-circle">
                    Requis
                </x-filament::badge>
            @endif
            
            @if($attribute->system)
                <x-filament::badge color="info" icon="heroicon-s-cog-6-tooth">
                    Système
                </x-filament::badge>
            @endif
            
            @if($attribute->searchable ?? false)
                <x-filament::badge color="success" icon="heroicon-s-magnifying-glass">
                    Recherchable
                </x-filament::badge>
            @endif
            
            @if($attribute->filterable ?? false)
                <x-filament::badge color="warning" icon="heroicon-s-funnel">
                    Filtrable
                </x-filament::badge>
            @endif

            @if(!$attribute->required && !$attribute->system && !($attribute->searchable ?? false) && !($attribute->filterable ?? false))
                <span class="text-sm text-gray-400 italic">Aucune option activée</span>
            @endif
        </div>
    </x-filament::section>
</div>
