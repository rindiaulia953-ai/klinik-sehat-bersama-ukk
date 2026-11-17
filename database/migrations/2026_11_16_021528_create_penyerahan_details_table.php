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
        Schema::create('penyerahan_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penyerahan_id')->constrained('penyerahan_obats')->cascadeOnDelete();
            $table->foreignId('obat_id')->constrained('obats');
            $table->foreignId('stok_batch_id')->constrained('stok_batches');
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyerahan_details');
    }
};
 