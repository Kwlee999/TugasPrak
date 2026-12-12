<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            BeritaSeeder::class,
            ProfilPerusahaanSeeder::class,
            LayananSeeder::class,
            GaleriSeeder::class,
        ]);
    }
}
