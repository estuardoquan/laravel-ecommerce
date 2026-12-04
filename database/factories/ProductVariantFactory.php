<?php

namespace EQ\Laravel\Ecommerce\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\Illuminate\Database\Eloquent\Model>
 */
class ProductVariantFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    public function modelName(): string
    {
        return config('ecommerce.models.product_variant');
    }

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => fake()->word(),
            'value' => fake()->word(),
        ];
    }

    /**
     * Indicate that model is active
     */
    public function order(): static
    {
        return $this->state(fn(array $attributes) => [
            'order' => fake()->randomDigit(),
        ]);
    }
}
