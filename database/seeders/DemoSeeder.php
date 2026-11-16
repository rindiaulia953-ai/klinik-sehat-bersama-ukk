<?php

namespace Database\Seeders;

use App\Models\Obat;
use App\Models\StokBatch;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Pilih satu obat dari CSV (mis. Paracetamol) — pakai kode
        $obat = Obat::where('kode', 'OBT-001')->first();
        if (!$obat) {
            $this->command->warn('Obat OBT-001 tidak ditemukan, lewati DemoSeeder.');
            return;
        }

        // Stok demo: total 5, dari 1 batch belum kedaluwarsa
        StokBatch::updateOrCreate(
            ['nomor_batch' => 'DEMO-BATCH-001'],   // idempotent
            [
                'obat_id' => $obat->id,
                'tanggal_kedaluwarsa' => Carbon::now()->addMonths(6),
                'jumlah' => 5,
                'nomor_faktur' => 'FAK-DEMO',
            ]
        );

        $this->command->info("DemoSeeder OK: {$obat->nama} siap dengan total stok 5.");
    }
}