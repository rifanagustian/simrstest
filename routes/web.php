<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PemeriksaanController;
use App\Http\Controllers\RujukanController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

Route::get('/', function (): RedirectResponse {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // 1. Dashboard Utama (Semua peran)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Manajemen Data Master Pasien
    Route::middleware('role:admin,pendaftaran')->group(function (): void {
        Route::get('/pasien/create', [PasienController::class, 'create'])->name('pasien.create');
        Route::post('/pasien', [PasienController::class, 'store'])->name('pasien.store');
        Route::get('/pasien/{pasien}/edit', [PasienController::class, 'edit'])->name('pasien.edit');
        Route::put('/pasien/{pasien}', [PasienController::class, 'update'])->name('pasien.update');
        Route::delete('/pasien/{pasien}', [PasienController::class, 'destroy'])->name('pasien.destroy');
    });
    Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
    Route::get('/pasien/{pasien}', [PasienController::class, 'show'])->name('pasien.show');

    // 3. Pendaftaran Kunjungan / Poli
    Route::middleware('role:admin,pendaftaran')->group(function (): void {
        Route::get('/kunjungan/create', [KunjunganController::class, 'create'])->name('kunjungan.create');
        Route::post('/kunjungan', [KunjunganController::class, 'store'])->name('kunjungan.store');
    });
    Route::get('/kunjungan', [KunjunganController::class, 'index'])->name('kunjungan.index');
    Route::get('/kunjungan/{kunjungan}', [KunjunganController::class, 'show'])->name('kunjungan.show');

    // 4. Pemeriksaan Dokter / Rekam Medis
    Route::middleware('role:admin,dokter')->prefix('pemeriksaan')->name('pemeriksaan.')->group(function (): void {
        Route::get('/', [PemeriksaanController::class, 'index'])->name('index');
        Route::post('/{kunjungan}/mulai', [PemeriksaanController::class, 'mulai'])->name('mulai');
        Route::get('/{kunjungan}', [PemeriksaanController::class, 'edit'])->name('edit');
        Route::put('/{kunjungan}', [PemeriksaanController::class, 'update'])->name('update');
    });

    // 5. Modul Rujukan Pasien & Cetak Surat Rujukan
    Route::prefix('rujukan')->name('rujukan.')->group(function (): void {
        Route::get('/', [RujukanController::class, 'index'])->name('index');
        Route::get('/create/{kunjungan}', [RujukanController::class, 'create'])->name('create');
        Route::post('/store/{kunjungan}', [RujukanController::class, 'store'])->name('store');
        Route::get('/{rujukan}/cetak', [RujukanController::class, 'cetak'])->name('cetak');
    });

    // 6. Data Master Dokter (Khusus Admin)
    Route::middleware('role:admin')->group(function (): void {
        Route::resource('dokter', DokterController::class)->except(['show']);
    });
});
