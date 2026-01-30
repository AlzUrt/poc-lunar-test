<?php

namespace Database\Factories;

use App\Models\Attribute;
use App\Models\AttributeGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attribute>
 */
class AttributeFactory extends Factory
{
    protected $model = Attribute::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'attribute_type' => 'product',
            'attribute_group_id' => AttributeGroup::factory(),
            'position' => $this->faker->numberBetween(1, 100),
            'name' => collect(['en' => $this->faker->words(2, true)]),
            'handle' => $this->faker->unique()->slug(2),
            'section' => 'main',
            'type' => 'text',
            'required' => $this->faker->boolean(30),
            'default_value' => null,
            'configuration' => collect([]),
            'system' => false,
        ];
    }
}
