<?php

namespace Database\Seeders;

use App\Models\Obat;
use App\Models\StokBatch;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $filePath = database_path('data/seed_stok_demo.csv');
        
        if (!file_exists($filePath)) {
            $this->command->error('File seed_stok_demo.csv tidak ditemukan!');
            return;
        }

        $data = array_map('str_getcsv', file($filePath));
        $header = array_shift($data);

        DB::beginTransaction();
        try {
            foreach ($data as $row) {
                if (count($row) < count($header)) continue;
                $demo = array_combine($header, $row);

                $kodeObat = trim($demo['kode_obat']);
                $totalStok = (int) $demo['total_stok'];
                $noBatch = trim($demo['no_batch_tambahan']);

                // Cari obat berdasarkan kode di CSV
                $obat = Obat::where('kode', $kodeObat)->first();
                
                if (!$obat) {
                    $this->command->warn("Obat dengan kode {$kodeObat} tidak ditemukan. Melewati.");
                    continue;
                }

                // PENTING: Set stok 0 untuk semua batch lain obat ini yang belum kedaluwarsa
                // Agar total stok benar-benar menjadi 5.
                StokBatch::where('obat_id', $obat->id)
                    ->where('nomor_batch', '!=', $noBatch)
                    ->where('tanggal_kedaluwarsa', '>=', Carbon::today())
                    ->update(['jumlah' => 0]);

                // Buat/Update batch demo (Idempotent)
                StokBatch::updateOrCreate(
                    ['nomor_batch' => $noBatch],
                    [
                        'obat_id' => $obat->id,
                        'tanggal_kedaluwarsa' => Carbon::now()->addMonths(6), // Belum kedaluwarsa
                        'jumlah' => $totalStok,
                        'nomor_faktur' => 'FAK-DEMO',
                    ]
                );
            }
            DB::commit();
            $this->command->info('Data Demo Stok berhasil disiapkan (Total stok sesuai CSV).');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Gagal menyiapkan Data Demo: ' . $e->getMessage());
        }
    }
}