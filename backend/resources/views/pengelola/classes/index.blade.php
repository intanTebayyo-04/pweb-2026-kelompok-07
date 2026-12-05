@extends('layouts.app')

@section('title', 'Kelas yang Ditugaskan')

@section('content')
<div class="space-y-6">
    <div>
        <p class="text-sm text-gray-500">PresensiQ / pengelola</p>
        <h1 class="text-2xl font-bold text-gray-800">Kelas yang Ditugaskan</h1>
        <p class="mt-1 text-sm text-gray-500">Lihat kelas praktikum yang menjadi tanggung jawab Anda.</p>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-800">Area Pengembangan Modul</h2>
        <p class="mt-2 text-sm text-gray-600">
            Halaman ini merupakan kerangka awal modul Kelas yang Ditugaskan.
            Komponen tabel, formulir, pencarian, dan fitur lainnya dapat dikembangkan
            oleh anggota tim yang bertanggung jawab.
        </p>
        <div class="mt-5 rounded-lg bg-blue-50 p-4 text-sm text-blue-800">
            Modul siap dikembangkan.
        </div>
    </div>
</div>
@endsection
