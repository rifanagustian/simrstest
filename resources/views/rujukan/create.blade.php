@extends('layouts.app')

@section('title', 'Buat Surat Rujukan')
@section('header', 'Pembuatan Surat Rujukan Pasien')

@section('content')
    <div class="max-w-4xl mx-auto space-y-5">
        <a href="{{ route('rujukan.index') }}" class="inline-block text-sm font-semibold text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Daftar Rujukan
        </a>

        {{-- Ringkasan Kunjungan & Pasien --}}
        <div class="rounded-2xl bg-slate-900 text-white p-5 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-teal-300">Data Kunjungan Terkait</p>
                    <h2 class="mt-0.5 text-lg font-bold">{{ $kunjungan->pasien->nama_pasien }} ({{ $kunjungan->pasien->no_rm }})</h2>
                    <p class="text-xs text-slate-300 font-mono">
                        No. Rawat: {{ $kunjungan->no_rawat }} &bull; NIK: {{ $kunjungan->pasien->nik }} &bull; {{ $kunjungan->pasien->jenis_kelamin_label }}, {{ $kunjungan->pasien->umur }} th
                    </p>
                </div>
                <div class="sm:text-right text-xs text-slate-300">
                    <p class="font-semibold text-white">{{ $kunjungan->dokter->nama_dokter }}</p>
                    <p class="text-teal-300">{{ $kunjungan->dokter->poli }}</p>
                </div>
            </div>
            <div class="mt-4 pt-3.5 border-t border-slate-700 grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                <div>
                    <span class="text-slate-400">Diagnosa Dokter:</span>
                    <p class="mt-0.5 font-semibold text-white">{{ $kunjungan->diagnosa ?: '-' }}</p>
                </div>
                <div>
                    <span class="text-slate-400">Catatan Dokter:</span>
                    <p class="mt-0.5 text-slate-200">{{ $kunjungan->catatan_dokter ?: '-' }}</p>
                </div>
            </div>
        </div>

        {{-- Formulir Input Rujukan --}}
        <div class="rounded-2xl bg-white border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 bg-slate-50">
                <h3 class="text-base font-bold text-slate-900">Formulir Data Rujukan</h3>
                <p class="text-xs text-slate-500">
                    Nomor surat rujukan digenerate otomatis dengan format <span class="font-mono font-semibold text-rose-700">RJK-YYYYMMDD-XXX</span>.
                </p>
            </div>

            <form method="POST" action="{{ route('rujukan.store', $kunjungan) }}" class="p-6 space-y-5">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="faskes_tujuan" class="block text-sm font-semibold text-slate-700">
                            Rumah Sakit / Faskes Tujuan <span class="text-rose-500">*</span>
                        </label>
                        <input id="faskes_tujuan"
                               name="faskes_tujuan"
                               type="text"
                               value="{{ old('faskes_tujuan') }}"
                               required
                               placeholder="Contoh: RSUP Dr. Hasan Sadikin Bandung"
                               class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('faskes_tujuan') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">
                        @error('faskes_tujuan')
                            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="poli_tujuan" class="block text-sm font-semibold text-slate-700">
                            Poli / Unit Tujuan <span class="text-rose-500">*</span>
                        </label>
                        <input id="poli_tujuan"
                               name="poli_tujuan"
                               type="text"
                               value="{{ old('poli_tujuan') }}"
                               required
                               placeholder="Contoh: Poli Jantung / IGD / Poli Saraf"
                               class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('poli_tujuan') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">
                        @error('poli_tujuan')
                            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="tgl_rujuk" class="block text-sm font-semibold text-slate-700">
                        Tanggal Rujukan <span class="text-rose-500">*</span>
                    </label>
                    <input id="tgl_rujuk"
                           name="tgl_rujuk"
                           type="date"
                           value="{{ old('tgl_rujuk', today()->toDateString()) }}"
                           required
                           class="mt-1.5 block w-full sm:w-64 rounded-xl border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('tgl_rujuk') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">
                    @error('tgl_rujuk')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="kondisi_pasien" class="block text-sm font-semibold text-slate-700">
                        Kondisi Pasien Saat Dirujuk <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="kondisi_pasien"
                              name="kondisi_pasien"
                              rows="3"
                              required
                              placeholder="Contoh: Kesadaran compos mentis, TD 150/90 mmHg, Nadi 92x/menit, RR 20x/menit, SpO2 98%..."
                              class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('kondisi_pasien') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">{{ old('kondisi_pasien') }}</textarea>
                    @error('kondisi_pasien')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="alasan_rujuk" class="block text-sm font-semibold text-slate-700">
                        Alasan Rujukan <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="alasan_rujuk"
                              name="alasan_rujuk"
                              rows="3"
                              required
                              placeholder="Jelaskan indikasi medis / kebutuhan pemeriksaan penunjang atau dokter subspesialis di faskes tujuan..."
                              class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('alasan_rujuk') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">{{ old('alasan_rujuk') }}</textarea>
                    @error('alasan_rujuk')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                    <a href="{{ route('rujukan.index') }}"
                       class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Batal
                    </a>
                    <button type="submit"
                            class="rounded-xl bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-rose-700 transition cursor-pointer">
                        Simpan & Cetak Surat Rujukan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
