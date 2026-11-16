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
        Schema::create('beli_di_luars', function (Blueprint $table) {
    $table->id();
    $table->foreignId('penyerahan_id')->constrained('penyerahan_obats')->cascadeOnDelete();
    $table->foreignId('obat_id')->constrained('obats');
    $table->integer('jumlah');
    $table->timestamps();

    $table->unique(['penyerahan_id', 'obat_id']);                   // 1 obat hanya 1x ditandai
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
    
 