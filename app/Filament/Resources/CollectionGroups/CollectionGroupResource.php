<?php

namespace App\Filament\Resources\CollectionGroups;

use App\Filament\Resources\CollectionGroups\Pages\CreateCollectionGroup;
use App\Filament\Resources\CollectionGroups\Pages\EditCollectionGroup;
use App\Filament\Resources\CollectionGroups\Pages\ListCollectionGroups;
use App\Filament\Resources\CollectionGroups\Pages\ManageCollectionAttributes;
use App\Filament\Resources\CollectionGroups\Pages\ManageCollections;
use App\Filament\Resources\CollectionGroups\Schemas\CollectionGroupForm;
use App\Filament\Resources\CollectionGroups\Tables\CollectionGroupsTable;
use App\Models\CollectionGroup;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CollectionGroupResource extends Resource
{
    protected static ?string $model = CollectionGroup::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return CollectionGroupForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CollectionGroupsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCollectionGroups::route('/'),
            'create' => CreateCollectionGroup::route('/create'),
            'edit' => EditCollectionGroup::route('/{record}/edit'),
            'collections' => ManageCollections::route('/{record}/collections'),
            'collection-attributes' => ManageCollectionAttributes::route('/{record}/collections/{collectionId}/attributes'),
        ];
    }
}
