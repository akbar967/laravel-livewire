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
        Schema::create('subscribers', function (Blueprint $table) {
        $table->id();
        $table->string('email')->unique();
        $table->string('token')->unique(); // Token rahasia untuk link "Unsubscribe" nanti
        $table->boolean('is_verified')->default(true); // Kita buat otomatis verified agar simpel
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscribers');
    }
};
