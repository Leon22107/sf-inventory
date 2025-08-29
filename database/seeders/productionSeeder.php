<?php

namespace Database\Seeders;

use App\Models\production;
use App\Models\production_item;
use Illuminate\Database\Seeder;

class productionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        production::factory(50)->create()->each(function ($production) {
            $totalCost = 0;

            // Tambahkan antara 2-5 komposisi bahan/material
            for ($i = 0; $i < rand(2, 5); $i++) {
                $material = \App\Models\Item::where('type', 'material')->inRandomOrder()->first();

                if ($material) {
                    $qty = fake()->randomFloat(2, 0.5, 10);
                    $price = $material->price;
                    $cost = $qty * $price;

                    $totalCost += $cost;

                    production_item::create([
                        'production_id' => $production->id,
                        'item_id' => $material->id,
                        'unit' => $material->unit,
                        'qty' => $qty,
                    ]);
                }
            }

            $production->update(['total_cost' => $totalCost]);
        });
    }
}
