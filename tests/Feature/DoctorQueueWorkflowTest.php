<?php

namespace Tests\Feature;

use App\Models\Antrian;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Poli;
use App\Models\ResepDetail;
use App\Models\StokBatch;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DoctorQueueWorkflowTest extends TestCase
{
    public function test_doctor_completes_examination_and_patient_can_check_queue_status(): void
    {
        [$doctor, $patientUser, $antrian] = $this->createQueue();
        $this->actingAs($doctor)
            ->get(route('dokter.dashboard'))
            ->assertOk()
            ->assertSee(today()->format('d/m/Y'));

        $obat = Obat::create([
            'kode' => 'OBT-001',
            'nama' => 'Paracetamol',
            'satuan' => 'Tablet',
            'harga_jual' => 1000,
        ]);
        $fefoBatch = StokBatch::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'BATCH-001',
            'tanggal_kedaluwarsa' => today()->addDays(10),
            'jumlah' => 4,
        ]);
        $selectedBatch = StokBatch::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'BATCH-002',
            'tanggal_kedaluwarsa' => today()->addDays(60),
            'jumlah' => 5,
        ]);

        $this->actingAs($doctor)
            ->post(route('dokter.antrian.mulai-periksa', $antrian))
            ->assertRedirect(route('dokter.pemeriksaan.show', $antrian));

        $this->assertDatabaseHas('antrians', [
            'id' => $antrian->id,
            'status' => 'diperiksa',
            'dokter_id' => $doctor->id,
        ]);

        $this->actingAs($doctor)
            ->post(route('dokter.pemeriksaan.store', $antrian), [
                'diagnosis' => 'Demam',
                'obat' => [
                    ['obat_id' => $obat->id, 'jumlah' => 3],
                ],
            ])
            ->assertRedirect(route('dokter.dashboard'));

        $this->assertDatabaseHas('reseps', [
            'antrian_id' => $antrian->id,
            'dokter_id' => $doctor->id,
            'catatan' => 'Demam',
        ]);
        $this->assertDatabaseHas('resep_details', [
            'obat_id' => $obat->id,
            'jumlah' => 3,
        ]);
        $this->assertDatabaseHas('antrians', [
            'id' => $antrian->id,
            'status' => 'menunggu_obat',
        ]);
        $resepDetail = ResepDetail::where('obat_id', $obat->id)->firstOrFail();

        $petugas = User::create([
            'name' => 'Petugas Uji',
            'username' => 'petugas-uji',
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'is_active' => true,
        ]);
        $this->actingAs($petugas)
            ->get(route('petugas.antrian.index'))
            ->assertOk()
            ->assertSee('Menunggu Obat');

        $this->get(route('petugas.penyerahan.index'))
            ->assertOk()
            ->assertSee('Antrian Penyerahan Obat')
            ->assertSee('U-001')
            ->assertDontSee('@forelse');

        $this->get(route('petugas.penyerahan.show', $antrian))
            ->assertOk()
            ->assertSee('Penyerahan Obat')
            ->assertSee('Paracetamol');

        auth()->forgetGuards();
        $tokenResponse = $this->postJson('/api/v1/login', [
            'username' => $patientUser->username,
            'password' => 'password',
        ])->assertOk();

        $this->withToken($tokenResponse->json('token'))
            ->getJson('/api/v1/pasien/antrian')
            ->assertOk()
            ->assertJsonPath('antrian_aktif.status', 'menunggu_obat')
            ->assertJsonPath('antrian_aktif.selesai', false)
            ->assertJsonPath('bisa_mendaftar_antrian_baru', false);

        $otherObat = Obat::create([
            'kode' => 'OBT-002',
            'nama' => 'Cetirizine',
            'satuan' => 'Tablet',
            'harga_jual' => 800,
        ]);
        $otherObatBatch = StokBatch::create([
            'obat_id' => $otherObat->id,
            'nomor_batch' => 'BATCH-OTHER',
            'tanggal_kedaluwarsa' => today()->addMonth(),
            'jumlah' => 5,
        ]);

        $this->actingAs($petugas)
            ->from(route('petugas.penyerahan.show', $antrian))
            ->post(route('petugas.penyerahan.store', $antrian), [
                'batches' => [
                    $resepDetail->id => [$otherObatBatch->id => 3],
                ],
            ])
            ->assertRedirect(route('petugas.penyerahan.show', $antrian))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('stok_batches', [
            'id' => $otherObatBatch->id,
            'jumlah' => 5,
        ]);
        $this->assertDatabaseMissing('penyerahan_obats', [
            'antrian_id' => $antrian->id,
        ]);

        $this->actingAs($petugas)
            ->post(route('petugas.penyerahan.store', $antrian), [
                'batches' => [
                    $resepDetail->id => [$selectedBatch->id => 3],
                ],
            ])
            ->assertRedirect(route('petugas.penyerahan.struk', $antrian));

        $this->assertDatabaseHas('antrians', [
            'id' => $antrian->id,
            'status' => 'selesai',
        ]);
        $this->assertDatabaseHas('stok_batches', [
            'id' => $selectedBatch->id,
            'jumlah' => 2,
        ]);
        $this->assertDatabaseHas('stok_batches', [
            'id' => $fefoBatch->id,
            'jumlah' => 4,
        ]);
        $this->assertDatabaseHas('penyerahan_details', [
            'obat_id' => $obat->id,
            'stok_batch_id' => $selectedBatch->id,
            'jumlah' => 3,
            'harga_satuan' => 1000,
        ]);

        $this->get(route('petugas.penyerahan.struk', $antrian))
            ->assertOk()
            ->assertSee('Paracetamol');

        $this->actingAs($doctor)
            ->get(route('dokter.riwayat.index'))
            ->assertOk()
            ->assertSee('Pasien Uji');

        $this->get(route('dokter.riwayat.show', $antrian->pasien_id))
            ->assertOk()
            ->assertSee('Demam')
            ->assertSee('Paracetamol');

        $this->get(route('dokter.laporan.index'))
            ->assertOk()
            ->assertSee('Laporan Kunjungan per Poli')
            ->assertSee('1 Pasien');

        auth()->forgetGuards();
        $this->withToken($tokenResponse->json('token'))
            ->getJson('/api/v1/pasien/antrian')
            ->assertOk()
            ->assertJsonPath('antrian_terakhir.status', 'selesai')
            ->assertJsonPath('antrian_terakhir.selesai', true)
            ->assertJsonPath('bisa_mendaftar_antrian_baru', true);
    }

    public function test_doctor_can_finish_examination_without_prescription(): void
    {
        [$doctor, , $antrian] = $this->createQueue();
        $antrian->update(['status' => 'diperiksa', 'dokter_id' => $doctor->id]);

        $this->actingAs($doctor)
            ->post(route('dokter.pemeriksaan.store', $antrian), [
                'diagnosis' => 'Sehat',
            ])
            ->assertRedirect(route('dokter.dashboard'));

        $this->assertDatabaseHas('antrians', [
            'id' => $antrian->id,
            'status' => 'selesai',
        ]);
    }

    private function createQueue(): array
    {
        $poli = Poli::create([
            'nama' => 'Poli Umum',
            'kode' => 'U',
            'biaya_konsultasi' => 50000,
        ]);

        $doctor = User::create([
            'name' => 'Dokter Uji',
            'username' => 'dokter-uji',
            'password' => Hash::make('password'),
            'role' => 'dokter',
            'poli_id' => $poli->id,
            'is_active' => true,
        ]);

        $patientUser = User::create([
            'name' => 'Pasien Uji',
            'username' => 'RM-000001',
            'password' => Hash::make('password'),
            'role' => 'pasien',
            'is_active' => true,
        ]);

        $pasien = Pasien::create([
            'no_rm' => 'RM-000001',
            'nik' => '1234567890123456',
            'nama' => 'Pasien Uji',
            'tanggal_lahir' => '1990-01-01',
            'jenis_pasien' => 'umum',
            'user_id' => $patientUser->id,
        ]);

        $antrian = Antrian::create([
            'pasien_id' => $pasien->id,
            'poli_id' => $poli->id,
            'nomor_antrian' => 'U-001',
            'tanggal' => today(),
            'jenis_pasien' => 'umum',
            'biaya_konsultasi' => 50000,
            'status' => 'menunggu',
        ]);

        return [$doctor, $patientUser, $antrian];
    }

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['beli_di_luars', 'penyerahan_details', 'penyerahan_obats', 'stok_batches', 'personal_access_tokens', 'resep_details', 'reseps', 'antrians', 'pasiens', 'obats', 'users', 'polis'] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::create('polis', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kode');
            $table->decimal('biaya_konsultasi', 12, 2);
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('password');
            $table->string('role');
            $table->unsignedBigInteger('poli_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('must_change_password')->default(false);
            $table->string('email')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id();
            $table->morphs('tokenable');
            $table->text('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('pasiens', function (Blueprint $table) {
            $table->id();
            $table->string('no_rm');
            $table->string('nik');
            $table->string('nama');
            $table->date('tanggal_lahir')->nullable();
            $table->string('jenis_pasien')->default('umum');
            $table->text('alamat')->nullable();
            $table->string('no_telepon')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();
        });

        Schema::create('antrians', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pasien_id');
            $table->unsignedBigInteger('poli_id');
            $table->string('nomor_antrian');
            $table->date('tanggal');
            $table->string('jenis_pasien');
            $table->decimal('biaya_konsultasi', 12, 2);
            $table->string('status');
            $table->unsignedBigInteger('dokter_id')->nullable();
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

        Schema::create('penyerahan_obats', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('antrian_id')->unique();
            $table->unsignedBigInteger('petugas_id');
            $table->timestamps();
        });

        Schema::create('penyerahan_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('penyerahan_id');
            $table->unsignedBigInteger('obat_id');
            $table->unsignedBigInteger('stok_batch_id');
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 12, 2);
            $table->timestamps();
        });

        Schema::create('beli_di_luars', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('penyerahan_id');
            $table->unsignedBigInteger('obat_id');
            $table->integer('jumlah');
            $table->timestamps();
        });

        Schema::create('reseps', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('antrian_id')->unique();
            $table->unsignedBigInteger('dokter_id');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('resep_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('resep_id');
            $table->unsignedBigInteger('obat_id');
            $table->integer('jumlah');
            $table->timestamps();
        });
    }
}
