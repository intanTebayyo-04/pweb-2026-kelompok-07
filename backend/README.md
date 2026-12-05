# PresensiQ

PresensiQ adalah aplikasi berbasis web untuk mendukung pengelolaan kegiatan praktikum, khususnya pengelolaan data mahasiswa, kelas praktikum, pertemuan, dan presensi.

## Teknologi

- PHP
- Laravel
- Laravel Blade
- HTML, CSS, dan JavaScript
- MySQL
- Git dan GitHub

## Struktur Aplikasi

Aplikasi dikembangkan menggunakan Laravel dengan pendekatan monolithic. Antarmuka pengguna dan logika aplikasi berada dalam satu proyek Laravel.

Beberapa direktori utama:

- `app/Http/Controllers` — mengelola permintaan dan proses aplikasi.
- `app/Http/Middleware` — mengatur autentikasi dan pembatasan hak akses.
- `app/Models` — merepresentasikan data dan relasi database.
- `app/Services` — menyimpan layanan atau logika bisnis.
- `database/migrations` — mengelola struktur database.
- `resources/views` — menyimpan tampilan Laravel Blade.
- `routes` — mendefinisikan rute aplikasi.
- `tests` — menyimpan pengujian aplikasi.

## Peran Pengguna

PresensiQ memiliki tiga peran utama:

- **Admin:** Mengelola data inti sistem, identitas mahasiswa, nomor seri, serta penetapan kelas dan pengelola.
- **Pengelola:** Menjalankan pengelolaan kegiatan praktikum sesuai kewenangannya.
- **Mahasiswa:** Mengakses layanan praktikum sesuai hak akses yang diberikan.

## Persyaratan

Pastikan perangkat telah memiliki:

- PHP dan ekstensi yang dibutuhkan Laravel.
- Composer.
- MySQL.
- Git.

## Instalasi dan Menjalankan Aplikasi

1. Clone repository:

   ```bash
   git clone <URL_REPOSITORY>
   ```

2. Masuk ke direktori backend:

   ```bash
   cd backend
   ```

3. Instal dependensi:

   ```bash
   composer install
   ```

4. Salin file konfigurasi lingkungan:

   ```bash
   copy .env.example .env
   ```

5. Buat application key:

   ```bash
   php artisan key:generate
   ```

6. Sesuaikan konfigurasi database MySQL pada file `.env`.

7. Jalankan migrasi database:

   ```bash
   php artisan migrate
   ```

8. Jalankan server pengembangan:

   ```bash
   php artisan serve
   ```

9. Buka alamat berikut pada browser:

   ```text
   http://127.0.0.1:8000
   ```

## Pengujian

Jalankan pengujian menggunakan:

```bash
php artisan test
```

## Pengembangan Kelompok

Proyek ini dikembangkan secara kolaboratif menggunakan Git dan GitHub. Setiap anggota bertanggung jawab terhadap modul yang telah dibagikan dan melakukan integrasi melalui repository kelompok.
