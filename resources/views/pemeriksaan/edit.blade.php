@extends('layouts.app')

@section('title', 'Pemeriksaan Rekam Medis')
@section('header', 'Pemeriksaan Dokter & Rekam Medis')

@section('content')
    <div class="mb-4">
        <a href="{{ route('pemeriksaan.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Antrean Pemeriksaan
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Kolom Kiri: Info Pasien & Riwayat Medis --}}
        <div class="lg:col-span-4 space-y-5">
            <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-xs">
                <div class="flex items-center justify-between gap-2">
                    <span class="rounded-lg bg-teal-50 border border-teal-200 px-2.5 py-1 font-mono text-xs font-bold text-teal-800">
                        {{ $kunjungan->pasien->no_rm }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $kunjungan->status->badgeClasses() }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $kunjungan->status->dotClasses() }}"></span>
                        {{ $kunjungan->status->value }}
                    </span>
                </div>

                <h2 class="mt-3 text-lg font-bold text-slate-900">{{ $kunjungan->pasien->nama_pasien }}</h2>
                <p class="font-mono text-xs text-slate-500">NIK: {{ $kunjungan->pasien->nik }}</p>

                <dl class="mt-4 pt-4 border-t border-slate-100 space-y-2 text-xs">
                    <div class="flex justify-between">
                        <dt class="text-slate-500">No. Rawat</dt>
                        <dd class="font-mono font-semibold text-slate-900">{{ $kunjungan->no_rawat }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Jenis Kelamin / Umur</dt>
                        <dd class="font-medium text-slate-800">{{ $kunjungan->pasien->jenis_kelamin_label }}, {{ $kunjungan->pasien->umur }} th</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Poli / Dokter</dt>
                        <dd class="font-medium text-teal-700 text-right">{{ $kunjungan->dokter->poli }}<br><span class="text-slate-600">{{ $kunjungan->dokter->nama_dokter }}</span></dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">No. HP</dt>
                        <dd class="font-medium text-slate-800">{{ $kunjungan->pasien->no_hp }}</dd>
                    </div>
                </dl>

                <div class="mt-4 rounded-xl bg-amber-50 border border-amber-200 p-3.5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-amber-800">Keluhan Awal Pasien</p>
                    <p class="mt-1 text-sm text-slate-800 whitespace-pre-line">{{ $kunjungan->keluhan_awal }}</p>
                </div>
            </div>

            {{-- Riwayat Kunjungan Sebelumnya --}}
            <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-xs">
                <h3 class="text-sm font-bold text-slate-900">Riwayat Kunjungan Sebelumnya</h3>
                <div class="mt-3 space-y-3">
                    @forelse ($riwayatKunjungan as $riwayat)
                        <div class="rounded-xl border border-slate-100 bg-slate-50 p-3 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-slate-800">{{ $riwayat->tgl_kunjungan->translatedFormat('d M Y') }}</span>
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $riwayat->status->badgeClasses() }}">{{ $riwayat->status->value }}</span>
                            </div>
                            <p class="mt-1 text-teal-700 font-medium">{{ $riwayat->dokter->poli }} — {{ $riwayat->dokter->nama_dokter }}</p>
                            <p class="mt-1 text-slate-700"><strong>Diagnosa:</strong> {{ $riwayat->diagnosa ?: '-' }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Belum ada riwayat kunjungan sebelumnya.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Formulir Rekam Medis & Tindak Lanjut --}}
        <div class="lg:col-span-8">
            <div class="rounded-2xl bg-white border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 bg-slate-50">
                    <h2 class="text-base font-bold text-slate-900">Hasil Pemeriksaan & Tindak Lanjut Dokter</h2>
                    <p class="text-xs text-slate-500">Lengkapi diagnosa dan catatan medis, lalu tentukan tindak lanjut akhir pasien.</p>
                </div>

                <form method="POST" action="{{ route('pemeriksaan.update', $kunjungan) }}" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="diagnosa" class="block text-sm font-semibold text-slate-700">
                            Diagnosa Medis <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="diagnosa"
                                  name="diagnosa"
                                  rows="3"
                                  required
                                  placeholder="Tuliskan diagnosa utama / kode ICD-10 (contoh: Hipertensi Esensial / I10)..."
                                  class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('diagnosa') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">{{ old('diagnosa', $kunjungan->diagnosa) }}</textarea>
                        @error('diagnosa')
                            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="catatan_dokter" class="block text-sm font-semibold text-slate-700">
                            Catatan Dokter / Terapi / Resep <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="catatan_dokter"
                                  name="catatan_dokter"
                                  rows="4"
                                  required
                                  placeholder="Tuliskan hasil pemeriksaan fisik, tanda vital, terapi obat, edukasi, atau anjuran kontrol..."
                                  class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('catatan_dokter') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">{{ old('catatan_dokter', $kunjungan->catatan_dokter) }}</textarea>
                        @error('catatan_dokter')
                            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Pilihan Tindak Lanjut Akhir --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Tindak Lanjut Akhir <span class="text-rose-500">*</span>
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <label class="relative flex cursor-pointer rounded-xl border-2 p-4 transition hover:bg-emerald-50/40 has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/60 border-slate-200">
                                <input type="radio"
                                       name="tindak_lanjut"
                                       value="Selesai"
                                       @checked(old('tindak_lanjut', 'Selesai') === 'Selesai')
                                       class="mt-0.5 h-4 w-4 text-emerald-600 focus:ring-emerald-500">
                                <div class="ml-3">
                                    <span class="block text-sm font-bold text-slate-900">Pulang / Selesai</span>
                                    <span class="mt-0.5 block text-xs text-slate-600">
                                        Status kunjungan diubah menjadi <strong>Selesai</strong>. Pasien rawat jalan diperbolehkan pulang.
                                    </span>
                                </div>
                            </label>

                            <label class="relative flex cursor-pointer rounded-xl border-2 p-4 transition hover:bg-rose-50/40 has-[:checked]:border-rose-600 has-[:checked]:bg-rose-50/60 border-slate-200">
                                <input type="radio"
                                       name="tindak_lanjut"
                                       value="Dirujuk"
                                       @checked(old('tindak_lanjut') === 'Dirujuk')
                                       class="mt-0.5 h-4 w-4 text-rose-600 focus:ring-rose-500">
                                <div class="ml-3">
                                    <span class="block text-sm font-bold text-slate-900">Rujuk ke RS Lain</span>
                                    <span class="mt-0.5 block text-xs text-slate-600">
                                        Status kunjungan diubah menjadi <strong>Dirujuk</strong> dan langsung diarahkan ke formulir Surat Rujukan.
                                    </span>
                                </div>
                            </label>
                        </div>
                        @error('tindak_lanjut')
                            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                        <a href="{{ route('pemeriksaan.index') }}"
                           class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Batal
                        </a>
                        <button type="submit"
                                class="rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-teal-700 transition cursor-pointer">
                            Simpan Pemeriksaan & Proses Tindak Lanjut
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
