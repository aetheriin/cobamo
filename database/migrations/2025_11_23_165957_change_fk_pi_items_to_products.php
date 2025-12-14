<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pi_items', function (Blueprint $table) {
            // ganti nama constraint jika di DB namanya berbeda
            $table->dropForeign(['product_id']);

            $table->foreign('product_id')
                ->references('id')->on('products')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::table('pi_items', function (Blueprint $table) {
            $table->dropForeign(['product_id']);

            $table->foreign('product_id')
                ->references('id')->on('supplier_products')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }
};
