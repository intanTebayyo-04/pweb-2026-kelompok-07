
@extends('layouts.app')

@section('title', 'Edit Pertemuan')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">

    {{-- Header --}}
    <div>
        <p class="text-sm text-gray-500">PresensiQ / Pengelola / Pertemuan Praktikum</p>
        <h1 class="mt-1 text-2xl font-bold text-gray-800">
            Edit Pertemuan
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Ubah informasi dan jadwal pertemuan praktikum.
        </p>
    </div>

    {{-- Form --}}
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <form action="{{ route('pengelola.meetings.update', $meeting->id) }}"
              method="POST"
              class="space-y-5">

            @csrf
            @method('PUT')

            {{-- Pilih Kelas --}}
            <div>
                <label for="class_id" class="mb-2 block text-sm font-medium text-gray-700">
                    Kelas Praktikum <span class="text-red-500">*</span>
                </label>

                <select name="class_id"
                        id="class_id"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

                    <option value="">-- Pilih Kelas --</option>

                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}"
                            {{ old('class_id', $meeting->class_id) == $class->id ? 'selected' : '' }}>
                            {{ $class->class_code }}
                            - {{ $class->practicum->name ?? 'Praktikum' }}
                            - {{ $class->academicPeriod->name ?? 'Periode' }}
                        </option>
                    @endforeach
                </select>

                @error('class_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nomor Pertemuan --}}
            <div>
                <label for="meeting_number" class="mb-2 block text-sm font-medium text-gray-700">
                    Nomor Pertemuan <span class="text-red-500">*</span>
                </label>

                <input type="number"
                       name="meeting_number"
                       id="meeting_number"
                       min="1"
                       value="{{ old('meeting_number', $meeting->meeting_number) }}"
                       required
                       class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

                @error('meeting_number')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Topik --}}
            <div>
                <label for="topic" class="mb-2 block text-sm font-medium text-gray-700">
                    Topik Pertemuan <span class="text-red-500">*</span>
                </label>

                <input type="text"
                       name="topic"
                       id="topic"
                       value="{{ old('topic', $meeting->topic) }}"
                       required
                       maxlength="255"
                       class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

                @error('topic')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tanggal --}}
            <div>
                <label for="meeting_date" class="mb-2 block text-sm font-medium text-gray-700">
                    Tanggal Pertemuan <span class="text-red-500">*</span>
                </label>

                <input type="date"
                       name="meeting_date"
                       id="meeting_date"
                       value="{{ old('meeting_date', $meeting->meeting_date?->format('Y-m-d')) }}"
                       required
                       class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

                @error('meeting_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Waktu --}}
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>
                    <label for="start_time" class="mb-2 block text-sm font-medium text-gray-700">
                        Waktu Mulai <span class="text-red-500">*</span>
                    </label>

                    <input type="time"
                           name="start_time"
                           id="start_time"
                           value="{{ old('start_time', $meeting->start_time ? substr($meeting->start_time, 0, 5) : '') }}"
                           required
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

                    @error('start_time')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="end_time" class="mb-2 block text-sm font-medium text-gray-700">
                        Waktu Selesai <span class="text-red-500">*</span>
                    </label>

                    <input type="time"
                           name="end_time"
                           id="end_time"
                           value="{{ old('end_time', $meeting->end_time ? substr($meeting->end_time, 0, 5) : '') }}"
                           required
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

                    @error('end_time')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Tombol --}}
            <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">

                <a href="{{ route('pengelola.meetings.index') }}"
                   class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Kembali
                </a>

                <button type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    Simpan Perubahan
                </button>

            </div>

        </form>
    </div>
</div>
@endsection
