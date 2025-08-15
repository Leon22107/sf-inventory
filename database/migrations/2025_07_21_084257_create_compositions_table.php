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
        Schema::create('compositions', function (Blueprint $table) {
            $table->id();
            $table->string('product_id'); // FK to items.id
            $table->string('material_id'); // FK to items.id
            $table->float('quantity');
            $table->string('unit');
            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('items')->onDelete('cascade');
            $table->foreign('material_id')->references('id')->on('items')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compositions');
    }
};
