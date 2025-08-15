<?php

namespace Database\Factories;

use App\Models\partners;
use App\Models\transactions;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionsFactory extends Factory
{
    protected $model = transactions::class;

    public function definition()
    {
        $type = $this->faker->randomElement(['sale', 'purchase']);
        $prefix = $type === 'sale' ? 'S' : 'B';

        return [
            'id' => $prefix . $this->faker->unique()->numerify('#####'),
            'partner_id' => function () {
                $partner = partners::inRandomOrder()->first();
                return $partner ? $partner->id : partners::factory()->create()->id;
            },
            'type' => $type,
            'date' => $this->faker->dateTimeThisYear(),
        ];
    }
}
