<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('productions', function (Blueprint $table) {
            $table->id(); // gunakan custom ID atau UUID seperti 'BATCH0001'
            $table->string('batch_number')->unique();
            $table->string('machine_id'); // input manual
            $table->string('responsible');
            $table->string('product_id');
            $table->integer('total_product')->default(0); // jumlah produk hasil produksi
            $table->decimal('total_cost', 15, 2)->default(0);
            $table->timestamp('date')->useCurrent();
            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('items')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productions');
    }
};
