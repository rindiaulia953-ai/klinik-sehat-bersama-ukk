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
        Schema::create('pasiens', function (Blueprint $table) {
            $table->id();
            $table->string('no_rm', 20)->unique();                        // RM-000001
            $table->char('nik', 16)->unique();                             // 16 digit
            $table->string('nama');
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_pasien', ['umum', 'bpjs'])->default('umum'); // default saja
            $table->text('alamat')->nullable();
            $table->string('no_telepon', 20)->nullable();
            $table->foreignId('user_id')->nullable()
                  ->constrained('users')->nullOnDelete();                  // akun APK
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
    
 