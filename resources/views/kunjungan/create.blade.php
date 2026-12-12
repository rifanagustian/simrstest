@extends('layouts.app')

@section('title', 'Pendaftaran Kunjungan / Poli')
@section('header', 'Pendaftaran Kunjungan Pasien ke Poliklinik')

@section('content')
    @php
        $modeAwal = old('mode_pasien', 'lama');
    @endphp

    <div class="max-w-4xl mx-auto">
        <div class="rounded-2xl bg-white border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Formulir Registrasi Poliklinik</h2>
                    <p class="text-xs text-slate-500">
                        Nomor rawat otomatis berformat <span class="font-mono font-semibold text-teal-700">REG-YYYYMMDD-XXX</span> dengan status awal <strong>Menunggu</strong>.
                    </p>
                </div>
                <a href="{{ route('kunjungan.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                    &larr; Daftar Kunjungan
                </a>
            </div>

            <form method="POST" action="{{ route('kunjungan.store') }}" class="p-6 space-y-6">
                @csrf

                {{-- Pilih Mode Pasien: Lama atau Baru --}}
                <div>
                    <label class="block text-sm font-bold text-slate-800 mb-2">1. Pilih Kategori Pasien</label>
                    <input type="hidden" id="mode_pasien" name="mode_pasien" value="{{ $modeAwal }}">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <button type="button"
                                id="btn-mode-lama"
                                onclick="setModePasien('lama')"
                                class="rounded-xl border-2 p-4 text-left transition cursor-pointer {{ $modeAwal === 'lama' ? 'border-teal-600 bg-teal-50/60' : 'border-slate-200 hover:border-slate-300' }}">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-sm text-slate-900">Pasien Lama (Terdaftar)</span>
                                <span class="text-xs font-semibold text-teal-700">Sudah punya No. RM</span>
                            </div>
                            <p class="mt-1 text-xs text-slate-500">Pilih pasien yang sudah tercatat di data master rumah sakit.</p>
                        </button>

                        <button type="button"
                                id="btn-mode-baru"
                                onclick="setModePasien('baru')"
                                class="rounded-xl border-2 p-4 text-left transition cursor-pointer {{ $modeAwal === 'baru' ? 'border-teal-600 bg-teal-50/60' : 'border-slate-200 hover:border-slate-300' }}">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-sm text-slate-900">Pasien Baru Langsung</span>
                                <span class="text-xs font-semibold text-teal-700">Auto RM-XXXX</span>
                            </div>
                            <p class="mt-1 text-xs text-slate-500">Buat nomor rekam medis baru sekaligus daftarkan kunjungan poli.</p>
                        </button>
                    </div>
                </div>

                {{-- Bagian Pasien Lama --}}
                <div id="section-pasien-lama" class="rounded-xl border border-slate-200 bg-slate-50/70 p-5 space-y-3 {{ $modeAwal === 'baru' ? 'hidden' : '' }}">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <label for="pasien_id" class="text-sm font-semibold text-slate-700">
                            Pilih Pasien Terdaftar <span class="text-rose-500">*</span>
                        </label>
                        <input type="text"
                               id="filter-pasien"
                               oninput="filterDropdownPasien(this.value)"
                               placeholder="Ketik untuk menyaring nama / No. RM / NIK..."
                               class="sm:w-72 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs focus:border-teal-500 focus:outline-none">
                    </div>

                    <select id="pasien_id"
                            name="pasien_id"
                            class="block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('pasien_id') ? 'border-rose-400' : 'border-slate-300' }}">
                        <option value="">-- Pilih Pasien dari Daftar --</option>
                        @foreach ($pasienList as $p)
                            <option value="{{ $p->id }}"
                                    data-search="{{ strtolower($p->no_rm.' '.$p->nama_pasien.' '.$p->nik) }}"
                                    @selected((string) old('pasien_id', $selectedPasienId) === (string) $p->id)>
                                {{ $p->no_rm }} — {{ $p->nama_pasien }} (NIK: {{ $p->nik }}, {{ $p->jenis_kelamin }}, {{ $p->umur }} th)
                            </option>
                        @endforeach
                    </select>
                    @error('pasien_id')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Bagian Pasien Baru --}}
                <div id="section-pasien-baru" class="rounded-xl border border-teal-200 bg-teal-50/30 p-5 space-y-4 {{ $modeAwal === 'baru' ? '' : 'hidden' }}">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-teal-900">Biodata Pasien Baru</h3>
                        <span class="text-xs text-teal-700 font-medium">No. RM digenerate otomatis saat disimpan</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="nik" class="block text-sm font-semibold text-slate-700">NIK (16 Digit) <span class="text-rose-500">*</span></label>
                            <input id="nik" name="nik" type="text" maxlength="16" inputmode="numeric" value="{{ old('nik') }}"
                                   placeholder="16 digit NIK sesuai KTP"
                                   class="mt-1 block w-full rounded-xl border bg-white px-3.5 py-2 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('nik') ? 'border-rose-400' : 'border-slate-300' }}">
                            @error('nik')<p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="nama_pasien" class="block text-sm font-semibold text-slate-700">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <input id="nama_pasien" name="nama_pasien" type="text" value="{{ old('nama_pasien') }}"
                                   placeholder="Nama lengkap pasien"
                                   class="mt-1 block w-full rounded-xl border bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('nama_pasien') ? 'border-rose-400' : 'border-slate-300' }}">
                            @error('nama_pasien')<p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="tgl_lahir" class="block text-sm font-semibold text-slate-700">Tanggal Lahir <span class="text-rose-500">*</span></label>
                            <input id="tgl_lahir" name="tgl_lahir" type="date" max="{{ today()->toDateString() }}" value="{{ old('tgl_lahir') }}"
                                   class="mt-1 block w-full rounded-xl border bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('tgl_lahir') ? 'border-rose-400' : 'border-slate-300' }}">
                            @error('tgl_lahir')<p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="jenis_kelamin" class="block text-sm font-semibold text-slate-700">Jenis Kelamin <span class="text-rose-500">*</span></label>
                            <select id="jenis_kelamin" name="jenis_kelamin"
                                    class="mt-1 block w-full rounded-xl border bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('jenis_kelamin') ? 'border-rose-400' : 'border-slate-300' }}">
                                <option value="">-- Pilih --</option>
                                <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki (L)</option>
                                <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan (P)</option>
                            </select>
                            @error('jenis_kelamin')<p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>@enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="no_hp" class="block text-sm font-semibold text-slate-700">Nomor HP <span class="text-rose-500">*</span></label>
                            <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp') }}"
                                   placeholder="Contoh: 081234567890"
                                   class="mt-1 block w-full rounded-xl border bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('no_hp') ? 'border-rose-400' : 'border-slate-300' }}">
                            @error('no_hp')<p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>@enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="alamat" class="block text-sm font-semibold text-slate-700">Alamat Lengkap <span class="text-rose-500">*</span></label>
                            <textarea id="alamat" name="alamat" rows="2" placeholder="Alamat domisili lengkap"
                                      class="mt-1 block w-full rounded-xl border bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('alamat') ? 'border-rose-400' : 'border-slate-300' }}">{{ old('alamat') }}</textarea>
                            @error('alamat')<p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                {{-- Bagian Detail Kunjungan & Poli --}}
                <div class="space-y-4 pt-2 border-t border-slate-200">
                    <h3 class="text-sm font-bold text-slate-800">2. Detail Poliklinik & Keluhan Awal</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="md:col-span-2">
                            <label for="dokter_id" class="block text-sm font-semibold text-slate-700">Dokter & Poli Tujuan <span class="text-rose-500">*</span></label>
                            <select id="dokter_id"
                                    name="dokter_id"
                                    required
                                    class="mt-1.5 block w-full rounded-xl border bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('dokter_id') ? 'border-rose-400' : 'border-slate-300' }}">
                                <option value="">-- Pilih Dokter & Poliklinik --</option>
                                @foreach ($dokterList as $dokter)
                                    <option value="{{ $dokter->id }}" @selected((string) old('dokter_id') === (string) $dokter->id)>
                                        {{ $dokter->poli }} — {{ $dokter->nama_dokter }} ({{ $dokter->jadwal_praktek }})
                                    </option>
                                @endforeach
                            </select>
                            @error('dokter_id')
                                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="tgl_kunjungan" class="block text-sm font-semibold text-slate-700">Tanggal Kunjungan <span class="text-rose-500">*</span></label>
                            <input id="tgl_kunjungan"
                                   name="tgl_kunjungan"
                                   type="date"
                                   value="{{ old('tgl_kunjungan', today()->toDateString()) }}"
                                   required
                                   class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('tgl_kunjungan') ? 'border-rose-400' : 'border-slate-300' }}">
                            @error('tgl_kunjungan')
                                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="keluhan_awal" class="block text-sm font-semibold text-slate-700">Keluhan Awal Pasien <span class="text-rose-500">*</span></label>
                        <textarea id="keluhan_awal"
                                  name="keluhan_awal"
                                  rows="3"
                                  required
                                  placeholder="Tuliskan keluhan utama pasien saat mendaftar di loket..."
                                  class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('keluhan_awal') ? 'border-rose-400' : 'border-slate-300' }}">{{ old('keluhan_awal') }}</textarea>
                        @error('keluhan_awal')
                            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                    <a href="{{ route('dashboard') }}"
                       class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Batal
                    </a>
                    <button type="submit"
                            class="rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs hover:bg-teal-700 transition cursor-pointer">
                        Daftarkan Kunjungan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function setModePasien(mode) {
        const input = document.getElementById('mode_pasien');
        const secLama = document.getElementById('section-pasien-lama');
        const secBaru = document.getElementById('section-pasien-baru');
        const btnLama = document.getElementById('btn-mode-lama');
        const btnBaru = document.getElementById('btn-mode-baru');

        input.value = mode;

        if (mode === 'baru') {
            secLama.classList.add('hidden');
            secBaru.classList.remove('hidden');
            btnBaru.classList.add('border-teal-600', 'bg-teal-50/60');
            btnBaru.classList.remove('border-slate-200');
            btnLama.classList.remove('border-teal-600', 'bg-teal-50/60');
            btnLama.classList.add('border-slate-200');
        } else {
            secBaru.classList.add('hidden');
            secLama.classList.remove('hidden');
            btnLama.classList.add('border-teal-600', 'bg-teal-50/60');
            btnLama.classList.remove('border-slate-200');
            btnBaru.classList.remove('border-teal-600', 'bg-teal-50/60');
            btnBaru.classList.add('border-slate-200');
        }
    }

    function filterDropdownPasien(keyword) {
        const select = document.getElementById('pasien_id');
        if (!select) return;
        const term = keyword.toLowerCase().trim();
        Array.from(select.options).forEach((opt, idx) => {
            if (idx === 0) return;
            const hay = opt.getAttribute('data-search') || '';
            const isHidden = term !== '' && !hay.includes(term);
            opt.hidden = isHidden;
            opt.disabled = isHidden;
        });
        const selectedOpt = select.options[select.selectedIndex];
        if (selectedOpt && selectedOpt.hidden) {
            select.value = '';
        }
    }
</script>
@endpush
