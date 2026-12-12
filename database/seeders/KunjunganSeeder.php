<?php

namespace Database\Seeders;

use App\Enums\StatusKunjungan;
use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\Rujukan;
use Illuminate\Database\Seeder;

class KunjunganSeeder extends Seeder
{
    public function run(): void
    {
        $today = today();
        $dateStamp = $today->format('Ymd');

        $pasien = Pasien::query()->get()->keyBy('no_rm');
        $dokter = Dokter::query()->get()->keyBy('kode_dokter');

        // 1. Kunjungan Menunggu (Poli Umum)
        Kunjungan::query()->updateOrCreate(
            ['no_rawat' => "REG-{$dateStamp}-001"],
            [
                'pasien_id' => $pasien['RM-0002']->id,
                'dokter_id' => $dokter['DR-003']->id,
                'tgl_kunjungan' => $today->toDateString(),
                'keluhan_awal' => 'Demam sejak 2 hari yang lalu disertai pusing dan nyeri tenggorokan.',
                'diagnosa' => null,
                'catatan_dokter' => null,
                'status' => StatusKunjungan::MENUNGGU,
            ]
        );

        // 2. Kunjungan Selesai (Poli Anak)
        Kunjungan::query()->updateOrCreate(
            ['no_rawat' => "REG-{$dateStamp}-002"],
            [
                'pasien_id' => $pasien['RM-0003']->id,
                'dokter_id' => $dokter['DR-002']->id,
                'tgl_kunjungan' => $today->toDateString(),
                'keluhan_awal' => 'Batuk berdahak dan pilek ringan selama 3 hari, nafsu makan sedikit menurun.',
                'diagnosa' => 'ISPA Ringan (Infeksi Saluran Pernapasan Akut)',
                'catatan_dokter' => 'Diberikan parasetamol sirup 3x1 cth bila demam, ambroxol sirup, istirahat cukup, kontrol 3 hari bila keluhan menetap.',
                'status' => StatusKunjungan::SELESAI,
            ]
        );

        // 3. Kunjungan Dirujuk (Poli Penyakit Dalam) + Data Rujukan awal
        $kunjunganDirujuk = Kunjungan::query()->updateOrCreate(
            ['no_rawat' => "REG-{$dateStamp}-003"],
            [
                'pasien_id' => $pasien['RM-0001']->id,
                'dokter_id' => $dokter['DR-001']->id,
                'tgl_kunjungan' => $today->toDateString(),
                'keluhan_awal' => 'Nyeri dada sebelah kiri menjalar ke bahu disertai sesak napas ringan sejak pagi.',
                'diagnosa' => 'Suspek Angina Pektoris Tidak Stabil (I20.0)',
                'catatan_dokter' => 'TD 155/95 mmHg, Nadi 96x/menit, SpO2 97%. Diberikan terapi awal dan dirujuk untuk pemeriksaan EKG lanjutan serta konsultasi Kardiologi.',
                'status' => StatusKunjungan::DIRUJUK,
            ]
        );

        Rujukan::query()->updateOrCreate(
            ['kunjungan_id' => $kunjunganDirujuk->id],
            [
                'no_rujukan' => "RJK-{$dateStamp}-001",
                'faskes_tujuan' => 'RSUP Dr. Hasan Sadikin Bandung',
                'poli_tujuan' => 'Poli Jantung & Pembuluh Darah (Kardiologi)',
                'alasan_rujuk' => 'Memerlukan evaluasi lanjutan dokter spesialis jantung, pemeriksaan troponin, dan ekokardiografi yang belum tersedia di fasilitas kami.',
                'kondisi_pasien' => 'Compos mentis, tanda vital stabil (TD 155/95 mmHg, Nadi 96x/m, RR 20x/m, SpO2 97%), nyeri dada mulai berkurang.',
                'tgl_rujuk' => $today->toDateString(),
            ]
        );
    }
}
