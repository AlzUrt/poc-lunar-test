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
        $stockType = ProductType::where('name', 'Stock')->first();

        if ($stockType) {
            // Produit 1
            Product::create([
                'product_type_id' => $stockType->id,
                'status' => 'draft',
                'attribute_data' => [
                    'name' => [
                        'value' => ['en' => 'My Product', 'fr' => 'Mon produit'],
                        'field_type' => 'Lunar\\FieldTypes\\TranslatedText',
                    ],
                    'description' => [
                        'value' => ['en' => '<p>Product description</p>', 'fr' => '<p>Description du produit</p>'],
                        'field_type' => 'Lunar\\FieldTypes\\TranslatedText',
                    ],
                ],
                'brand' => null,
            ]);

            // Produit 2
            Product::create([
                'product_type_id' => $stockType->id,
                'status' => 'published',
                'attribute_data' => [
                    'name' => [
                        'value' => ['en' => 'T-Shirt Blue', 'fr' => 'T-Shirt Bleu'],
                        'field_type' => 'Lunar\\FieldTypes\\TranslatedText',
                    ],
                    'description' => [
                        'value' => ['en' => '<p>A comfortable blue t-shirt</p>', 'fr' => '<p>Un t-shirt bleu confortable</p>'],
                        'field_type' => 'Lunar\\FieldTypes\\TranslatedText',
                    ],
                ],
                'brand' => 'Fashion Co',
            ]);

            // Produit 3
            Product::create([
                'product_type_id' => $stockType->id,
                'status' => 'published',
                'attribute_data' => [
                    'name' => [
                        'value' => ['en' => 'Running Shoes', 'fr' => 'Chaussures de course'],
                        'field_type' => 'Lunar\\FieldTypes\\TranslatedText',
                    ],
                    'description' => [
                        'value' => ['en' => '<p>Professional running shoes</p>', 'fr' => '<p>Chaussures de course professionnelles</p>'],
                        'field_type' => 'Lunar\\FieldTypes\\TranslatedText',
                    ],
                    'weight' => [
                        'value' => 0.35,
                        'field_type' => 'Lunar\\FieldTypes\\Number',
                    ],
                ],
                'brand' => 'SportMax',
            ]);
        }

        $digitalType = ProductType::where('name', 'Digital')->first();

        if ($digitalType) {
            Product::create([
                'product_type_id' => $digitalType->id,
                'status' => 'published',
                'attribute_data' => [
                    'name' => [
                        'value' => ['en' => 'E-Book: Laravel Guide', 'fr' => 'E-Book: Guide Laravel'],
                        'field_type' => 'Lunar\\FieldTypes\\TranslatedText',
                    ],
                    'description' => [
                        'value' => ['en' => '<p>Complete guide to Laravel development</p>', 'fr' => '<p>Guide complet du développement Laravel</p>'],
                        'field_type' => 'Lunar\\FieldTypes\\TranslatedText',
                    ],
                ],
                'brand' => null,
            ]);
        }
    }
}
