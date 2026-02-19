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

        // Attributs du groupe "Logiciel"
        $logicielGroup = AttributeGroup::where('handle', 'logiciel')->first();

        if ($logicielGroup) {
            Attribute::create([
                'attribute_type' => 'product',
                'attribute_group_id' => $logicielGroup->id,
                'position' => 1,
                'name' => ['en' => 'License End Date', 'fr' => 'Date de fin de licence'],
                'description' => ['en' => 'End date of the software license', 'fr' => 'Date de fin de la licence logicielle'],
                'handle' => 'date_fin_de_licence',
                'section' => 'main',
                'type' => 'Lunar\\FieldTypes\\Date',
                'required' => false,
                'default_value' => null,
                'configuration' => [],
                'system' => false,
            ]);
        }

        // Attributs pour les catégories
        $featuresGroup = AttributeGroup::where('handle', 'features')->first();

        if ($featuresGroup) {
            // Taille d'écran (pour la catégorie Écrans)
            Attribute::create([
                'attribute_type' => 'category',
                'attribute_group_id' => $featuresGroup->id,
                'position' => 1,
                'name' => ['en' => 'Screen Size', 'fr' => 'Taille d\'\u00e9cran'],
                'description' => ['en' => 'Screen size in inches', 'fr' => 'Taille de l\'\u00e9cran en pouces'],
                'handle' => 'screen_size',
                'section' => 'main',
                'type' => 'Lunar\\FieldTypes\\Number',
                'required' => false,
                'default_value' => null,
                'configuration' => ['min' => 1, 'max' => 100],
                'system' => false,
            ]);

            // Connectivité (Filaire / Sans fil)
            Attribute::create([
                'attribute_type' => 'category',
                'attribute_group_id' => $featuresGroup->id,
                'position' => 2,
                'name' => ['en' => 'Connectivity', 'fr' => 'Connectivité'],
                'description' => ['en' => '', 'fr' => ''],
                'handle' => 'connectivity',
                'section' => 'main',
                'type' => 'Lunar\\FieldTypes\\Dropdown',
                'required' => false,
                'default_value' => null,
                'configuration' => [
                    'options' => [
                        ['value' => 'wired', 'label' => ['en' => 'Wired', 'fr' => 'Filaire']],
                        ['value' => 'wireless', 'label' => ['en' => 'Wireless', 'fr' => 'Sans fil']],
                        ['value' => 'both', 'label' => ['en' => 'Both', 'fr' => 'Les deux']],
                    ],
                ],
                'system' => false,
            ]);

            // Rétroéclairage (RGB / Standard / Aucun)
            Attribute::create([
                'attribute_type' => 'category',
                'attribute_group_id' => $featuresGroup->id,
                'position' => 3,
                'name' => ['en' => 'Backlight', 'fr' => 'Rétroéclairage'],
                'description' => ['en' => '', 'fr' => ''],
                'handle' => 'backlight',
                'section' => 'main',
                'type' => 'Lunar\\FieldTypes\\Dropdown',
                'required' => false,
                'default_value' => null,
                'configuration' => [
                    'options' => [
                        ['value' => 'none', 'label' => ['en' => 'None', 'fr' => 'Aucun']],
                        ['value' => 'standard', 'label' => ['en' => 'Standard', 'fr' => 'Standard']],
                        ['value' => 'rgb', 'label' => ['en' => 'RGB', 'fr' => 'RGB']],
                    ],
                ],
                'system' => false,
            ]);

            // Type de clavier (Mécanique / Membrane)
            Attribute::create([
                'attribute_type' => 'category',
                'attribute_group_id' => $featuresGroup->id,
                'position' => 4,
                'name' => ['en' => 'Keyboard Type', 'fr' => 'Type de clavier'],
                'description' => ['en' => '', 'fr' => ''],
                'handle' => 'keyboard_type',
                'section' => 'main',
                'type' => 'Lunar\\FieldTypes\\Dropdown',
                'required' => false,
                'default_value' => null,
                'configuration' => [
                    'options' => [
                        ['value' => 'mechanical', 'label' => ['en' => 'Mechanical', 'fr' => 'Mécanique']],
                        ['value' => 'membrane', 'label' => ['en' => 'Membrane', 'fr' => 'Membrane']],
                        ['value' => 'optical', 'label' => ['en' => 'Optical', 'fr' => 'Optique']],
                    ],
                ],
                'system' => false,
            ]);

            // Type de bureau (pour Mobilier)
            Attribute::create([
                'attribute_type' => 'category',
                'attribute_group_id' => $featuresGroup->id,
                'position' => 5,
                'name' => ['en' => 'Desk Type', 'fr' => 'Type de bureau'],
                'description' => ['en' => '', 'fr' => ''],
                'handle' => 'desk_type',
                'section' => 'main',
                'type' => 'Lunar\\FieldTypes\\Dropdown',
                'required' => false,
                'default_value' => null,
                'configuration' => [
                    'options' => [
                        ['value' => 'straight', 'label' => ['en' => 'Straight', 'fr' => 'Droit']],
                        ['value' => 'corner', 'label' => ['en' => 'Corner', 'fr' => 'Angle']],
                        ['value' => 'standing', 'label' => ['en' => 'Sit-Stand', 'fr' => 'Assis-debout']],
                    ],
                ],
                'system' => false,
            ]);

            // Type de siège
            Attribute::create([
                'attribute_type' => 'category',
                'attribute_group_id' => $featuresGroup->id,
                'position' => 6,
                'name' => ['en' => 'Chair Type', 'fr' => 'Type de siège'],
                'description' => ['en' => '', 'fr' => ''],
                'handle' => 'chair_type',
                'section' => 'main',
                'type' => 'Lunar\\FieldTypes\\Dropdown',
                'required' => false,
                'default_value' => null,
                'configuration' => [
                    'options' => [
                        ['value' => 'executive', 'label' => ['en' => 'Executive', 'fr' => 'Direction']],
                        ['value' => 'operator', 'label' => ['en' => 'Operator', 'fr' => 'Opérateur']],
                        ['value' => 'ergonomic', 'label' => ['en' => 'Ergonomic', 'fr' => 'Ergonomique']],
                        ['value' => 'gaming', 'label' => ['en' => 'Gaming', 'fr' => 'Gaming']],
                    ],
                ],
                'system' => false,
            ]);

            // Résolution d'écran
            Attribute::create([
                'attribute_type' => 'category',
                'attribute_group_id' => $featuresGroup->id,
                'position' => 7,
                'name' => ['en' => 'Resolution', 'fr' => 'Résolution'],
                'description' => ['en' => '', 'fr' => ''],
                'handle' => 'resolution',
                'section' => 'main',
                'type' => 'Lunar\\FieldTypes\\Dropdown',
                'required' => false,
                'default_value' => null,
                'configuration' => [
                    'options' => [
                        ['value' => 'fhd', 'label' => ['en' => 'Full HD (1920x1080)', 'fr' => 'Full HD (1920x1080)']],
                        ['value' => 'qhd', 'label' => ['en' => 'QHD (2560x1440)', 'fr' => 'QHD (2560x1440)']],
                        ['value' => '4k', 'label' => ['en' => '4K (3840x2160)', 'fr' => '4K (3840x2160)']],
                        ['value' => 'ultrawide', 'label' => ['en' => 'Ultrawide', 'fr' => 'Ultrawide']],
                    ],
                ],
                'system' => false,
            ]);
        }
    }
}
