<?php

namespace App\Http\Requests\Kunjungan;

use Illuminate\Foundation\Http\FormRequest;

class StoreKunjunganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['admin', 'pendaftaran']) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $isPasienBaru = $this->input('mode_pasien') === 'baru';

        return [
            'mode_pasien' => ['required', 'in:lama,baru'],
            'pasien_id' => $isPasienBaru
                ? ['nullable']
                : ['required', 'integer', 'exists:pasien,id'],
            'nik' => $isPasienBaru
                ? ['required', 'digits:16', 'unique:pasien,nik']
                : ['nullable'],
            'nama_pasien' => $isPasienBaru
                ? ['required', 'string', 'max:150']
                : ['nullable'],
            'tgl_lahir' => $isPasienBaru
                ? ['required', 'date', 'before_or_equal:today']
                : ['nullable'],
            'jenis_kelamin' => $isPasienBaru
                ? ['required', 'in:L,P']
                : ['nullable'],
            'no_hp' => $isPasienBaru
                ? ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{8,20}$/']
                : ['nullable'],
            'alamat' => $isPasienBaru
                ? ['required', 'string', 'max:500']
                : ['nullable'],
            'dokter_id' => ['required', 'integer', 'exists:dokter,id'],
            'tgl_kunjungan' => ['required', 'date'],
            'keluhan_awal' => ['required', 'string', 'min:5', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'mode_pasien.required' => 'Jenis pendaftaran pasien wajib dipilih.',
            'mode_pasien.in' => 'Pilihan jenis pasien tidak valid.',
            'pasien_id.required' => 'Silakan pilih pasien terdaftar terlebih dahulu.',
            'pasien_id.exists' => 'Data pasien yang dipilih tidak ditemukan.',
            'nik.required' => 'NIK pasien baru wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar. Gunakan tab "Pasien Lama" untuk memilih pasien tersebut.',
            'nama_pasien.required' => 'Nama lengkap pasien baru wajib diisi.',
            'tgl_lahir.required' => 'Tanggal lahir pasien baru wajib diisi.',
            'tgl_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'jenis_kelamin.required' => 'Jenis kelamin pasien baru wajib dipilih.',
            'no_hp.required' => 'Nomor HP pasien baru wajib diisi.',
            'no_hp.regex' => 'Format nomor HP tidak valid (minimal 8 digit angka).',
            'alamat.required' => 'Alamat lengkap pasien baru wajib diisi.',
            'dokter_id.required' => 'Dokter & poli tujuan wajib dipilih.',
            'dokter_id.exists' => 'Dokter yang dipilih tidak ditemukan.',
            'tgl_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'tgl_kunjungan.date' => 'Format tanggal kunjungan tidak valid.',
            'keluhan_awal.required' => 'Keluhan awal pasien wajib diisi.',
            'keluhan_awal.min' => 'Keluhan awal minimal 5 karakter.',
        ];
    }
}
