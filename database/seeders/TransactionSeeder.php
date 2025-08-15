<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\transactions;
use App\Models\transactionsItems;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        transactions::factory(10)->create()->each(function ($transaction) {
        $items = Item::inRandomOrder()->take(rand(1, 5))->get();

        $total = 0;
        foreach ($items as $item) {
            $qty = rand(1, 10);
            $price = $item->price;

            transactionsItems::create([
                'transaction_id' => $transaction->id,
                'item_id' => $item->id,
                'qty' => $qty,
                'price' => $price,
            ]);

            $total += $qty * $price;
        }

        // Update transaction total sesuai type
        if ($transaction->type === 'sale') {
            $transaction->update(['credit' => $total]);
        } else {
            $transaction->update(['debt' => $total]);
        }
    });
    }
}
