<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['electronics', 'fashion', 'food', 'books', 'sports', 'furniture'];

        return [
            'name'        => $this->faker->words(3, true),
            'description' => $this->faker->paragraph(),
            'price'       => $this->faker->randomFloat(2, 10000, 50000000),
            'stock'       => $this->faker->numberBetween(0, 500),
            'category'    => $this->faker->randomElement($categories),
            'is_active'   => $this->faker->boolean(80),
        ];
    }

    /**
     * Inactive product state.
     */
    public function inactive(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_active' => false,
        ]);
    }
}
