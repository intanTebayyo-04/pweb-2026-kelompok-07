
@extends('layouts.app')

@section('title', 'Detail Pertemuan')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm text-gray-500">PresensiQ / Pengelola / Pertemuan Praktikum</p>
            <h1 class="mt-1 text-2xl font-bold text-gray-800">
                Detail Pertemuan
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Informasi lengkap jadwal pertemuan praktikum.
            </p>
        </div>

        <div class="flex gap-2">
            @if ($meeting->status !== 'dibatalkan')
                <a href="{{ route('pengelola.meetings.edit', $meeting->id) }}"
                   class="rounded-lg bg-yellow-100 px-4 py-2 text-sm font-semibold text-yellow-700 hover:bg-yellow-200">
                    Edit
                </a>
            @endif

            <a href="{{ route('pengelola.meetings.index') }}"
               class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Kembali
            </a>
        </div>
    </div>

    {{-- Informasi Pertemuan --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="font-semibold text-gray-800">
                Informasi Pertemuan
            </h2>
        </div>

        <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">

            <div>
                <p class="text-sm text-gray-500">Kelas Praktikum</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $meeting->practicumClass->class_code ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Nama Praktikum</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $meeting->practicumClass->practicum->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Periode Akademik</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $meeting->practicumClass->academicPeriod->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Nomor Pertemuan</p>
                <p class="mt-1 font-semibold text-gray-800">
                    Pertemuan {{ $meeting->meeting_number }}
                </p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-sm text-gray-500">Topik Pertemuan</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $meeting->topic }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Tanggal</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $meeting->meeting_date?->translatedFormat('d F Y') ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Waktu Pelaksanaan</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $meeting->start_time ? substr($meeting->start_time, 0, 5) : '-' }}
                    -
                    {{ $meeting->end_time ? substr($meeting->end_time, 0, 5) : '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Status Pertemuan</p>
                <div class="mt-2">
                    @if ($meeting->status === 'terjadwal')
                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                            Terjadwal
                        </span>
                    @elseif ($meeting->status === 'dibatalkan')
                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                            Dibatalkan
                        </span>
                    @else
                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                            {{ ucfirst($meeting->status) }}
                        </span>
                    @endif
                </div>
            </div>

            <div>
                <p class="text-sm text-gray-500">Jumlah Data Absensi</p>
                <p class="mt-1 font-semibold text-gray-800">
                    {{ $meeting->attendances->count() }} data
                </p>
            </div>

        </div>
    </div>

    {{-- Informasi Riwayat Absensi --}}
    <div class="rounded-xl border border-blue-200 bg-blue-50 p-5">
        <h3 class="font-semibold text-blue-800">
            Informasi Riwayat Absensi
        </h3>
        <p class="mt-1 text-sm text-blue-700">
            Data absensi yang terhubung dengan pertemuan ini tetap tersimpan.
            Pembatalan pertemuan tidak menghapus riwayat absensi.
        </p>
    </div>

</div>
@endsection
