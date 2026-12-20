<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservasiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_reservasi' => $this->kode_reservasi,
            'tanggal_kunjungan' => $this->tanggal_kunjungan?->toDateString(),
            'keluhan' => $this->keluhan,
            'status' => $this->status,
            'catatan_admin' => $this->catatan_admin,
            'ada_surat_rujukan' => (bool) $this->surat_rujukan,
            'pasien' => $this->whenLoaded('pasien', fn () => [
                'id' => $this->pasien->id,
                'nik' => $this->pasien->nik,
                'nama_lengkap' => $this->pasien->nama_lengkap,
                'no_hp' => $this->pasien->no_hp,
            ]),
            'jadwal' => $this->whenLoaded('jadwalDokter', fn () => [
                'id' => $this->jadwalDokter->id,
                'hari' => $this->jadwalDokter->hari,
                'jam_mulai' => substr($this->jadwalDokter->jam_mulai, 0, 5),
                'jam_selesai' => substr($this->jadwalDokter->jam_selesai, 0, 5),
                'dokter' => $this->jadwalDokter->relationLoaded('dokter') ? [
                    'id' => $this->jadwalDokter->dokter->id,
                    'nama_dokter' => $this->jadwalDokter->dokter->nama_dokter,
                    'poli' => $this->jadwalDokter->dokter->relationLoaded('poli')
                        ? $this->jadwalDokter->dokter->poli->nama_poli
                        : null,
                ] : null,
            ]),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
