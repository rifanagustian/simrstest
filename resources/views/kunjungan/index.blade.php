@extends('layouts.app')

@section('title', 'Daftar Kunjungan')
@section('header', 'Daftar Seluruh Kunjungan / Poli')

@section('content')
    @php
        $user = auth()->user();
        $canManage = $user?->hasAnyRole(['admin', 'pendaftaran']) ?? false;
        $canPemeriksaan = $user?->hasAnyRole(['admin', 'dokter']) ?? false;
    @endphp

    <div class="rounded-2xl bg-white border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <form method="GET" action="{{ route('kunjungan.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari No. Rawat / Nama / NIK / No. RM..."
                       class="w-full sm:w-64 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/20">

                <input type="date"
                       name="tanggal"
                       value="{{ $tanggal }}"
                       class="rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/20">

                <select name="status"
                        class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/20">
                    <option value="">Semua Status</option>
                    @foreach ($statusOptions as $opt)
                        <option value="{{ $opt->value }}" @selected($status === $opt->value)>{{ $opt->value }}</option>
                    @endforeach
                </select>

                <button type="submit"
                        class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition cursor-pointer">
                    Filter
                </button>

                @if ($search !== '' || $status !== '' || $tanggal !== '')
                    <a href="{{ route('kunjungan.index') }}"
                       class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </form>

            @if ($canManage)
                <a href="{{ route('kunjungan.create') }}"
                   class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-teal-700 transition">
                    + Pendaftaran Baru
                </a>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">No. Rawat & Tanggal</th>
                        <th class="px-5 py-3">Pasien</th>
                        <th class="px-5 py-3">Dokter & Poli</th>
                        <th class="px-5 py-3">Diagnosa / Keluhan</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($kunjunganList as $kunjungan)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <a href="{{ route('kunjungan.show', $kunjungan) }}" class="font-mono text-xs font-bold text-teal-700 hover:underline">
                                    {{ $kunjungan->no_rawat }}
                                </a>
                                <div class="text-xs text-slate-500">{{ $kunjungan->tgl_kunjungan->translatedFormat('d M Y') }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('pasien.show', $kunjungan->pasien) }}" class="font-semibold text-slate-900 hover:text-teal-700">
                                    {{ $kunjungan->pasien->nama_pasien }}
                                </a>
                                <div class="text-xs text-slate-500">{{ $kunjungan->pasien->no_rm }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-slate-900">{{ $kunjungan->dokter->nama_dokter }}</div>
                                <div class="text-xs text-teal-700">{{ $kunjungan->dokter->poli }}</div>
                            </td>
                            <td class="px-5 py-3.5 max-w-xs">
                                <div class="text-slate-700 line-clamp-2">
                                    {{ $kunjungan->diagnosa ?: $kunjungan->keluhan_awal }}
                                </div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $kunjungan->status->badgeClasses() }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $kunjungan->status->dotClasses() }}"></span>
                                    {{ $kunjungan->status->value }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-right space-x-1.5">
                                @if ($canPemeriksaan && in_array($kunjungan->status, [\App\Enums\StatusKunjungan::MENUNGGU, \App\Enums\StatusKunjungan::DIPERIKSA], true))
                                    <a href="{{ route('pemeriksaan.edit', $kunjungan) }}"
                                       class="inline-flex items-center rounded-lg bg-teal-600 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-teal-700">
                                        Periksa
                                    </a>
                                @elseif ($kunjungan->status === \App\Enums\StatusKunjungan::DIRUJUK)
                                    @if ($kunjungan->rujukan)
                                        <a href="{{ route('rujukan.cetak', $kunjungan->rujukan) }}"
                                           class="inline-flex items-center rounded-lg bg-rose-600 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">
                                            Cetak Rujukan
                                        </a>
                                    @else
                                        <a href="{{ route('rujukan.create', $kunjungan) }}"
                                           class="inline-flex items-center rounded-lg bg-amber-600 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-amber-700">
                                            Buat Rujukan
                                        </a>
                                    @endif
                                @endif
                                <a href="{{ route('kunjungan.show', $kunjungan) }}"
                                   class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                Belum ada data kunjungan yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($kunjunganList->hasPages())
            <div class="px-5 py-3.5 border-t border-slate-200 bg-slate-50">
                {{ $kunjunganList->links() }}
            </div>
        @endif
    </div>
@endsection
