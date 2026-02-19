<?php

namespace Database\Factories;

use App\Models\Attribute;
use App\Models\Product;
use App\Models\ProductType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_type_id' => ProductType::factory(),
            'status' => $this->faker->randomElement(['draft', 'published', 'archived']),
            'brand' => $this->faker->optional()->company(),
        ];
    }

    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Product $product) {
            // Créer des attributs de base pour le produit
            $this->createAttribute($product, 'name', [
                'value' => $this->faker->words(3, true),
                'field_type' => 'Lunar\\FieldTypes\\Text',
            ]);

            $this->createAttribute($product, 'description', [
                'value' => $this->faker->sentence(),
                'field_type' => 'Lunar\\FieldTypes\\Text',
            ]);
        });
    }

    /**
     * Create an attribute for a product
     */
    private function createAttribute(Product $product, string $handle, array $data): void
    {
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

    /**
     * Indicate that the product is published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
        ]);
    }

    /**
     * Indicate that the product is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
        ]);
    }
}
