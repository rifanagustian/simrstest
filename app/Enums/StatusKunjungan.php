<?php

namespace App\Enums;

enum StatusKunjungan: string
{
    case MENUNGGU = 'Menunggu';
    case DIPERIKSA = 'Diperiksa';
    case SELESAI = 'Selesai';
    case DIRUJUK = 'Dirujuk';

    public function badgeClasses(): string
    {
        return match ($this) {
            self::MENUNGGU => 'bg-amber-100 text-amber-800 ring-1 ring-inset ring-amber-600/20',
            self::DIPERIKSA => 'bg-sky-100 text-sky-800 ring-1 ring-inset ring-sky-600/20',
            self::SELESAI => 'bg-emerald-100 text-emerald-800 ring-1 ring-inset ring-emerald-600/20',
            self::DIRUJUK => 'bg-rose-100 text-rose-800 ring-1 ring-inset ring-rose-600/20',
        };
    }

    public function dotClasses(): string
    {
        return match ($this) {
            self::MENUNGGU => 'bg-amber-500',
            self::DIPERIKSA => 'bg-sky-500',
            self::SELESAI => 'bg-emerald-500',
            self::DIRUJUK => 'bg-rose-500',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
