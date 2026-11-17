<?php

namespace Database\Seeders;

use App\Models\Poli;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PoliSeeder extends Seeder
{
    public function run(): void
    {
        $filePath = database_path('data/master_poli.csv');
        
        if (!file_exists($filePath)) {
            $this->command->error('File master_poli.csv tidak ditemukan!');
            return;
        }

        $data = array_map('str_getcsv', file($filePath));
        $header = array_shift($data);

        DB::beginTransaction();
        try {
            foreach ($data as $row) {
                if (count($row) < count($header)) continue;
                $poli = array_combine($header, $row);

                // Gunakan updateOrCreate agar aman jika dijalankan ulang
                Poli::updateOrCreate(
                    ['kode' => trim($poli['kode_poli'])],
                    [
                        'nama' => trim($poli['nama_poli']),
                        'biaya_konsultasi' => (float) $poli['tarif_konsultasi'],
                    ]
                );
            }
            DB::commit();
            $this->command->info('Data Poli berhasil diimpor dari CSV.');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Gagal impor Poli: ' . $e->getMessage());
        }
    }
}