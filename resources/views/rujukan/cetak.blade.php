@extends('layouts.app')

@section('title', 'Cetak Surat Rujukan ' . $rujukan->no_rujukan)
@section('header', 'Cetak Surat Rujukan Pasien')

@section('content')
    @php
        $kunjungan = $rujukan->kunjungan;
        $pasien = $kunjungan->pasien;
        $dokter = $kunjungan->dokter;
    @endphp

    {{-- Toolbar Non-Print --}}
    <div class="no-print max-w-4xl mx-auto mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('rujukan.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Daftar Rujukan
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('kunjungan.show', $kunjungan) }}"
               class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs sm:text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Lihat Detail Kunjungan
            </a>
            <button type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-2 rounded-xl bg-teal-600 px-4 py-2 text-xs sm:text-sm font-semibold text-white shadow-xs hover:bg-teal-700 transition cursor-pointer">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                </svg>
                Cetak Surat Rujukan (Print / PDF)
            </button>
        </div>
    </div>

    {{-- Lembar Surat Rujukan Formal Siap Cetak --}}
    <article class="print-sheet max-w-4xl mx-auto rounded-2xl bg-white border border-slate-200 shadow-sm p-8 sm:p-12 text-slate-900">
        {{-- KOP RUMAH SAKIT --}}
        <header class="flex items-center gap-5 pb-4 border-b-4 border-double border-slate-800">
            <div class="h-16 w-16 rounded-2xl bg-teal-700 text-white flex items-center justify-center shrink-0">
                <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
            </div>
            <div class="flex-1 text-center sm:text-left">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-teal-800">Yayasan Kesehatan Dharma Bhakti</p>
                <h1 class="text-2xl font-extrabold tracking-wide text-slate-900 uppercase">RS DHARMA BHAKTI UTAMA</h1>
                <p class="text-xs text-slate-600 mt-0.5">
                    Jl. Kesehatan Raya No. 88, Bandung 40123 &bull; Telp. (022) 720-8899 &bull; IGD 24 Jam: (022) 720-8800
                </p>
                <p class="text-xs text-slate-500">
                    Email: layanan@rsdharmabhaktiutama.id &bull; Website: www.rsdharmabhaktiutama.id
                </p>
            </div>
        </header>

        {{-- Judul & Nomor Surat --}}
        <div class="mt-6 text-center">
            <h2 class="text-lg font-extrabold uppercase tracking-widest underline underline-offset-4">
                SURAT RUJUKAN PASIEN
            </h2>
            <p class="mt-1.5 font-mono text-sm font-semibold text-slate-700">
                Nomor: {{ $rujukan->no_rujukan }}
            </p>
        </div>

        {{-- Tujuan Rujukan --}}
        <div class="mt-6 flex flex-col sm:flex-row justify-between gap-4 text-sm">
            <div>
                <p class="text-slate-600">Kepada Yth.</p>
                <p class="font-bold text-slate-900">Dokter Spesialis / Kepala {{ $rujukan->poli_tujuan }}</p>
                <p class="font-bold text-teal-800">{{ $rujukan->faskes_tujuan }}</p>
                <p class="text-slate-600">Di Tempat</p>
            </div>
            <div class="sm:text-right text-slate-700">
                <p>Bandung, {{ $rujukan->tgl_rujuk->translatedFormat('d F Y') }}</p>
                <p class="text-xs font-mono text-slate-500 mt-1">No. Rawat: {{ $kunjungan->no_rawat }}</p>
            </div>
        </div>

        <p class="mt-6 text-sm leading-relaxed text-slate-800">
            Dengan hormat, bersama surat ini kami mohon pemeriksaan dan penanganan medis lebih lanjut terhadap pasien dengan identitas dan ringkasan klinis sebagai berikut:
        </p>

        {{-- Data Identitas Pasien --}}
        <section class="mt-5">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">A. Identitas Pasien</h3>
            <table class="w-full text-sm border border-slate-300 border-collapse">
                <tbody>
                    <tr class="border-b border-slate-200">
                        <td class="px-3.5 py-2 bg-slate-50 font-semibold w-48">No. Rekam Medis</td>
                        <td class="px-3.5 py-2 font-mono font-bold">{{ $pasien->no_rm }}</td>
                        <td class="px-3.5 py-2 bg-slate-50 font-semibold w-36">NIK</td>
                        <td class="px-3.5 py-2 font-mono">{{ $pasien->nik }}</td>
                    </tr>
                    <tr class="border-b border-slate-200">
                        <td class="px-3.5 py-2 bg-slate-50 font-semibold">Nama Lengkap</td>
                        <td class="px-3.5 py-2 font-bold">{{ $pasien->nama_pasien }}</td>
                        <td class="px-3.5 py-2 bg-slate-50 font-semibold">Jenis Kelamin</td>
                        <td class="px-3.5 py-2">{{ $pasien->jenis_kelamin_label }}</td>
                    </tr>
                    <tr class="border-b border-slate-200">
                        <td class="px-3.5 py-2 bg-slate-50 font-semibold">Tanggal Lahir / Umur</td>
                        <td class="px-3.5 py-2">{{ $pasien->tgl_lahir->translatedFormat('d F Y') }} ({{ $pasien->umur }} tahun)</td>
                        <td class="px-3.5 py-2 bg-slate-50 font-semibold">No. Telepon / HP</td>
                        <td class="px-3.5 py-2">{{ $pasien->no_hp }}</td>
                    </tr>
                    <tr>
                        <td class="px-3.5 py-2 bg-slate-50 font-semibold">Alamat</td>
                        <td colspan="3" class="px-3.5 py-2">{{ $pasien->alamat }}</td>
                    </tr>
                </tbody>
            </table>
        </section>

        {{-- Ringkasan Pemeriksaan & Detail Rujukan --}}
        <section class="mt-6">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">B. Ringkasan Medis & Detail Rujukan</h3>
            <table class="w-full text-sm border border-slate-300 border-collapse">
                <tbody>
                    <tr class="border-b border-slate-200">
                        <td class="px-3.5 py-2.5 bg-slate-50 font-semibold w-52 align-top">Tanggal Kunjungan / Poli Asal</td>
                        <td class="px-3.5 py-2.5">
                            {{ $kunjungan->tgl_kunjungan->translatedFormat('d F Y') }} &mdash; {{ $dokter->poli }} ({{ $dokter->nama_dokter }})
                        </td>
                    </tr>
                    <tr class="border-b border-slate-200">
                        <td class="px-3.5 py-2.5 bg-slate-50 font-semibold align-top">Keluhan Awal</td>
                        <td class="px-3.5 py-2.5 whitespace-pre-line">{{ $kunjungan->keluhan_awal }}</td>
                    </tr>
                    <tr class="border-b border-slate-200">
                        <td class="px-3.5 py-2.5 bg-slate-50 font-semibold align-top">Diagnosa Dokter</td>
                        <td class="px-3.5 py-2.5 font-bold whitespace-pre-line">{{ $kunjungan->diagnosa ?: '-' }}</td>
                    </tr>
                    <tr class="border-b border-slate-200">
                        <td class="px-3.5 py-2.5 bg-slate-50 font-semibold align-top">Catatan & Terapi Sementara</td>
                        <td class="px-3.5 py-2.5 whitespace-pre-line">{{ $kunjungan->catatan_dokter ?: '-' }}</td>
                    </tr>
                    <tr class="border-b border-slate-200">
                        <td class="px-3.5 py-2.5 bg-slate-50 font-semibold align-top">Kondisi Pasien Saat Dirujuk</td>
                        <td class="px-3.5 py-2.5 whitespace-pre-line">{{ $rujukan->kondisi_pasien }}</td>
                    </tr>
                    <tr>
                        <td class="px-3.5 py-2.5 bg-slate-50 font-semibold align-top">Alasan Rujukan</td>
                        <td class="px-3.5 py-2.5 whitespace-pre-line">{{ $rujukan->alasan_rujuk }}</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <p class="mt-6 text-sm leading-relaxed text-slate-800">
            Demikian surat rujukan ini kami sampaikan. Atas perhatian dan kerja sama sejawat dalam penanganan pasien tersebut, kami ucapkan terima kasih.
        </p>

        {{-- Blok Tanda Tangan --}}
        <div class="mt-10 flex justify-end">
            <div class="w-72 text-center text-sm">
                <p class="text-slate-600">Bandung, {{ $rujukan->tgl_rujuk->translatedFormat('d F Y') }}</p>
                <p class="font-semibold text-slate-800">Dokter Pemeriksa / Pengirim,</p>
                <div class="h-20"></div>
                <p class="font-bold text-slate-900 underline underline-offset-4">{{ $dokter->nama_dokter }}</p>
                <p class="text-xs text-slate-600 mt-0.5">{{ $dokter->poli }} &bull; Kode: {{ $dokter->kode_dokter }}</p>
                <p class="text-xs font-semibold text-teal-800 mt-0.5">RS Dharma Bhakti Utama</p>
            </div>
        </div>
    </article>
@endsection
