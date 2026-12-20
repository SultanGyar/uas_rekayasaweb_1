<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Poli extends Model
{
    protected $table = 'poli';

    protected $fillable = [
        'kode_poli',
        'nama_poli',
        'deskripsi',
    ];

    public function dokter(): HasMany
    {
        return $this->hasMany(Dokter::class);
    }

    public function jadwalDokter(): HasManyThrough
    {
        return $this->hasManyThrough(JadwalDokter::class, Dokter::class);
    }
}
