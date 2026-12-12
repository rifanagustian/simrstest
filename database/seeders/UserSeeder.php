<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Dokter;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $dokterByKode = Dokter::query()
            ->get()
            ->keyBy('kode_dokter');

        $accounts = [
            [
                'name' => 'Administrator SIMRS',
                'email' => 'admin@rsdbu.id',
                'password' => Hash::make('password'),
                'role' => UserRole::ADMIN,
                'dokter_id' => null,
            ],
            [
                'name' => 'Rina Puspita (Loket Pendaftaran)',
                'email' => 'pendaftaran@rsdbu.id',
                'password' => Hash::make('password'),
                'role' => UserRole::PENDAFTARAN,
                'dokter_id' => null,
            ],
            [
                'name' => 'dr. Ahmad Fauzi, Sp.PD',
                'email' => 'dr.ahmad@rsdbu.id',
                'password' => Hash::make('password'),
                'role' => UserRole::DOKTER,
                'dokter_id' => $dokterByKode->get('DR-001')?->id,
            ],
            [
                'name' => 'dr. Siti Rahmawati, Sp.A',
                'email' => 'dr.siti@rsdbu.id',
                'password' => Hash::make('password'),
                'role' => UserRole::DOKTER,
                'dokter_id' => $dokterByKode->get('DR-002')?->id,
            ],
            [
                'name' => 'dr. Budi Santoso',
                'email' => 'dr.budi@rsdbu.id',
                'password' => Hash::make('password'),
                'role' => UserRole::DOKTER,
                'dokter_id' => $dokterByKode->get('DR-003')?->id,
            ],
        ];

        foreach ($accounts as $account) {
            User::query()->updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => $account['password'],
                    'role' => $account['role'],
                    'dokter_id' => $account['dokter_id'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
