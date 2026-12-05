@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('content')

<style>
    .admin-welcome {
        position: relative;
        overflow: hidden;
        padding: 30px;
        margin-bottom: 27px;
        border-radius: 15px;
        color: white;
        background: linear-gradient(120deg, #183B66, #3478C8);
    }

    .admin-welcome h2 {
        font-family: 'Poppins', sans-serif;
        font-size: 23px;
        margin-bottom: 9px;
    }

    .admin-welcome p {
        max-width: 570px;
        color: #EAF2FB;
        font-size: 13px;
        line-height: 1.8;
    }

    .admin-section-title {
        margin-bottom: 15px;
        color: #183B66;
        font-family: 'Poppins', sans-serif;
        font-size: 16px;
    }

    .admin-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 29px;
    }

    .admin-stat-card {
        padding: 20px;
        background: white;
        border: 1px solid #E5EAF1;
        border-radius: 12px;
    }

    .admin-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 17px;
    }

    .admin-stat-icon {
        display: grid;
        place-items: center;
        width: 39px;
        height: 39px;
        border-radius: 10px;
        background: #EAF2FB;
        color: #3478C8;
        font-size: 19px;
    }

    .admin-stat-label {
        color: #718096;
        font-size: 11px;
    }

    .admin-stat-number {
        color: #183B66;
        font-family: 'Poppins', sans-serif;
        font-size: 25px;
        font-weight: 700;
    }

    .admin-stat-description {
        margin-top: 4px;
        color: #8793A3;
        font-size: 10px;
    }

    .admin-menu-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .admin-menu-card {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 20px;
        border: 1px solid #E5EAF1;
        border-radius: 12px;
        background: white;
        color: #202B3C;
        text-decoration: none;
        transition: .2s;
    }

    a.admin-menu-card:hover {
        border-color: #3478C8;
        transform: translateY(-2px);
        box-shadow: 0 7px 18px rgba(24,59,102,.06);
    }

    .admin-menu-icon {
        display: grid;
        place-items: center;
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #EAF2FB;
        color: #3478C8;
        font-size: 20px;
    }

    .admin-menu-card h3 {
        margin-bottom: 6px;
        color: #183B66;
        font-family: 'Poppins', sans-serif;
        font-size: 13px;
    }

    .admin-menu-card p {
        color: #718096;
        font-size: 11px;
        line-height: 1.7;
    }

    .admin-menu-status {
        display: inline-block;
        margin-top: 10px;
        padding: 5px 9px;
        border-radius: 20px;
        background: #E8F7EE;
        color: #237A47;
        font-size: 10px;
    }

    .admin-menu-status.pending {
        background: #F1F4F8;
        color: #718096;
    }

    .admin-section {
        margin-bottom: 28px;
    }

    @media (max-width: 1050px) {
        .admin-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .admin-welcome {
            padding: 23px;
        }

        .admin-welcome h2 {
            font-size: 19px;
        }

        .admin-menu-grid {
            grid-template-columns: 1fr;
        }

        .admin-stat-card {
            padding: 15px;
        }

        .admin-stat-number {
            font-size: 22px;
        }
    }
</style>

<div class="admin-welcome">
    <h2>Selamat datang, {{ auth()->user()->name }}!</h2>
    <p>
        Selamat bekerja di PresensiQ. Melalui dashboard ini,
        Anda dapat mengelola data mahasiswa, pengelola,
        praktikum, serta penyelenggaraan kegiatan praktikum.
    </p>
</div>

<div class="admin-section">
    <h2 class="admin-section-title">Ringkasan Sistem</h2>

    <div class="admin-stats">
        <div class="admin-stat-card">
            <div class="admin-stat-top">
                <span class="admin-stat-label">Total Mahasiswa</span>
                <span class="admin-stat-icon">♙</span>
            </div>
            <div class="admin-stat-number">{{ number_format($stats['students']) }}</div>
            <div class="admin-stat-description">Data mahasiswa terdaftar</div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-top">
                <span class="admin-stat-label">Total Pengelola</span>
                <span class="admin-stat-icon">♧</span>
            </div>
            <div class="admin-stat-number">{{ number_format($stats['pengelola']) }}</div>
            <div class="admin-stat-description">Dosen dan asisten laboratorium</div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-top">
                <span class="admin-stat-label">Mata Praktikum</span>
                <span class="admin-stat-icon">▤</span>
            </div>
            <div class="admin-stat-number">{{ number_format($stats['practicums']) }}</div>
            <div class="admin-stat-description">Praktikum yang terdaftar</div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-top">
                <span class="admin-stat-label">Kelas Praktikum</span>
                <span class="admin-stat-icon">▦</span>
            </div>
            <div class="admin-stat-number">{{ number_format($stats['classes']) }}</div>
            <div class="admin-stat-description">Kelas yang telah dibuat</div>
        </div>
    </div>
</div>

<div class="admin-section">
    <h2 class="admin-section-title">Menu Pengelolaan</h2>

    <div class="admin-menu-grid">

        <a href="{{ route('admin.students.index') }}" class="admin-menu-card">
            <div class="admin-menu-icon">♙</div>
            <div>
                <h3>Data Mahasiswa</h3>
                <p>Kelola identitas, informasi, serta status akun mahasiswa.</p>
                <span class="admin-menu-status">Buka Pengelolaan</span>
            </div>
        </a>

        <div class="admin-menu-card">
            <div class="admin-menu-icon">▣</div>
            <div>
                <h3>Nomor Seri</h3>
                <p>Pantau penerbitan nomor seri mahasiswa yang dikelola sistem.</p>
                <span class="admin-menu-status pending">Modul belum tersedia</span>
            </div>
        </div>

        <div class="admin-menu-card">
            <div class="admin-menu-icon">♧</div>
            <div>
                <h3>Data Pengelola</h3>
                <p>Kelola data dosen dan asisten laboratorium.</p>
                <span class="admin-menu-status pending">Modul belum tersedia</span>
            </div>
        </div>

        <div class="admin-menu-card">
            <div class="admin-menu-icon">▤</div>
            <div>
                <h3>Data Praktikum</h3>
                <p>Kelola mata praktikum yang diselenggarakan.</p>
                <span class="admin-menu-status pending">Modul belum tersedia</span>
            </div>
        </div>

        <div class="admin-menu-card">
            <div class="admin-menu-icon">▦</div>
            <div>
                <h3>Periode Akademik</h3>
                <p>Atur semester dan tahun akademik praktikum.</p>
                <span class="admin-menu-status pending">Modul belum tersedia</span>
            </div>
        </div>

        <div class="admin-menu-card">
            <div class="admin-menu-icon">▥</div>
            <div>
                <h3>Kelas Praktikum</h3>
                <p>Buat kelas dan tetapkan mahasiswa serta pengelolanya.</p>
                <span class="admin-menu-status pending">Modul belum tersedia</span>
            </div>
        </div>

        <div class="admin-menu-card">
            <div class="admin-menu-icon">⚙</div>
            <div>
                <h3>Pengaturan Akademik</h3>
                <p>Atur ketentuan nilai kelulusan praktikum.</p>
                <span class="admin-menu-status pending">Modul belum tersedia</span>
            </div>
        </div>

    </div>
</div>

@endsection