@extends('layouts.app')

@section('title', 'Akses Ditolak')
@section('header', 'Akses Ditolak (403)')

@section('content')
    <div class="max-w-lg mx-auto my-12 rounded-2xl bg-white border border-slate-200 p-8 text-center shadow-xs">
        <div class="mx-auto h-14 w-14 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center">
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
            </svg>
        </div>
        <h2 class="mt-4 text-xl font-bold text-slate-900">Akses Tidak Diizinkan</h2>
        <p class="mt-2 text-sm text-slate-600">
            {{ $message ?? 'Peran akun Anda tidak memiliki izin untuk membuka halaman ini.' }}
        </p>
        <div class="mt-6">
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-700 transition">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
@endsection
