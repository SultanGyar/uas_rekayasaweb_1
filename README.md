# KlinikQ – Reservasi Poliklinik

- **Tema (Digit NIM 1):** KlinikQ – Reservasi Poliklinik
- **Nama Proyek:** `uas_rekayasaweb'
- **Framework:** Laravel 13 + Laravel Sanctum

## Daftar Fitur

1. **Basis Data & Eloquent ORM:** 6 tabel (`users`, `poli`, `dokter`, `jadwal_dokter`, `pasien`, `reservasi`) dengan relasi `hasOne`, `hasMany`, `belongsTo`, dan `hasManyThrough`, serta *eager loading*. ERD tersedia di `docs/ERD KlinikQ.png`.
2. **Autentikasi & Otorisasi Multi-Role:** Registrasi pasien (otomatis membuat profil `pasien`), login dengan *rate limiting*, logout, pemisahan akses role (`admin` dan `pasien`) via `RoleMiddleware` dan `ReservasiPolicy`.
3. **CRUD & Modul Inti:**
   - Manajemen Poli, Dokter, Jadwal Dokter, dan Reservasi (Admin).
   - Pembuatan, perubahan keluhan/rujukan, dan pembatalan reservasi (Pasien).
   - Upload berkas `surat_rujukan` (PDF/JPG, maks. 2 MB) ke disk privat (`local`) dengan penghapusan berkas lama otomatis dan kontrol akses unduh.
4. **Aturan Bisnis Khusus (berbasis `DB::transaction`):**
   - Satu slot jadwal dokter pada tanggal yang sama tidak boleh dipesan ganda.
   - Kuota pasien harian per dokter dibatasi sesuai `kuota_harian`.
   - Status reservasi berjalan berurutan: `menunggu` -> `dikonfirmasi` -> `selesai` / `batal`.
5. **RESTful API v1 & Integrasi:** Endpoint `/api/v1/*` berautentikasi Sanctum dengan `API Resource`, terintegrasi pada Dashboard Admin via `fetch()`, serta koleksi Postman di `docs/KlinikQ_API test.json`.

## Akun Uji

| Role | Email | Kata Sandi |
| --- | --- | --- |
| Admin | `admin@klinikq.test` | `password123` |
| Admin 2 | `petugas@klinikq.test` | `password123` |
| Pasien | `budi@klinikq.test` | `password123` |
| Pasien 2 | `siti@klinikq.test` | `password123` |

## Langkah Instalasi Lokal

1. Masuk ke folder proyek dan pasang dependensi:
   composer install
   
2. Salin file `.env` jika belum ada, lalu buat application key:
   cp .env.example .env
   php artisan key:generate
   
3. Jalankan migrasi dan seeder:
   php artisan migrate:fresh --seed
   
4. Jalankan server lokal:
   php artisan serve

5. Jalankan pengujian otomatis:
   php artisan test

## Konfigurasi & Simulasi Deployment 

File `.env.production.example` disediakan sebagai acuan konfigurasi produksi (`APP_ENV=production`, `APP_DEBUG=false`). Sebelum rilis ke server/VPS:

```bash
composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
```
