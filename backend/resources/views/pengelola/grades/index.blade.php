@extends('layouts.app')

@section('title', 'Penilaian')
@section('page-title', 'Penilaian')

@section('content')
@include('pengelola.grades._styles')

<x-ui.page-header
    title="Penilaian Praktikum"
    description="Pilih kelas yang Anda ampu untuk mengatur komponen penilaian dan menginput nilai mahasiswa." />

@if ($errors->any())
    <div class="gr-errors">{{ $errors->first() }}</div>
@endif

<div class="gr-card gr-card-flush">
    <div class="gr-scroll">
        <table class="gr-table">
            <thead>
                <tr>
                    <th>Praktikum</th>
                    <th>Periode</th>
                    <th>Kelas</th>
                    <th>Mahasiswa Aktif</th>
                    <th>Komponen (Total Bobot)</th>
                    <th>Sudah Memiliki Nilai Akhir</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($classes as $class)
                    @php
                        $stat = $componentStats->get($class->id);
                        $totalWeight = $stat ? (float) $stat->total_weight : 0;
                    @endphp
                    <tr>
                        <td>{{ $class->practicum->name }}</td>
                        <td>{{ ucfirst($class->academicPeriod->semester) }} {{ $class->academicPeriod->academic_year }}</td>
                        <td><strong style="color:#183B66;">{{ $class->class_code }}</strong></td>
                        <td>{{ $class->active_members_count }}</td>
                        <td>
                            {{ $stat ? $stat->total : 0 }} komponen
                            <span class="ui-badge {{ abs($totalWeight - 100) < 0.005 ? 'ui-badge-success' : 'ui-badge-warning' }}">
                                {{ rtrim(rtrim(number_format($totalWeight, 2, '.', ''), '0'), '.') ?: '0' }}%
                            </span>
                        </td>
                        <td>{{ $gradedCounts->get($class->id, 0) }} / {{ $class->active_members_count }}</td>
                        <td>
                            <a class="gr-link" href="{{ route('pengelola.grades.show', $class) }}">Kelola Nilai</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="gr-empty">Belum ada kelas yang ditugaskan kepada Anda.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
