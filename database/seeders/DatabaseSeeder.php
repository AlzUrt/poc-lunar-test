<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Note: WithoutModelEvents désactivé car le nestedset (categories) nécessite les events
    // use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            AttributeGroupSeeder::class,
            AttributeSeeder::class,
            ProductTypeSeeder::class,
            ProductSeeder::class,
            CategoryGroupSeeder::class,
            CategorySeeder::class,
        ]);
    }
}
