<?php

namespace Database\Seeders;

use App\Models\Dokter;
use Illuminate\Database\Seeder;

class DokterSeeder extends Seeder
{
    public function run(): void
    {
        $dokterList = [
            [
                'kode_dokter' => 'DR-001',
                'nama_dokter' => 'dr. Ahmad Fauzi, Sp.PD',
                'poli' => 'Poli Penyakit Dalam',
                'jadwal_praktek' => 'Senin - Jumat, 08:00 - 14:00 WIB',
            ],
            [
                'kode_dokter' => 'DR-002',
                'nama_dokter' => 'dr. Siti Rahmawati, Sp.A',
                'poli' => 'Poli Anak',
                'jadwal_praktek' => 'Senin - Sabtu, 09:00 - 15:00 WIB',
            ],
            [
                'kode_dokter' => 'DR-003',
                'nama_dokter' => 'dr. Budi Santoso',
                'poli' => 'Poli Umum',
                'jadwal_praktek' => 'Setiap Hari, 07:30 - 16:00 WIB',
            ],
        ];

        foreach ($dokterList as $data) {
            Dokter::query()->updateOrCreate(
                ['kode_dokter' => $data['kode_dokter']],
                $data
            );
        }
    }
}
