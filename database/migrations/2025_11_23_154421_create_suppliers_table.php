<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('no_skk');                // Nomor SKK
            $table->date('tanggal_skk')->nullable(); // Tanggal SKK
            $table->string('nama_supplier');
            $table->string('alamat_supplier')->nullable();
            $table->string('telepon_supplier')->nullable();
            $table->string('produk_kerja')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('suppliers');
    }
};
