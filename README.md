# PresensiQ — Sistem Informasi Presensi Praktikum

PresensiQ merupakan aplikasi berbasis web yang dikembangkan untuk membantu pengelolaan kegiatan praktikum, mulai dari pengelolaan data mahasiswa hingga pencatatan kehadiran praktikum.

## Teknologi yang Digunakan

- **Bahasa pemrograman:** PHP
- **Framework:** Laravel
- **Frontend:** Laravel Blade, HTML, CSS, JavaScript
- **Database:** MySQL
- **Version Control:** Git dan GitHub

PresensiQ dikembangkan menggunakan satu proyek Laravel yang mencakup antarmuka pengguna dan logika aplikasi. Proyek ini tidak menggunakan Flutter.

## Peran Pengguna

1. **Admin:** Mengelola data inti sistem, mahasiswa, nomor seri, kelas praktikum, dan penetapan pengelola.
2. **Pengelola:** Mengelola kegiatan praktikum sesuai kewenangannya.
3. **Mahasiswa:** Mengakses layanan praktikum sesuai hak akses yang diberikan.

## Struktur Repository

```text
pweb-2026-kelompok-07/
├── backend/
│   ├── app/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   ├── tests/
│   ├── composer.json
│   └── README.md
├── docs/
└── README.md
```

## Menjalankan Aplikasi

1. Clone repository:

   ```bash
   git clone https://github.com/intanTebayyo-04/pweb-2026-kelompok-07.git
   ```

2. Masuk ke direktori aplikasi:

   ```bash
   cd pweb-2026-kelompok-07/backend
   ```

3. Instal dependensi Laravel:

   ```bash
   composer install
   ```

4. Salin konfigurasi:

   ```bash
   copy .env.example .env
   ```

5. Buat application key:

   ```bash
   php artisan key:generate
   ```

6. Atur koneksi MySQL pada file `.env`.

7. Jalankan migrasi:

   ```bash
   php artisan migrate
   ```

8. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

9. Buka `http://127.0.0.1:8000` melalui browser.

## Pengujian

```bash
php artisan test
```

## Identitas Kelompok

**Kelompok 7 — Pemrograman Web**

- Intan — D121241086
- Muhammad Alif Naufal Fatin — D121241097
- Muhammad Unggul Putra Ribie — D121241005
- Muhammad Fajar Rezki Ramadhan — D121241011
- Anisah Raihanah Amar — D121241104
- Yitro Ramba Bandaso -D121241010
- Muhammad Fadhil Razak — D121241060

## Kolaborasi

Pengembangan dilakukan secara berkelompok menggunakan Git dan GitHub. Setiap anggota bertanggung jawab terhadap modul yang telah dibagikan dan melakukan integrasi ke dalam aplikasi utama PresensiQ.
