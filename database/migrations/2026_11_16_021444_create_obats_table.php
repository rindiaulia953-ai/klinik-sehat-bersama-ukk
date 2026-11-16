Schema::create('obats', function (Blueprint $table) {
    $table->id();
    $table->string('kode', 20)->unique();
    $table->string('nama');
    $table->string('satuan', 20);                                   // tablet, kapsul, botol
    $table->decimal('harga_jual', 12, 2)->nullable();               // null = belum diisi (Pusat Farmasi)
    $table->timestamps();
});<?php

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
        Schema::create('obats', function (Blueprint $table) {
    $table->id();
    $table->string('kode', 20)->unique();
    $table->string('nama');
    $table->string('satuan', 20);                                   // tablet, kapsul, botol
    $table->decimal('harga_jual', 12, 2)->nullable();               // null = belum diisi (Pusat Farmasi)
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasiens');
    }
};