@extends('layouts.app')

@section('title', 'Hasil Penilaian')
@section('page-title', 'Hasil Penilaian')

@section('content')
<style>
    .gm-card { background:#fff; border:1px solid #E5EAF1; border-radius:12px; margin-bottom:22px; overflow:hidden; }
    .gm-head { display:flex; justify-content:space-between; align-items:flex-start; gap:14px; flex-wrap:wrap; padding:20px 22px; border-bottom:1px solid #E5EAF1; }
    .gm-head h3 { color:#183B66; font-family:'Poppins',sans-serif; font-size:16px; margin:0 0 5px; }
    .gm-head p { color:#64748B; font-size:12px; margin:0; }
    .gm-scroll { width:100%; overflow-x:auto; }
    .gm-table { width:100%; border-collapse:collapse; min-width:420px; }
    .gm-table th, .gm-table td { padding:12px 22px; text-align:left; border-bottom:1px solid #E5EAF1; font-size:13px; }
    .gm-table th { background:#F7F9FC; color:#475569; font-weight:600; }
    .gm-table td { color:#334155; }
    .gm-table tfoot td { background:#F7F9FC; font-weight:700; color:#183B66; border-bottom:0; }
    .gm-muted { color:#94A3B8; }
    .gm-empty { text-align:center; padding:40px 20px; color:#64748B; font-size:13px; }
    .gm-note { padding:16px 22px; color:#64748B; font-size:12px; }
</style>

@php
    $fmt = fn ($value) => number_format((float) $value, 2, ',', '.');
    $plain = fn ($value) => rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.') ?: '0';
@endphp

<x-ui.page-header
    title="Hasil Penilaian Praktikum"
    :description="$student->full_name . ' (' . $student->nim . ')'" />

@forelse ($memberships as $membership)
    @php
        $class = $membership->practicumClass;
        $classComponents = $components->get($class->id, collect());
        $classScores = $scores->get($membership->id, collect());
        $grade = $membership->grade;
    @endphp

    <div class="gm-card">
        <div class="gm-head">
            <div>
                <h3>{{ $class->practicum->name }} - Kelas {{ $class->class_code }}</h3>
                <p>
                    {{ ucfirst($class->academicPeriod->semester) }} {{ $class->academicPeriod->academic_year }}
                    @if ($membership->status !== 'aktif')
                        &middot; Kelas lama (status: {{ $membership->status }})
                    @endif
                </p>
            </div>

            @if ($grade)
                @if ($grade->result === 'lulus')
                    <span class="ui-badge ui-badge-success">Lulus</span>
                @else
                    <span class="ui-badge ui-badge-danger">Tidak Lulus</span>
                @endif
            @else
                <span class="ui-badge ui-badge-neutral">Nilai akhir belum terbit</span>
            @endif
        </div>

        @if ($classComponents->isEmpty())
            <div class="gm-empty">Komponen penilaian belum diatur oleh Pengelola.</div>
        @else
            <div class="gm-scroll">
                <table class="gm-table">
                    <thead>
                        <tr>
                            <th>Komponen</th>
                            <th>Bobot</th>
                            <th>Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($classComponents as $component)
                            @php $score = $classScores->get($component->id)?->score; @endphp
                            <tr>
                                <td>{{ $component->name }}</td>
                                <td>{{ $plain($component->weight) }}%</td>
                                <td>
                                    @if ($score !== null)
                                        {{ $fmt($score) }}
                                    @else
                                        <span class="gm-muted">Belum dinilai</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2">Nilai Akhir</td>
                            <td>{{ $grade ? $fmt($grade->score) : '-' }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>
@empty
    <div class="gm-card">
        <div class="gm-empty">
            Anda belum ditempatkan pada kelas praktikum mana pun. Penempatan kelas dilakukan oleh Admin.
        </div>
    </div>
@endforelse
@endsection
