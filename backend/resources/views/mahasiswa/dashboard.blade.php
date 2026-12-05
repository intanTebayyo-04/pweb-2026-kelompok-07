@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('page-title', 'Dashboard Mahasiswa')

@section('content')
<style>
    .welcome-card {
        background: linear-gradient(135deg, #183B66, #3478C8);
        color: white;
        padding: 28px;
        border-radius: 14px;
        margin-bottom: 24px;
    }

    .welcome-card h2 {
        margin: 0 0 8px;
        font-size: 23px;
    }

    .welcome-card p {
        margin: 0;
        color: #EAF2FB;
    }

    .section-title {
        color: #202B3C;
        font-size: 18px;
        margin-bottom: 16px;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 18px;
    }

    .menu-card {
        display: block;
        text-decoration: none;
        background: #FFFFFF;
        border: 1px solid #E5EAF1;
        border-radius: 12px;
        padding: 22px;
    }

    .menu-card h3 {
        color: #183B66;
        font-size: 16px;
        margin: 0 0 9px;
    }

    .menu-card p {
        color: #64748B;
        font-size: 13px;
        line-height: 1.6;
        margin: 0 0 15px;
    }

    .menu-status {
        display: inline-block;
        background: #EAF2FB;
        color: #3478C8;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }
</style>

<div class="welcome-card">
    <h2>Selamat Datang, {{ Auth::user()->name }}!</h2>
    <p>Selamat datang di PresensiQ. Pantau informasi kelas, jadwal, presensi, dan nilai praktikum Anda.</p>
</div>

<h3 class="section-title">Menu Mahasiswa</h3>

<div class="menu-grid">
    <div class="menu-card">
        <h3>Kelas Praktikum</h3>
        <p>Lihat kelas praktikum yang telah ditetapkan oleh Admin.</p>
        <span class="menu-status">Modul berikutnya</span>
    </div>

    <div class="menu-card">
        <h3>Jadwal Pertemuan</h3>
        <p>Lihat jadwal pertemuan praktikum sesuai kelas Anda.</p>
        <span class="menu-status">Modul berikutnya</span>
    </div>

    <a href="{{ route('mahasiswa.attendances.index') }}" class="menu-card">
        <h3>Riwayat Presensi</h3>
        <p>Pantau catatan kehadiran Anda pada setiap pertemuan praktikum.</p>
        <span class="menu-status">Buka Modul &rarr;</span>
    </a>

    <div class="menu-card">
        <h3>Nilai Praktikum</h3>
        <p>Lihat hasil penilaian praktikum yang diberikan oleh Pengelola.</p>
        <span class="menu-status">Modul berikutnya</span>
    </div>
</div>
@endsection
