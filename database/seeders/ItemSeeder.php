<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 10 Produk + 20 Material
        Item::factory()->count(20)->state(['type' => 'material'])->create();
        Item::factory()->count(10)->state(['type' => 'product'])->create();
    }
}
