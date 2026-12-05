@extends('layouts.app')

@section('title', 'Tambah Kelas Praktikum')
@section('page-title', 'Kelas Praktikum')

@section('content')
@include('admin.classes._styles')

<div class="page-header">
    <div>
        <h2 style="color:#183B66; font-size:20px; margin:0;">Tambah Kelas</h2>
        <p class="page-description">Tentukan praktikum, periode, kode kelas, dosen, dan asisten.</p>
    </div>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('admin.classes.store') }}">
        @csrf
        @include('admin.classes._form')

        <div class="form-actions">
            <button type="submit" class="primary-btn">Simpan kelas</button>
            <a href="{{ route('admin.classes.index') }}" class="secondary-btn">Batal</a>
        </div>
    </form>
</div>
@endsection
