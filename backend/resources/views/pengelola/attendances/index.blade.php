@extends('layouts.app')

@section('title', 'Presensi Mahasiswa')
@section('page-title', 'Presensi Mahasiswa')

@push('styles')
<style>
    .att-card {
        background: #fff;
        border: 1px solid #E5EAF1;
        border-radius: 12px;
        padding: 20px 22px;
        margin-bottom: 20px;
    }
    .att-filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 14px;
        align-items: end;
    }
    .att-label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #183B66;
        margin-bottom: 6px;
    }
    .att-select {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid #CBD5E1;
        border-radius: 8px;
        font-size: 13px;
        color: #202B3C;
        background: #fff;
    }
    .att-tabs {
        display: flex;
        gap: 8px;
        margin-bottom: 18px;
        border-bottom: 1px solid #E5EAF1;
        padding-bottom: 12px;
        flex-wrap: wrap;
    }
    .att-tab {
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        color: #475569;
        background: #F1F5F9;
        transition: .15s;
    }
    .att-tab.active {
        background: #183B66;
        color: #fff;
    }
    .att-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }
    .att-meeting-meta {
        font-size: 12px;
        color: #64748B;
        margin-top: 4px;
    }
    .att-table-wrap {
        overflow-x: auto;
    }
    .att-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .att-table th {
        text-align: left;
        padding: 11px 12px;
        background: #F8FAFC;
        color: #183B66;
        font-size: 12px;
        font-weight: 700;
        border-bottom: 1px solid #E5EAF1;
        white-space: nowrap;
    }
    .att-table td {
        padding: 11px 12px;
        border-bottom: 1px solid #F1F5F9;
        vertical-align: middle;
    }
    .att-radio-group {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    .att-radio-pill {
        position: relative;
        cursor: pointer;
    }
    .att-radio-pill input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }
    .att-radio-pill span {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid #CBD5E1;
        background: #fff;
        color: #475569;
        transition: .15s;
    }
    .att-radio-pill input[value="hadir"]:checked + span {
        background: #DCFCE7;
        border-color: #16A34A;
        color: #166534;
    }
    .att-radio-pill input[value="izin"]:checked + span {
        background: #DBEAFE;
        border-color: #2563EB;
        color: #1E40AF;
    }
    .att-radio-pill input[value="sakit"]:checked + span {
        background: #FEF3C7;
        border-color: #D97706;
        color: #92400E;
    }
    .att-radio-pill input[value="alpa"]:checked + span {
        background: #FEE2E2;
        border-color: #DC2626;
        color: #991B1B;
    }
    .badge-status {
        display: inline-block;
        padding: 4px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
    }
    .badge-hadir { background: #DCFCE7; color: #166534; }
    .badge-izin { background: #DBEAFE; color: #1E40AF; }
    .badge-sakit { background: #FEF3C7; color: #92400E; }
    .badge-alpa { background: #FEE2E2; color: #991B1B; }
    .badge-empty { background: #F1F5F9; color: #64748B; }
    .att-actions-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 18px;
    }
</style>
@endpush

@section('content')
<div class="ui-page-header">
    <div>
        <h2>Presensi Mahasiswa</h2>
        <p>Catat dan rekapitulasi kehadiran mahasiswa pada setiap pertemuan praktikum.</p>
    </div>
</div>

@if ($errors->any())
    <div class="ui-alert ui-alert-danger">
        <strong>Terjadi kesalahan pengisian:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if ($assignedClasses->isEmpty())
    <div class="att-card">
        <div class="ui-empty-state">
            <div class="ui-empty-icon">▤</div>
            <strong>Belum Ada Kelas Praktikum yang Ditugaskan</strong>
            <p>Anda belum terdaftar sebagai dosen pengampu maupun asisten pada kelas praktikum mana pun.</p>
        </div>
    </div>
@else
    <div class="ui-stat-grid">
        <div class="ui-stat-card">
            <div class="ui-stat-label">Mahasiswa Aktif</div>
            <div class="ui-stat-value">{{ $stats['active_students'] }}</div>
            <div class="ui-stat-description">Kelas {{ $selectedClass->class_code }}</div>
        </div>
        <div class="ui-stat-card">
            <div class="ui-stat-label">Total Pertemuan</div>
            <div class="ui-stat-value">{{ $stats['total_meetings'] }}</div>
            <div class="ui-stat-description">{{ $selectedClass->practicum->name }}</div>
        </div>
        <div class="ui-stat-card">
            <div class="ui-stat-label">Hadir (Pertemuan Terpilih)</div>
            <div class="ui-stat-value">{{ $stats['present_count'] }}</div>
            <div class="ui-stat-description">
                {{ $selectedMeeting ? 'Pertemuan ke-' . $selectedMeeting->meeting_number : 'Belum ada pertemuan' }}
            </div>
        </div>
        <div class="ui-stat-card">
            <div class="ui-stat-label">Rata-rata Kehadiran</div>
            <div class="ui-stat-value">{{ $stats['average_percentage'] }}%</div>
            <div class="ui-stat-description">Akumulasi seluruh pertemuan</div>
        </div>
    </div>

    <div class="att-card">
        <form method="GET" action="{{ route('pengelola.attendances.index') }}" class="att-filter-grid">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <div>
                <label for="class_id" class="att-label">Kelas Praktikum</label>
                <select id="class_id" name="class_id" class="att-select" onchange="this.form.submit()">
                    @foreach ($assignedClasses as $class)
                        <option value="{{ $class->id }}" @selected($selectedClass->id === $class->id)>
                            {{ $class->practicum->code }} - {{ $class->practicum->name }} (Kelas {{ $class->class_code }} | {{ ucfirst($class->academicPeriod->semester) }} {{ $class->academicPeriod->academic_year }})
                        </option>
                    @endforeach
                </select>
            </div>

            @if ($tab === 'input' && $meetings->isNotEmpty())
                <div>
                    <label for="meeting_id" class="att-label">Pertemuan Praktikum</label>
                    <select id="meeting_id" name="meeting_id" class="att-select" onchange="this.form.submit()">
                        @foreach ($meetings as $meeting)
                            <option value="{{ $meeting->id }}" @selected($selectedMeeting?->id === $meeting->id)>
                                Pertemuan ke-{{ $meeting->meeting_number }} ({{ $meeting->meeting_date->translatedFormat('d M Y') }}){{ $meeting->topic ? ' - ' . $meeting->topic : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
        </form>
    </div>

    <div class="att-card">
        <div class="att-tabs">
            <a href="{{ route('pengelola.attendances.index', ['class_id' => $selectedClass->id, 'meeting_id' => $selectedMeeting?->id, 'tab' => 'input']) }}"
               class="att-tab {{ $tab === 'input' ? 'active' : '' }}">
                Input Presensi Pertemuan
            </a>
            <a href="{{ route('pengelola.attendances.index', ['class_id' => $selectedClass->id, 'meeting_id' => $selectedMeeting?->id, 'tab' => 'recap']) }}"
               class="att-tab {{ $tab === 'recap' ? 'active' : '' }}">
                Rekapitulasi Kehadiran Kelas
            </a>
        </div>

        @if ($tab === 'input')
            @if ($meetings->isEmpty())
                <div class="ui-empty-state">
                    <div class="ui-empty-icon">▤</div>
                    <strong>Belum Ada Pertemuan Praktikum</strong>
                    <p>Silakan buat jadwal pertemuan praktikum terlebih dahulu sebelum mencatat presensi mahasiswa.</p>
                </div>
            @elseif ($memberships->isEmpty())
                <div class="ui-empty-state">
                    <div class="ui-empty-icon">♙</div>
                    <strong>Belum Ada Mahasiswa di Kelas Ini</strong>
                    <p>Hubungi admin praktikum untuk menempatkan mahasiswa ke kelas {{ $selectedClass->class_code }}.</p>
                </div>
            @else
                <div class="att-toolbar">
                    <div>
                        <strong style="color:#183B66; font-size:15px;">
                            Pertemuan ke-{{ $selectedMeeting->meeting_number }}
                            {{ $selectedMeeting->topic ? '— ' . $selectedMeeting->topic : '' }}
                        </strong>
                        <div class="att-meeting-meta">
                            Tanggal: {{ $selectedMeeting->meeting_date->translatedFormat('l, d F Y') }}
                            &bull; Status tersimpan: {{ $existingAttendances->count() }} dari {{ $memberships->count() }} mahasiswa
                        </div>
                    </div>

                    <button type="button" class="ui-button ui-button-secondary" onclick="markAllPresent()">
                        ✓ Tandai Semua Hadir
                    </button>
                </div>

                <form method="POST" action="{{ route('pengelola.attendances.store') }}">
                    @csrf
                    <input type="hidden" name="meeting_id" value="{{ $selectedMeeting->id }}">

                    <div class="att-table-wrap">
                        <table class="att-table">
                            <thead>
                                <tr>
                                    <th style="width:45px;">No.</th>
                                    <th>NIM</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>Program Studi</th>
                                    <th>Status Kehadiran</th>
                                    <th>Terakhir Dicatat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($memberships as $index => $membership)
                                    @php
                                        $record = $existingAttendances->get($membership->id);
                                        $currentStatus = old("attendances.{$membership->id}", $record?->status ?? 'hadir');
                                    @endphp
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td style="font-weight:600; color:#183B66;">{{ $membership->student->nim }}</td>
                                        <td>
                                            {{ $membership->student->full_name }}
                                            @if ($membership->status !== 'aktif')
                                                <span class="badge-status badge-empty">{{ ucfirst($membership->status) }}</span>
                                            @endif
                                        </td>
                                        <td style="color:#64748B;">{{ $membership->student->program_studi }}</td>
                                        <td>
                                            <div class="att-radio-group">
                                                @foreach (['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpa' => 'Alpa'] as $val => $label)
                                                    <label class="att-radio-pill">
                                                        <input type="radio"
                                                               name="attendances[{{ $membership->id }}]"
                                                               value="{{ $val }}"
                                                               @checked($currentStatus === $val)
                                                               required>
                                                        <span>{{ $label }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td style="font-size:11px; color:#64748B;">
                                            @if ($record)
                                                {{ $record->recordedBy?->name ?? 'Pengelola' }}<br>
                                                <span>{{ $record->updated_at->translatedFormat('d M Y, H:i') }}</span>
                                            @else
                                                <span class="badge-status badge-empty">Belum disimpan</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="att-actions-footer">
                        <button type="submit" class="ui-button ui-button-primary">
                            Simpan Presensi Pertemuan ke-{{ $selectedMeeting->meeting_number }}
                        </button>
                    </div>
                </form>
            @endif
        @else
            @if ($recap['rows']->isEmpty())
                <div class="ui-empty-state">
                    <div class="ui-empty-icon">♙</div>
                    <strong>Belum Ada Data Rekapitulasi</strong>
                    <p>Belum ada mahasiswa yang terdaftar pada kelas ini.</p>
                </div>
            @else
                <div class="att-table-wrap">
                    <table class="att-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>NIM</th>
                                <th>Nama Mahasiswa</th>
                                @foreach ($recap['meetings'] as $meeting)
                                    <th style="text-align:center;" title="{{ $meeting->meeting_date->translatedFormat('d M Y') }}">
                                        P{{ $meeting->meeting_number }}
                                    </th>
                                @endforeach
                                <th style="text-align:center;">H</th>
                                <th style="text-align:center;">I</th>
                                <th style="text-align:center;">S</th>
                                <th style="text-align:center;">A</th>
                                <th style="text-align:right;">Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recap['rows'] as $index => $row)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td style="font-weight:600; color:#183B66;">{{ $row['student']->nim }}</td>
                                    <td>
                                        {{ $row['student']->full_name }}
                                        @if ($row['membership']->status !== 'aktif')
                                            <span class="badge-status badge-empty">{{ ucfirst($row['membership']->status) }}</span>
                                        @endif
                                    </td>
                                    @foreach ($recap['meetings'] as $meeting)
                                        @php $st = $row['per_meeting'][$meeting->id] ?? null; @endphp
                                        <td style="text-align:center;">
                                            @if ($st)
                                                <span class="badge-status badge-{{ $st }}">{{ strtoupper(substr($st, 0, 1)) }}</span>
                                            @else
                                                <span class="badge-status badge-empty">-</span>
                                            @endif
                                        </td>
                                    @endforeach
                                    <td style="text-align:center; font-weight:600; color:#166534;">{{ $row['counts']['hadir'] }}</td>
                                    <td style="text-align:center; font-weight:600; color:#1E40AF;">{{ $row['counts']['izin'] }}</td>
                                    <td style="text-align:center; font-weight:600; color:#92400E;">{{ $row['counts']['sakit'] }}</td>
                                    <td style="text-align:center; font-weight:600; color:#991B1B;">{{ $row['counts']['alpa'] }}</td>
                                    <td style="text-align:right; font-weight:700; color:{{ $row['percentage'] >= 75 ? '#166534' : '#991B1B' }};">
                                        {{ $row['percentage'] }}%
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endif
    </div>
@endif
@endsection

@push('scripts')
<script>
    function markAllPresent() {
        document.querySelectorAll('.att-radio-pill input[value="hadir"]').forEach(function (radio) {
            radio.checked = true;
        });
    }
</script>
@endpush