@extends('layouts.app')

@section('title', 'Edit Dokter')
@section('header', 'Edit Data Dokter')

@section('content')
    <div class="max-w-2xl mx-auto rounded-2xl bg-white border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Edit Data Dokter</h2>
                <p class="text-xs text-slate-500">Kode Dokter: <span class="font-mono font-bold text-teal-700">{{ $dokter->kode_dokter }}</span></p>
            </div>
            <a href="{{ route('dokter.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">&larr; Kembali</a>
        </div>

        <form method="POST" action="{{ route('dokter.update', $dokter) }}" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="nama_dokter" class="block text-sm font-semibold text-slate-700">Nama Lengkap & Gelar Dokter <span class="text-rose-500">*</span></label>
                <input id="nama_dokter" name="nama_dokter" type="text" value="{{ old('nama_dokter', $dokter->nama_dokter) }}" required
                       class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500">
                @error('nama_dokter')<p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="poli" class="block text-sm font-semibold text-slate-700">Poliklinik <span class="text-rose-500">*</span></label>
                <input id="poli" name="poli" type="text" value="{{ old('poli', $dokter->poli) }}" required
                       class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500">
                @error('poli')<p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="jadwal_praktek" class="block text-sm font-semibold text-slate-700">Jadwal Praktek <span class="text-rose-500">*</span></label>
                <input id="jadwal_praktek" name="jadwal_praktek" type="text" value="{{ old('jadwal_praktek', $dokter->jadwal_praktek) }}" required
                       class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500">
                @error('jadwal_praktek')<p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>@enderror
            </div>

            <div class="pt-4 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('dokter.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-xl bg-teal-600 px-5 py-2 text-sm font-semibold text-white hover:bg-teal-700 cursor-pointer">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
