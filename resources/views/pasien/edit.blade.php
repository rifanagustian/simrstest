@extends('layouts.app')

@section('title', 'Edit Data Pasien')
@section('header', 'Edit Data Pasien')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="rounded-2xl bg-white border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Perbarui Identitas Pasien</h2>
                    <p class="text-xs text-slate-500">No. Rekam Medis: <span class="font-mono font-bold text-teal-700">{{ $pasien->no_rm }}</span></p>
                </div>
                <a href="{{ route('pasien.show', $pasien) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                    &larr; Kembali ke Detail
                </a>
            </div>

            <form method="POST" action="{{ route('pasien.update', $pasien) }}" class="p-6 space-y-6">
                @csrf
                @method('PUT')
                @include('pasien._form', ['pasien' => $pasien])

                <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                    <a href="{{ route('pasien.show', $pasien) }}"
                       class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Batal
                    </a>
                    <button type="submit"
                            class="rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-teal-700 transition cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
