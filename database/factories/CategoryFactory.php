<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\CategoryGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    protected $model = Category::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_group_id' => CategoryGroup::factory(),
            'type' => 'static',
            'attribute_data' => [
                'name' => $this->faker->words(2, true),
                'description' => $this->faker->sentence(),
            ],
            'sort' => 'custom',
        ];
    }

    /**
     * Indicate that the category is dynamic.
     */
    public function dynamic(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'dynamic',
        ]);
    }

    /**
     * Indicate that the category is a child of another category.
     */
    public function childOf(Category $parent): static
    {
        return $this->afterCreating(function (Category $category) use ($parent) {
            // Déplace la catégorie créée sous le parent en utilisant nestedset
            $category->appendToNode($parent)->save();
        });
    }
}
