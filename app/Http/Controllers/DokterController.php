<?php

namespace App\Http\Controllers;

use App\Http\Requests\Dokter\StoreDokterRequest;
use App\Http\Requests\Dokter\UpdateDokterRequest;
use App\Models\Dokter;
use App\Services\NomorGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DokterController extends Controller
{
    public function __construct(
        private readonly NomorGeneratorService $nomorGenerator,
    ) {}

    public function index(): View
    {
        $dokterList = Dokter::query()
            ->with('user')
            ->withCount('kunjungan')
            ->orderBy('kode_dokter')
            ->get();

        return view('dokter.index', [
            'dokterList' => $dokterList,
        ]);
    }

    public function create(): View
    {
        return view('dokter.create');
    }

    public function store(StoreDokterRequest $request): RedirectResponse
    {
        $dokter = DB::transaction(function () use ($request): Dokter {
            return Dokter::query()->create([
                ...$request->validated(),
                'kode_dokter' => $this->nomorGenerator->generateKodeDokter(),
            ]);
        });

        return redirect()
            ->route('dokter.index')
            ->with('success', "Data dokter {$dokter->nama_dokter} ({$dokter->kode_dokter}) berhasil ditambahkan.");
    }

    public function edit(Dokter $dokter): View
    {
        return view('dokter.edit', [
            'dokter' => $dokter,
        ]);
    }

    public function update(UpdateDokterRequest $request, Dokter $dokter): RedirectResponse
    {
        $dokter->update($request->validated());

        return redirect()
            ->route('dokter.index')
            ->with('success', "Data dokter {$dokter->nama_dokter} berhasil diperbarui.");
    }

    public function destroy(Dokter $dokter): RedirectResponse
    {
        if ($dokter->kunjungan()->exists()) {
            return back()->with(
                'error',
                "Dokter {$dokter->nama_dokter} tidak dapat dihapus karena sudah terhubung dengan data kunjungan pasien."
            );
        }

        $nama = $dokter->nama_dokter;
        $dokter->delete();

        return redirect()
            ->route('dokter.index')
            ->with('success', "Data dokter {$nama} berhasil dihapus.");
    }
}
