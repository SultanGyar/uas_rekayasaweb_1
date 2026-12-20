<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\Pasien;
use App\Models\Poli;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin KlinikQ',
            'email' => 'admin@klinikq.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Petugas Pendaftaran',
            'email' => 'petugas@klinikq.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $dataPasien = [
            ['Budi Santoso', 'budi@klinikq.test', '3674011005950001', '1995-05-10', 'L', '081234567801', 'Jl. Puspitek No. 12, Serpong'],
            ['Siti Aminah', 'siti@klinikq.test', '3674012208980002', '1998-08-22', 'P', '081234567802', 'Jl. Raya Pamulang No. 45, Tangerang Selatan'],
            ['Andi Wijaya', 'andi@klinikq.test', '3674011503920003', '1992-03-15', 'L', '081234567803', 'Jl. Siliwangi No. 8, Pamulang'],
            ['Dewi Lestari', 'dewi@klinikq.test', '3674010411960004', '1996-11-04', 'P', '081234567804', 'Jl. Pajajaran No. 19, Ciputat'],
            ['Rizky Pratama', 'rizky@klinikq.test', '3674013001000005', '2000-01-30', 'L', '081234567805', 'Jl. Victor No. 3, Serpong'],
        ];

        $pasienList = [];
        foreach ($dataPasien as $item) {
            $user = User::create([
                'name' => $item[0],
                'email' => $item[1],
                'password' => Hash::make('password123'),
                'role' => 'pasien',
            ]);

            $pasienList[] = Pasien::create([
                'user_id' => $user->id,
                'nik' => $item[2],
                'nama_lengkap' => $item[0],
                'tanggal_lahir' => $item[3],
                'jenis_kelamin' => $item[4],
                'no_hp' => $item[5],
                'alamat' => $item[6],
            ]);
        }

        $poliList = [
            Poli::create(['kode_poli' => 'POLI-UMM', 'nama_poli' => 'Poli Umum', 'deskripsi' => 'Pelayanan pemeriksaan kesehatan umum dan konsultasi dasar.']),
            Poli::create(['kode_poli' => 'POLI-GIG', 'nama_poli' => 'Poli Gigi', 'deskripsi' => 'Pemeriksaan, pembersihan karang gigi, dan perawatan gigi.']),
            Poli::create(['kode_poli' => 'POLI-ANK', 'nama_poli' => 'Poli Anak', 'deskripsi' => 'Konsultasi tumbuh kembang dan kesehatan anak.']),
            Poli::create(['kode_poli' => 'POLI-KDG', 'nama_poli' => 'Poli Kandungan', 'deskripsi' => 'Pemeriksaan kehamilan dan kesehatan ibu.']),
            Poli::create(['kode_poli' => 'POLI-MAT', 'nama_poli' => 'Poli Mata', 'deskripsi' => 'Pemeriksaan ketajaman penglihatan dan gangguan mata.']),
        ];

        $dokterList = [
            Dokter::create(['poli_id' => $poliList[0]->id, 'nama_dokter' => 'dr. Hendra Kusuma', 'spesialisasi' => 'Dokter Umum', 'no_str' => 'STR-3601-0001', 'kuota_harian' => 15]),
            Dokter::create(['poli_id' => $poliList[0]->id, 'nama_dokter' => 'dr. Ratna Sari', 'spesialisasi' => 'Dokter Umum', 'no_str' => 'STR-3601-0002', 'kuota_harian' => 12]),
            Dokter::create(['poli_id' => $poliList[1]->id, 'nama_dokter' => 'drg. Fajar Nugroho', 'spesialisasi' => 'Kedokteran Gigi', 'no_str' => 'STR-3602-0003', 'kuota_harian' => 8]),
            Dokter::create(['poli_id' => $poliList[2]->id, 'nama_dokter' => 'dr. Maya Putri, Sp.A', 'spesialisasi' => 'Spesialis Anak', 'no_str' => 'STR-3603-0004', 'kuota_harian' => 10]),
            Dokter::create(['poli_id' => $poliList[3]->id, 'nama_dokter' => 'dr. Agung Prabowo, Sp.OG', 'spesialisasi' => 'Spesialis Kandungan', 'no_str' => 'STR-3604-0005', 'kuota_harian' => 10]),
            Dokter::create(['poli_id' => $poliList[4]->id, 'nama_dokter' => 'dr. Nadia Utami, Sp.M', 'spesialisasi' => 'Spesialis Mata', 'no_str' => 'STR-3605-0006', 'kuota_harian' => 8]),
        ];

        $jadwalData = [
            [$dokterList[0]->id, 'Senin', '08:00', '10:00'],
            [$dokterList[0]->id, 'Senin', '10:30', '12:30'],
            [$dokterList[0]->id, 'Rabu', '08:00', '11:00'],
            [$dokterList[1]->id, 'Selasa', '09:00', '12:00'],
            [$dokterList[1]->id, 'Kamis', '13:00', '16:00'],
            [$dokterList[2]->id, 'Senin', '09:00', '12:00'],
            [$dokterList[2]->id, 'Jumat', '13:30', '16:00'],
            [$dokterList[3]->id, 'Selasa', '08:00', '11:00'],
            [$dokterList[3]->id, 'Sabtu', '09:00', '12:00'],
            [$dokterList[4]->id, 'Rabu', '10:00', '13:00'],
            [$dokterList[5]->id, 'Kamis', '08:30', '11:30'],
            [$dokterList[5]->id, 'Jumat', '08:30', '11:30'],
        ];

        $jadwalList = [];
        foreach ($jadwalData as $j) {
            $jadwalList[] = JadwalDokter::create([
                'dokter_id' => $j[0],
                'hari' => $j[1],
                'jam_mulai' => $j[2],
                'jam_selesai' => $j[3],
                'is_aktif' => true,
            ]);
        }

        $statuses = ['menunggu', 'dikonfirmasi', 'selesai', 'batal', 'menunggu', 'dikonfirmasi', 'selesai', 'menunggu', 'dikonfirmasi', 'selesai'];
        $keluhanSample = [
            'Demam dan batuk sejak dua hari lalu.',
            'Sakit gigi geraham kanan bawah.',
            'Kontrol rutin imunisasi anak.',
            'Pemeriksaan kehamilan trimester kedua.',
            'Mata sering terasa perih dan buram.',
            'Pusing dan nyeri tenggorokan.',
            'Pembersihan karang gigi berkala.',
            'Anak mengalami ruam kulit ringan.',
            'Konsultasi hasil cek laboratorium.',
            'Pemeriksaan minus kacamata.',
        ];

        for ($i = 0; $i < 10; $i++) {
            Reservasi::create([
                'kode_reservasi' => 'RSV-2026-' . str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                'pasien_id' => $pasienList[$i % count($pasienList)]->id,
                'jadwal_dokter_id' => $jadwalList[$i % count($jadwalList)]->id,
                'tanggal_kunjungan' => now()->addDays(($i % 5) + 1)->toDateString(),
                'keluhan' => $keluhanSample[$i],
                'status' => $statuses[$i],
                'catatan_admin' => $statuses[$i] === 'dikonfirmasi' ? 'Harap datang 15 menit sebelum jadwal.' : null,
            ]);
        }
    }
}
