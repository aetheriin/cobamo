<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('profile_cvs', function (Blueprint $table) {
            $table->id();
            $table->string('name');        // CV Name
            $table->string('address');     // Address
            $table->string('email')->nullable(); // Email
            $table->string('fax')->nullable();   // Fax
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profile_cvs');
    }
};
