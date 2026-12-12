@extends('layouts.app')

@section('title', 'Rujukan Pasien')
@section('header', 'Modul Rujukan Pasien')

@section('content')
    {{-- Kunjungan Dirujuk yang Belum Dibuatkan Surat Rujukan --}}
    @if ($menungguSuratRujukan->isNotEmpty())
        <div class="mb-6 rounded-2xl border border-amber-300 bg-amber-50 p-5 shadow-xs">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold text-amber-900">
                        Kunjungan Berstatus "Dirujuk" Menunggu Pembuatan Surat Rujukan ({{ $menungguSuratRujukan->count() }})
                    </h2>
                    <p class="text-xs text-amber-800 mt-0.5">
                        Pasien berikut telah ditetapkan dirujuk oleh dokter, namun data surat rujukannya belum dilengkapi.
                    </p>
                </div>
            </div>

            <div class="mt-4 divide-y divide-amber-200/80 rounded-xl bg-white border border-amber-200 overflow-hidden">
                @foreach ($menungguSuratRujukan as $kunjungan)
                    <div class="px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                        <div>
                            <span class="font-mono text-xs font-bold text-teal-700">{{ $kunjungan->no_rawat }}</span>
                            <span class="mx-1.5 text-slate-300">&bull;</span>
                            <span class="font-semibold text-slate-900">{{ $kunjungan->pasien->nama_pasien }}</span>
                            <span class="text-xs text-slate-500">({{ $kunjungan->pasien->no_rm }})</span>
                            <p class="text-xs text-slate-600 mt-0.5">
                                {{ $kunjungan->dokter->poli }} ({{ $kunjungan->dokter->nama_dokter }}) &mdash; Diagnosa: <strong>{{ $kunjungan->diagnosa ?: '-' }}</strong>
                            </p>
                        </div>
                        <a href="{{ route('rujukan.create', $kunjungan) }}"
                           class="inline-flex items-center justify-center rounded-xl bg-amber-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-amber-700 transition shrink-0">
                            Lengkapi Surat Rujukan &rarr;
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Daftar Surat Rujukan Terbit --}}
    <div class="rounded-2xl bg-white border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar Surat Rujukan Pasien</h2>
                <p class="text-xs text-slate-500">Arsip surat rujukan pasien RS Dharma Bhakti Utama siap cetak.</p>
            </div>

            <form method="GET" action="{{ route('rujukan.index') }}" class="flex gap-2 w-full sm:w-auto">
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari No. Rujukan, Pasien, atau RS Tujuan..."
                       class="flex-1 sm:w-72 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/20">
                <button type="submit"
                        class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition cursor-pointer">
                    Cari
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">No. Rujukan & Tanggal</th>
                        <th class="px-5 py-3">Pasien & No. Rawat</th>
                        <th class="px-5 py-3">RS / Faskes & Poli Tujuan</th>
                        <th class="px-5 py-3">Dokter Pengirim</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($rujukanList as $rujukan)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="font-mono text-xs font-bold text-rose-700">{{ $rujukan->no_rujukan }}</div>
                                <div class="text-xs text-slate-500">{{ $rujukan->tgl_rujuk->translatedFormat('d M Y') }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('pasien.show', $rujukan->kunjungan->pasien) }}" class="font-semibold text-slate-900 hover:text-teal-700">
                                    {{ $rujukan->kunjungan->pasien->nama_pasien }}
                                </a>
                                <div class="text-xs text-slate-500 font-mono">
                                    {{ $rujukan->kunjungan->pasien->no_rm }} &bull; {{ $rujukan->kunjungan->no_rawat }}
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-slate-900">{{ $rujukan->faskes_tujuan }}</div>
                                <div class="text-xs text-teal-700 font-medium">{{ $rujukan->poli_tujuan }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-slate-800">{{ $rujukan->kunjungan->dokter->nama_dokter }}</div>
                                <div class="text-xs text-slate-500">{{ $rujukan->kunjungan->dokter->poli }}</div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                <a href="{{ route('rujukan.cetak', $rujukan) }}"
                                   class="inline-flex items-center gap-1.5 rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700 transition">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                                    </svg>
                                    Cetak Surat Rujukan
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">
                                Belum ada surat rujukan yang diterbitkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($rujukanList->hasPages())
            <div class="px-5 py-3.5 border-t border-slate-200 bg-slate-50">
                {{ $rujukanList->links() }}
            </div>
        @endif
    </div>
@endsection
