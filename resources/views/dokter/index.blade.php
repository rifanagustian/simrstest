@extends('layouts.app')

@section('title', 'Data Master Dokter')
@section('header', 'Manajemen Data Master Dokter')

@section('content')
    <div class="rounded-2xl bg-white border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar Dokter & Poliklinik</h2>
                <p class="text-xs text-slate-500">Data dokter aktif beserta jadwal praktek dan status tautan akun login.</p>
            </div>
            <a href="{{ route('dokter.create') }}"
               class="inline-flex items-center gap-1.5 rounded-xl bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700 transition">
                + Tambah Dokter
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Kode</th>
                        <th class="px-5 py-3">Nama Dokter</th>
                        <th class="px-5 py-3">Poliklinik</th>
                        <th class="px-5 py-3">Jadwal Praktek</th>
                        <th class="px-5 py-3">Akun Login</th>
                        <th class="px-5 py-3 text-center">Kunjungan</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach ($dokterList as $dokter)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-5 py-3.5 font-mono text-xs font-bold text-teal-700">{{ $dokter->kode_dokter }}</td>
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ $dokter->nama_dokter }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex rounded-lg bg-teal-50 border border-teal-200 px-2.5 py-0.5 text-xs font-semibold text-teal-800">
                                    {{ $dokter->poli }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $dokter->jadwal_praktek }}</td>
                            <td class="px-5 py-3.5 text-xs">
                                @if ($dokter->user)
                                    <span class="font-mono text-slate-700">{{ $dokter->user->email }}</span>
                                @else
                                    <span class="text-slate-400">Belum tertaut</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                    {{ $dokter->kunjungan_count }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-right space-x-1.5">
                                <a href="{{ route('dokter.edit', $dokter) }}"
                                   class="inline-flex items-center rounded-lg bg-amber-50 border border-amber-200 px-2.5 py-1.5 text-xs font-semibold text-amber-800 hover:bg-amber-100">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('dokter.destroy', $dokter) }}" class="inline"
                                      onsubmit="return confirm('Hapus dokter {{ $dokter->nama_dokter }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center rounded-lg bg-rose-50 border border-rose-200 px-2.5 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100 cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
