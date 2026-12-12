<?php

namespace App\Http\Requests\Rujukan;

use Illuminate\Foundation\Http\FormRequest;

class StoreRujukanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['admin', 'dokter', 'pendaftaran']) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'faskes_tujuan' => ['required', 'string', 'max:150'],
            'poli_tujuan' => ['required', 'string', 'max:100'],
            'alasan_rujuk' => ['required', 'string', 'min:5', 'max:1500'],
            'kondisi_pasien' => ['required', 'string', 'min:5', 'max:1500'],
            'tgl_rujuk' => ['required', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'faskes_tujuan.required' => 'Nama Rumah Sakit / Faskes tujuan wajib diisi.',
            'faskes_tujuan.max' => 'Nama Faskes tujuan maksimal 150 karakter.',
            'poli_tujuan.required' => 'Poli / unit tujuan wajib diisi.',
            'poli_tujuan.max' => 'Poli tujuan maksimal 100 karakter.',
            'alasan_rujuk.required' => 'Alasan rujukan wajib diisi.',
            'alasan_rujuk.min' => 'Alasan rujukan minimal 5 karakter.',
            'kondisi_pasien.required' => 'Kondisi pasien saat dirujuk wajib diisi.',
            'kondisi_pasien.min' => 'Kondisi pasien minimal 5 karakter.',
            'tgl_rujuk.required' => 'Tanggal rujukan wajib diisi.',
            'tgl_rujuk.date' => 'Format tanggal rujukan tidak valid.',
        ];
    }
}
