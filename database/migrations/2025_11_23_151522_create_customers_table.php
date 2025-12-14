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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('applicant');
            $table->string('address')->nullable();
            $table->string('payment_term')->nullable();
            $table->string('proforma_no')->nullable();
            $table->string('purchase_order_no')->nullable();
            $table->string('date_of_order')->nullable();
            $table->string('cargo_ready')->nullable();
            $table->string('latest_shipment')->nullable();
            $table->string('port_of_delivery')->nullable();
            $table->string('port_of_loading')->nullable();
            $table->string('incoterm')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
