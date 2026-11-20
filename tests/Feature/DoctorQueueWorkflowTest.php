<?php

namespace Tests\Feature;

use App\Models\Antrian;
use App\Models\Obat;
use App\Models\Pasien;
use App\Models\Poli;
use App\Models\Resep;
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
            'jumlah' => 2,
        ]);
        $laterBatch = StokBatch::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'BATCH-002',
            'tanggal_kedaluwarsa' => today()->addDays(60),
            'jumlah' => 4,
        ]);
        $expiredBatch = StokBatch::create([
            'obat_id' => $obat->id,
            'nomor_batch' => 'BATCH-EXPIRED',
            'tanggal_kedaluwarsa' => today()->subDay(),
            'jumlah' => 10,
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
            ->assertSee('Paracetamol')
            ->assertSee('Akan diambil: BATCH-001 x 2, BATCH-002 x 1')
            ->assertDontSee('name="batches[');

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

        $this->actingAs($petugas)
            ->post(route('petugas.penyerahan.store', $antrian), [
                'batches' => [
                    $resepDetail->id => [$laterBatch->id => 3],
                ],
            ])
            ->assertRedirect(route('petugas.penyerahan.struk', $antrian));

        $this->assertDatabaseHas('antrians', [
            'id' => $antrian->id,
            'status' => 'selesai',
        ]);
        $this->assertDatabaseHas('stok_batches', [
            'id' => $laterBatch->id,
            'jumlah' => 3,
        ]);
        $this->assertDatabaseHas('stok_batches', [
            'id' => $fefoBatch->id,
            'jumlah' => 0,
        ]);
        $this->assertDatabaseHas('stok_batches', [
            'id' => $expiredBatch->id,
            'jumlah' => 10,
        ]);
        $this->assertDatabaseHas('penyerahan_details', [
            'obat_id' => $obat->id,
            'stok_batch_id' => $fefoBatch->id,
            'jumlah' => 2,
            'harga_satuan' => 1000,
        ]);
        $this->assertDatabaseHas('penyerahan_details', [
            'obat_id' => $obat->id,
            'stok_batch_id' => $laterBatch->id,
            'jumlah' => 1,
            'harga_satuan' => 1000,
        ]);
        $this->assertDatabaseCount('penyerahan_details', 2);

        $this->get(route('petugas.penyerahan.struk', $antrian))
            ->assertOk()
            ->assertSee('Paracetamol')
            ->assertSee('Rp53.000');

        $obat->update(['harga_jual' => 2000]);
        $this->get(route('petugas.penyerahan.struk', $antrian))
            ->assertOk()
            ->assertSee('Rp53.000')
            ->assertDontSee('Rp56.000');

        $this->actingAs($doctor)
            ->get(route('dokter.dashboard'))
            ->assertOk()
            ->assertSee('href="' . route('dokter.riwayat.show', $antrian->pasien_id) . '"', false)
            ->assertSee('>Riwayat</a>', false);

        $this->get(route('dokter.riwayat.show', $antrian->pasien_id))
            ->assertOk()
            ->assertSee('Demam')
            ->assertSee('Paracetamol');

        $this->actingAs($doctor)
            ->get(route('dokter.riwayat.index'))
            ->assertOk()
            ->assertSee('Pasien Uji');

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

    public function test_doctor_without_prescription_leaves_patient_waiting_for_medication(): void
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
            'status' => 'menunggu_obat',
        ]);
    }

    public function test_staff_can_complete_a_visit_without_prescription(): void
    {
        [, , $antrian] = $this->createQueue();
        $antrian->update(['status' => 'menunggu_obat']);
        $petugas = User::create([
            'name' => 'Petugas Uji',
            'username' => 'petugas-tanpa-resep',
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'is_active' => true,
        ]);

        $this->actingAs($petugas)
            ->get(route('petugas.penyerahan.show', $antrian))
            ->assertOk()
            ->assertSee('Kunjungan ini tanpa resep.')
            ->assertSee('Selesaikan Kunjungan');
        $this->get(route('petugas.penyerahan.struk', $antrian))->assertNotFound();

        $this->post(route('petugas.penyerahan.store', $antrian))
            ->assertRedirect(route('petugas.penyerahan.struk', $antrian));
        $this->get(route('petugas.penyerahan.struk', $antrian))->assertOk();

        $this->assertDatabaseHas('antrians', [
            'id' => $antrian->id,
            'status' => 'selesai',
        ]);
        $this->assertDatabaseHas('penyerahan_obats', [
            'antrian_id' => $antrian->id,
            'petugas_id' => $petugas->id,
        ]);
        $this->assertDatabaseCount('penyerahan_details', 0);
    }

    public function test_staff_records_insufficient_stock_and_missing_price_as_bought_out_without_reducing_stock(): void
    {
        [, , $antrian] = $this->createQueue();
        $antrian->update(['status' => 'menunggu_obat']);
        $doctor = User::where('role', 'dokter')->firstOrFail();
        $resep = Resep::create([
            'antrian_id' => $antrian->id,
            'dokter_id' => $doctor->id,
            'catatan' => 'Perlu obat',
        ]);

        $insufficientDrug = Obat::create([
            'kode' => 'OBT-LOW',
            'nama' => 'Stok Kurang',
            'satuan' => 'Tablet',
            'harga_jual' => 1000,
        ]);
        $insufficientBatch = StokBatch::create([
            'obat_id' => $insufficientDrug->id,
            'nomor_batch' => 'BATCH-LOW',
            'tanggal_kedaluwarsa' => today()->addDays(10),
            'jumlah' => 2,
        ]);
        $unpricedDrug = Obat::create([
            'kode' => 'OBT-NULL',
            'nama' => 'Harga Kosong',
            'satuan' => 'Tablet',
            'harga_jual' => null,
        ]);
        $unpricedBatch = StokBatch::create([
            'obat_id' => $unpricedDrug->id,
            'nomor_batch' => 'BATCH-NULL',
            'tanggal_kedaluwarsa' => today()->addDays(10),
            'jumlah' => 5,
        ]);
        $availableDrug = Obat::create([
            'kode' => 'OBT-OK',
            'nama' => 'Stok Cukup',
            'satuan' => 'Tablet',
            'harga_jual' => 1500,
        ]);
        $availableBatch = StokBatch::create([
            'obat_id' => $availableDrug->id,
            'nomor_batch' => 'BATCH-OK',
            'tanggal_kedaluwarsa' => today()->addDays(20),
            'jumlah' => 5,
        ]);
        ResepDetail::create([
            'resep_id' => $resep->id,
            'obat_id' => $insufficientDrug->id,
            'jumlah' => 3,
        ]);
        ResepDetail::create([
            'resep_id' => $resep->id,
            'obat_id' => $unpricedDrug->id,
            'jumlah' => 3,
        ]);
        ResepDetail::create([
            'resep_id' => $resep->id,
            'obat_id' => $availableDrug->id,
            'jumlah' => 3,
        ]);
        $petugas = User::create([
            'name' => 'Petugas Uji',
            'username' => 'petugas-tidak-cukup',
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'is_active' => true,
        ]);

        $this->actingAs($petugas)
            ->post(route('petugas.penyerahan.store', $antrian))
            ->assertRedirect(route('petugas.penyerahan.struk', $antrian));

        $this->assertDatabaseHas('stok_batches', ['id' => $insufficientBatch->id, 'jumlah' => 2]);
        $this->assertDatabaseHas('stok_batches', ['id' => $unpricedBatch->id, 'jumlah' => 5]);
        $this->assertDatabaseHas('beli_di_luars', [
            'obat_id' => $insufficientDrug->id,
            'jumlah' => 3,
        ]);
        $this->assertDatabaseHas('beli_di_luars', [
            'obat_id' => $unpricedDrug->id,
            'jumlah' => 3,
        ]);
        $this->assertDatabaseHas('stok_batches', ['id' => $availableBatch->id, 'jumlah' => 2]);
        $this->assertDatabaseHas('penyerahan_details', [
            'obat_id' => $availableDrug->id,
            'stok_batch_id' => $availableBatch->id,
            'jumlah' => 3,
        ]);
        $this->assertDatabaseCount('penyerahan_details', 1);
    }

    public function test_inactive_api_user_is_rejected_and_all_tokens_are_deleted(): void
    {
        [, $patientUser] = $this->createQueue();
        $token = $patientUser->createToken('patient-app')->plainTextToken;
        $patientUser->update(['is_active' => false]);

        $this->withToken($token)
            ->getJson('/api/v1/pasien/antrian')
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Akun tidak aktif.');

        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $patientUser->id,
        ]);
    }

    public function test_patient_password_reset_revokes_existing_api_tokens(): void
    {
        [, $patientUser, $antrian] = $this->createQueue();
        $token = $patientUser->createToken('patient-app')->plainTextToken;
        $petugas = User::create([
            'name' => 'Petugas Uji',
            'username' => 'petugas-reset-pasien',
            'password' => Hash::make('password'),
            'role' => 'petugas',
            'is_active' => true,
        ]);

        $this->actingAs($petugas)
            ->post(route('petugas.pasien.reset-password', $antrian->pasien))
            ->assertRedirect();

        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $patientUser->id,
        ]);
        auth()->forgetGuards();
        $this->withToken($token)
            ->getJson('/api/v1/pasien/antrian')
            ->assertUnauthorized();
    }

    public function test_doctor_cannot_skip_queue_status_or_examine_another_poli_patient(): void
    {
        [$doctor, , $antrian] = $this->createQueue();
        $otherPoli = Poli::create([
            'nama' => 'Poli Gigi',
            'kode' => 'G',
            'biaya_konsultasi' => 50000,
        ]);
        $otherPoliQueue = Antrian::create([
            'pasien_id' => $antrian->pasien_id,
            'poli_id' => $otherPoli->id,
            'nomor_antrian' => 'G-001',
            'tanggal' => today(),
            'jenis_pasien' => 'umum',
            'biaya_konsultasi' => 50000,
            'status' => 'menunggu',
        ]);

        $this->actingAs($doctor)
            ->post(route('dokter.pemeriksaan.store', $antrian), [
                'diagnosis' => 'Melewati pemeriksaan',
            ])
            ->assertNotFound();

        $this->post(route('dokter.antrian.mulai-periksa', $otherPoliQueue))
            ->assertNotFound();

        $this->assertDatabaseHas('antrians', [
            'id' => $antrian->id,
            'status' => 'menunggu',
            'dokter_id' => null,
        ]);
        $this->assertDatabaseHas('antrians', [
            'id' => $otherPoliQueue->id,
            'status' => 'menunggu',
            'dokter_id' => null,
        ]);
    }

    public function test_doctor_history_search_does_not_include_patients_from_other_poli(): void
    {
        [$doctor] = $this->createQueue();
        $otherPoli = Poli::create([
            'nama' => 'Poli Gigi',
            'kode' => 'G',
            'biaya_konsultasi' => 50000,
        ]);
        $otherPatient = Pasien::create([
            'no_rm' => 'RM-OTHER-001',
            'nik' => '9876543210987654',
            'nama' => 'Pasien Poli Lain',
            'tanggal_lahir' => '1985-01-01',
            'jenis_pasien' => 'umum',
        ]);
        Antrian::create([
            'pasien_id' => $otherPatient->id,
            'poli_id' => $otherPoli->id,
            'nomor_antrian' => 'G-001',
            'tanggal' => today(),
            'jenis_pasien' => 'umum',
            'biaya_konsultasi' => 50000,
            'status' => 'selesai',
        ]);

        $this->actingAs($doctor)
            ->get(route('dokter.riwayat.index', ['search' => 'RM-OTHER-001']))
            ->assertOk()
            ->assertDontSee('Pasien Poli Lain');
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
