<?php

namespace App\Http\Controllers;

use App\Enums\StatusKunjungan;
use App\Http\Requests\Rujukan\StoreRujukanRequest;
use App\Models\Kunjungan;
use App\Models\Rujukan;
use App\Services\NomorGeneratorService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RujukanController extends Controller
{
    public function __construct(
        private readonly NomorGeneratorService $nomorGenerator,
    ) {}

    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();

        $rujukanQuery = Rujukan::query()
            ->with(['kunjungan.pasien', 'kunjungan.dokter'])
            ->latest('tgl_rujuk')
            ->latest('id');

        if ($search !== '') {
            $rujukanQuery->where(function ($builder) use ($search): void {
                $builder->where('no_rujukan', 'like', '%'.$search.'%')
                    ->orWhere('faskes_tujuan', 'like', '%'.$search.'%')
                    ->orWhereHas('kunjungan', function ($kunjunganQuery) use ($search): void {
                        $kunjunganQuery->where('no_rawat', 'like', '%'.$search.'%')
                            ->orWhereHas('pasien', function ($pasienQuery) use ($search): void {
                                $pasienQuery->search($search);
                            });
                    });
            });
        }

        $rujukanList = $rujukanQuery->paginate(10)->withQueryString();

        $menungguSuratRujukan = Kunjungan::query()
            ->with(['pasien', 'dokter'])
            ->where('status', StatusKunjungan::DIRUJUK->value)
            ->doesntHave('rujukan')
            ->latest('tgl_kunjungan')
            ->latest('id')
            ->get();

        return view('rujukan.index', [
            'rujukanList' => $rujukanList,
            'menungguSuratRujukan' => $menungguSuratRujukan,
            'search' => $search,
        ]);
    }

    public function create(Kunjungan $kunjungan): View|RedirectResponse
    {
        $kunjungan->load(['pasien', 'dokter', 'rujukan']);

        if ($kunjungan->rujukan !== null) {
            return redirect()
                ->route('rujukan.cetak', $kunjungan->rujukan)
                ->with('info', "Surat rujukan untuk No. Rawat {$kunjungan->no_rawat} sudah pernah dibuat.");
        }

        if ($kunjungan->status !== StatusKunjungan::DIRUJUK) {
            return redirect()
                ->route('kunjungan.show', $kunjungan)
                ->with(
                    'error',
                    "Surat rujukan hanya dapat dibuat untuk kunjungan berstatus Dirujuk (status saat ini: {$kunjungan->status->value})."
                );
        }

        return view('rujukan.create', [
            'kunjungan' => $kunjungan,
        ]);
    }

    public function store(StoreRujukanRequest $request, Kunjungan $kunjungan): RedirectResponse
    {
        if ($kunjungan->rujukan()->exists()) {
            $existing = $kunjungan->rujukan()->firstOrFail();

            return redirect()
                ->route('rujukan.cetak', $existing)
                ->with('info', 'Surat rujukan untuk kunjungan ini sudah tersedia.');
        }

        if ($kunjungan->status !== StatusKunjungan::DIRUJUK) {
            return redirect()
                ->route('kunjungan.show', $kunjungan)
                ->with(
                    'error',
                    "Kunjungan {$kunjungan->no_rawat} belum ditetapkan berstatus Dirujuk oleh dokter pemeriksa."
                );
        }

        $validated = $request->validated();

        $rujukan = DB::transaction(function () use ($validated, $kunjungan): Rujukan {
            $tglRujuk = Carbon::parse($validated['tgl_rujuk']);

            return Rujukan::query()->create([
                'kunjungan_id' => $kunjungan->id,
                'no_rujukan' => $this->nomorGenerator->generateNoRujukan($tglRujuk),
                'faskes_tujuan' => $validated['faskes_tujuan'],
                'poli_tujuan' => $validated['poli_tujuan'],
                'alasan_rujuk' => $validated['alasan_rujuk'],
                'kondisi_pasien' => $validated['kondisi_pasien'],
                'tgl_rujuk' => $tglRujuk->toDateString(),
            ]);
        });

        return redirect()
            ->route('rujukan.cetak', $rujukan)
            ->with('success', "Surat rujukan {$rujukan->no_rujukan} berhasil dibuat dan siap dicetak.");
    }

    public function cetak(Rujukan $rujukan): View
    {
        $rujukan->load(['kunjungan.pasien', 'kunjungan.dokter']);

        return view('rujukan.cetak', [
            'rujukan' => $rujukan,
        ]);
    }
}
