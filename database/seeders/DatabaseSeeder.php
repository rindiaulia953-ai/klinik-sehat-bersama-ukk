<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PoliSeeder::class,
            UserSeeder::class,
            // DemoSeeder::class,  // dipanggil terpisah setelah impor CSV
        ]);
    }
}