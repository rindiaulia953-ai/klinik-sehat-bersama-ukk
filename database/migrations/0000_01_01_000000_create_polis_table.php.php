<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('polis', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 50);                 // "Poli Umum", "Poli Gigi"
            $table->string('kode', 5)->unique();        // "U", "G"
            $table->decimal('biaya_konsultasi', 12, 2); // <--- INI YANG HILANG
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('polis');
    }
};