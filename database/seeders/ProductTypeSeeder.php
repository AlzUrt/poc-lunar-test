<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\ProductType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer le type "Stock"
        $stockType = ProductType::create([
            'name' => 'Stock',
        ]);

        // Créer le type "Digital"
        $digitalType = ProductType::create([
            'name' => 'Digital',
        ]);

        // Créer le type "Service"
        $serviceType = ProductType::create([
            'name' => 'Service',
        ]);

        // Associer les attributs aux types de produits via la table attributables
        $attributes = Attribute::where('attribute_type', 'product')->get();

        foreach ([$stockType, $digitalType, $serviceType] as $productType) {
            foreach ($attributes as $attribute) {
                DB::table('attributables')->insert([
                    'attributable_type' => 'product_type',
                    'attributable_id' => $productType->id,
                    'attribute_id' => $attribute->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
