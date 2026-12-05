# PANDUAN PENGEMBANGAN FRONTEND PRESENSIQ

## 1. Teknologi
- Laravel
- PHP
- Blade Template
- MySQL
- CSS
- JavaScript

Frontend PresensiQ menggunakan Laravel Blade, bukan Flutter.

## 2. Layout Utama
Gunakan layout berikut pada setiap halaman:
@extends('layouts.app')

Konten halaman ditulis dalam:
@section('content')
    ...
@endsection

Judul browser:
@section('title', 'Judul Halaman')

Judul pada topbar:
@section('page-title', 'Judul Halaman')

## 3. Komponen UI Bersama

Gunakan komponen yang tersedia berikut:

### Header halaman
<x-ui.page-header title="Judul Halaman" description="Deskripsi halaman" />

### Kartu statistik
<x-ui.stat-card label="Total Data" value="0" />

### Badge status
<x-ui.status-badge status="aktif" />

### Notifikasi
<x-ui.alert />

### Kondisi data kosong
<x-ui.empty-state />

### Tombol
<x-ui.button>Tambah Data</x-ui.button>

### Styling
Styling komponen sudah dimuat otomatis melalui layout utama.

## 4. Struktur Halaman

resources/views/
├── layouts/
│   └── app.blade.php
├── components/
│   └── ui/
│       ├── page-header.blade.php
│       ├── stat-card.blade.php
│       ├── status-badge.blade.php
│       ├── alert.blade.php
│       ├── empty-state.blade.php
│       ├── button.blade.php
│       └── styles.blade.php
├── admin/
├── pengelola/
└── mahasiswa/

## 5. Aturan Pengembangan
1. Jangan mengubah layout utama tanpa koordinasi.
2. Gunakan komponen UI bersama agar tampilan konsisten.
3. Jangan membuat layout sidebar baru.
4. Gunakan nama route sesuai modul dan role.
5. Gunakan controller untuk mengambil data dari database.
6. Jangan menghapus data mahasiswa secara permanen.
7. Perubahan kode harus melalui Git dan commit sesuai modul.

## 6. Desain
- Navy: #183B66
- Primary: #3478C8
- Light Blue: #EAF2FB
- Background: #F7F9FC
- Text: #202B3C
- Font heading: Poppins
- Font isi: Inter

## 7. Role
- Admin: mengelola data inti dan konfigurasi akademik.
- Pengelola: mengelola kelas, pertemuan, presensi, dan penilaian.
- Mahasiswa: melihat informasi kelas, presensi, dan hasil penilaian.
