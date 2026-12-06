@extends('layouts.app')

@section('title', 'Edit Kelas Praktikum')
@section('page-title', 'Kelas Praktikum')

@section('content')
@include('admin.classes._styles')

<div class="page-header">
    <div>
        <h2 style="color:#183B66; font-size:20px; margin:0;">Edit Kelas {{ $practicumClass->class_code }}</h2>
        <p class="page-description">Ubah kode kelas, dosen, atau asisten pengampu.</p>
    </div>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('admin.classes.update', $practicumClass) }}">
        @csrf
        @method('PUT')
        @include('admin.classes._form')

        <div class="form-actions">
            <button type="submit" class="primary-btn">Simpan perubahan</button>
            <a href="{{ route('admin.classes.show', $practicumClass) }}" class="secondary-btn">Batal</a>
        </div>
    </form>
</div>
@endsection
