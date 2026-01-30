<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\AttributeGroup;
use Illuminate\Database\Seeder;

class AttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crée des attributs pour chaque groupe existant
        AttributeGroup::all()->each(function (AttributeGroup $group) {
            Attribute::factory()
                ->count(3)
                ->create([
                    'attribute_group_id' => $group->id,
                ]);
        });
    }
}
