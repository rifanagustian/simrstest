<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DokterSeeder::class,
            UserSeeder::class,
            PasienSeeder::class,
            KunjunganSeeder::class,
        ]);
    }
}
