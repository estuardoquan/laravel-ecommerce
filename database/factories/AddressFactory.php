<?php

namespace EQ\Laravel\Ecommerce\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\Illuminate\Database\Eloquent\Model>
 */
class AddressFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    public function modelName(): string
    {
        return config('ecommerce.models.address');
    }

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'city' => fake()->city(),
            'country' => fake()->country(),
            'line_1' => fake()->streetAddress(),
            'state' => fake()->state(),
        ];
    }

    /**
     * Indicate that model has line_2
     */
    public function line_2(): static
    {
        return $this->state(fn(array $attributes) => [
            'line_2' => fake()->secondaryAddress(),
        ]);
    }

    /**
     * Indicate that model has zip_code
     */
    public function zip_code(): static
    {
        return $this->state(fn(array $attributes) => [
            'zip_code' => fake()->postcode(),
        ]);
    }
}
