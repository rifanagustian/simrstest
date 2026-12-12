<?php

namespace App\Services;

use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\Rujukan;
use Carbon\CarbonInterface;

class NomorGeneratorService
{
    /**
     * Menghasilkan nomor Rekam Medis otomatis dengan format RM-0001.
     */
    public function generateNoRm(): string
    {
        $lastNoRm = Pasien::query()
            ->where('no_rm', 'like', 'RM-%')
            ->orderByRaw('LENGTH(no_rm) DESC')
            ->orderByDesc('no_rm')
            ->lockForUpdate()
            ->value('no_rm');

        $nextNumber = 1;

        if (is_string($lastNoRm) && preg_match('/^RM-(\d+)$/', $lastNoRm, $matches) === 1) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return sprintf('RM-%04d', $nextNumber);
    }

    /**
     * Menghasilkan nomor Rawat / Registrasi Kunjungan otomatis dengan format REG-YYYYMMDD-001.
     */
    public function generateNoRawat(CarbonInterface $tanggal): string
    {
        $prefix = 'REG-'.$tanggal->format('Ymd').'-';

        $lastNoRawat = Kunjungan::query()
            ->where('no_rawat', 'like', $prefix.'%')
            ->orderByRaw('LENGTH(no_rawat) DESC')
            ->orderByDesc('no_rawat')
            ->lockForUpdate()
            ->value('no_rawat');

        $nextNumber = 1;

        if (is_string($lastNoRawat)) {
            $suffix = substr($lastNoRawat, strlen($prefix));
            if (ctype_digit($suffix)) {
                $nextNumber = ((int) $suffix) + 1;
            }
        }

        return sprintf('%s%03d', $prefix, $nextNumber);
    }

    /**
     * Menghasilkan nomor Surat Rujukan otomatis dengan format RJK-YYYYMMDD-001.
     */
    public function generateNoRujukan(CarbonInterface $tanggal): string
    {
        $prefix = 'RJK-'.$tanggal->format('Ymd').'-';

        $lastNoRujukan = Rujukan::query()
            ->where('no_rujukan', 'like', $prefix.'%')
            ->orderByRaw('LENGTH(no_rujukan) DESC')
            ->orderByDesc('no_rujukan')
            ->lockForUpdate()
            ->value('no_rujukan');

        $nextNumber = 1;

        if (is_string($lastNoRujukan)) {
            $suffix = substr($lastNoRujukan, strlen($prefix));
            if (ctype_digit($suffix)) {
                $nextNumber = ((int) $suffix) + 1;
            }
        }

        return sprintf('%s%03d', $prefix, $nextNumber);
    }

    /**
     * Menghasilkan kode Dokter otomatis dengan format DR-001.
     */
    public function generateKodeDokter(): string
    {
        $lastKode = Dokter::query()
            ->where('kode_dokter', 'like', 'DR-%')
            ->orderByRaw('LENGTH(kode_dokter) DESC')
            ->orderByDesc('kode_dokter')
            ->lockForUpdate()
            ->value('kode_dokter');

        $nextNumber = 1;

        if (is_string($lastKode) && preg_match('/^DR-(\d+)$/', $lastKode, $matches) === 1) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return sprintf('DR-%03d', $nextNumber);
    }
}
