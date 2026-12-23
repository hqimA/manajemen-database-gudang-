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
        Schema::table('products', function (Blueprint $table) {
            $table->string('product_code', 50)->unique()->after('id')->nullable(); 
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->string('reference_number', 50)->after('id')->nullable();
            $table->index('reference_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('product_code');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('reference_number');
        });
    }
};
