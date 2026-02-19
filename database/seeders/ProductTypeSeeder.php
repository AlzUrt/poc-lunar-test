<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\ProductType;
use Illuminate\Database\Seeder;

class ProductTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer le type "Stock" (produits physiques)
        $stockType = ProductType::create([
            'name' => 'Stock',
        ]);

        // Créer le type "Digital" (produits numériques)
        $digitalType = ProductType::create([
            'name' => 'Digital',
        ]);

        // Créer le type "Service"
        $serviceType = ProductType::create([
            'name' => 'Service',
        ]);

        // Attributs communs à tous les types (nom, description, SEO)
        $commonAttributes = Attribute::where('attribute_type', 'product')
            ->whereIn('handle', ['name', 'description', 'meta_title', 'meta_description'])
            ->pluck('id');

        // Attributs spécifiques aux produits physiques (poids, dimensions)
        $physicalAttributes = Attribute::where('attribute_type', 'product')
            ->whereIn('handle', ['weight', 'dimensions'])
            ->pluck('id');

        // Attributs spécifiques aux produits digitaux (date de fin de licence)
        $digitalAttributes = Attribute::where('attribute_type', 'product')
            ->whereIn('handle', ['date_fin_de_licence'])
            ->pluck('id');

        // Stock: tous les attributs communs + attributs physiques
        $stockType->mappedAttributes()->attach($commonAttributes);
        $stockType->mappedAttributes()->attach($physicalAttributes);

        // Digital: attributs communs + attributs digitaux
        $digitalType->mappedAttributes()->attach($commonAttributes);
        $digitalType->mappedAttributes()->attach($digitalAttributes);

        // Service: attributs communs uniquement
        $serviceType->mappedAttributes()->attach($commonAttributes);
    }
}
