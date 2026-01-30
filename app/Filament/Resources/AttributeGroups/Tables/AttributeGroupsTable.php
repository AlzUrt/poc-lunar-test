<?php

namespace App\Filament\Resources\AttributeGroups\Tables;

use App\Filament\Resources\AttributeGroups\AttributeGroupResource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AttributeGroupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nom')
                    ->formatStateUsing(fn ($state) => $state['fr'] ?? $state['en'] ?? $state)
                    ->searchable(),
                TextColumn::make('attributable_type')
                    ->label('Type')
                    ->searchable(),
                TextColumn::make('handle')
                    ->searchable(),
                TextColumn::make('attributes_count')
                    ->label('Attributs')
                    ->counts('attributes'),
                TextColumn::make('position')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('manage_attributes')
                    ->label('Gérer les attributs')
                    ->icon('heroicon-o-tag')
                    ->url(fn ($record) => AttributeGroupResource::getUrl('attributes', ['record' => $record])),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
