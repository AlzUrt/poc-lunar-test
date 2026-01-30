<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\AttributeGroup;
use Illuminate\Database\Seeder;

class AttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $detailsGroup = AttributeGroup::where('handle', 'details')->first();
        $seoGroup = AttributeGroup::where('handle', 'seo')->first();
        $specificationsGroup = AttributeGroup::where('handle', 'specifications')->first();

        // Attributs du groupe "Details"
        if ($detailsGroup) {
            Attribute::create([
                'attribute_type' => 'product',
                'attribute_group_id' => $detailsGroup->id,
                'position' => 1,
                'name' => ['en' => 'Name', 'fr' => 'Nom'],
                'description' => ['en' => '', 'fr' => ''],
                'handle' => 'name',
                'section' => 'main',
                'type' => 'Lunar\\FieldTypes\\TranslatedText',
                'required' => true,
                'default_value' => null,
                'configuration' => ['richtext' => false],
                'system' => true,
            ]);

            Attribute::create([
                'attribute_type' => 'product',
                'attribute_group_id' => $detailsGroup->id,
                'position' => 2,
                'name' => ['en' => 'Description', 'fr' => 'Description'],
                'description' => ['en' => '', 'fr' => ''],
                'handle' => 'description',
                'section' => 'main',
                'type' => 'Lunar\\FieldTypes\\TranslatedText',
                'required' => false,
                'default_value' => null,
                'configuration' => ['richtext' => true],
                'system' => false,
            ]);
        }

        // Attributs du groupe "SEO"
        if ($seoGroup) {
            Attribute::create([
                'attribute_type' => 'product',
                'attribute_group_id' => $seoGroup->id,
                'position' => 1,
                'name' => ['en' => 'Meta Title', 'fr' => 'Titre Meta'],
                'description' => ['en' => '', 'fr' => ''],
                'handle' => 'meta_title',
                'section' => 'main',
                'type' => 'Lunar\\FieldTypes\\TranslatedText',
                'required' => false,
                'default_value' => null,
                'configuration' => ['richtext' => false],
                'system' => false,
            ]);

            Attribute::create([
                'attribute_type' => 'product',
                'attribute_group_id' => $seoGroup->id,
                'position' => 2,
                'name' => ['en' => 'Meta Description', 'fr' => 'Description Meta'],
                'description' => ['en' => '', 'fr' => ''],
                'handle' => 'meta_description',
                'section' => 'main',
                'type' => 'Lunar\\FieldTypes\\TranslatedText',
                'required' => false,
                'default_value' => null,
                'configuration' => ['richtext' => false],
                'system' => false,
            ]);
        }

        // Attributs du groupe "Specifications"
        if ($specificationsGroup) {
            Attribute::create([
                'attribute_type' => 'product',
                'attribute_group_id' => $specificationsGroup->id,
                'position' => 1,
                'name' => ['en' => 'Weight', 'fr' => 'Poids'],
                'description' => ['en' => 'Product weight in kg', 'fr' => 'Poids du produit en kg'],
                'handle' => 'weight',
                'section' => 'main',
                'type' => 'Lunar\\FieldTypes\\Number',
                'required' => false,
                'default_value' => null,
                'configuration' => ['min' => 0],
                'system' => false,
            ]);

            Attribute::create([
                'attribute_type' => 'product',
                'attribute_group_id' => $specificationsGroup->id,
                'position' => 2,
                'name' => ['en' => 'Dimensions', 'fr' => 'Dimensions'],
                'description' => ['en' => '', 'fr' => ''],
                'handle' => 'dimensions',
                'section' => 'main',
                'type' => 'Lunar\\FieldTypes\\Text',
                'required' => false,
                'default_value' => null,
                'configuration' => [],
                'system' => false,
            ]);
        }
    }
}
