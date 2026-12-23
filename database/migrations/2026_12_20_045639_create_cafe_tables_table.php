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
        Schema::create('cafe_tables', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Contoh: TBL-08, SRV-PKP
            $table->string('name');           // Contoh: Meja 08 (Indoor), Pick Up Counter
            $table->string('type');           // Contoh: Dine-In · 4 Kursi, Pick Up, Delivery
            $table->string('status')->default('Aktif'); // Aktif / Tersedia / Terisi / Nonaktif
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cafe_tables');
    }
};