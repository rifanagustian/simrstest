@extends('layouts.app')

@section('title', 'Tambah Pasien Baru')
@section('header', 'Tambah Data Master Pasien Baru')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="rounded-2xl bg-white border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Formulir Identitas Pasien</h2>
                    <p class="text-xs text-slate-500">Nomor Rekam Medis (No. RM) akan digenerate otomatis dengan format <span class="font-mono font-semibold text-teal-700">RM-XXXX</span>.</p>
                </div>
                <a href="{{ route('pasien.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                    &larr; Kembali
                </a>
            </div>

            <form method="POST" action="{{ route('pasien.store') }}" class="p-6 space-y-6">
                @csrf
                @include('pasien._form')

                <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                    <a href="{{ route('pasien.index') }}"
                       class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Batal
                    </a>
                    <button type="submit"
                            class="rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-teal-700 transition cursor-pointer">
                        Simpan Data Pasien
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
