<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('article_number')->unique();
            $table->text('product_description')->nullable();
            $table->text('product_detail')->nullable();
            $table->decimal('price', 15, 2)->nullable();
            $table->string('cbm')->nullable();
            $table->string('image_path')->nullable(); // storage path
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('products');
    }
};
