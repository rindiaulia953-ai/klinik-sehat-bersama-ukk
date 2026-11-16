<?php

namespace Database\Seeders;

use App\Models\Poli;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $umum = Poli::where('kode','U')->first();
        $gigi = Poli::where('kode','G')->first();

        // ADMIN (wajib-dipakai penguji login)

        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator Klinik',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
                'poli_id' => null,
                'is_active' => true,
            ]
        );

        // PETUGAS demo
        User::updateOrCreate(
            ['username' => 'petugas1'],
            [
                'name' => 'Petugas Pendaftaran',
                'password' => Hash::make('petugas12345'),
                'role' => 'petugas',
                'poli_id' => null,
                'is_active' => true,
            ]
        );

        // DOKTER demo (2 poli)
        User::updateOrCreate(
            ['username' => 'dokter_umum'],
            [
                'name' => 'dr. Maya',
                'password' => Hash::make('dokter12345'),
                'role' => 'dokter',
                'poli_id' => $umum?->id,
                'is_active' => true,
            ]
        );

         User::updateOrCreate(
            ['username' => 'dokter_gigi'],
            [
                'name' => 'drg. Rahmat',
                'password' => Hash::make('dokter12345'),
                'role' => 'dokter',
                'poli_id' => $gigi?->id,
                'is_active' => true,
            ]
        );
    }
}
