<?php

namespace Tests\Feature;

use App\Models\Obat;
use App\Models\StokBatch;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StokMasukPageTest extends TestCase
{
    public function test_petugas_can_open_stock_in_page_with_batch_history(): void
    {
        $petugas = User::create([
            'name' => 'Petugas Uji',
            'username' => 'petugas-stok',
            'password' => 'password',
            'role' => 'petugas',
            'is_active' => true,
        ]);
        $obat = Obat::create([
            'kode' => 'OBT-001',
            'nama' => 'Paracetamol',
            'satuan' => 'Tablet',
        ]);
        StokBatch::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'BATCH-001',
            'tanggal_kedaluwarsa' => today()->addMonth(),
            'jumlah' => 20,
        ]);

        $this->actingAs($petugas)
            ->get(route('petugas.stok-masuk.index'))
            ->assertOk()
            ->assertSee('Stok Masuk')
            ->assertSee('Paracetamol')
            ->assertSee('BATCH-001');
    }

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('password');
            $table->string('role');
            $table->boolean('is_active')->default(true);
            $table->boolean('must_change_password')->default(false);
            $table->string('email')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('obats', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('satuan');
            $table->decimal('harga_jual', 12, 2)->nullable();
            $table->timestamps();
        });

        Schema::create('stok_batches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('obat_id');
            $table->string('nomor_batch')->unique();
            $table->date('tanggal_kedaluwarsa');
            $table->integer('jumlah')->default(0);
            $table->string('nomor_faktur')->nullable();
            $table->timestamps();
        });
    }
}
