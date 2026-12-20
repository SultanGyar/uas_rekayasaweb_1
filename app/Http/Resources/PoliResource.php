<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PoliResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_poli' => $this->kode_poli,
            'nama_poli' => $this->nama_poli,
            'deskripsi' => $this->deskripsi,
            'dokter' => DokterResource::collection($this->whenLoaded('dokter')),
        ];
    }
}
