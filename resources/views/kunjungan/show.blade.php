@extends('layouts.app')

@section('title', 'Detail Kunjungan')
@section('header', 'Detail Kunjungan & Rekam Medis')

@section('content')
    @php
        $canPemeriksaan = auth()->user()?->hasAnyRole(['admin', 'dokter']) ?? false;
    @endphp

    <div class="max-w-4xl mx-auto space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('kunjungan.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                &larr; Kembali ke Daftar Kunjungan
            </a>

            <div class="flex flex-wrap items-center gap-2">
                @if ($canPemeriksaan && $kunjungan->status === \App\Enums\StatusKunjungan::MENUNGGU)
                    <form method="POST" action="{{ route('pemeriksaan.mulai', $kunjungan) }}">
                        @csrf
                        <button type="submit"
                                class="rounded-xl bg-teal-600 px-4 py-2 text-xs sm:text-sm font-semibold text-white hover:bg-teal-700 transition cursor-pointer">
                            Mulai Pemeriksaan Dokter
                        </button>
                    </form>
                @elseif ($canPemeriksaan && $kunjungan->status === \App\Enums\StatusKunjungan::DIPERIKSA)
                    <a href="{{ route('pemeriksaan.edit', $kunjungan) }}"
                       class="rounded-xl bg-sky-600 px-4 py-2 text-xs sm:text-sm font-semibold text-white hover:bg-sky-700 transition">
                        Lanjutkan Pemeriksaan
                    </a>
                @endif

                @if ($kunjungan->status === \App\Enums\StatusKunjungan::DIRUJUK)
                    @if ($kunjungan->rujukan)
                        <a href="{{ route('rujukan.cetak', $kunjungan->rujukan) }}"
                           class="rounded-xl bg-rose-600 px-4 py-2 text-xs sm:text-sm font-semibold text-white hover:bg-rose-700 transition">
                            Cetak Surat Rujukan
                        </a>
                    @else
                        <a href="{{ route('rujukan.create', $kunjungan) }}"
                           class="rounded-xl bg-amber-600 px-4 py-2 text-xs sm:text-sm font-semibold text-white hover:bg-amber-700 transition">
                            Buat Surat Rujukan
                        </a>
                    @endif
                @endif
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-5 border-b border-slate-200">
                <div>
                    <p class="font-mono text-sm font-bold text-teal-700">{{ $kunjungan->no_rawat }}</p>
                    <h2 class="mt-1 text-xl font-bold text-slate-900">{{ $kunjungan->pasien->nama_pasien }}</h2>
                    <p class="text-xs text-slate-500">
                        {{ $kunjungan->pasien->no_rm }} &bull; NIK {{ $kunjungan->pasien->nik }} &bull;
                        {{ $kunjungan->pasien->jenis_kelamin_label }}, {{ $kunjungan->pasien->umur }} tahun
                    </p>
                </div>
                <span class="self-start sm:self-center inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold {{ $kunjungan->status->badgeClasses() }}">
                    <span class="h-2 w-2 rounded-full {{ $kunjungan->status->dotClasses() }}"></span>
                    Status: {{ $kunjungan->status->value }}
                </span>
            </div>

            <dl class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal Kunjungan</dt>
                    <dd class="mt-1 font-semibold text-slate-900">{{ $kunjungan->tgl_kunjungan->translatedFormat('l, d F Y') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Dokter & Poliklinik</dt>
                    <dd class="mt-1 font-semibold text-slate-900">{{ $kunjungan->dokter->nama_dokter }}</dd>
                    <dd class="text-xs text-teal-700 font-medium">{{ $kunjungan->dokter->poli }} ({{ $kunjungan->dokter->kode_dokter }})</dd>
                </div>

                <div class="md:col-span-2 rounded-xl bg-slate-50 border border-slate-200 p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Keluhan Awal</dt>
                    <dd class="mt-1.5 text-slate-800 whitespace-pre-line">{{ $kunjungan->keluhan_awal }}</dd>
                </div>

                <div class="md:col-span-2 rounded-xl bg-teal-50/40 border border-teal-200/80 p-4 space-y-3">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-teal-800">Diagnosa Dokter</dt>
                        <dd class="mt-1 font-semibold text-slate-900 whitespace-pre-line">{{ $kunjungan->diagnosa ?: 'Belum dilakukan pemeriksaan dokter.' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-teal-800">Catatan Dokter / Terapi</dt>
                        <dd class="mt-1 text-slate-800 whitespace-pre-line">{{ $kunjungan->catatan_dokter ?: '-' }}</dd>
                    </div>
                </div>
            </dl>
        </div>

        @if ($kunjungan->rujukan)
            <div class="rounded-2xl bg-rose-50/60 border border-rose-200 p-6 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-rose-700">Data Surat Rujukan</p>
                        <h3 class="mt-0.5 text-lg font-bold text-slate-900">{{ $kunjungan->rujukan->no_rujukan }}</h3>
                        <p class="text-sm text-slate-700">
                            Tujuan: <strong>{{ $kunjungan->rujukan->faskes_tujuan }}</strong> &mdash; {{ $kunjungan->rujukan->poli_tujuan }}
                        </p>
                    </div>
                    <a href="{{ route('rujukan.cetak', $kunjungan->rujukan) }}"
                       class="inline-flex items-center justify-center rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700 transition">
                        Buka & Cetak Surat Rujukan
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
