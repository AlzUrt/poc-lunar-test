<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductType;
use App\Models\Attribute;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stockType = ProductType::where('name', 'Stock')->first();

        // Récupérer les attributs
        $nameAttr = Attribute::where('handle', 'name')->where('attribute_type', 'product')->first();
        $descAttr = Attribute::where('handle', 'description')->where('attribute_type', 'product')->first();
        $weightAttr = Attribute::where('handle', 'weight')->where('attribute_type', 'product')->first();

        if ($stockType) {
            // Produit 1
            $product1 = Product::create([
                'product_type_id' => $stockType->id,
                'status' => 'draft',
                'brand' => null,
            ]);

            if ($nameAttr) {
                $product1->attributes()->attach($nameAttr->id, [
                    'value_text' => json_encode(['en' => 'My Product', 'fr' => 'Mon produit']),
                ]);
            }

            if ($descAttr) {
                $product1->attributes()->attach($descAttr->id, [
                    'value_richtext' => json_encode(['en' => '<p>Product description</p>', 'fr' => '<p>Description du produit</p>']),
                ]);
            }

            // Produit 2
            $product2 = Product::create([
                'product_type_id' => $stockType->id,
                'status' => 'published',
                'brand' => 'Fashion Co',
            ]);

            if ($nameAttr) {
                $product2->attributes()->attach($nameAttr->id, [
                    'value_text' => json_encode(['en' => 'T-Shirt Blue', 'fr' => 'T-Shirt Bleu']),
                ]);
            }

            if ($descAttr) {
                $product2->attributes()->attach($descAttr->id, [
                    'value_richtext' => json_encode(['en' => '<p>A comfortable blue t-shirt</p>', 'fr' => '<p>Un t-shirt bleu confortable</p>']),
                ]);
            }

            // Produit 3
            $product3 = Product::create([
                'product_type_id' => $stockType->id,
                'status' => 'published',
                'brand' => 'SportMax',
            ]);

            if ($nameAttr) {
                $product3->attributes()->attach($nameAttr->id, [
                    'value_text' => json_encode(['en' => 'Running Shoes', 'fr' => 'Chaussures de course']),
                ]);
            }

            if ($descAttr) {
                $product3->attributes()->attach($descAttr->id, [
                    'value_richtext' => json_encode(['en' => '<p>Professional running shoes</p>', 'fr' => '<p>Chaussures de course professionnelles</p>']),
                ]);
            }

            if ($weightAttr) {
                $product3->attributes()->attach($weightAttr->id, [
                    'value_decimal' => 0.35,
                ]);
            }
        }

        $digitalType = ProductType::where('name', 'Digital')->first();

        if ($digitalType) {
            $product4 = Product::create([
                'product_type_id' => $digitalType->id,
                'status' => 'published',
                'brand' => null,
            ]);

            if ($nameAttr) {
                $product4->attributes()->attach($nameAttr->id, [
                    'value_text' => json_encode(['en' => 'E-Book: Laravel Guide', 'fr' => 'E-Book: Guide Laravel']),
                ]);
            }

            if ($descAttr) {
                $product4->attributes()->attach($descAttr->id, [
                    'value_richtext' => json_encode(['en' => '<p>Complete guide to Laravel development</p>', 'fr' => '<p>Guide complet du développement Laravel</p>']),
                ]);
            }
        }
    }
}
