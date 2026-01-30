<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\Category;
use App\Models\CategoryGroup;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer le groupe "Équipement informatique"
        $equipementInfo = CategoryGroup::where('handle', 'equipement-informatique')->first();

        if ($equipementInfo) {
            $this->seedEquipementInformatique($equipementInfo);
        }

        // Récupérer le groupe "Mobilier de bureau"
        $mobilier = CategoryGroup::where('handle', 'mobilier-bureau')->first();

        if ($mobilier) {
            $this->seedMobilierBureau($mobilier);
        }

        // Récupérer le groupe "Fournitures"
        $fournitures = CategoryGroup::where('handle', 'fournitures')->first();

        if ($fournitures) {
            $this->seedFournitures($fournitures);
        }
    }

    private function createRootCategory(CategoryGroup $group, string $name): Category
    {
        $category = new Category([
            'category_group_id' => $group->id,
            'type' => 'static',
            'attribute_data' => ['name' => $name],
            'sort' => 'custom',
        ]);
        $category->makeRoot()->save();
        
        return $category->fresh();
    }

    private function createChildCategory(Category $parent, string $name): Category
    {
        $category = new Category([
            'category_group_id' => $parent->category_group_id,
            'type' => 'static',
            'attribute_data' => ['name' => $name],
            'sort' => 'custom',
        ]);
        $category->appendToNode($parent)->save();
        
        return $category->fresh();
    }

    private function attachAttributes(Category $category, array $handles): void
    {
        $attributeIds = Attribute::whereIn('handle', $handles)->pluck('id');
        $category->mappedAttributes()->attach($attributeIds);
    }

    private function seedEquipementInformatique(CategoryGroup $group): void
    {
        // Catégorie racine: Équipement de bureau
        $equipementBureau = $this->createRootCategory($group, 'Équipement de bureau');

        // Sous-catégorie: Clavier - avec attributs type de clavier, rétroéclairage, connectivité
        $clavier = $this->createChildCategory($equipementBureau, 'Clavier');
        $this->attachAttributes($clavier, ['keyboard_type', 'backlight', 'connectivity']);

        // Sous-catégorie: Souris - avec attribut connectivité
        $souris = $this->createChildCategory($equipementBureau, 'Souris');
        $this->attachAttributes($souris, ['connectivity']);

        // Sous-catégorie: Écrans - avec attributs taille d'écran, résolution
        $ecrans = $this->createChildCategory($equipementBureau, 'Écrans');
        $this->attachAttributes($ecrans, ['screen_size', 'resolution']);

        // Sous-catégorie: Casques audio - avec attribut connectivité
        $casques = $this->createChildCategory($equipementBureau, 'Casques audio');
        $this->attachAttributes($casques, ['connectivity']);

        // Sous-catégorie: Webcams
        $webcams = $this->createChildCategory($equipementBureau, 'Webcams');
        $this->attachAttributes($webcams, ['resolution']);
    }

    private function seedMobilierBureau(CategoryGroup $group): void
    {
        // Catégorie racine: Bureaux - avec attribut type de bureau
        $bureaux = $this->createRootCategory($group, 'Bureaux');
        $this->attachAttributes($bureaux, ['desk_type']);

        // Catégorie racine: Sièges - avec attribut type de siège
        $sieges = $this->createRootCategory($group, 'Sièges');
        $this->attachAttributes($sieges, ['chair_type']);

        // Catégorie racine: Rangements
        $rangements = $this->createRootCategory($group, 'Rangements');
    }

    private function seedFournitures(CategoryGroup $group): void
    {
        // Catégorie racine: Papeterie
        $papeterie = $this->createRootCategory($group, 'Papeterie');
        $this->createChildCategory($papeterie, 'Papier');
        $this->createChildCategory($papeterie, 'Stylos');
        $this->createChildCategory($papeterie, 'Classeurs');

        // Catégorie racine: Consommables informatiques
        $consommables = $this->createRootCategory($group, 'Consommables informatiques');
        $this->createChildCategory($consommables, 'Cartouches d\'encre');
        $this->createChildCategory($consommables, 'Toners');
    }
}
