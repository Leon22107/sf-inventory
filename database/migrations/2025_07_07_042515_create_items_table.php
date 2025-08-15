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
        Schema::create('items', function (Blueprint $table) {
            $table->string('id')->primary(); 
            $table->string('name');
            $table->string('sku');
            $table->integer('start');
            $table->string('unit');
            $table->integer('current');
            $table->integer('minimal');
            $table->integer('price');
            $table->enum('type', ['product', 'material']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
