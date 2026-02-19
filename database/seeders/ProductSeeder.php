<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductType;
use App\Models\Attribute;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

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
            $product1 = Product::create([
                'product_type_id' => $stockType->id,
                'status' => 'draft',
                'brand' => null,
            ]);
            $this->attachAttributes($product1, [
                'name' => [
                    'value' => ['en' => 'My Product', 'fr' => 'Mon produit'],
                    'field_type' => 'Lunar\\FieldTypes\\TranslatedText',
                ],
                'description' => [
                    'value' => ['en' => '<p>Product description</p>', 'fr' => '<p>Description du produit</p>'],
                    'field_type' => 'Lunar\\FieldTypes\\TranslatedText',
                ],
            ]);

            // Produit 2
            $product2 = Product::create([
                'product_type_id' => $stockType->id,
                'status' => 'published',
                'brand' => 'Fashion Co',
            ]);
            $this->attachAttributes($product2, [
                'name' => [
                    'value' => ['en' => 'T-Shirt Blue', 'fr' => 'T-Shirt Bleu'],
                    'field_type' => 'Lunar\\FieldTypes\\TranslatedText',
                ],
                'description' => [
                    'value' => ['en' => '<p>A comfortable blue t-shirt</p>', 'fr' => '<p>Un t-shirt bleu confortable</p>'],
                    'field_type' => 'Lunar\\FieldTypes\\TranslatedText',
                ],
            ]);

            // Produit 3
            $product3 = Product::create([
                'product_type_id' => $stockType->id,
                'status' => 'published',
                'brand' => 'SportMax',
            ]);
            $this->attachAttributes($product3, [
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
            ]);
        }

        $digitalType = ProductType::where('name', 'Digital')->first();

        if ($digitalType) {
            $product4 = Product::create([
                'product_type_id' => $digitalType->id,
                'status' => 'published',
                'brand' => null,
            ]);
            $this->attachAttributes($product4, [
                'name' => [
                    'value' => ['en' => 'E-Book: Laravel Guide', 'fr' => 'E-Book: Guide Laravel'],
                    'field_type' => 'Lunar\\FieldTypes\\TranslatedText',
                ],
                'description' => [
                    'value' => ['en' => '<p>Complete guide to Laravel development</p>', 'fr' => '<p>Guide complet du développement Laravel</p>'],
                    'field_type' => 'Lunar\\FieldTypes\\TranslatedText',
                ],
                'date_fin_de_licence' => [
                    'value' => '2027-12-31',
                    'field_type' => 'Lunar\\FieldTypes\\Date',
                ],
            ]);
        }
    }

    /**
     * Attach attributes to a product
     */
    private function attachAttributes(Product $product, array $attributes): void
    {
        foreach ($attributes as $handle => $data) {
            $attribute = Attribute::where('handle', $handle)
                ->where('attribute_type', 'product')
                ->first();

            if ($attribute) {
                DB::table('attribute_values')->insert([
                    'attributable_type' => Product::class,
                    'attributable_id' => $product->id,
                    'attribute_id' => $attribute->id,
                    'value' => serialize($data),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
