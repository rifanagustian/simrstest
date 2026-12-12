<?php

namespace App\Http\Requests\Dokter;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDokterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama_dokter' => ['required', 'string', 'max:150'],
            'poli' => ['required', 'string', 'max:100'],
            'jadwal_praktek' => ['required', 'string', 'max:150'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_dokter.required' => 'Nama dokter wajib diisi.',
            'poli.required' => 'Nama poli wajib diisi.',
            'jadwal_praktek.required' => 'Jadwal praktek wajib diisi.',
        ];
    }
}
