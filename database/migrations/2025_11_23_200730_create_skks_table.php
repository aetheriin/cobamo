<?php
// database/migrations/2025_11_23_000000_create_skks_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('skks', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_skk');          // No. SKK
            $table->date('tanggal_skk')->nullable(); // Tanggal SKK
            $table->string('nama_supplier');      // Nama Supplier
            $table->text('alamat_supplier')->nullable();
            $table->string('telepon_supplier')->nullable(); // nomor/email yg kamu pakai
            $table->string('produk_kerja')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skks');
    }
};
