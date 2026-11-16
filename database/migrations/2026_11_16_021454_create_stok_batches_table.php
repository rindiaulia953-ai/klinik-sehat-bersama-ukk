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
       Schema::create('stok_batches', function (Blueprint $table) {
    $table->id();
    $table->foreignId('obat_id')->constrained('obats')->cascadeOnDelete();
    $table->string('nomor_batch', 50)->unique();                    // unik global
    $table->date('tanggal_kedaluwarsa');
    $table->integer('jumlah')->default(0);
    $table->string('nomor_faktur', 50)->nullable();
    $table->timestamps();

    $table->index(['obat_id', 'tanggal_kedaluwarsa']);              // FEFO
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