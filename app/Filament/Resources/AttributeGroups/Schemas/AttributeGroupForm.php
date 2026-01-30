<?php

namespace App\Filament\Resources\AttributeGroups\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AttributeGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('attributable_type')
                    ->required(),
                TextInput::make('name.fr')
                    ->label('Nom')
                    ->required(),
                TextInput::make('handle')
                    ->required(),
                TextInput::make('position')
                    ->required()
                    ->numeric(),
            ]);
    }
}
