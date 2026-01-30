<?php

namespace Database\Factories;

use App\Models\Collection;
use App\Models\CollectionGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Collection>
 */
class CollectionFactory extends Factory
{
    protected $model = Collection::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'collection_group_id' => CollectionGroup::factory(),
            'type' => 'static',
            'attribute_data' => [
                'name' => $this->faker->words(2, true),
                'description' => $this->faker->sentence(),
            ],
            'sort' => 'custom',
        ];
    }

    /**
     * Indicate that the collection is dynamic.
     */
    public function dynamic(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'dynamic',
        ]);
    }

    /**
     * Indicate that the collection is a child of another collection.
     */
    public function childOf(Collection $parent): static
    {
        return $this->afterCreating(function (Collection $collection) use ($parent) {
            // Déplace la collection créée sous le parent en utilisant nestedset
            $collection->appendToNode($parent)->save();
        });
    }
}