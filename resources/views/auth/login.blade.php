<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Sistem — Mini SIMRS RS Dharma Bhakti Utama</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans text-slate-800 antialiased bg-gradient-to-br from-slate-900 via-teal-950 to-slate-900 flex items-center justify-center p-4 sm:p-6">
    <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 rounded-2xl overflow-hidden shadow-2xl bg-white border border-slate-200/80">
        {{-- Kolom Kiri: Branding & Daftar Akun Multi-Role --}}
        <div class="lg:col-span-6 bg-slate-900 text-white p-7 sm:p-10 flex flex-col justify-between">
            <div>
                <div class="inline-flex items-center gap-3">
                    <div class="h-11 w-11 rounded-xl bg-teal-500/20 border border-teal-400/40 flex items-center justify-center text-teal-300">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-teal-300">Mini SIMRS</p>
                        <h1 class="text-xl font-bold text-white leading-tight">RS Dharma Bhakti Utama</h1>
                    </div>
                </div>

                <p class="mt-5 text-sm text-slate-300 leading-relaxed">
                    Sistem Informasi Manajemen Rumah Sakit terintegrasi untuk mengelola alur pelayanan pasien dari pendaftaran awal, pemeriksaan rekam medis dokter, hingga penerbitan surat rujukan.
                </p>

                {{-- Daftar Akun Login Multi-Peran --}}
                <div class="mt-7">
                    <p class="text-xs font-semibold uppercase tracking-wider text-teal-300 mb-3">
                        Akun Demo Siap Pakai (Klik untuk isi otomatis)
                    </p>
                    <div class="space-y-2.5 text-xs">
                        @php
                            $demoAccounts = [
                                ['role' => 'Admin SIMRS', 'badge' => 'bg-indigo-500/20 text-indigo-200 border-indigo-400/30', 'email' => 'admin@rsdbu.id', 'desc' => 'Akses penuh seluruh modul & master dokter'],
                                ['role' => 'Petugas Pendaftaran', 'badge' => 'bg-teal-500/20 text-teal-200 border-teal-400/30', 'email' => 'pendaftaran@rsdbu.id', 'desc' => 'Master pasien, pendaftaran poli & surat rujukan'],
                                ['role' => 'Dokter Penyakit Dalam', 'badge' => 'bg-emerald-500/20 text-emerald-200 border-emerald-400/30', 'email' => 'dr.ahmad@rsdbu.id', 'desc' => 'dr. Ahmad Fauzi, Sp.PD — Pemeriksaan & Rujukan'],
                                ['role' => 'Dokter Anak', 'badge' => 'bg-emerald-500/20 text-emerald-200 border-emerald-400/30', 'email' => 'dr.siti@rsdbu.id', 'desc' => 'dr. Siti Rahmawati, Sp.A — Pemeriksaan & Rujukan'],
                                ['role' => 'Dokter Umum', 'badge' => 'bg-emerald-500/20 text-emerald-200 border-emerald-400/30', 'email' => 'dr.budi@rsdbu.id', 'desc' => 'dr. Budi Santoso — Pemeriksaan & Rujukan'],
                            ];
                        @endphp

                        @foreach ($demoAccounts as $acc)
                            <button type="button"
                                    onclick="isiKredensial('{{ $acc['email'] }}', 'password')"
                                    class="w-full text-left rounded-xl border border-slate-700/80 bg-slate-800/70 hover:bg-slate-800 hover:border-teal-400/60 px-3.5 py-2.5 transition cursor-pointer">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-semibold text-white">{{ $acc['email'] }}</span>
                                    <span class="inline-flex items-center rounded-md border px-2 py-0.5 text-[10px] font-semibold {{ $acc['badge'] }}">
                                        {{ $acc['role'] }}
                                    </span>
                                </div>
                                <p class="mt-0.5 text-[11px] text-slate-400">{{ $acc['desc'] }} &bull; Sandi: <code class="text-slate-200">password</code></p>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <p class="mt-7 text-[11px] text-slate-400">
                &copy; {{ date('Y') }} RS Dharma Bhakti Utama &bull; Dibangun dengan Laravel 13
            </p>
        </div>

        {{-- Kolom Kanan: Formulir Login --}}
        <div class="lg:col-span-6 p-7 sm:p-10 flex flex-col justify-center bg-white">
            <div class="max-w-sm w-full mx-auto">
                <h2 class="text-2xl font-bold text-slate-900">Masuk ke SIMRS</h2>
                <p class="mt-1.5 text-sm text-slate-500">
                    Masukkan email dan kata sandi akun petugas atau dokter Anda.
                </p>

                @if (session('success'))
                    <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700">Alamat Email</label>
                        <input id="email"
                               name="email"
                               type="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="email"
                               placeholder="contoh@rsdbu.id"
                               class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('email') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">
                        @error('email')
                            <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700">Kata Sandi</label>
                        <input id="password"
                               name="password"
                               type="password"
                               required
                               autocomplete="current-password"
                               placeholder="••••••••"
                               class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-teal-500 {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">
                        @error('password')
                            <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                            <input type="checkbox"
                                   name="remember"
                                   value="1"
                                   @checked(old('remember'))
                                   class="rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                            Ingat sesi saya
                        </label>
                    </div>

                    <button type="submit"
                            class="w-full rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 transition cursor-pointer">
                        Masuk ke Aplikasi
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function isiKredensial(email, password) {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            if (emailInput) emailInput.value = email;
            if (passwordInput) passwordInput.value = password;
            emailInput?.focus();
        }
    </script>
</body>
</html>
