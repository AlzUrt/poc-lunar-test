<?php

namespace Database\Factories;

use App\Models\CollectionGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CollectionGroup>
 */
class CollectionGroupFactory extends Factory
{
    protected $model = CollectionGroup::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->words(2, true),
            'handle' => $this->faker->unique()->slug(2),
        ];
    }
}
