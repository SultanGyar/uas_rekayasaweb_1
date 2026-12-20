# KlinikQ – Reservasi Poliklinik

Proyek Ujian Akhir Semester (UAS) Mata Kuliah Rekayasa Web — Program Studi Sistem Informasi S-1, Fakultas Ilmu Komputer, Universitas Pamulang.

- **Tema (Digit NIM 1):** KlinikQ – Reservasi Poliklinik
- **Nama Proyek:** `uas_rekayasaweb_1`
- **Framework:** Laravel 13 + Laravel Sanctum

## Daftar Fitur

1. **Basis Data & Eloquent ORM:** 6 tabel (`users`, `poli`, `dokter`, `jadwal_dokter`, `pasien`, `reservasi`) dengan relasi `hasOne`, `hasMany`, `belongsTo`, dan `hasManyThrough`, serta *eager loading*. ERD tersedia di `docs/erd.png`.
2. **Autentikasi & Otorisasi Multi-Role:** Registrasi pasien (otomatis membuat profil `pasien`), login dengan *rate limiting*, logout, pemisahan akses role (`admin` dan `pasien`) via `RoleMiddleware` dan `ReservasiPolicy`.
3. **CRUD & Modul Inti:**
   - Manajemen Poli, Dokter, Jadwal Dokter, dan Reservasi (Admin).
   - Pembuatan, perubahan keluhan/rujukan, dan pembatalan reservasi (Pasien).
   - Upload berkas `surat_rujukan` (PDF/JPG, maks. 2 MB) ke disk privat (`local`) dengan penghapusan berkas lama otomatis dan kontrol akses unduh.
4. **Aturan Bisnis Khusus (berbasis `DB::transaction`):**
   - Satu slot jadwal dokter pada tanggal yang sama tidak boleh dipesan ganda.
   - Kuota pasien harian per dokter dibatasi sesuai `kuota_harian`.
   - Status reservasi berjalan berurutan: `menunggu` -> `dikonfirmasi` -> `selesai` / `batal`.
5. **RESTful API v1 & Integrasi:** Endpoint `/api/v1/*` berautentikasi Sanctum dengan `API Resource`, terintegrasi pada Dashboard Admin via `fetch()`, serta koleksi Postman di `docs/KlinikQ_Postman_Collection.json`.

## Akun Uji

| Role | Email | Kata Sandi |
| --- | --- | --- |
| Admin | `admin@klinikq.test` | `password123` |
| Admin 2 | `petugas@klinikq.test` | `password123` |
| Pasien | `budi@klinikq.test` | `password123` |
| Pasien 2 | `siti@klinikq.test` | `password123` |

## Langkah Instalasi Lokal

1. Masuk ke folder proyek dan pasang dependensi:
   ```bash
   composer install
   ```
2. Salin file `.env` jika belum ada, lalu buat application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Secara default `.env` menggunakan SQLite agar langsung berjalan. Untuk MySQL/MariaDB di XAMPP/Laragon, ubah `DB_CONNECTION=mysql`, `DB_DATABASE=klinikq`, `DB_USERNAME=root`, dan `DB_PASSWORD=`)*
3. Jalankan migrasi dan seeder:
   ```bash
   php artisan migrate:fresh --seed
   ```
4. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
5. Jalankan pengujian otomatis:
   ```bash
   php artisan test
   ```

## Analisis Keamanan Aplikasi

| Ancaman / Kontrol | Implementasi di Aplikasi | Letak Kode |
| --- | --- | --- |
| **CSRF** | Seluruh form HTML menyertakan direktif `@csrf`; middleware `web` memverifikasi token CSRF pada setiap POST/PUT/PATCH/DELETE. | `resources/views/auth/login.blade.php`, `resources/views/pasien/reservasi/create.blade.php`, `resources/views/layouts/app.blade.php` |
| **XSS (Cross-Site Scripting)** | Output Blade dirender menggunakan kurung kurawal ganda `{{ ... }}` yang otomatis melakukan HTML escaping; rendering tabel API di dashboard menggunakan `textContent` (`escapeHtml`). | `resources/views/reservasi/show.blade.php`, `resources/views/admin/dashboard.blade.php` |
| **SQL Injection** | Seluruh query database menggunakan Eloquent ORM dan *parameter binding* (tanpa string SQL mentah). | `app/Http/Controllers/Admin/PoliController.php`, `app/Services/ReservasiService.php` |
| **Password Hashing** | Kata sandi di-hash menggunakan `Hash::make()` (Bcrypt) dan cast `'hashed'` pada model `User`. | `app/Http/Controllers/AuthController.php`, `app/Models/User.php` |
| **Mass Assignment** | Seluruh model mendefinisikan properti `protected $fillable` secara eksplisit. | `app/Models/User.php`, `app/Models/Poli.php`, `app/Models/Dokter.php`, `app/Models/Reservasi.php` |
| **Brute Force / Rate Limiting** | Pembatasan percobaan login maksimal 5 kali per menit menggunakan `RateLimiter` pada web dan `throttle:5,1` pada API. | `app/Http/Controllers/AuthController.php`, `routes/api.php` |

## Catatan Debugging (Gejala, Penyebab, Perbaikan)

1. **Masalah 1 – Pengujian `ExampleTest` gagal dengan status 302**
   - **Gejala:** Saat menjalankan `php artisan test`, `ExampleTest` mengharapkan status `200` pada route `/`, tetapi menerima `302`.
   - **Penyebab:** Route `/` diarahkan ke halaman `/login` bagi pengunjung yang belum login (`guest`), sehingga menghasilkan redirect `302`.
   - **Perbaikan:** Menyesuaikan assertion pada `tests/Feature/ExampleTest.php` menjadi `assertStatus(302)` dan `assertRedirect(route('login'))`.
2. **Masalah 2 – Potensi N+1 Query pada daftar reservasi**
   - **Gejala:** Menampilkan nama pasien, poli, dan dokter di halaman daftar reservasi berpotensi memicu query berulang per baris.
   - **Penyebab:** Akses relasi `$r->pasien` dan `$r->jadwalDokter->dokter->poli` tanpa *eager loading*.
   - **Perbaikan:** Menambahkan `with(['pasien', 'jadwalDokter.dokter.poli'])` pada `ReservasiController` (web dan API) serta `DashboardController`.
3. **Masalah 3 – Potensi bentrok slot dan kuota saat pemesanan bersamaan**
   - **Gejala:** Dua pasien yang memesan slot yang sama secara bersamaan berisiko lolos validasi jika hanya dicek tanpa penguncian baris.
   - **Penyebab:** Pengecekan kuota dan slot berada di luar transaksi database.
   - **Perbaikan:** Membungkus logika pemesanan dan perubahan status di `app/Services/ReservasiService.php` ke dalam `DB::transaction()` dengan `lockForUpdate()`.

## Konfigurasi & Simulasi Deployment Produksi

File `.env.production.example` disediakan sebagai acuan konfigurasi produksi (`APP_ENV=production`, `APP_DEBUG=false`). Sebelum rilis ke server/VPS:

```bash
composer install --no-dev --optimize-autoloader
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
```
