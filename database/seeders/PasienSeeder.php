<?php

namespace Database\Seeders;

use App\Models\Pasien;
use Illuminate\Database\Seeder;

class PasienSeeder extends Seeder
{
    public function run(): void
    {
        $pasienList = [
            [
                'no_rm' => 'RM-0001',
                'nik' => '3273011504850001',
                'nama_pasien' => 'Hendra Wijaya',
                'tgl_lahir' => '1985-04-15',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567801',
                'alamat' => 'Jl. Merdeka No. 18, Kel. Sukamaju, Kec. Cidadap, Bandung',
            ],
            [
                'no_rm' => 'RM-0002',
                'nik' => '3273025208920002',
                'nama_pasien' => 'Dewi Lestari',
                'tgl_lahir' => '1992-08-12',
                'jenis_kelamin' => 'P',
                'no_hp' => '081345678902',
                'alamat' => 'Jl. Diponegoro No. 45, RT 03/RW 05, Bandung',
            ],
            [
                'no_rm' => 'RM-0003',
                'nik' => '3273032111180003',
                'nama_pasien' => 'Arkan Pratama',
                'tgl_lahir' => '2018-11-21',
                'jenis_kelamin' => 'L',
                'no_hp' => '081567890103',
                'alamat' => 'Perumahan Griya Asri Blok C2 No. 9, Cimahi',
            ],
            [
                'no_rm' => 'RM-0004',
                'nik' => '3273046403740004',
                'nama_pasien' => 'Sri Wahyuni',
                'tgl_lahir' => '1974-03-24',
                'jenis_kelamin' => 'P',
                'no_hp' => '082112345604',
                'alamat' => 'Jl. Ahmad Yani No. 112, Kec. Kiaracondong, Bandung',
            ],
            [
                'no_rm' => 'RM-0005',
                'nik' => '3273050906980005',
                'nama_pasien' => 'Rizky Ramadhan',
                'tgl_lahir' => '1998-06-09',
                'jenis_kelamin' => 'L',
                'no_hp' => '085223456705',
                'alamat' => 'Jl. Buah Batu No. 77, Kel. Turangga, Bandung',
            ],
        ];

        foreach ($pasienList as $data) {
            Pasien::query()->updateOrCreate(
                ['no_rm' => $data['no_rm']],
                $data
            );
        }
    }
}
