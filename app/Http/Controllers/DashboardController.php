<?php

namespace App\Http\Controllers;

use App\Enums\StatusKunjungan;
use App\Models\Kunjungan;
use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->string('status')->trim()->toString();
        $user = $request->user();

        $kunjunganHariIniBase = Kunjungan::query()->hariIni();

        $statistik = [
            'total_pasien' => Pasien::query()->count(),
            'kunjungan_hari_ini' => (clone $kunjunganHariIniBase)->count(),
            'pasien_menunggu' => (clone $kunjunganHariIniBase)
                ->where('status', StatusKunjungan::MENUNGGU->value)
                ->count(),
            'pasien_diperiksa' => (clone $kunjunganHariIniBase)
                ->where('status', StatusKunjungan::DIPERIKSA->value)
                ->count(),
            'pasien_selesai' => (clone $kunjunganHariIniBase)
                ->where('status', StatusKunjungan::SELESAI->value)
                ->count(),
            'pasien_dirujuk' => (clone $kunjunganHariIniBase)
                ->where('status', StatusKunjungan::DIRUJUK->value)
                ->count(),
        ];

        $antreanQuery = Kunjungan::query()
            ->with(['pasien', 'dokter', 'rujukan'])
            ->hariIni()
            ->orderByRaw("CASE status
                WHEN 'Diperiksa' THEN 1
                WHEN 'Menunggu' THEN 2
                WHEN 'Dirujuk' THEN 3
                WHEN 'Selesai' THEN 4
                ELSE 5 END")
            ->orderBy('id');

        if ($statusFilter !== '' && in_array($statusFilter, StatusKunjungan::values(), true)) {
            $antreanQuery->where('status', $statusFilter);
        }

        if ($user !== null && $user->isDokter() && $user->dokter_id !== null && ! $request->boolean('semua_poli')) {
            $antreanQuery->where('dokter_id', $user->dokter_id);
        }

        $antreanHariIni = $antreanQuery->get();

        return view('dashboard.index', [
            'statistik' => $statistik,
            'antreanHariIni' => $antreanHariIni,
            'statusFilter' => $statusFilter,
            'semuaPoli' => $request->boolean('semua_poli'),
            'statusOptions' => StatusKunjungan::cases(),
        ]);
    }
}
