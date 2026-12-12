<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Table('dokter')]
#[Fillable([
    'kode_dokter',
    'nama_dokter',
    'poli',
    'jadwal_praktek',
])]
class Dokter extends Model
{
    /**
     * @return HasMany<Kunjungan, $this>
     */
    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'dokter_id');
    }

    /**
     * @return HasOne<User, $this>
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'dokter_id');
    }
}
