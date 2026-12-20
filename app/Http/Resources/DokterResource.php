<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DokterResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama_dokter' => $this->nama_dokter,
            'spesialisasi' => $this->spesialisasi,
            'no_str' => $this->no_str,
            'kuota_harian' => $this->kuota_harian,
            'poli' => $this->whenLoaded('poli', fn () => [
                'id' => $this->poli->id,
                'kode_poli' => $this->poli->kode_poli,
                'nama_poli' => $this->poli->nama_poli,
            ]),
        ];
    }
}
