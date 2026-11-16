<?php

namespace Database\Seeders;

use App\Models\Poli;
use Illuminate\Database\Seeder;

class PoliSeeder extends Seeder
{
    public function run(): void
    {
        Poli::updateOrCreate(
            ['kode' => 'U'],
            ['nama' => 'Poli Umum', 'biaya_konsultasi' => 50000]
        );
        Poli::updateOrCreate(
            ['kode' => 'G'],
            ['nama' => 'Poli Gigi',  'biaya_konsultasi' => 100000]
        );
    }
}