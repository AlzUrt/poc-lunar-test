<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductType;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crée des produits pour chaque type de produit existant
        ProductType::all()->each(function (ProductType $productType) {
            Product::factory()
                ->count(5)
                ->create([
                    'product_type_id' => $productType->id,
                ]);
        });
    }
}
