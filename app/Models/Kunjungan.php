<?php

namespace App\Models;

use App\Enums\StatusKunjungan;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Table('kunjungan')]
#[Fillable([
    'no_rawat',
    'pasien_id',
    'dokter_id',
    'tgl_kunjungan',
    'keluhan_awal',
    'diagnosa',
    'catatan_dokter',
    'status',
])]
class Kunjungan extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tgl_kunjungan' => 'date',
            'status' => StatusKunjungan::class,
        ];
    }

    /**
     * @return BelongsTo<Pasien, $this>
     */
    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }

    /**
     * @return BelongsTo<Dokter, $this>
     */
    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'dokter_id');
    }

    /**
     * @return HasOne<Rujukan, $this>
     */
    public function rujukan(): HasOne
    {
        return $this->hasOne(Rujukan::class, 'kunjungan_id');
    }

    /**
     * @param  Builder<Kunjungan>  $query
     * @return Builder<Kunjungan>
     */
    public function scopeHariIni(Builder $query): Builder
    {
        return $query->whereDate('tgl_kunjungan', today()->toDateString());
    }

    /**
     * @param  Builder<Kunjungan>  $query
     * @return Builder<Kunjungan>
     */
    public function scopeSiapDiperiksa(Builder $query): Builder
    {
        return $query->whereIn('status', [
            StatusKunjungan::MENUNGGU->value,
            StatusKunjungan::DIPERIKSA->value,
        ]);
    }
}
