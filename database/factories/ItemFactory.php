<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected static $skuCounter = 1000;

    public function definition(): array
    {
        $type = $this->faker->randomElement(['product', 'material']);
        $prefix = $type === 'product' ? 'P' : 'M';

        return [
            'id' => $prefix . $this->faker->unique()->numerify('#####'),
            'type' => $type,
            'name' => ucfirst($this->faker->unique()->word),
            'sku' => strtoupper($prefix . self::$skuCounter++),
            'unit' => $this->faker->randomElement(['pcs', 'kg', 'liter']),
            'start' => 0,
            'current' => $this->faker->numberBetween(0, 100),
            'minimal' => $this->faker->numberBetween(5, 20),
            'price' => $this->faker->numberBetween(500, 50000),
        ];
    }
}
