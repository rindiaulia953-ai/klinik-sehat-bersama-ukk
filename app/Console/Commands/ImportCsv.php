<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Pasien;
use App\Models\Obat;
use App\Models\StokBatch;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ImportCsv extends Command
{
    // Nama perintah yang akan diketik di terminal
    protected $signature = 'klinik:import-csv';
    protected $description = 'Impor data awal pasien, obat, dan stok batch dari CSV';

    public function handle()
    {
        $this->info('Memulai proses impor data...');
        
        $path = database_path('data/');

        // ==========================================
        // 1. IMPOR OBAT
        // ==========================================
        $this->info('Mengimpor Obat...');
        $fileObat = $path . 'obat.csv';
        if (file_exists($fileObat)) {
            $dataObat = array_map('str_getcsv', file($fileObat));
            $header = array_shift($dataObat); // Ambil baris pertama (header)
            
            DB::beginTransaction();
            try {
                foreach ($dataObat as $row) {
                    $obat = array_combine($header, $row);
                    
                    Obat::updateOrCreate(
                        ['kode' => $obat['kode']],
                        [
                            'nama' => $obat['nama'],
                            'satuan' => $obat['satuan'],
                            // Jika kosong, simpan sebagai null
                            'harga_jual' => !empty($obat['harga_jual']) ? (float) $obat['harga_jual'] : null,
                        ]
                    );
                }
                DB::commit();
                $this->info('Obat berhasil diimpor.');
            } catch (\Exception $e) {
                DB::rollBack();
                $this->error('Gagal impor obat: ' . $e->getMessage());
            }
        }

        // ==========================================
        // 2. IMPOR PASIEN
        // ==========================================
        $this->info('Mengimpor Pasien...');
        $filePasien = $path . 'pasien.csv';
        if (file_exists($filePasien)) {
            $dataPasien = array_map('str_getcsv', file($filePasien));
            $header = array_shift($dataPasien);
            
            $nikTerdaftar = []; // Untuk melacak NIK ganda

            DB::beginTransaction();
            try {
                foreach ($dataPasien as $row) {
                    if (count($row) < count($header)) continue; // Skip baris rusak
                    $pasien = array_combine($header, $row);
                    $nik = trim($pasien['nik']);

                    // Aturan: NIK ganda dijadikan satu data (skip jika sudah ada)
                    if (in_array($nik, $nikTerdaftar)) {
                        continue; 
                    }

                    // Parse Tanggal Lahir yang formatnya campur aduk
                    $tanggalLahir = $this->parseTanggal($pasien['tanggal_lahir']);

                    Pasien::create([
                        'nik' => $nik,
                        'nama' => ucwords(strtolower(trim($pasien['nama']))), // Rapikan nama (Title Case)
                        'tanggal_lahir' => $tanggalLahir,
                        'jenis_pasien' => strtolower($pasien['jenis_pasien']) === 'bpjs' ? 'bpjs' : 'umum',
                        'no_telepon' => $pasien['telepon'] ?? null,
                        'alamat' => $pasien['alamat'] ?? null,
                    ]);

                    $nikTerdaftar[] = $nik;
                }
                DB::commit();
                $this->info('Pasien berhasil diimpor.');
            } catch (\Exception $e) {
                DB::rollBack();
                $this->error('Gagal impor pasien: ' . $e->getMessage());
            }
        }

        // ==========================================
        // 3. IMPOR STOK BATCH
        // ==========================================
        $this->info('Mengimpor Stok Batch...');
        $fileStok = $path . 'stok_batch.csv';
        if (file_exists($fileStok)) {
            $dataStok = array_map('str_getcsv', file($fileStok));
            $header = array_shift($dataStok);
            
            DB::beginTransaction();
            try {
                foreach ($dataStok as $row) {
                    if (count($row) < count($header)) continue;
                    $stok = array_combine($header, $row);

                    // Cari ID Obat berdasarkan kode di CSV
                    $obat = Obat::where('kode', trim($stok['kode_obat']))->first();
                    
                    if ($obat) {
                        StokBatch::updateOrCreate(
                            ['nomor_batch' => trim($stok['no_batch'])],
                            [
                                'obat_id' => $obat->id,
                                'tanggal_kedaluwarsa' => $this->parseTanggal($stok['tanggal_kedaluwarsa']),
                                'jumlah' => (int) $stok['jumlah'],
                            ]
                        );
                    }
                }
                DB::commit();
                $this->info('Stok Batch berhasil diimpor (termasuk batch kedaluwarsa).');
            } catch (\Exception $e) {
                DB::rollBack();
                $this->error('Gagal impor stok: ' . $e->getMessage());
            }
        }

        $this->info('====================================');
        $this->info('SELURUH PROSES IMPOR SELESAI!');
        $this->info('====================================');
    }

    /**
     * Fungsi pembantu untuk menyeragamkan format tanggal
     */
    private function parseTanggal($dateString)
    {
        if (empty($dateString)) return null;
        
        try {
            // Coba format DD/MM/YYYY
            if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $dateString)) {
                return Carbon::createFromFormat('d/m/Y', $dateString)->format('Y-m-d');
            }
            // Coba format YYYY-MM-DD
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateString)) {
                return Carbon::createFromFormat('Y-m-d', $dateString)->format('Y-m-d');
            }
            // Coba format DD-MM-YYYY
            if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $dateString)) {
                return Carbon::createFromFormat('d-m-Y', $dateString)->format('Y-m-d');
            }
            // Fallback (biarkan Carbon yang menebak)
            return Carbon::parse($dateString)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}