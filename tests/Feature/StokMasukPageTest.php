<?php

namespace Tests\Feature;

use App\Models\Obat;
use App\Models\StokBatch;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Http;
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

    public function test_petugas_can_open_stock_overview_and_view_batch_details(): void
    {
        $petugas = User::create([
            'name' => 'Petugas Stok',
            'username' => 'petugas-stok-overview',
            'password' => 'password',
            'role' => 'petugas',
            'is_active' => true,
        ]);
        $obat = Obat::create([
            'kode' => 'OBT-004',
            'nama' => 'Vitamin C',
            'satuan' => 'Tablet',
        ]);
        StokBatch::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'BATCH-004',
            'tanggal_kedaluwarsa' => today(),
            'jumlah' => 12,
        ]);

        $this->actingAs($petugas)
            ->get(route('petugas.obat.stok'))
            ->assertOk()
            ->assertSee('Stok Obat')
            ->assertSee('Vitamin C')
            ->assertSee('12')
            ->assertSee('modal-batch-' . $obat->id)
            ->assertSee('Hampir Kedaluwarsa');
    }

    public function test_petugas_can_open_and_update_obat_sale_price(): void
    {
        $petugas = User::create([
            'name' => 'Petugas Harga',
            'username' => 'petugas-harga',
            'password' => 'password',
            'role' => 'petugas',
            'is_active' => true,
        ]);
        $obat = Obat::create([
            'kode' => 'OBT-002',
            'nama' => 'Cetirizine',
            'satuan' => 'Tablet',
        ]);

        $this->actingAs($petugas)
            ->get(route('petugas.obat.index'))
            ->assertOk()
            ->assertSee('Harga Jual Obat')
            ->assertSee('Cetirizine');

        $this->from(route('petugas.obat.index'))
            ->post(route('petugas.obat.update', $obat), ['harga_jual' => 2500])
            ->assertRedirect(route('petugas.obat.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('obats', [
            'id' => $obat->id,
            'harga_jual' => 2500,
        ]);
    }

    public function test_petugas_can_sync_missing_obat_price_from_pusat_farmasi(): void
    {
        $petugas = User::create([
            'name' => 'Petugas Sinkronisasi',
            'username' => 'petugas-sync',
            'password' => 'password',
            'role' => 'petugas',
            'is_active' => true,
        ]);
        $obat = Obat::create([
            'kode' => 'OBT-003',
            'nama' => 'Loratadine',
            'satuan' => 'Tablet',
        ]);

        Http::fake([
            '*/klinik/obat-acuan' => Http::response([
                'data' => [
                    ['kode' => 'OBT-003', 'harga' => 3500],
                ],
            ]),
        ]);

        $this->actingAs($petugas)
            ->from(route('petugas.obat.index'))
            ->post(route('petugas.obat.sync'))
            ->assertRedirect(route('petugas.obat.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('obats', [
            'id' => $obat->id,
            'harga_jual' => 3500,
        ]);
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
