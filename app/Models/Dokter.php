<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Dokter extends Model
{
    protected $table = 'dokter';

    protected $fillable = [
        'poli_id',
        'nama_dokter',
        'spesialisasi',
        'no_str',
        'kuota_harian',
    ];

    public function poli(): BelongsTo
    {
        return $this->belongsTo(Poli::class);
    }

    public function jadwalDokter(): HasMany
    {
        return $this->hasMany(JadwalDokter::class);
    }

    public function reservasi(): HasManyThrough
    {
        return $this->hasManyThrough(Reservasi::class, JadwalDokter::class);
    }
}
