<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\production_item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\production_item>
 */
class production_itemsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = production_item::class;

    public function definition()
    {
        return [
            'item_id' => Item::where('type', 'material')->inRandomOrder()->first()?->id,
            'unit' => $this->faker->randomElement(['kg', 'pcs', 'liter']),
            'qty' => $this->faker->randomFloat(2, 0.5, 5),
        ];
    }
}
