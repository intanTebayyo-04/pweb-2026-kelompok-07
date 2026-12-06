
@extends('layouts.app')

@section('title', 'Pertemuan Praktikum')

@section('content')
<div class="space-y-6">

    {{-- Header halaman --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm text-gray-500">PresensiQ / Pengelola</p>
            <h1 class="text-2xl font-bold text-gray-800">
                Pertemuan Praktikum
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Kelola jadwal dan informasi pertemuan praktikum.
            </p>
        </div>

        <a href="{{ route('pengelola.meetings.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
            + Tambah Pertemuan
        </a>
    </div>

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Pertemuan</p>
            <p class="mt-2 text-2xl font-bold text-gray-800">
                {{ $meetings->total() }}
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Kelas yang Ditugaskan</p>
            <p class="mt-2 text-2xl font-bold text-gray-800">
                {{ $classes->count() }}
            </p>
        </div>
    </div>

    {{-- Tabel pertemuan --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="font-semibold text-gray-800">
                Daftar Jadwal Pertemuan
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                            No.
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                            Kelas
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                            Pertemuan
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                            Topik
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                            Tanggal
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                            Waktu
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase text-gray-500">
                            Status
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-semibold uppercase text-gray-500">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse ($meetings as $meeting)
                        <tr class="hover:bg-gray-50">
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                {{ $meetings->firstItem() + $loop->index }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-800">
                                {{ $meeting->practicumClass->class_code ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                Pertemuan {{ $meeting->meeting_number }}
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $meeting->topic }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                {{ $meeting->meeting_date?->format('d/m/Y') ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                {{ $meeting->start_time ? substr($meeting->start_time, 0, 5) : '-' }}
                                -
                                {{ $meeting->end_time ? substr($meeting->end_time, 0, 5) : '-' }}
                            </td>

                            {{-- Status --}}
                            <td class="whitespace-nowrap px-6 py-4 text-sm">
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
                            </td>

                            {{-- Aksi --}}
                            <td class="whitespace-nowrap px-6 py-4 text-center text-sm">
                                <div class="flex items-center justify-center gap-2">

                                    {{-- Detail --}}
                                    <a href="{{ route('pengelola.meetings.show', $meeting->id) }}"
                                       class="rounded-lg bg-blue-100 px-3 py-1.5 font-medium text-blue-700 hover:bg-blue-200">
                                        Detail
                                    </a>

                                    {{-- Edit --}}
                                    @if ($meeting->status !== 'dibatalkan')
                                        <a href="{{ route('pengelola.meetings.edit', $meeting->id) }}"
                                           class="rounded-lg bg-yellow-100 px-3 py-1.5 font-medium text-yellow-700 hover:bg-yellow-200">
                                            Edit
                                        </a>

                                        {{-- Batalkan --}}
                                        <form action="{{ route('pengelola.meetings.destroy', $meeting->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pertemuan ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="rounded-lg bg-red-100 px-3 py-1.5 font-medium text-red-700 hover:bg-red-200">
                                                Batalkan
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-10 text-center">
                                <p class="font-medium text-gray-600">
                                    Belum ada jadwal pertemuan.
                                </p>
                                <p class="mt-1 text-sm text-gray-400">
                                    Silakan tambahkan jadwal pertemuan praktikum.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($meetings->hasPages())
            <div class="border-t border-gray-200 px-6 py-4">
                {{ $meetings->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
