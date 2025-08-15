<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Item::where('type', 'product')->get();
        $materials = Item::where('type', 'material')->get();

        foreach ($products as $product) {
            $usedMaterials = $materials->random(rand(1, 5));
            foreach ($usedMaterials as $material) {
                DB::table('compositions')->insert([
                    'product_id' => $product->id,
                    'material_id' => $material->id,
                    'quantity' => rand(1, 10),
                    'unit' => $material->unit,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
