<?php

namespace App\Http\Controllers;

use App\Http\Requests\Pasien\StorePasienRequest;
use App\Http\Requests\Pasien\UpdatePasienRequest;
use App\Models\Pasien;
use App\Services\NomorGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PasienController extends Controller
{
    public function __construct(
        private readonly NomorGeneratorService $nomorGenerator,
    ) {}

    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();

        $pasienList = Pasien::query()
            ->search($search)
            ->withCount('kunjungan')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('pasien.index', [
            'pasienList' => $pasienList,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('pasien.create');
    }

    public function store(StorePasienRequest $request): RedirectResponse
    {
        $pasien = DB::transaction(function () use ($request): Pasien {
            return Pasien::query()->create([
                ...$request->validated(),
                'no_rm' => $this->nomorGenerator->generateNoRm(),
            ]);
        });

        return redirect()
            ->route('pasien.show', $pasien)
            ->with('success', "Data pasien {$pasien->nama_pasien} berhasil ditambahkan dengan No. RM {$pasien->no_rm}.");
    }

    public function show(Pasien $pasien): View
    {
        $pasien->load([
            'kunjungan' => function ($query): void {
                $query->with(['dokter', 'rujukan'])
                    ->latest('tgl_kunjungan')
                    ->latest('id');
            },
        ]);

        return view('pasien.show', [
            'pasien' => $pasien,
        ]);
    }

    public function edit(Pasien $pasien): View
    {
        return view('pasien.edit', [
            'pasien' => $pasien,
        ]);
    }

    public function update(UpdatePasienRequest $request, Pasien $pasien): RedirectResponse
    {
        $pasien->update($request->validated());

        return redirect()
            ->route('pasien.show', $pasien)
            ->with('success', "Data pasien {$pasien->nama_pasien} ({$pasien->no_rm}) berhasil diperbarui.");
    }

    public function destroy(Pasien $pasien): RedirectResponse
    {
        if ($pasien->kunjungan()->exists()) {
            return back()->with(
                'error',
                "Pasien {$pasien->nama_pasien} ({$pasien->no_rm}) tidak dapat dihapus karena sudah memiliki riwayat kunjungan medis."
            );
        }

        $nama = $pasien->nama_pasien;
        $noRm = $pasien->no_rm;
        $pasien->delete();

        return redirect()
            ->route('pasien.index')
            ->with('success', "Data pasien {$nama} ({$noRm}) berhasil dihapus.");
    }
}
