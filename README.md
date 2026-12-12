# Mini SIMRS — RS Dharma Bhakti Utama (Laravel 13)

Aplikasi web **Mini SIMRS (Sistem Informasi Manajemen Rumah Sakit)** lengkap menggunakan **Laravel 13**, **MySQL**, dan **Tailwind CSS v4** yang mencakup alur pelayanan pasien end-to-end dari pendaftaran awal hingga pembuatan dan pencetakan surat rujukan pasien.

## Fitur Utama

1. **Autentikasi Multi-Peran (Multi-Role Login)**
   - Role middleware (`admin`, `pendaftaran`, `dokter`) dikonfigurasi di `bootstrap/app.php`.
   - Akun demo siap pakai pada halaman login dengan fitur isi otomatis.
2. **Dashboard Utama**
   - Ringkasan statistik hari ini: Total Pasien Terdaftar, Kunjungan Hari Ini, Pasien Menunggu, Pasien Selesai, dan Pasien Dirujuk.
   - Tabel antrean kunjungan hari ini dengan filter status dan aksi cepat.
3. **Manajemen Data Master Pasien**
   - Tambah pasien baru dengan nomor rekam medis otomatis (`RM-0001`), edit, hapus (terproteksi jika memiliki riwayat), pencarian berdasarkan Nama/NIK/No. RM, dan riwayat kunjungan pasien.
4. **Pendaftaran Kunjungan / Poli**
   - Mendukung pendaftaran **Pasien Lama** (dengan filter cepat) maupun **Pasien Baru Langsung** dalam satu transaksi database.
   - Otomatis membuat nomor rawat (`REG-YYYYMMDD-001`) dengan status awal `Menunggu`.
5. **Pemeriksaan Dokter / Rekam Medis**
   - Memproses kunjungan berstatus `Menunggu` atau `Diperiksa`.
   - Input diagnosa, catatan dokter, dan pilihan tindak lanjut akhir (**Pulang / Selesai** → `Selesai`, atau **Rujuk ke RS Lain** → `Dirujuk` dan langsung diarahkan ke form surat rujukan).
6. **Modul Rujukan Pasien & Cetak Surat Rujukan**
   - Input data rujukan (`RJK-YYYYMMDD-001`) terhubung ke kunjungan & pasien.
   - Halaman **Cetak Surat Rujukan** siap print/PDF (`window.print()`) dengan kop resmi **RS Dharma Bhakti Utama**.
7. **Manajemen Data Master Dokter (Admin)**
   - Tambah, ubah, dan hapus data dokter beserta poli dan jadwal praktek (`DR-001`).

## Instalasi & Menjalankan Secara Lokal

### Prasyarat
- PHP 8.3+ (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `curl`, `zip`, `fileinfo`)
- Composer 2+
- Node.js 20+ & npm
- MySQL 8+ / MariaDB

### Langkah Instalasi

```bash
# 1. Clone repositori
git clone https://github.com/rifanagustian/simrstest.git
cd simrstest

# 2. Instal dependensi PHP & Frontend
composer install
npm install

# 3. Salin konfigurasi lingkungan & generate APP_KEY
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database MySQL pada file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mini_simrs
DB_USERNAME=root
DB_PASSWORD=
```

Buat database `mini_simrs` di MySQL, lalu jalankan migrasi, seeder, dan build aset:

```bash
php artisan migrate --seed
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser.

## Akun Login Demo (Hasil Seeder)

Semua akun menggunakan kata sandi: **`password`**

| Peran | Email | Hak Akses |
|---|---|---|
| **Administrator SIMRS** | `admin@rsdbu.id` | Akses penuh semua modul & Master Dokter |
| **Petugas Pendaftaran** | `pendaftaran@rsdbu.id` | Dashboard, Master Pasien, Pendaftaran Poli, Rujukan |
| **Dokter Penyakit Dalam** | `dr.ahmad@rsdbu.id` | Dashboard, Pemeriksaan Dokter, Rujukan |
| **Dokter Anak** | `dr.siti@rsdbu.id` | Dashboard, Pemeriksaan Dokter, Rujukan |
| **Dokter Umum** | `dr.budi@rsdbu.id` | Dashboard, Pemeriksaan Dokter, Rujukan |

## Pengujian Otomatis

```bash
php artisan test
```
