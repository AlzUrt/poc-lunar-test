<?php

namespace Database\Seeders;

use App\Models\AttributeGroup;
use Illuminate\Database\Seeder;

class AttributeGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Groupe "Details" pour les produits
        AttributeGroup::create([
            'attributable_type' => 'product',
            'name' => ['en' => 'Details', 'fr' => 'Détails'],
            'handle' => 'details',
            'position' => 1,
        ]);

        // Groupe "SEO" pour les produits
        AttributeGroup::create([
            'attributable_type' => 'product',
            'name' => ['en' => 'SEO', 'fr' => 'SEO'],
            'handle' => 'seo',
            'position' => 2,
        ]);

        // Groupe "Specifications" pour les produits
        AttributeGroup::create([
            'attributable_type' => 'product',
            'name' => ['en' => 'Specifications', 'fr' => 'Spécifications'],
            'handle' => 'specifications',
            'position' => 3,
        ]);

        // Groupe "Logiciel" pour les produits digitaux
        AttributeGroup::create([
            'attributable_type' => 'product',
            'name' => ['en' => 'Software', 'fr' => 'Logiciel'],
            'handle' => 'logiciel',
            'position' => 4,
        ]);

        // Groupe "Caractéristiques" pour les catégories (attributs liés aux catégories)
        AttributeGroup::create([
            'attributable_type' => 'category',
            'name' => ['en' => 'Features', 'fr' => 'Caractéristiques'],
            'handle' => 'features',
            'position' => 1,
        ]);
    }
}
