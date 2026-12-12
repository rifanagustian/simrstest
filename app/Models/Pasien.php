<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('pasien')]
#[Fillable([
    'no_rm',
    'nik',
    'nama_pasien',
    'tgl_lahir',
    'jenis_kelamin',
    'no_hp',
    'alamat',
])]
class Pasien extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tgl_lahir' => 'date',
        ];
    }

    /**
     * @return HasMany<Kunjungan, $this>
     */
    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'pasien_id');
    }

    /**
     * @param  Builder<Pasien>  $query
     * @return Builder<Pasien>
     */
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        $term = trim((string) $keyword);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $builder) use ($term): void {
            $builder
                ->where('nama_pasien', 'like', '%'.$term.'%')
                ->orWhere('nik', 'like', '%'.$term.'%')
                ->orWhere('no_rm', 'like', '%'.$term.'%');
        });
    }

    /**
     * @return Attribute<string, never>
     */
    protected function jenisKelaminLabel(): Attribute
    {
        return Attribute::get(
            fn (): string => $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'
        );
    }

    /**
     * @return Attribute<int, never>
     */
    protected function umur(): Attribute
    {
        return Attribute::get(
            fn (): int => $this->tgl_lahir ? (int) $this->tgl_lahir->age : 0
        );
    }
}
