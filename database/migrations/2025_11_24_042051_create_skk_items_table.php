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
    if (!Schema::hasTable('skk_items')) {
        Schema::create('skk_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skk_id')->constrained('skks')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('supplier_product_id')->constrained('supplier_products')->cascadeOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('order_qty')->default(0);
            $table->timestamps();
        });
    }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skk_items');
    }
};
