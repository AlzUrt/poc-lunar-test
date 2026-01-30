<?php

namespace Database\Seeders;

use App\Models\CollectionGroup;
use Illuminate\Database\Seeder;

class CollectionGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CollectionGroup::factory()->count(2)->create();
    }
}
