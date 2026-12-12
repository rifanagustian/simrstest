<?php

namespace Tests\Feature;

use App\Enums\StatusKunjungan;
use App\Models\Dokter;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\Rujukan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SimrsEndToEndTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_mengisi_data_awal_sesuai_spesifikasi(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(3, Dokter::query()->count());
        $this->assertSame(5, Pasien::query()->count());
        $this->assertSame(3, Kunjungan::query()->count());
        $this->assertSame(1, Rujukan::query()->count());
        $this->assertSame(5, User::query()->count());
    }

    public function test_multi_role_login_dan_otorisasi_berjalan_benar(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Tamu diarahkan ke login
        $this->get('/dashboard')->assertRedirect('/login');

        // Login Petugas Pendaftaran
        $this->post('/login', [
            'email' => 'pendaftaran@rsdbu.id',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        // Pendaftaran bisa akses pendaftaran poli, tapi ditolak di pemeriksaan dokter & master dokter
        $this->get('/kunjungan/create')->assertOk();
        $this->get('/pemeriksaan')->assertForbidden();
        $this->get('/dokter')->assertForbidden();

        // Logout lalu login Dokter
        $this->post('/logout')->assertRedirect('/login');

        $this->post('/login', [
            'email' => 'dr.budi@rsdbu.id',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        // Dokter bisa akses pemeriksaan, ditolak di pendaftaran baru & master dokter
        $this->get('/pemeriksaan')->assertOk();
        $this->get('/kunjungan/create')->assertForbidden();
        $this->get('/dokter')->assertForbidden();

        // Logout lalu login Admin
        $this->post('/logout')->assertRedirect('/login');

        $this->post('/login', [
            'email' => 'admin@rsdbu.id',
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        // Admin bisa akses semua modul
        $this->get('/dashboard')->assertOk();
        $this->get('/pasien')->assertOk();
        $this->get('/kunjungan/create')->assertOk();
        $this->get('/pemeriksaan')->assertOk();
        $this->get('/rujukan')->assertOk();
        $this->get('/dokter')->assertOk();
    }

    public function test_alur_lengkap_pasien_baru_sampai_cetak_surat_rujukan(): void
    {
        $this->seed(DatabaseSeeder::class);

        $petugas = User::query()->where('email', 'pendaftaran@rsdbu.id')->firstOrFail();
        $dokter = Dokter::query()->where('kode_dokter', 'DR-001')->firstOrFail();
        $userDokter = User::query()->where('email', 'dr.ahmad@rsdbu.id')->firstOrFail();

        // 1. Pendaftaran kunjungan dengan mode pasien baru langsung
        $tanggal = today()->toDateString();
        $dateStamp = today()->format('Ymd');

        $responseDaftar = $this->actingAs($petugas)->post('/kunjungan', [
            'mode_pasien' => 'baru',
            'nik' => '3273099901010009',
            'nama_pasien' => 'Bambang Hermawan',
            'tgl_lahir' => '1980-01-01',
            'jenis_kelamin' => 'L',
            'no_hp' => '081999888777',
            'alamat' => 'Jl. Cihampelas No. 99, Bandung',
            'dokter_id' => $dokter->id,
            'tgl_kunjungan' => $tanggal,
            'keluhan_awal' => 'Sesak napas berat disertai nyeri ulu hati sejak 6 jam lalu.',
        ]);

        $pasienBaru = Pasien::query()->where('nik', '3273099901010009')->firstOrFail();
        $this->assertSame('RM-0006', $pasienBaru->no_rm);

        $kunjunganBaru = Kunjungan::query()->where('pasien_id', $pasienBaru->id)->firstOrFail();
        $this->assertSame("REG-{$dateStamp}-004", $kunjunganBaru->no_rawat);
        $this->assertSame(StatusKunjungan::MENUNGGU, $kunjunganBaru->status);
        $responseDaftar->assertRedirect(route('kunjungan.show', $kunjunganBaru));

        // 2. Dokter memulai pemeriksaan (Menunggu -> Diperiksa)
        $this->actingAs($userDokter)
            ->post(route('pemeriksaan.mulai', $kunjunganBaru))
            ->assertRedirect(route('pemeriksaan.edit', $kunjunganBaru));

        $kunjunganBaru->refresh();
        $this->assertSame(StatusKunjungan::DIPERIKSA, $kunjunganBaru->status);

        // 3. Dokter membuka form pemeriksaan (memastikan bebas N+1)
        $this->actingAs($userDokter)
            ->get(route('pemeriksaan.edit', $kunjunganBaru))
            ->assertOk()
            ->assertSee('Bambang Hermawan');

        // 4. Dokter mengisi diagnosa dan memilih Rujuk ke RS Lain -> diarahkan ke form rujukan
        $this->actingAs($userDokter)
            ->put(route('pemeriksaan.update', $kunjunganBaru), [
                'diagnosa' => 'Suspek Sindrom Koroner Akut (I24.9)',
                'catatan_dokter' => 'Oksigen 4 lpm, EKG awal terpasang, perlu penanganan RS rujukan segera.',
                'tindak_lanjut' => 'Dirujuk',
            ])
            ->assertRedirect(route('rujukan.create', $kunjunganBaru));

        $kunjunganBaru->refresh();
        $this->assertSame(StatusKunjungan::DIRUJUK, $kunjunganBaru->status);

        // 5. Membuat surat rujukan -> auto RJK-YYYYMMDD-002
        $this->actingAs($userDokter)
            ->post(route('rujukan.store', $kunjunganBaru), [
                'faskes_tujuan' => 'RS Santo Borromeus Bandung',
                'poli_tujuan' => 'IGD / Jantung',
                'alasan_rujuk' => 'Memerlukan fasilitas kateterisasi jantung (Cath Lab) segera.',
                'kondisi_pasien' => 'Sadar penuh, TD 160/100 mmHg, Nadi 104x/menit, SpO2 96% dengan O2.',
                'tgl_rujuk' => $tanggal,
            ]);

        $rujukan = Rujukan::query()->where('kunjungan_id', $kunjunganBaru->id)->firstOrFail();
        $this->assertSame("RJK-{$dateStamp}-002", $rujukan->no_rujukan);

        // 6. Cetak Surat Rujukan formal RS Dharma Bhakti Utama
        $this->actingAs($userDokter)
            ->get(route('rujukan.cetak', $rujukan))
            ->assertOk()
            ->assertSee('RS DHARMA BHAKTI UTAMA')
            ->assertSee('SURAT RUJUKAN PASIEN')
            ->assertSee($rujukan->no_rujukan)
            ->assertSee('Bambang Hermawan')
            ->assertSee('Suspek Sindrom Koroner Akut (I24.9)')
            ->assertSee('RS Santo Borromeus Bandung');
    }

    public function test_pemeriksaan_tindak_lanjut_pulang_mengubah_status_menjadi_selesai(): void
    {
        $this->seed(DatabaseSeeder::class);

        $userDokter = User::query()->where('email', 'dr.budi@rsdbu.id')->firstOrFail();
        $kunjunganMenunggu = Kunjungan::query()
            ->where('status', StatusKunjungan::MENUNGGU->value)
            ->firstOrFail();

        $this->actingAs($userDokter)
            ->put(route('pemeriksaan.update', $kunjunganMenunggu), [
                'diagnosa' => 'Faringitis Akut (J02.9)',
                'catatan_dokter' => 'Parasetamol 500mg 3x1, istirahat cukup, perbanyak minum air hangat.',
                'tindak_lanjut' => 'Selesai',
            ])
            ->assertRedirect(route('pemeriksaan.index'));

        $kunjunganMenunggu->refresh();
        $this->assertSame(StatusKunjungan::SELESAI, $kunjunganMenunggu->status);
    }

    public function test_pencarian_pasien_berdasarkan_nama_nik_dan_no_rm(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'admin@rsdbu.id')->firstOrFail();

        $this->actingAs($admin)->get('/pasien?q=RM-0001')->assertOk()->assertSee('Hendra Wijaya');
        $this->actingAs($admin)->get('/pasien?q=3273025208920002')->assertOk()->assertSee('Dewi Lestari');
        $this->actingAs($admin)->get('/pasien?q=Arkan')->assertOk()->assertSee('Arkan Pratama');
    }

    public function test_crud_pasien_dan_dokter_serta_proteksi_hapus(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'admin@rsdbu.id')->firstOrFail();

        // Tambah & edit pasien baru
        $this->actingAs($admin)->get('/pasien/create')->assertOk();
        $this->actingAs($admin)->post('/pasien', [
            'nik' => '3273088802020008',
            'nama_pasien' => 'Nadia Kusuma',
            'tgl_lahir' => '1995-02-02',
            'jenis_kelamin' => 'P',
            'no_hp' => '081288889999',
            'alamat' => 'Jl. Braga No. 12, Bandung',
        ])->assertRedirect();

        $pasien = Pasien::query()->where('nik', '3273088802020008')->firstOrFail();
        $this->assertSame('RM-0006', $pasien->no_rm);

        $this->actingAs($admin)->get(route('pasien.edit', $pasien))->assertOk();
        $this->actingAs($admin)->put(route('pasien.update', $pasien), [
            'nik' => '3273088802020008',
            'nama_pasien' => 'Nadia Kusuma Putri',
            'tgl_lahir' => '1995-02-02',
            'jenis_kelamin' => 'P',
            'no_hp' => '081288889999',
            'alamat' => 'Jl. Braga No. 12, Bandung',
        ])->assertRedirect(route('pasien.show', $pasien));

        $this->assertSame('Nadia Kusuma Putri', $pasien->fresh()->nama_pasien);

        // Pasien tanpa kunjungan boleh dihapus
        $this->actingAs($admin)->delete(route('pasien.destroy', $pasien))
            ->assertRedirect(route('pasien.index'));
        $this->assertDatabaseMissing('pasien', ['id' => $pasien->id]);

        // Pasien dengan riwayat kunjungan tidak boleh dihapus
        $pasienDenganKunjungan = Pasien::query()->where('no_rm', 'RM-0001')->firstOrFail();
        $this->actingAs($admin)->delete(route('pasien.destroy', $pasienDenganKunjungan))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('pasien', ['id' => $pasienDenganKunjungan->id]);

        // CRUD Master Dokter
        $this->actingAs($admin)->get('/dokter/create')->assertOk();
        $this->actingAs($admin)->post('/dokter', [
            'nama_dokter' => 'drg. Rina Kartika',
            'poli' => 'Poli Gigi',
            'jadwal_praktek' => 'Selasa - Sabtu, 09:00 - 15:00 WIB',
        ])->assertRedirect(route('dokter.index'));

        $dokterBaru = Dokter::query()->where('nama_dokter', 'drg. Rina Kartika')->firstOrFail();
        $this->assertSame('DR-004', $dokterBaru->kode_dokter);

        $this->actingAs($admin)->get(route('dokter.edit', $dokterBaru))->assertOk();
        $this->actingAs($admin)->put(route('dokter.update', $dokterBaru), [
            'nama_dokter' => 'drg. Rina Kartika, Sp.KG',
            'poli' => 'Poli Gigi',
            'jadwal_praktek' => 'Senin - Jumat, 09:00 - 15:00 WIB',
        ])->assertRedirect(route('dokter.index'));

        $this->actingAs($admin)->delete(route('dokter.destroy', $dokterBaru))
            ->assertRedirect(route('dokter.index'));
        $this->assertDatabaseMissing('dokter', ['id' => $dokterBaru->id]);
    }

    public function test_guard_rujukan_pemeriksaan_dan_filter_tanggal_tidak_valid(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'admin@rsdbu.id')->firstOrFail();
        $kunjunganMenunggu = Kunjungan::query()
            ->where('status', StatusKunjungan::MENUNGGU->value)
            ->firstOrFail();
        $kunjunganSelesai = Kunjungan::query()
            ->where('status', StatusKunjungan::SELESAI->value)
            ->firstOrFail();

        // Kunjungan Menunggu tidak boleh langsung dibuatkan surat rujukan
        $this->actingAs($admin)
            ->get(route('rujukan.create', $kunjunganMenunggu))
            ->assertRedirect(route('kunjungan.show', $kunjunganMenunggu))
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->post(route('rujukan.store', $kunjunganMenunggu), [
                'faskes_tujuan' => 'RS Tujuan',
                'poli_tujuan' => 'Poli Umum',
                'alasan_rujuk' => 'Alasan uji coba minimal lima karakter',
                'kondisi_pasien' => 'Kondisi stabil uji coba',
                'tgl_rujuk' => today()->toDateString(),
            ])
            ->assertRedirect(route('kunjungan.show', $kunjunganMenunggu))
            ->assertSessionHas('error');

        $this->assertSame(StatusKunjungan::MENUNGGU, $kunjunganMenunggu->fresh()->status);

        // Kunjungan Selesai tidak bisa diubah lagi oleh mulai()
        $this->actingAs($admin)
            ->post(route('pemeriksaan.mulai', $kunjunganSelesai))
            ->assertRedirect(route('kunjungan.show', $kunjunganSelesai))
            ->assertSessionHas('info');

        // Filter tanggal tidak valid tidak menimbulkan error SQL
        $this->actingAs($admin)
            ->get('/kunjungan?tanggal=bukan-tanggal')
            ->assertOk();

        // Login gagal menampilkan pesan bahasa Indonesia
        $this->post('/logout');
        $this->post('/login', [
            'email' => 'admin@rsdbu.id',
            'password' => 'salah-banget',
        ])->assertSessionHasErrors('email');
    }

    public function test_nomor_generator_aman_melewati_empat_digit(): void
    {
        $generator = app(\App\Services\NomorGeneratorService::class);

        Pasien::query()->create([
            'no_rm' => 'RM-9999',
            'nik' => '3273011111111111',
            'nama_pasien' => 'Pasien 9999',
            'tgl_lahir' => '1990-01-01',
            'jenis_kelamin' => 'L',
            'no_hp' => '081200000001',
            'alamat' => 'Bandung',
        ]);

        $this->assertSame('RM-10000', $generator->generateNoRm());

        Pasien::query()->create([
            'no_rm' => 'RM-10000',
            'nik' => '3273011111111112',
            'nama_pasien' => 'Pasien 10000',
            'tgl_lahir' => '1990-01-01',
            'jenis_kelamin' => 'P',
            'no_hp' => '081200000002',
            'alamat' => 'Bandung',
        ]);

        $this->assertSame('RM-10001', $generator->generateNoRm());
    }
}
