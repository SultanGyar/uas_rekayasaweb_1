<?php

namespace Tests\Feature;

use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\Pasien;
use App\Models\Poli;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KlinikQTest extends TestCase
{
    use RefreshDatabase;

    private function buatAdmin(): User
    {
        return User::create([
            'name' => 'Admin Uji',
            'email' => 'admin.uji@klinikq.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
    }

    private function buatPasien(string $email = 'pasien.uji@klinikq.test', string $nik = '3674011005950099'): array
    {
        $user = User::create([
            'name' => 'Pasien Uji',
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => 'pasien',
        ]);

        $pasien = Pasien::create([
            'user_id' => $user->id,
            'nik' => $nik,
            'nama_lengkap' => 'Pasien Uji',
            'tanggal_lahir' => '1995-05-10',
            'jenis_kelamin' => 'L',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Uji Coba No. 1',
        ]);

        return [$user, $pasien];
    }

    private function buatJadwal(int $kuotaHarian = 5): array
    {
        $poli = Poli::create([
            'kode_poli' => 'POLI-TEST',
            'nama_poli' => 'Poli Umum Uji',
            'deskripsi' => 'Deskripsi poli uji',
        ]);

        $dokter = Dokter::create([
            'poli_id' => $poli->id,
            'nama_dokter' => 'dr. Uji Coba',
            'spesialisasi' => 'Dokter Umum',
            'no_str' => 'STR-UJI-' . rand(1000, 9999),
            'kuota_harian' => $kuotaHarian,
        ]);

        $jadwal1 = JadwalDokter::create([
            'dokter_id' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '08:00',
            'jam_selesai' => '10:00',
            'is_aktif' => true,
        ]);

        $jadwal2 = JadwalDokter::create([
            'dokter_id' => $dokter->id,
            'hari' => 'Senin',
            'jam_mulai' => '10:30',
            'jam_selesai' => '12:30',
            'is_aktif' => true,
        ]);

        return [$poli, $dokter, $jadwal1, $jadwal2];
    }

    public function test_login_dan_redirect_sesuai_role(): void
    {
        $admin = $this->buatAdmin();
        [$pasienUser] = $this->buatPasien();

        $resAdmin = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password123',
        ]);
        $resAdmin->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');

        $resPasien = $this->post('/login', [
            'email' => $pasienUser->email,
            'password' => 'password123',
        ]);
        $resPasien->assertRedirect(route('pasien.dashboard'));
    }

    public function test_otorisasi_role_menolak_pasien_ke_halaman_admin(): void
    {
        [$pasienUser] = $this->buatPasien();

        $response = $this->actingAs($pasienUser)->get('/admin/poli');
        $response->assertStatus(403);
    }

    public function test_crud_poli_oleh_admin(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->post('/admin/poli', [
                'kode_poli' => 'POLI-SAR',
                'nama_poli' => 'Poli Saraf',
                'deskripsi' => 'Pelayanan saraf',
            ])
            ->assertRedirect(route('admin.poli.index'));

        $this->assertDatabaseHas('poli', ['kode_poli' => 'POLI-SAR']);

        $poli = Poli::where('kode_poli', 'POLI-SAR')->first();

        $this->actingAs($admin)
            ->put("/admin/poli/{$poli->id}", [
                'kode_poli' => 'POLI-SAR',
                'nama_poli' => 'Poli Saraf Terpadu',
                'deskripsi' => 'Update deskripsi',
            ])
            ->assertRedirect(route('admin.poli.index'));

        $this->assertDatabaseHas('poli', ['nama_poli' => 'Poli Saraf Terpadu']);

        $this->actingAs($admin)
            ->delete("/admin/poli/{$poli->id}")
            ->assertRedirect(route('admin.poli.index'));

        $this->assertDatabaseMissing('poli', ['id' => $poli->id]);
    }

    public function test_api_reservasi_dengan_sanctum_token(): void
    {
        [$pasienUser] = $this->buatPasien();
        [, , $jadwal1] = $this->buatJadwal();

        $this->getJson('/api/v1/reservasi')->assertStatus(401);

        $loginRes = $this->postJson('/api/v1/login', [
            'email' => $pasienUser->email,
            'password' => 'password123',
        ]);
        $loginRes->assertStatus(200)->assertJsonPath('success', true);
        $token = $loginRes->json('data.token');

        $createRes = $this->withToken($token)->postJson('/api/v1/reservasi', [
            'jadwal_dokter_id' => $jadwal1->id,
            'tanggal_kunjungan' => now()->addDays(2)->toDateString(),
            'keluhan' => 'Demam tinggi',
        ]);
        $createRes->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'menunggu');

        $listRes = $this->withToken($token)->getJson('/api/v1/reservasi');
        $listRes->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data.items');
    }

    public function test_aturan_bisnis_slot_ganda_kuota_harian_dan_transisi_status(): void
    {
        $admin = $this->buatAdmin();
        [$pasienUser1] = $this->buatPasien('p1@klinikq.test', '3674011005950011');
        [$pasienUser2] = $this->buatPasien('p2@klinikq.test', '3674011005950012');
        [, , $jadwal1, $jadwal2] = $this->buatJadwal(1);

        $tanggal = now()->addDays(3)->toDateString();

        $this->actingAs($pasienUser1)->post('/pasien/reservasi', [
            'jadwal_dokter_id' => $jadwal1->id,
            'tanggal_kunjungan' => $tanggal,
            'keluhan' => 'Keluhan pertama',
        ])->assertRedirect(route('pasien.reservasi.index'));

        $this->actingAs($pasienUser2)->post('/pasien/reservasi', [
            'jadwal_dokter_id' => $jadwal1->id,
            'tanggal_kunjungan' => $tanggal,
            'keluhan' => 'Coba slot ganda',
        ])->assertSessionHasErrors('jadwal_dokter_id');

        $this->actingAs($pasienUser2)->post('/pasien/reservasi', [
            'jadwal_dokter_id' => $jadwal2->id,
            'tanggal_kunjungan' => $tanggal,
            'keluhan' => 'Coba melebihi kuota harian dokter',
        ])->assertSessionHasErrors('tanggal_kunjungan');

        $reservasi = Reservasi::first();

        $this->actingAs($admin)->patch("/admin/reservasi/{$reservasi->id}/status", [
            'status' => 'selesai',
        ])->assertSessionHasErrors('status');

        $this->actingAs($admin)->patch("/admin/reservasi/{$reservasi->id}/status", [
            'status' => 'dikonfirmasi',
        ])->assertSessionHasNoErrors();

        $this->assertEquals('dikonfirmasi', $reservasi->fresh()->status);

        $this->actingAs($admin)->patch("/admin/reservasi/{$reservasi->id}/status", [
            'status' => 'selesai',
        ])->assertSessionHasNoErrors();

        $this->assertEquals('selesai', $reservasi->fresh()->status);
    }

    public function test_upload_dan_unduh_privat_surat_rujukan(): void
    {
        Storage::fake('local');
        [$pasienUser1] = $this->buatPasien('u1@klinikq.test', '3674011005950021');
        [$pasienUser2] = $this->buatPasien('u2@klinikq.test', '3674011005950022');
        [, , $jadwal1] = $this->buatJadwal();

        $file = UploadedFile::fake()->create('rujukan.pdf', 200, 'application/pdf');

        $this->actingAs($pasienUser1)->post('/pasien/reservasi', [
            'jadwal_dokter_id' => $jadwal1->id,
            'tanggal_kunjungan' => now()->addDays(4)->toDateString(),
            'keluhan' => 'Butuh rujukan',
            'surat_rujukan' => $file,
        ])->assertRedirect(route('pasien.reservasi.index'));

        $reservasi = Reservasi::first();
        $this->assertNotNull($reservasi->surat_rujukan);
        Storage::disk('local')->assertExists($reservasi->surat_rujukan);

        $this->actingAs($pasienUser2)
            ->get(route('reservasi.rujukan.download', $reservasi))
            ->assertStatus(403);

        $this->actingAs($pasienUser1)
            ->get(route('reservasi.rujukan.download', $reservasi))
            ->assertStatus(200);
    }
}
