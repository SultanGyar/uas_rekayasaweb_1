<?php

namespace App\Services;

use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\Pasien;
use App\Models\Reservasi;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReservasiService
{
    public const TRANSISI_STATUS = [
        'menunggu' => ['dikonfirmasi', 'batal'],
        'dikonfirmasi' => ['selesai', 'batal'],
        'selesai' => [],
        'batal' => [],
    ];

    public function buatReservasi(Pasien $pasien, array $data, ?UploadedFile $suratRujukan = null): Reservasi
    {
        return DB::transaction(function () use ($pasien, $data, $suratRujukan) {
            $jadwal = JadwalDokter::with('dokter')->findOrFail($data['jadwal_dokter_id']);

            if (! $jadwal->is_aktif) {
                throw ValidationException::withMessages([
                    'jadwal_dokter_id' => 'Jadwal dokter yang dipilih sedang tidak aktif.',
                ]);
            }

            $slotTerisi = Reservasi::where('jadwal_dokter_id', $jadwal->id)
                ->whereDate('tanggal_kunjungan', $data['tanggal_kunjungan'])
                ->where('status', '!=', 'batal')
                ->lockForUpdate()
                ->exists();

            if ($slotTerisi) {
                throw ValidationException::withMessages([
                    'jadwal_dokter_id' => 'Slot jadwal dokter pada tanggal tersebut sudah dipesan.',
                ]);
            }

            $dokter = Dokter::where('id', $jadwal->dokter_id)->lockForUpdate()->firstOrFail();

            $jumlahHarian = Reservasi::whereHas('jadwalDokter', function ($q) use ($dokter) {
                $q->where('dokter_id', $dokter->id);
            })
                ->whereDate('tanggal_kunjungan', $data['tanggal_kunjungan'])
                ->where('status', '!=', 'batal')
                ->count();

            if ($jumlahHarian >= $dokter->kuota_harian) {
                throw ValidationException::withMessages([
                    'tanggal_kunjungan' => 'Kuota harian dokter pada tanggal tersebut sudah penuh.',
                ]);
            }

            $pathRujukan = null;
            if ($suratRujukan) {
                $pathRujukan = $suratRujukan->store('rujukan', 'local');
            }

            return Reservasi::create([
                'kode_reservasi' => 'RSV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'pasien_id' => $pasien->id,
                'jadwal_dokter_id' => $jadwal->id,
                'tanggal_kunjungan' => $data['tanggal_kunjungan'],
                'keluhan' => $data['keluhan'],
                'surat_rujukan' => $pathRujukan,
                'status' => 'menunggu',
            ]);
        });
    }

    public function perbaruiReservasi(Reservasi $reservasi, array $data, ?UploadedFile $suratRujukan = null): Reservasi
    {
        return DB::transaction(function () use ($reservasi, $data, $suratRujukan) {
            $pathRujukan = $reservasi->surat_rujukan;

            if ($suratRujukan) {
                if ($pathRujukan && Storage::disk('local')->exists($pathRujukan)) {
                    Storage::disk('local')->delete($pathRujukan);
                }
                $pathRujukan = $suratRujukan->store('rujukan', 'local');
            }

            $reservasi->update([
                'keluhan' => $data['keluhan'],
                'surat_rujukan' => $pathRujukan,
            ]);

            return $reservasi->fresh(['pasien', 'jadwalDokter.dokter.poli']);
        });
    }

    public function ubahStatus(Reservasi $reservasi, string $statusBaru, ?string $catatanAdmin = null): Reservasi
    {
        return DB::transaction(function () use ($reservasi, $statusBaru, $catatanAdmin) {
            $reservasi = Reservasi::where('id', $reservasi->id)->lockForUpdate()->firstOrFail();

            $diizinkan = self::TRANSISI_STATUS[$reservasi->status] ?? [];

            if (! in_array($statusBaru, $diizinkan, true)) {
                throw ValidationException::withMessages([
                    'status' => "Status tidak dapat diubah dari '{$reservasi->status}' ke '{$statusBaru}'.",
                ]);
            }

            $reservasi->update([
                'status' => $statusBaru,
                'catatan_admin' => $catatanAdmin ?? $reservasi->catatan_admin,
            ]);

            return $reservasi->fresh(['pasien', 'jadwalDokter.dokter.poli']);
        });
    }

    public function hapusReservasi(Reservasi $reservasi): void
    {
        DB::transaction(function () use ($reservasi) {
            if ($reservasi->surat_rujukan && Storage::disk('local')->exists($reservasi->surat_rujukan)) {
                Storage::disk('local')->delete($reservasi->surat_rujukan);
            }

            $reservasi->delete();
        });
    }
}
