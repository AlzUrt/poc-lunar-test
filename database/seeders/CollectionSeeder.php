<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\CollectionGroup;
use Illuminate\Database\Seeder;

class CollectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crée des collections pour chaque groupe existant
        CollectionGroup::all()->each(function (CollectionGroup $group) {
            // Crée uniquement des collections racines (sans parent)
            Collection::factory()
                ->count(6) // 6 collections racines au lieu de 2 + 4 enfants
                ->create([
                    'collection_group_id' => $group->id,
                ]);
        });
    }
}