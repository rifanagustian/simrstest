<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('rujukan')]
#[Fillable([
    'kunjungan_id',
    'no_rujukan',
    'faskes_tujuan',
    'poli_tujuan',
    'alasan_rujuk',
    'kondisi_pasien',
    'tgl_rujuk',
])]
class Rujukan extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tgl_rujuk' => 'date',
        ];
    }

    /**
     * @return BelongsTo<Kunjungan, $this>
     */
    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Kunjungan::class, 'kunjungan_id');
    }
}
