<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'                  => fake()->words(3, true),
            'sku'                   => strtoupper(fake()->unique()->bothify('??-####')),
            'category_id'           => Category::factory(),
            'description'           => fake()->sentence(),
            'price'                 => fake()->randomFloat(2, 5, 200),
            'stock_quantity'        => fake()->numberBetween(10, 100),
            'is_active'             => true,
            'requires_prescription' => false,
            'rating'                => 0,
        ];
    }

    public function withPrescription(): static
    {
        return $this->state(['requires_prescription' => true]);
    }

    public function outOfStock(): static
    {
        return $this->state(['stock_quantity' => 0]);
    }
}
