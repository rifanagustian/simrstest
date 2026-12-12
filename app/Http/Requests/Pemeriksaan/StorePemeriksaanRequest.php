<?php

namespace App\Http\Requests\Pemeriksaan;

use Illuminate\Foundation\Http\FormRequest;

class StorePemeriksaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasAnyRole(['admin', 'dokter']) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'diagnosa' => ['required', 'string', 'min:3', 'max:1000'],
            'catatan_dokter' => ['required', 'string', 'min:5', 'max:2000'],
            'tindak_lanjut' => ['required', 'in:Selesai,Dirujuk'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'diagnosa.required' => 'Diagnosa dokter wajib diisi.',
            'diagnosa.min' => 'Diagnosa dokter minimal 3 karakter.',
            'catatan_dokter.required' => 'Catatan dokter / rencana terapi wajib diisi.',
            'catatan_dokter.min' => 'Catatan dokter minimal 5 karakter.',
            'tindak_lanjut.required' => 'Tindak lanjut akhir wajib dipilih.',
            'tindak_lanjut.in' => 'Tindak lanjut harus berupa Pulang / Selesai atau Rujuk ke RS Lain.',
        ];
    }
}
