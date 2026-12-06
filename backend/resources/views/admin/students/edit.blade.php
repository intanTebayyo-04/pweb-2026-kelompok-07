@extends('layouts.app')

@section('title', 'Edit Mahasiswa')
@section('page-title', 'Edit Mahasiswa')

@section('content')

<style>
    .form-card {
        background: #FFFFFF;
        padding: 28px;
        border-radius: 12px;
        max-width: 750px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        margin-bottom: 7px;
        font-weight: 600;
        color: #202B3C;
    }

    .form-group input {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #D5DCE5;
        border-radius: 7px;
        font-size: 14px;
        box-sizing: border-box;
    }

    .form-group input:focus {
        outline: none;
        border-color: #3478C8;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 24px;
    }

    .btn-primary {
        background: #3478C8;
        color: white;
        border: none;
        padding: 11px 20px;
        border-radius: 7px;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-secondary {
        background: #EAF2FB;
        color: #183B66;
        padding: 11px 20px;
        border-radius: 7px;
        text-decoration: none;
    }

    .error-message {
        color: #DC2626;
        font-size: 13px;
        margin-top: 5px;
    }
</style>

<div class="form-card">

    <h2>Ubah Data Mahasiswa</h2>
    <p>Perbarui informasi identitas dan akun mahasiswa.</p>

    @if ($errors->any())
        <div style="background:#FEE2E2; color:#991B1B; padding:12px; border-radius:7px; margin-bottom:18px;">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>NIM</label>
            <input
                type="text"
                name="nim"
                value="{{ old('nim', $student->nim) }}"
                required
            >
            @error('nim')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input
                type="text"
                name="full_name"
                value="{{ old('full_name', $student->full_name) }}"
                required
            >
            @error('full_name')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Program Studi</label>
            <input
                type="text"
                name="program_studi"
                value="{{ old('program_studi', $student->program_studi) }}"
                required
            >
            @error('program_studi')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Email Akun</label>
            <input
                type="email"
                name="email"
                value="{{ old('email', $student->user?->email) }}"
                required
            >
            @error('email')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.students.index') }}" class="btn-secondary">
                Batal
            </a>
        </div>

    </form>
</div>

@endsection