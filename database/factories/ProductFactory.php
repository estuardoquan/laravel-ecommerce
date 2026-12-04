<?php

namespace EQ\Laravel\Ecommerce\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\Illuminate\Database\Eloquent\Model>
 */
class ProductFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    public function modelName(): string
    {
        return config('ecommerce.models.product');
    }

    /**
     * Define the model's default state.
     *
     * @return array<string,mixed>
     */
    public function definition(): array
    {
        return [
            'description' => fake()->paragraph(),
            'name' => fake()->words(2, true),
            'slug' => fake()->unique()->slug()
        ];
    }

    /**
     * Indicate that model is active
     */
    public function active(): static
    {
        return $this->state(fn(array $attributes) => [
            'active' => true,
        ]);
    }

    /**
     * Indicate that model has multiplier
     */
    public function multiplier(): static
    {
        return $this->state(fn(array $attributes) => [
            'multiplier' => fake()->randomDigitNotNull(),
        ]);
    }
}
