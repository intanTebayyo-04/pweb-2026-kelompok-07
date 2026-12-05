@extends('layouts.app')

@section('title', 'Riwayat Presensi')
@section('page-title', 'Riwayat Presensi')

@push('styles')
<style>
    .mhs-card {
        background: #fff;
        border: 1px solid #E5EAF1;
        border-radius: 12px;
        padding: 20px 22px;
        margin-bottom: 20px;
    }
    .mhs-filter-row {
        display: flex;
        justify-content: space-between;
        align-items: end;
        gap: 16px;
        flex-wrap: wrap;
    }
    .mhs-label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #183B66;
        margin-bottom: 6px;
    }
    .mhs-select {
        min-width: 300px;
        max-width: 100%;
        padding: 9px 12px;
        border: 1px solid #CBD5E1;
        border-radius: 8px;
        font-size: 13px;
        color: #202B3C;
        background: #fff;
    }
    .mhs-meta {
        font-size: 12px;
        color: #64748B;
    }
    .mhs-table-wrap {
        overflow-x: auto;
    }
    .mhs-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .mhs-table th {
        text-align: left;
        padding: 11px 12px;
        background: #F8FAFC;
        color: #183B66;
        font-size: 12px;
        font-weight: 700;
        border-bottom: 1px solid #E5EAF1;
    }
    .mhs-table td {
        padding: 12px;
        border-bottom: 1px solid #F1F5F9;
        vertical-align: middle;
    }
    .badge-status {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
    }
    .badge-hadir { background: #DCFCE7; color: #166534; }
    .badge-izin { background: #DBEAFE; color: #1E40AF; }
    .badge-sakit { background: #FEF3C7; color: #92400E; }
    .badge-alpa { background: #FEE2E2; color: #991B1B; }
    .badge-empty { background: #F1F5F9; color: #64748B; }
</style>
@endpush

@section('content')
<div class="ui-page-header">
    <div>
        <h2>Riwayat Presensi Praktikum</h2>
        <p>Pantau catatan kehadiran Anda pada setiap pertemuan praktikum.</p>
    </div>
</div>

@if (! $studentProfile || $memberships->isEmpty())
    <div class="mhs-card">
        <div class="ui-empty-state">
            <div class="ui-empty-icon">✓</div>
            <strong>Belum Ada Kelas Praktikum Terdaftar</strong>
            <p>Anda belum ditempatkan pada kelas praktikum mana pun untuk periode ini.</p>
        </div>
    </div>
@else
    <div class="ui-stat-grid">
        <div class="ui-stat-card">
            <div class="ui-stat-label">Persentase Kehadiran</div>
            <div class="ui-stat-value">{{ $stats['percentage'] }}%</div>
            <div class="ui-stat-description">Dari {{ $stats['total_meetings'] }} pertemuan</div>
        </div>
        <div class="ui-stat-card">
            <div class="ui-stat-label">Total Hadir</div>
            <div class="ui-stat-value">{{ $stats['hadir'] }}</div>
            <div class="ui-stat-description">Pertemuan dihadiri</div>
        </div>
        <div class="ui-stat-card">
            <div class="ui-stat-label">Izin / Sakit</div>
            <div class="ui-stat-value">{{ $stats['izin_sakit'] }}</div>
            <div class="ui-stat-description">Ketidakhadiran berizin</div>
        </div>
        <div class="ui-stat-card">
            <div class="ui-stat-label">Alpa</div>
            <div class="ui-stat-value">{{ $stats['alpa'] }}</div>
            <div class="ui-stat-description">Tanpa keterangan</div>
        </div>
    </div>

    <div class="mhs-card">
        <form method="GET" action="{{ route('mahasiswa.attendances.index') }}" class="mhs-filter-row">
            <div>
                <label for="membership_id" class="mhs-label">Pilih Mata Praktikum / Kelas</label>
                <select id="membership_id" name="membership_id" class="mhs-select" onchange="this.form.submit()">
                    @foreach ($memberships as $membership)
                        <option value="{{ $membership->id }}" @selected($selectedMembership?->id === $membership->id)>
                            {{ $membership->practicumClass->practicum->code }} - {{ $membership->practicumClass->practicum->name }}
                            (Kelas {{ $membership->practicumClass->class_code }} | {{ ucfirst($membership->practicumClass->academicPeriod->semester) }} {{ $membership->practicumClass->academicPeriod->academic_year }})
                            {{ $membership->status !== 'aktif' ? '[' . ucfirst($membership->status) . ']' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            @if ($selectedMembership)
                <div class="mhs-meta">
                    Dosen Pengampu: <strong>{{ $selectedMembership->practicumClass->lecturer?->user?->name ?? '-' }}</strong>
                </div>
            @endif
        </form>
    </div>

    <div class="mhs-card">
        @if ($meetingHistories->isEmpty())
            <div class="ui-empty-state">
                <div class="ui-empty-icon">▤</div>
                <strong>Belum Ada Pertemuan Tercatat</strong>
                <p>Pengelola kelas belum membuat jadwal pertemuan untuk praktikum ini.</p>
            </div>
        @else
            <div class="mhs-table-wrap">
                <table class="mhs-table">
                    <thead>
                        <tr>
                            <th style="width:140px;">Pertemuan</th>
                            <th style="width:180px;">Tanggal</th>
                            <th>Topik / Materi</th>
                            <th style="width:150px;">Status</th>
                            <th style="width:200px;">Dicatat Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($meetingHistories as $item)
                            @php
                                $meeting = $item['meeting'];
                                $attendance = $item['attendance'];
                                $status = $item['status'];
                            @endphp
                            <tr>
                                <td style="font-weight:700; color:#183B66;">
                                    Pertemuan ke-{{ $meeting->meeting_number }}
                                </td>
                                <td>{{ $meeting->meeting_date->translatedFormat('d F Y') }}</td>
                                <td>{{ $meeting->topic ?? '-' }}</td>
                                <td>
                                    @if ($status)
                                        <span class="badge-status badge-{{ $status }}">{{ ucfirst($status) }}</span>
                                    @else
                                        <span class="badge-status badge-empty">Belum Dicatat</span>
                                    @endif
                                </td>
                                <td style="font-size:12px; color:#64748B;">
                                    @if ($attendance)
                                        {{ $attendance->recordedBy?->name ?? 'Pengelola' }}<br>
                                        <span>{{ $attendance->updated_at->translatedFormat('d M Y, H:i') }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endif
@endsection