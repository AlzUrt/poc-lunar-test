<?php

namespace Database\Seeders;

use App\Models\CategoryGroup;
use Illuminate\Database\Seeder;

class CategoryGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $groups = [
            [
                'name' => 'Équipement informatique',
                'handle' => 'equipement-informatique',
            ],
            [
                'name' => 'Mobilier de bureau',
                'handle' => 'mobilier-bureau',
            ],
            [
                'name' => 'Fournitures',
                'handle' => 'fournitures',
            ],
        ];

        foreach ($groups as $group) {
            CategoryGroup::create($group);
        }
    }
}
