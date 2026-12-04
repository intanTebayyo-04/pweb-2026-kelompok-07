
@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('content')

<style>
    .welcome-card {
        padding: 28px;
        border-radius: 14px;
        background: linear-gradient(120deg, #183B66, #3478C8);
        color: white;
        margin-bottom: 28px;
    }

    .welcome-card h2 {
        font-family: 'Poppins', sans-serif;
        font-size: 22px;
        margin-bottom: 8px;
    }

    .welcome-card p {
        font-size: 13px;
        line-height: 1.7;
        color: #EAF2FB;
    }

    .section-title {
        font-family: 'Poppins', sans-serif;
        font-size: 16px;
        color: #183B66;
        margin-bottom: 16px;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .menu-card {
        display: block;
        padding: 22px;
        background: white;
        border: 1px solid #E5EAF1;
        border-radius: 12px;
        text-decoration: none;
        color: #202B3C;
        transition: 0.2s;
    }

    .menu-card:hover {
        border-color: #3478C8;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(24, 59, 102, 0.07);
    }

    .menu-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EAF2FB;
        border-radius: 10px;
        color: #3478C8;
        font-size: 20px;
        margin-bottom: 15px;
    }

    .menu-card h3 {
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        margin-bottom: 7px;
        color: #183B66;
    }

    .menu-card p {
        font-size: 12px;
        color: #718096;
        line-height: 1.6;
    }

    .module-status {
        display: inline-block;
        margin-top: 13px;
        padding: 5px 9px;
        border-radius: 20px;
        background: #F1F4F8;
        color: #64748B;
        font-size: 10px;
    }

    @media (max-width: 600px) {
        .menu-grid {
            grid-template-columns: 1fr;
        }

        .welcome-card {
            padding: 22px;
        }
    }
</style>

<div class="welcome-card">
    <h2>Selamat datang, {{ auth()->user()->name }}!</h2>
    <p>
        Anda masuk sebagai Admin PresensiQ. Kelola data mahasiswa,
        nomor seri, kelas praktikum, dan penugasan pengelola
        melalui sistem ini.
    </p>
</div>

<h2 class="section-title">Menu Pengelolaan</h2>

<div class="menu-grid">

    <div class="menu-card">
        <div class="menu-icon">♙</div>
        <h3>Data Mahasiswa</h3>
        <p>Mengelola identitas dan informasi mahasiswa yang terdaftar.</p>
        <span class="module-status">Modul berikutnya</span>
    </div>

    <div class="menu-card">
        <div class="menu-icon">▣</div>
        <h3>Nomor Seri</h3>
        <p>Menerbitkan dan mengelola nomor seri mahasiswa secara global.</p>
        <span class="module-status">Modul berikutnya</span>
    </div>

    <div class="menu-card">
        <div class="menu-icon">▦</div>
        <h3>Kelas Praktikum</h3>
        <p>Membuat kelas dan menetapkan mahasiswa ke kelas praktikum.</p>
        <span class="module-status">Modul berikutnya</span>
    </div>

    <div class="menu-card">
        <div class="menu-icon">♧</div>
        <h3>Data Pengelola</h3>
        <p>Mengelola dosen dan asisten laboratorium sebagai pengelola.</p>
        <span class="module-status">Modul berikutnya</span>
    </div>

</div>

@endsection
