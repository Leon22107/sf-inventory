<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\production;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\production>
 */
class productionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = production::class;

    public function definition()
    {
        return [
            'batch_number' => 'BATCH' . $this->faker->unique()->numerify('#####'),
            'machine_id' => 'MC-' . $this->faker->unique()->numerify('###'),
            'responsible' => $this->faker->name,
            'product_id' => Item::where('type', 'product')->inRandomOrder()->first()?->id,
            'total_product' => $this->faker->numberBetween(10, 100),
            'total_cost' => 0, // akan dihitung di seeder
            'date' => now(),
        ];
    }
}
