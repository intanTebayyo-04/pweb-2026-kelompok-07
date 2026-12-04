@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')
@section('page-title', 'Tambah Mahasiswa')

@section('content')
<style>
    .form-card {
        background: #FFFFFF;
        border: 1px solid #E5EAF1;
        border-radius: 12px;
        padding: 28px;
        max-width: 760px;
    }

    .form-description {
        color: #64748B;
        font-size: 13px;
        margin-bottom: 24px;
        line-height: 1.6;
    }

    .form-group {
        margin-bottom: 19px;
    }

    .form-group label {
        display: block;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-group input {
        width: 100%;
        box-sizing: border-box;
        padding: 12px 13px;
        border: 1px solid #CBD5E1;
        border-radius: 8px;
        outline: none;
        font-size: 13px;
    }

    .form-group input:focus {
        border-color: #3478C8;
        box-shadow: 0 0 0 3px #EAF2FB;
    }

    .form-group small {
        display: block;
        color: #64748B;
        font-size: 11px;
        margin-top: 6px;
    }

    .error-message {
        color: #DC2626;
        font-size: 12px;
        margin-top: 6px;
    }

    .info-box {
        background: #EAF2FB;
        color: #183B66;
        border-radius: 8px;
        padding: 14px;
        font-size: 12px;
        line-height: 1.7;
        margin-bottom: 22px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
        flex-wrap: wrap;
    }

    .submit-btn {
        border: none;
        background: #3478C8;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .submit-btn:hover {
        background: #183B66;
    }

    .cancel-btn {
        background: #F1F5F9;
        color: #475569;
        padding: 12px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }
</style>

<div class="form-card">
    <h2 style="color:#183B66; font-size:20px; margin:0 0 8px;">
        Form Tambah Mahasiswa
    </h2>

    <p class="form-description">
        Masukkan identitas akademik dan informasi akun mahasiswa.
        Sistem akan membuat akun mahasiswa dan menerbitkan nomor seri secara otomatis.
    </p>

    <div class="info-box">
        <strong>Informasi penerbitan nomor seri</strong><br>
        Nomor seri akan dibuat otomatis dengan format
        <strong>PRS-{{ now()->year }}-0001</strong>.
        Angka urut menyesuaikan nomor terakhir yang diterbitkan pada tahun berjalan.
    </div>

    @if ($errors->any())
        <div class="error-message" style="margin-bottom:18px;">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.students.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="nim">Nomor Induk Mahasiswa (NIM)</label>
            <input
                type="text"
                id="nim"
                name="nim"
                value="{{ old('nim') }}"
                placeholder="Masukkan NIM"
                required
            >
            @error('nim')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="full_name">Nama Lengkap</label>
            <input
                type="text"
                id="full_name"
                name="full_name"
                value="{{ old('full_name') }}"
                placeholder="Masukkan nama lengkap"
                required
            >
            @error('full_name')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="program_studi">Program Studi</label>
            <input
                type="text"
                id="program_studi"
                name="program_studi"
                value="{{ old('program_studi') }}"
                placeholder="Masukkan program studi"
                required
            >
            @error('program_studi')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email Mahasiswa</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="contoh@email.com"
                required
            >
            @error('email')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password Akun</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Minimal 8 karakter"
                required
            >
            <small>Password ini digunakan mahasiswa untuk login.</small>
            @error('password')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Masukkan ulang password"
                required
            >
        </div>

        <div class="form-actions">
            <button type="submit" class="submit-btn">
                Simpan Mahasiswa
            </button>

            <a href="{{ route('admin.students.index') }}" class="cancel-btn">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection