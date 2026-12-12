@extends('layouts.app')

@section('title', 'Dashboard Utama')
@section('header', 'Dashboard Utama Pelayanan')

@section('content')
    @php
        $user = auth()->user();
        $canPemeriksaan = $user?->hasAnyRole(['admin', 'dokter']) ?? false;
        $canPendaftaran = $user?->hasAnyRole(['admin', 'pendaftaran']) ?? false;
    @endphp

    {{-- 5 Kartu Ringkasan Statistik Hari Ini --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pasien</p>
                <span class="h-9 w-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $statistik['total_pasien'] }}</p>
            <p class="mt-1 text-xs text-slate-500">Pasien terdaftar di RM</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-teal-700">Kunjungan Hari Ini</p>
                <span class="h-9 w-9 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $statistik['kunjungan_hari_ini'] }}</p>
            <p class="mt-1 text-xs text-slate-500">
                Sedang diperiksa: <span class="font-semibold text-sky-600">{{ $statistik['pasien_diperiksa'] }}</span>
            </p>
        </div>

        <div class="rounded-2xl bg-white border border-amber-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Pasien Menunggu</p>
                <span class="h-9 w-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-amber-700">{{ $statistik['pasien_menunggu'] }}</p>
            <p class="mt-1 text-xs text-slate-500">Dalam antrean poli</p>
        </div>

        <div class="rounded-2xl bg-white border border-emerald-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Pasien Selesai</p>
                <span class="h-9 w-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-emerald-700">{{ $statistik['pasien_selesai'] }}</p>
            <p class="mt-1 text-xs text-slate-500">Selesai rawat jalan</p>
        </div>

        <div class="rounded-2xl bg-white border border-rose-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <p class="text-xs font-semibold uppercase tracking-wider text-rose-700">Pasien Dirujuk</p>
                <span class="h-9 w-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-rose-700">{{ $statistik['pasien_dirujuk'] }}</p>
            <p class="mt-1 text-xs text-slate-500">Dirujuk ke faskes lain</p>
        </div>
    </div>

    {{-- Tabel Antrean Kunjungan Hari Ini --}}
    <div class="mt-6 rounded-2xl bg-white border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Antrean Kunjungan Hari Ini</h2>
                <p class="text-xs text-slate-500">
                    Daftar pasien terdaftar untuk layanan poliklinik tanggal {{ today()->translatedFormat('d F Y') }}.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if ($user?->isDokter())
                    <a href="{{ route('dashboard', array_filter(['status' => $statusFilter, 'semua_poli' => $semuaPoli ? null : 1])) }}"
                       class="rounded-lg border px-3 py-1.5 text-xs font-semibold transition {{ $semuaPoli ? 'border-teal-600 bg-teal-50 text-teal-700' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-50' }}">
                        {{ $semuaPoli ? 'Menampilkan Semua Poli' : 'Hanya Antrean Saya (Tampilkan Semua)' }}
                    </a>
                @endif

                <div class="inline-flex rounded-lg border border-slate-200 bg-slate-50 p-0.5 text-xs">
                    <a href="{{ route('dashboard', array_filter(['semua_poli' => $semuaPoli ? 1 : null])) }}"
                       class="rounded-md px-2.5 py-1 font-medium transition {{ $statusFilter === '' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        Semua
                    </a>
                    @foreach ($statusOptions as $opt)
                        <a href="{{ route('dashboard', array_filter(['status' => $opt->value, 'semua_poli' => $semuaPoli ? 1 : null])) }}"
                           class="rounded-md px-2.5 py-1 font-medium transition {{ $statusFilter === $opt->value ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                            {{ $opt->value }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">No. Rawat</th>
                        <th class="px-5 py-3">Pasien</th>
                        <th class="px-5 py-3">Dokter & Poli</th>
                        <th class="px-5 py-3">Keluhan Awal</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($antreanHariIni as $kunjungan)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <a href="{{ route('kunjungan.show', $kunjungan) }}" class="font-mono text-xs font-semibold text-teal-700 hover:underline">
                                    {{ $kunjungan->no_rawat }}
                                </a>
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
                            <td class="px-5 py-3.5 max-w-xs">
                                <p class="text-slate-600 line-clamp-2">{{ $kunjungan->keluhan_awal }}</p>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $kunjungan->status->badgeClasses() }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $kunjungan->status->dotClasses() }}"></span>
                                    {{ $kunjungan->status->value }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-right space-x-1.5">
                                @if ($canPemeriksaan && $kunjungan->status === \App\Enums\StatusKunjungan::MENUNGGU)
                                    <form method="POST" action="{{ route('pemeriksaan.mulai', $kunjungan) }}" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center rounded-lg bg-teal-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-teal-700 transition cursor-pointer">
                                            Mulai Periksa
                                        </button>
                                    </form>
                                @elseif ($canPemeriksaan && $kunjungan->status === \App\Enums\StatusKunjungan::DIPERIKSA)
                                    <a href="{{ route('pemeriksaan.edit', $kunjungan) }}"
                                       class="inline-flex items-center rounded-lg bg-sky-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-sky-700 transition">
                                        Lanjutkan Periksa
                                    </a>
                                @elseif ($kunjungan->status === \App\Enums\StatusKunjungan::DIRUJUK)
                                    @if ($kunjungan->rujukan)
                                        <a href="{{ route('rujukan.cetak', $kunjungan->rujukan) }}"
                                           class="inline-flex items-center rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700 transition">
                                            Cetak Rujukan
                                        </a>
                                    @else
                                        <a href="{{ route('rujukan.create', $kunjungan) }}"
                                           class="inline-flex items-center rounded-lg bg-amber-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-amber-700 transition">
                                            Buat Rujukan
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('kunjungan.show', $kunjungan) }}"
                                       class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                        Detail
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                <p class="font-medium text-slate-700">Belum ada antrean kunjungan untuk filter ini.</p>
                                @if ($canPendaftaran)
                                    <a href="{{ route('kunjungan.create') }}" class="mt-2 inline-block text-xs font-semibold text-teal-700 hover:underline">
                                        + Daftarkan Kunjungan Pasien Baru
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
