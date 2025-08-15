<?php

namespace Database\Factories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Composition>
 */
class CompositionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $product = Item::where('type', 'product')->inRandomOrder()->first();
        $material = Item::where('type', 'material')->inRandomOrder()->first();

        // Hindari relasi diri sendiri atau duplikat
        if (!$product || !$material || $product->id === $material->id) {
            return []; // akan dilewati
        }

        return [
            'product_id' => $product->id,
            'material_id' => $material->id,
            'quantity' => $this->faker->randomFloat(2, 1, 10),
            'unit' => $material->unit,
        ];
    }
}
