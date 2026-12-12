@extends('layouts.app')

@section('title', 'Detail & Riwayat Pasien')
@section('header', 'Profil & Riwayat Kunjungan Pasien')

@section('content')
    @php
        $canManage = auth()->user()?->hasAnyRole(['admin', 'pendaftaran']) ?? false;
    @endphp

    <div class="mb-4 flex items-center justify-between">
        <a href="{{ route('pasien.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Daftar Pasien
        </a>
        @if ($canManage)
            <div class="flex items-center gap-2">
                <a href="{{ route('kunjungan.create', ['pasien_id' => $pasien->id]) }}"
                   class="rounded-xl bg-teal-600 px-3.5 py-2 text-xs sm:text-sm font-semibold text-white hover:bg-teal-700 transition">
                    + Daftarkan Kunjungan
                </a>
                <a href="{{ route('pasien.edit', $pasien) }}"
                   class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs sm:text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Edit Biodata
                </a>
                <form method="POST" action="{{ route('pasien.destroy', $pasien) }}"
                      onsubmit="return confirm('Yakin ingin menghapus data pasien {{ $pasien->nama_pasien }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-xs sm:text-sm font-semibold text-rose-700 hover:bg-rose-100 transition cursor-pointer">
                        Hapus
                    </button>
                </form>
            </div>
        @endif
    </div>

    {{-- Kartu Profil Pasien --}}
    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-200">
            <div>
                <span class="inline-flex rounded-lg bg-teal-50 px-2.5 py-1 font-mono text-xs font-bold text-teal-800 border border-teal-200">
                    No. RM: {{ $pasien->no_rm }}
                </span>
                <h2 class="mt-2 text-2xl font-bold text-slate-900">{{ $pasien->nama_pasien }}</h2>
                <p class="text-xs font-mono text-slate-500 mt-0.5">NIK: {{ $pasien->nik }}</p>
            </div>
            <div class="text-sm text-slate-600 sm:text-right">
                <p><span class="font-semibold text-slate-800">{{ $pasien->jenis_kelamin_label }}</span> &bull; {{ $pasien->umur }} Tahun</p>
                <p class="text-xs text-slate-500">Lahir {{ $pasien->tgl_lahir->translatedFormat('d F Y') }}</p>
            </div>
        </div>

        <dl class="mt-5 grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nomor HP</dt>
                <dd class="mt-1 font-medium text-slate-900">{{ $pasien->no_hp }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Alamat Lengkap</dt>
                <dd class="mt-1 text-slate-800">{{ $pasien->alamat }}</dd>
            </div>
        </dl>
    </div>

    {{-- Tabel Riwayat Kunjungan Pasien --}}
    <div class="mt-6 rounded-2xl bg-white border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h3 class="text-base font-bold text-slate-900">Riwayat Kunjungan & Rekam Medis ({{ $pasien->kunjungan->count() }})</h3>
            <p class="text-xs text-slate-500">Seluruh catatan kunjungan, diagnosa dokter, dan riwayat rujukan pasien.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Tanggal & No. Rawat</th>
                        <th class="px-5 py-3">Dokter & Poli</th>
                        <th class="px-5 py-3">Keluhan & Diagnosa</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($pasien->kunjungan as $kunjungan)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="font-semibold text-slate-900">{{ $kunjungan->tgl_kunjungan->translatedFormat('d M Y') }}</div>
                                <div class="font-mono text-xs text-teal-700">{{ $kunjungan->no_rawat }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-slate-900">{{ $kunjungan->dokter->nama_dokter }}</div>
                                <div class="text-xs text-slate-500">{{ $kunjungan->dokter->poli }}</div>
                            </td>
                            <td class="px-5 py-3.5 max-w-md">
                                <div class="text-xs text-slate-500"><span class="font-semibold text-slate-700">Keluhan:</span> {{ $kunjungan->keluhan_awal }}</div>
                                <div class="mt-1 text-slate-800">
                                    <span class="text-xs font-semibold text-slate-700">Diagnosa:</span>
                                    {{ $kunjungan->diagnosa ?: 'Belum diperiksa' }}
                                </div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $kunjungan->status->badgeClasses() }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $kunjungan->status->dotClasses() }}"></span>
                                    {{ $kunjungan->status->value }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-right space-x-1.5">
                                <a href="{{ route('kunjungan.show', $kunjungan) }}"
                                   class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    Detail
                                </a>
                                @if ($kunjungan->rujukan)
                                    <a href="{{ route('rujukan.cetak', $kunjungan->rujukan) }}"
                                       class="inline-flex items-center rounded-lg bg-rose-600 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">
                                        Surat Rujukan
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-slate-500">
                                Pasien ini belum memiliki riwayat kunjungan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
