<?php

namespace EQ\Laravel\Ecommerce\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\Illuminate\Database\Eloquent\Model>
 */
class OrderDetailFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    public function modelName(): string
    {
        return config('ecommerce.models.order_detail');
    }

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'quantity' => fake()->randomDigitNotZero(),
        ];
    }
}
