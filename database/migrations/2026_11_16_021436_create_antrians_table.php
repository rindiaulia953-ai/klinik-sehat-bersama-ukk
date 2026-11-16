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
        Schema::create('antrians', function (Blueprint $table) {
    $table->id();
    $table->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
    $table->foreignId('poli_id')->constrained('polis');
    $table->string('nomor_antrian', 10);                            // U-001, G-001
    $table->date('tanggal');
    $table->enum('jenis_pasien', ['umum', 'bpjs']);                 // per kunjungan
    $table->decimal('biaya_konsultasi', 12, 2);                     // snapshot saat dibuat
    $table->enum('status', ['menunggu', 'diperiksa', 'menunggu_obat', 'selesai', 'batal'])
          ->default('menunggu');
    $table->foreignId('dokter_id')->nullable()
          ->constrained('users')->nullOnDelete();
    $table->timestamps();

    $table->unique(['poli_id', 'tanggal', 'nomor_antrian']);        // no antrian unik per poli per hari
    $table->index(['pasien_id', 'tanggal', 'status']);              // cek 1 antrian aktif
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