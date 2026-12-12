<?php

namespace App\Http\Controllers;

use App\Enums\StatusKunjungan;
use App\Http\Requests\Pemeriksaan\StorePemeriksaanRequest;
use App\Models\Kunjungan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PemeriksaanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $semuaPoli = $request->boolean('semua_poli');
        $search = $request->string('q')->trim()->toString();

        $query = Kunjungan::query()
            ->with(['pasien', 'dokter'])
            ->siapDiperiksa()
            ->orderByRaw("CASE status WHEN 'Diperiksa' THEN 1 ELSE 2 END")
            ->orderBy('tgl_kunjungan')
            ->orderBy('id');

        if ($user !== null && $user->isDokter() && $user->dokter_id !== null && ! $semuaPoli) {
            $query->where('dokter_id', $user->dokter_id);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('no_rawat', 'like', '%'.$search.'%')
                    ->orWhereHas('pasien', function ($pasienQuery) use ($search): void {
                        $pasienQuery->search($search);
                    });
            });
        }

        $antreanPemeriksaan = $query->paginate(10)->withQueryString();

        return view('pemeriksaan.index', [
            'antreanPemeriksaan' => $antreanPemeriksaan,
            'semuaPoli' => $semuaPoli,
            'search' => $search,
        ]);
    }

    public function mulai(Kunjungan $kunjungan): RedirectResponse
    {
        if (! in_array($kunjungan->status, [StatusKunjungan::MENUNGGU, StatusKunjungan::DIPERIKSA], true)) {
            return redirect()
                ->route('kunjungan.show', $kunjungan)
                ->with('info', "Kunjungan {$kunjungan->no_rawat} sudah selesai diproses dengan status {$kunjungan->status->value}.");
        }

        if ($kunjungan->status === StatusKunjungan::MENUNGGU) {
            $kunjungan->update([
                'status' => StatusKunjungan::DIPERIKSA,
            ]);
        }

        return redirect()
            ->route('pemeriksaan.edit', $kunjungan)
            ->with('info', "Pasien dengan No. Rawat {$kunjungan->no_rawat} kini berstatus Diperiksa.");
    }

    public function edit(Kunjungan $kunjungan): View|RedirectResponse
    {
        if (! in_array($kunjungan->status, [StatusKunjungan::MENUNGGU, StatusKunjungan::DIPERIKSA], true)) {
            return redirect()
                ->route('kunjungan.show', $kunjungan)
                ->with('info', "Kunjungan {$kunjungan->no_rawat} sudah selesai diproses dengan status {$kunjungan->status->value}.");
        }

        $kunjungan->load(['pasien', 'dokter', 'rujukan']);

        $riwayatKunjungan = Kunjungan::query()
            ->with(['dokter', 'rujukan'])
            ->where('pasien_id', $kunjungan->pasien_id)
            ->whereKeyNot($kunjungan->id)
            ->latest('tgl_kunjungan')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('pemeriksaan.edit', [
            'kunjungan' => $kunjungan,
            'riwayatKunjungan' => $riwayatKunjungan,
        ]);
    }

    public function update(StorePemeriksaanRequest $request, Kunjungan $kunjungan): RedirectResponse
    {
        if (! in_array($kunjungan->status, [StatusKunjungan::MENUNGGU, StatusKunjungan::DIPERIKSA], true)) {
            return redirect()
                ->route('kunjungan.show', $kunjungan)
                ->with('error', 'Kunjungan ini sudah diselesaikan sebelumnya.');
        }

        $validated = $request->validated();
        $statusAkhir = StatusKunjungan::from($validated['tindak_lanjut']);

        $kunjungan->update([
            'diagnosa' => $validated['diagnosa'],
            'catatan_dokter' => $validated['catatan_dokter'],
            'status' => $statusAkhir,
        ]);

        if ($statusAkhir === StatusKunjungan::DIRUJUK) {
            return redirect()
                ->route('rujukan.create', $kunjungan)
                ->with(
                    'info',
                    "Pemeriksaan No. Rawat {$kunjungan->no_rawat} disimpan dengan status Dirujuk. Silakan lengkapi formulir Surat Rujukan di bawah ini."
                );
        }

        return redirect()
            ->route('pemeriksaan.index')
            ->with('success', "Pemeriksaan No. Rawat {$kunjungan->no_rawat} telah diselesaikan (Pasien Pulang / Selesai).");
    }
}
