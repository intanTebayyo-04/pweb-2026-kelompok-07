@extends('layouts.app')

@section('title', 'Penilaian Kelas ' . $practicumClass->class_code)
@section('page-title', 'Penilaian')

@section('content')
@include('pengelola.grades._styles')

@php
    $fmt = fn ($value) => number_format((float) $value, 2, ',', '.');
    $plain = fn ($value) => rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.') ?: '0';
    $weightOk = abs($totalWeight - 100) < 0.005;
@endphp

<x-ui.page-header
    :title="'Kelas ' . $practicumClass->class_code . ' - ' . $practicumClass->practicum->name"
    :description="ucfirst($practicumClass->academicPeriod->semester) . ' ' . $practicumClass->academicPeriod->academic_year">
    <x-slot:action>
        <a href="{{ route('pengelola.grades.index') }}" class="gr-btn gr-btn-light">&larr; Kembali</a>
    </x-slot:action>
</x-ui.page-header>

@if ($errors->any())
    <div class="gr-errors">
        <strong>Periksa kembali data yang dimasukkan.</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="ui-stat-grid">
    <x-ui.stat-card label="Mahasiswa Aktif" :value="$stats['members']" />
    <x-ui.stat-card label="Nilai Akhir Terbit" :value="$stats['graded'] . ' / ' . $stats['members']" />
    <x-ui.stat-card label="Lulus" :value="$stats['passed']" :description="'Batas lulus: ' . $plain($passingScore)" />
    <x-ui.stat-card label="Rata-rata Nilai Akhir" :value="$stats['average'] === null ? '-' : $fmt($stats['average'])" />
</div>

{{-- ============ Komponen penilaian ============ --}}
<div class="gr-card">
    <h3 class="gr-title">Komponen Penilaian</h3>
    <p class="gr-hint">
        Total bobot harus tepat 100% agar nilai akhir dapat dihitung. Saat ini:
        <strong>{{ $plain($totalWeight) }}%</strong>.
        Komponen yang sudah memiliki nilai tidak dapat dihapus.
    </p>

    @if (!$weightOk)
        <div class="gr-warning">
            Total bobot belum 100%. Nilai akhir mahasiswa belum diterbitkan sampai total bobot tepat 100%.
        </div>
    @endif

    @foreach ($components as $component)
        <div class="gr-row">
            <form method="POST"
                  action="{{ route('pengelola.grades.components.update', [$practicumClass, $component]) }}"
                  class="gr-row" style="margin:0; flex:1 1 auto;">
                @csrf
                @method('PUT')
                <input class="gr-input gr-name" type="text" name="name" value="{{ $component->name }}" maxlength="100" required aria-label="Nama komponen">
                <input class="gr-input gr-weight" type="number" name="weight" value="{{ $plain($component->weight) }}" step="0.01" min="0.01" max="100" required aria-label="Bobot (%)">
                <span class="gr-muted">%</span>
                <button type="submit" class="gr-btn gr-btn-light">Simpan</button>
            </form>

            <form method="POST"
                  action="{{ route('pengelola.grades.components.destroy', [$practicumClass, $component]) }}"
                  onsubmit="return confirm('Hapus komponen ini?')"
                  style="margin:0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="gr-btn gr-btn-danger">Hapus</button>
            </form>
        </div>
    @endforeach

    <form method="POST" action="{{ route('pengelola.grades.components.store', $practicumClass) }}" class="gr-row" style="margin-top:16px;">
        @csrf
        <input class="gr-input gr-name" type="text" name="name" value="{{ old('name') }}" maxlength="100" placeholder="Nama komponen baru, mis. UTS" required aria-label="Nama komponen baru">
        <input class="gr-input gr-weight" type="number" name="weight" value="{{ old('weight') }}" step="0.01" min="0.01" max="100" placeholder="Bobot" required aria-label="Bobot komponen baru (%)">
        <span class="gr-muted">%</span>
        <button type="submit" class="gr-btn">+ Tambah Komponen</button>
    </form>
</div>

{{-- ============ Input nilai & rekap ============ --}}
<div class="gr-card gr-card-flush">
    <div class="gr-card-head">
        <h3 class="gr-title">Input Nilai &amp; Rekapitulasi Kelas</h3>
        <p class="gr-hint">
            Isi nilai 0-100 per komponen. Kosongkan kolom untuk menghapus nilai.
            Nilai akhir = jumlah (nilai &times; bobot &divide; 100) dan terbit setelah semua komponen terisi.
            Lulus jika nilai akhir &ge; {{ $plain($passingScore) }}.
        </p>
    </div>

    @if ($components->isEmpty())
        <div class="gr-empty">Tambahkan komponen penilaian terlebih dahulu untuk mulai menginput nilai.</div>
    @elseif ($memberships->isEmpty())
        <div class="gr-empty">Belum ada mahasiswa aktif di kelas ini. Penempatan mahasiswa dilakukan oleh Admin.</div>
    @else
        <form method="POST" action="{{ route('pengelola.grades.scores.update', $practicumClass) }}">
            @csrf
            @method('PUT')

            <div class="gr-scroll">
                <table class="gr-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            @foreach ($components as $component)
                                <th>{{ $component->name }}<small>Bobot {{ $plain($component->weight) }}%</small></th>
                            @endforeach
                            <th>Nilai Akhir</th>
                            <th>Hasil</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($memberships as $index => $membership)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $membership->student->nim }}</td>
                                <td>{{ $membership->student->full_name }}</td>
                                @foreach ($components as $component)
                                    @php
                                        $existing = $scores->get($membership->id)?->get($component->id)?->score;
                                    @endphp
                                    <td>
                                        <input class="gr-input gr-score-input"
                                               type="number"
                                               name="scores[{{ $membership->id }}][{{ $component->id }}]"
                                               value="{{ old('scores.' . $membership->id . '.' . $component->id, $existing !== null ? $plain($existing) : '') }}"
                                               step="0.01" min="0" max="100"
                                               aria-label="Nilai {{ $component->name }} {{ $membership->student->full_name }}">
                                    </td>
                                @endforeach
                                <td>
                                    @if ($membership->grade)
                                        <span class="gr-final">{{ $fmt($membership->grade->score) }}</span>
                                    @else
                                        <span class="gr-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($membership->grade)
                                        @if ($membership->grade->result === 'lulus')
                                            <span class="ui-badge ui-badge-success">Lulus</span>
                                        @else
                                            <span class="ui-badge ui-badge-danger">Tidak Lulus</span>
                                        @endif
                                    @else
                                        <span class="ui-badge ui-badge-neutral">Belum lengkap</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="gr-footer">
                <span class="gr-hint" style="margin:0;">{{ $memberships->count() }} mahasiswa aktif</span>
                <button type="submit" class="gr-btn">Simpan Semua Nilai</button>
            </div>
        </form>
    @endif
</div>
@endsection
