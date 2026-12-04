<?php

namespace EQ\Laravel\Ecommerce\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\Illuminate\Database\Eloquent\Model>
 */
class PluFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    public function modelName(): string
    {
        return config('ecommerce.models.plu');
    }

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'price' => fake()->randomFloat(2, 10, 100),
            'sku' => fake()->unique()->regexify('[0-9A-Z]{3}(\-)?[0-9A-Z]{3}'),
        ];
    }

    /**
     * Indicate that model has slug
     */
    public function slug(): static
    {
        return $this->state(fn(array $attributes) => [
            'slug' => fake()->unique()->slug(),
        ]);
    }

    /**
     * Indicate that model has stock
     */
    public function stock(?int $stock = null): static
    {
        return $this->state(fn(array $attributes) => [
            'stock' => $stock ?? fake()->randomDigitNotZero() * 10,
        ]);
    }
}
