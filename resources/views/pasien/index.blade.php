@extends('layouts.app')

@section('title', 'Data Master Pasien')
@section('header', 'Manajemen Data Master Pasien')

@section('content')
    @php
        $canManage = auth()->user()?->hasAnyRole(['admin', 'pendaftaran']) ?? false;
    @endphp

    <div class="rounded-2xl bg-white border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <form method="GET" action="{{ route('pasien.index') }}" class="flex-1 max-w-md flex gap-2">
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari Nama Pasien, NIK (16 digit), atau No. RM..."
                       class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-500/20">
                <button type="submit"
                        class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition cursor-pointer">
                    Cari
                </button>
                @if ($search !== '')
                    <a href="{{ route('pasien.index') }}"
                       class="rounded-xl border border-slate-300 px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </form>

            @if ($canManage)
                <a href="{{ route('pasien.create') }}"
                   class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-teal-700 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Tambah Pasien Baru
                </a>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">No. RM</th>
                        <th class="px-5 py-3">Nama Pasien & NIK</th>
                        <th class="px-5 py-3">TTL / JK</th>
                        <th class="px-5 py-3">Kontak & Alamat</th>
                        <th class="px-5 py-3 text-center">Kunjungan</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($pasienList as $pasien)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex rounded-lg bg-teal-50 px-2.5 py-1 font-mono text-xs font-bold text-teal-800 border border-teal-200">
                                    {{ $pasien->no_rm }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('pasien.show', $pasien) }}" class="font-semibold text-slate-900 hover:text-teal-700">
                                    {{ $pasien->nama_pasien }}
                                </a>
                                <div class="font-mono text-xs text-slate-500">NIK: {{ $pasien->nik }}</div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="text-slate-700">{{ $pasien->tgl_lahir->translatedFormat('d M Y') }} ({{ $pasien->umur }} th)</div>
                                <div class="text-xs text-slate-500">{{ $pasien->jenis_kelamin_label }}</div>
                            </td>
                            <td class="px-5 py-3.5 max-w-xs">
                                <div class="text-slate-700 font-medium">{{ $pasien->no_hp }}</div>
                                <div class="text-xs text-slate-500 line-clamp-1">{{ $pasien->alamat }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                    {{ $pasien->kunjungan_count }} kali
                                </span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-right space-x-1.5">
                                <a href="{{ route('pasien.show', $pasien) }}"
                                   class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    Riwayat
                                </a>
                                @if ($canManage)
                                    <a href="{{ route('kunjungan.create', ['pasien_id' => $pasien->id]) }}"
                                       class="inline-flex items-center rounded-lg bg-teal-50 border border-teal-200 px-2.5 py-1.5 text-xs font-semibold text-teal-800 hover:bg-teal-100">
                                        Daftar Poli
                                    </a>
                                    <a href="{{ route('pasien.edit', $pasien) }}"
                                       class="inline-flex items-center rounded-lg bg-amber-50 border border-amber-200 px-2.5 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-100">
                                        Edit
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                Tidak ada data pasien yang cocok dengan pencarian Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pasienList->hasPages())
            <div class="px-5 py-3.5 border-t border-slate-200 bg-slate-50">
                {{ $pasienList->links() }}
            </div>
        @endif
    </div>
@endsection
