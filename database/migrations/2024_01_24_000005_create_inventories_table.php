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
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            $table->integer('quantity')->default(0);
            $table->integer('reserved_quantity')->default(0); // For stock reservation
            $table->string('warehouse_location')->nullable();
            $table->date('entry_date');
            $table->date('expiration_date')->nullable();
            $table->string('batch_number')->nullable();
            $table->timestamps();
            
            $table->index('product_id');
            $table->index('expiration_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
