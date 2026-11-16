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
        // penyerahan_obats (header penyerahan)
Schema::create('penyerahan_obats', function (Blueprint $table) {
    $table->id();
    $table->foreignId('antrian_id')->unique()->constrained('antrians')->cascadeOnDelete();
    $table->foreignId('petugas_id')->constrained('users');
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
    