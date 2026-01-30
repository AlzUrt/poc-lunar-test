<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_type_id')
                    ->relationship('productType', 'name')
                    ->required(),
                TextInput::make('status')
                    ->required(),
                TextInput::make('attribute_data')
                    ->required(),
                TextInput::make('brand'),
            ]);
    }
}
