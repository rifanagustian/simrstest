@php
    /** @var \App\Models\Pasien|null $pasien */
    $pasien = $pasien ?? null;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label for="nik" class="block text-sm font-semibold text-slate-700">NIK (16 Digit) <span class="text-rose-500">*</span></label>
        <input id="nik"
               name="nik"
               type="text"
               maxlength="16"
               inputmode="numeric"
               value="{{ old('nik', $pasien?->nik) }}"
               required
               placeholder="Contoh: 3273011504850001"
               class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('nik') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">
        @error('nik')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="nama_pasien" class="block text-sm font-semibold text-slate-700">Nama Lengkap Pasien <span class="text-rose-500">*</span></label>
        <input id="nama_pasien"
               name="nama_pasien"
               type="text"
               value="{{ old('nama_pasien', $pasien?->nama_pasien) }}"
               required
               placeholder="Nama sesuai KTP / KK"
               class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('nama_pasien') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">
        @error('nama_pasien')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="tgl_lahir" class="block text-sm font-semibold text-slate-700">Tanggal Lahir <span class="text-rose-500">*</span></label>
        <input id="tgl_lahir"
               name="tgl_lahir"
               type="date"
               max="{{ today()->toDateString() }}"
               value="{{ old('tgl_lahir', $pasien?->tgl_lahir?->toDateString()) }}"
               required
               class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('tgl_lahir') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">
        @error('tgl_lahir')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="jenis_kelamin" class="block text-sm font-semibold text-slate-700">Jenis Kelamin <span class="text-rose-500">*</span></label>
        <select id="jenis_kelamin"
                name="jenis_kelamin"
                required
                class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('jenis_kelamin') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">
            <option value="">-- Pilih Jenis Kelamin --</option>
            <option value="L" @selected(old('jenis_kelamin', $pasien?->jenis_kelamin) === 'L')>Laki-laki (L)</option>
            <option value="P" @selected(old('jenis_kelamin', $pasien?->jenis_kelamin) === 'P')>Perempuan (P)</option>
        </select>
        @error('jenis_kelamin')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="no_hp" class="block text-sm font-semibold text-slate-700">Nomor HP / Telepon <span class="text-rose-500">*</span></label>
        <input id="no_hp"
               name="no_hp"
               type="text"
               value="{{ old('no_hp', $pasien?->no_hp) }}"
               required
               placeholder="Contoh: 081234567890"
               class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('no_hp') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">
        @error('no_hp')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="alamat" class="block text-sm font-semibold text-slate-700">Alamat Lengkap <span class="text-rose-500">*</span></label>
        <textarea id="alamat"
                  name="alamat"
                  rows="3"
                  required
                  placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kota/Kabupaten"
                  class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('alamat') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">{{ old('alamat', $pasien?->alamat) }}</textarea>
        @error('alamat')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>
</div>
