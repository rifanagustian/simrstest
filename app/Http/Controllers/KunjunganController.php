<?php

namespace App\Http\Controllers;

use App\Enums\StatusKunjungan;
use App\Http\Requests\Kunjungan\StoreKunjunganRequest;
use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Services\NomorGeneratorService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class KunjunganController extends Controller
{
    public function __construct(
        private readonly NomorGeneratorService $nomorGenerator,
    ) {}

    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $status = $request->string('status')->trim()->toString();
        $tanggal = $request->string('tanggal')->trim()->toString();

        $query = Kunjungan::query()
            ->with(['pasien', 'dokter', 'rujukan'])
            ->latest('tgl_kunjungan')
            ->latest('id');

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('no_rawat', 'like', '%'.$search.'%')
                    ->orWhereHas('pasien', function ($pasienQuery) use ($search): void {
                        $pasienQuery->search($search);
                    });
            });
        }

        if ($status !== '' && in_array($status, StatusKunjungan::values(), true)) {
            $query->where('status', $status);
        }

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) === 1) {
            $query->whereDate('tgl_kunjungan', $tanggal);
        } else {
            $tanggal = '';
        }

        $kunjunganList = $query->paginate(12)->withQueryString();

        return view('kunjungan.index', [
            'kunjunganList' => $kunjunganList,
            'search' => $search,
            'status' => $status,
            'tanggal' => $tanggal,
            'statusOptions' => StatusKunjungan::cases(),
        ]);
    }

    public function create(Request $request): View
    {
        $pasienList = Pasien::query()
            ->orderBy('nama_pasien')
            ->get();

        $dokterList = Dokter::query()
            ->orderBy('poli')
            ->orderBy('nama_dokter')
            ->get();

        return view('kunjungan.create', [
            'pasienList' => $pasienList,
            'dokterList' => $dokterList,
            'selectedPasienId' => $request->integer('pasien_id') ?: null,
        ]);
    }

    public function store(StoreKunjunganRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $kunjungan = DB::transaction(function () use ($validated): Kunjungan {
            if ($validated['mode_pasien'] === 'baru') {
                $pasien = Pasien::query()->create([
                    'no_rm' => $this->nomorGenerator->generateNoRm(),
                    'nik' => $validated['nik'],
                    'nama_pasien' => $validated['nama_pasien'],
                    'tgl_lahir' => $validated['tgl_lahir'],
                    'jenis_kelamin' => $validated['jenis_kelamin'],
                    'no_hp' => $validated['no_hp'],
                    'alamat' => $validated['alamat'],
                ]);
                $pasienId = $pasien->id;
            } else {
                $pasienId = (int) $validated['pasien_id'];
            }

            $tanggalKunjungan = Carbon::parse($validated['tgl_kunjungan']);

            return Kunjungan::query()->create([
                'no_rawat' => $this->nomorGenerator->generateNoRawat($tanggalKunjungan),
                'pasien_id' => $pasienId,
                'dokter_id' => (int) $validated['dokter_id'],
                'tgl_kunjungan' => $tanggalKunjungan->toDateString(),
                'keluhan_awal' => $validated['keluhan_awal'],
                'status' => StatusKunjungan::MENUNGGU,
            ]);
        });

        $kunjungan->load(['pasien', 'dokter']);

        return redirect()
            ->route('kunjungan.show', $kunjungan)
            ->with(
                'success',
                "Pendaftaran kunjungan berhasil! No. Rawat: {$kunjungan->no_rawat} — {$kunjungan->pasien->nama_pasien} ({$kunjungan->dokter->poli})."
            );
    }

    public function show(Kunjungan $kunjungan): View
    {
        $kunjungan->load(['pasien', 'dokter', 'rujukan']);

        return view('kunjungan.show', [
            'kunjungan' => $kunjungan,
        ]);
    }
}
