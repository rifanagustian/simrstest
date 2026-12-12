<?php

namespace App\Http\Requests\Pasien;

use App\Models\Pasien;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePasienRequest extends FormRequest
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
        /** @var Pasien|null $pasien */
        $pasien = $this->route('pasien');

        return [
            'nik' => [
                'required',
                'digits:16',
                Rule::unique('pasien', 'nik')->ignore($pasien?->id),
            ],
            'nama_pasien' => ['required', 'string', 'max:150'],
            'tgl_lahir' => ['required', 'date', 'before_or_equal:today'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'alamat' => ['required', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
            'nik.unique' => 'NIK tersebut sudah digunakan oleh pasien lain.',
            'nama_pasien.required' => 'Nama lengkap pasien wajib diisi.',
            'nama_pasien.max' => 'Nama pasien maksimal 150 karakter.',
            'tgl_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tgl_lahir.date' => 'Format tanggal lahir tidak valid.',
            'tgl_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus Laki-laki (L) atau Perempuan (P).',
            'no_hp.required' => 'Nomor HP/telepon wajib diisi.',
            'no_hp.regex' => 'Format nomor HP tidak valid (minimal 8 digit angka).',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
        ];
    }
}
