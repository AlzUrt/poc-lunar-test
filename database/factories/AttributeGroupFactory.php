<?php

namespace Database\Factories;

use App\Models\AttributeGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AttributeGroup>
 */
class AttributeGroupFactory extends Factory
{
    protected $model = AttributeGroup::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'attributable_type' => 'product',
            'name' => collect(['en' => $this->faker->words(2, true)]),
            'handle' => $this->faker->unique()->slug(2),
            'position' => $this->faker->numberBetween(1, 100),
        ];
    }
}
