<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'admin';
    case PENDAFTARAN = 'pendaftaran';
    case DOKTER = 'dokter';

    public function label(): string
    {
        return match ($this) {
            self::ADMIN => 'Administrator SIMRS',
            self::PENDAFTARAN => 'Petugas Pendaftaran',
            self::DOKTER => 'Dokter Pemeriksa',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::ADMIN => 'bg-indigo-100 text-indigo-800 border-indigo-200',
            self::PENDAFTARAN => 'bg-teal-100 text-teal-800 border-teal-200',
            self::DOKTER => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        };
    }
}
