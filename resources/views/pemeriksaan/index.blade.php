@extends('layouts.app')

@section('title', 'Pemeriksaan Dokter')
@section('header', 'Antrean Pemeriksaan Dokter / Rekam Medis')

@section('content')
    @php
        $user = auth()->user();
    @endphp

    <div class="rounded-2xl bg-white border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <form method="GET" action="{{ route('pemeriksaan.index') }}" class="flex-1 max-w-md flex gap-2">
                @if ($semuaPoli)
                    <input type="hidden" name="semua_poli" value="1">
                @endif
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari No. Rawat, Nama Pasien, atau No. RM..."
                       class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/20">
                <button type="submit"
                        class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition cursor-pointer">
                    Cari
                </button>
            </form>

            @if ($user?->isDokter())
                <div class="inline-flex rounded-xl border border-slate-200 bg-slate-50 p-0.5 text-xs">
                    <a href="{{ route('pemeriksaan.index', array_filter(['q' => $search])) }}"
                       class="rounded-lg px-3 py-1.5 font-semibold transition {{ ! $semuaPoli ? 'bg-white text-teal-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        Antrean Poli Saya
                    </a>
                    <a href="{{ route('pemeriksaan.index', array_filter(['q' => $search, 'semua_poli' => 1])) }}"
                       class="rounded-lg px-3 py-1.5 font-semibold transition {{ $semuaPoli ? 'bg-white text-teal-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        Semua Poli
                    </a>
                </div>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">No. Rawat & Tanggal</th>
                        <th class="px-5 py-3">Pasien</th>
                        <th class="px-5 py-3">Dokter & Poli</th>
                        <th class="px-5 py-3">Keluhan Awal</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($antreanPemeriksaan as $kunjungan)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="font-mono text-xs font-bold text-teal-700">{{ $kunjungan->no_rawat }}</div>
                                <div class="text-xs text-slate-500">{{ $kunjungan->tgl_kunjungan->translatedFormat('d M Y') }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('pasien.show', $kunjungan->pasien) }}" class="font-semibold text-slate-900 hover:text-teal-700">
                                    {{ $kunjungan->pasien->nama_pasien }}
                                </a>
                                <div class="text-xs text-slate-500">
                                    {{ $kunjungan->pasien->no_rm }} &bull; {{ $kunjungan->pasien->jenis_kelamin_label }}, {{ $kunjungan->pasien->umur }} th
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-slate-900">{{ $kunjungan->dokter->nama_dokter }}</div>
                                <div class="text-xs text-teal-700 font-medium">{{ $kunjungan->dokter->poli }}</div>
                            </td>
                            <td class="px-5 py-3.5 max-w-sm">
                                <p class="text-slate-600 line-clamp-2">{{ $kunjungan->keluhan_awal }}</p>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $kunjungan->status->badgeClasses() }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $kunjungan->status->dotClasses() }}"></span>
                                    {{ $kunjungan->status->value }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                @if ($kunjungan->status === \App\Enums\StatusKunjungan::MENUNGGU)
                                    <form method="POST" action="{{ route('pemeriksaan.mulai', $kunjungan) }}" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center rounded-lg bg-teal-600 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-teal-700 transition cursor-pointer">
                                            Mulai Periksa
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('pemeriksaan.edit', $kunjungan) }}"
                                       class="inline-flex items-center rounded-lg bg-sky-600 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-sky-700 transition">
                                        Isi Rekam Medis
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                Tidak ada pasien dalam status <strong>Menunggu</strong> atau <strong>Diperiksa</strong> saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($antreanPemeriksaan->hasPages())
            <div class="px-5 py-3.5 border-t border-slate-200 bg-slate-50">
                {{ $antreanPemeriksaan->links() }}
            </div>
        @endif
    </div>
@endsection
