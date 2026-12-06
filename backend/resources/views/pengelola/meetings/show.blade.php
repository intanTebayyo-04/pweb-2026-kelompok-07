@extends('layouts.app')

@section('title', 'Detail Pertemuan')

@section('content')

<style>
    .pd {
        --navy: #173a63;
        --navy-soft: #e8eef7;
        --blue: #2563eb;
        --blue-dark: #1d4ed8;
        --blue-soft: #eaf1ff;
        --text: #1e293b;
        --muted: #64748b;
        --faint: #94a3b8;
        --line: #dfe5ee;
        max-width: 860px;
        display: flex;
        flex-direction: column;
        gap: 24px;
        padding: 8px 0 40px;
        color: var(--text);
    }
    .pd * { box-sizing: border-box; }

    /* ---------- Header ---------- */
    .pd-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 20px; }
    .pd-crumb { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; font-size: 13px; color: var(--faint); margin-bottom: 10px; }
    .pd-crumb b { color: var(--blue); font-weight: 600; }
    .pd-title { margin: 0; font-size: 28px; line-height: 1.2; font-weight: 800; letter-spacing: -0.02em; color: var(--navy); }
    .pd-sub { margin: 8px 0 0; font-size: 14px; color: var(--muted); }
    .pd-head-actions { display: flex; gap: 10px; }

    .pd-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        height: 42px; padding: 0 20px; border-radius: 12px;
        font-size: 14px; font-weight: 600; font-family: inherit;
        text-decoration: none; cursor: pointer; border: 1px solid transparent;
        transition: transform .2s, background .2s, border-color .2s, box-shadow .2s;
    }
    .pd-btn svg { width: 16px; height: 16px; }
    .pd-btn.ghost { background: #fff; color: var(--muted); border-color: var(--line); }
    .pd-btn.ghost:hover { background: #f6f8fc; color: var(--text); border-color: #c7d1e0; }
    .pd-btn.edit { background: #fff8e6; color: #b45309; border-color: #fde9b0; }
    .pd-btn.edit:hover { background: #fff0c7; border-color: #fcd980; }

    /* ---------- Kartu ---------- */
    .pd-card { background: #fff; border: 1px solid #e6ebf2; border-radius: 18px; overflow: hidden; box-shadow: 0 1px 2px rgba(23, 58, 99, .04); }

    .pd-hero {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px;
        padding: 26px 28px;
        background: linear-gradient(135deg, var(--navy) 0%, #24508a 100%);
        color: #fff;
    }
    .pd-hero-label { margin: 0; font-size: 12px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: rgba(255, 255, 255, .65); }
    .pd-hero-title { margin: 8px 0 0; font-size: 22px; line-height: 1.35; font-weight: 700; max-width: 520px; }
    .pd-hero-meta { margin: 8px 0 0; font-size: 13px; color: rgba(255, 255, 255, .75); }

    .pd-badge { display: inline-flex; align-items: center; gap: 7px; padding: 7px 14px; border-radius: 999px; font-size: 12px; font-weight: 600; white-space: nowrap; }
    .pd-badge i { width: 6px; height: 6px; border-radius: 50%; display: block; background: currentColor; }
    .pd-badge.ok { background: #ecfdf5; color: #047857; }
    .pd-badge.off { background: #fef2f2; color: #b91c1c; }
    .pd-badge.other { background: #f1f5f9; color: #475569; }

    .pd-section { margin: 0; padding: 22px 28px 0; display: flex; align-items: center; gap: 10px; font-size: 12px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--navy); }
    .pd-section::after { content: ""; flex: 1; height: 1px; background: #e6ebf2; }

    .pd-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; padding: 20px 28px 28px; }
    .pd-full { grid-column: 1 / -1; }

    .pd-item {
        display: flex; align-items: flex-start; gap: 14px;
        padding: 16px 18px; border-radius: 14px;
        background: #f8faff; border: 1px solid #edf1f8;
    }
    .pd-icon {
        flex-shrink: 0; width: 40px; height: 40px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        background: var(--blue-soft); color: var(--blue);
    }
    .pd-icon svg { width: 20px; height: 20px; }
    .pd-item-label { margin: 0; font-size: 12px; font-weight: 500; color: var(--muted); }
    .pd-item-value { margin: 4px 0 0; font-size: 15px; line-height: 1.45; font-weight: 600; color: var(--text); word-break: break-word; }

    /* ---------- Info absensi ---------- */
    .pd-note {
        display: flex; align-items: flex-start; gap: 14px;
        padding: 18px 22px; border-radius: 16px;
        background: var(--blue-soft); border: 1px solid #cfe0ff;
    }
    .pd-note-icon { flex-shrink: 0; width: 38px; height: 38px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: #fff; color: var(--blue); }
    .pd-note-icon svg { width: 20px; height: 20px; }
    .pd-note h3 { margin: 0; font-size: 14px; font-weight: 700; color: var(--navy); }
    .pd-note p { margin: 4px 0 0; font-size: 13px; line-height: 1.6; color: #35568a; }

    @media (max-width: 640px) {
        .pd-grid { grid-template-columns: 1fr; padding: 18px 20px 22px; }
        .pd-section { padding: 20px 20px 0; }
        .pd-hero { padding: 22px 20px; }
        .pd-title { font-size: 24px; }
        .pd-hero-title { font-size: 19px; }
    }
</style>

<div class="pd">

    {{-- Header --}}
    <div class="pd-head">
        <div>
            <div class="pd-crumb">
                <span>PresensiQ</span>
                <span>/</span>
                <span>Pengelola</span>
                <span>/</span>
                <span>Pertemuan Praktikum</span>
                <span>/</span>
                <b>Detail</b>
            </div>
            <h1 class="pd-title">Detail Pertemuan</h1>
            <p class="pd-sub">Informasi lengkap jadwal pertemuan praktikum.</p>
        </div>

        <div class="pd-head-actions">
            @if ($meeting->status !== 'dibatalkan')
                <a href="{{ route('pengelola.meetings.edit', $meeting->id) }}" class="pd-btn edit">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.2 5.2l3.6 3.6M4 20l4.2-.9L19.4 7.9a2 2 0 000-2.8l-.5-.5a2 2 0 00-2.8 0L4.9 15.8 4 20z"/>
                    </svg>
                    Edit
                </a>
            @endif

            <a href="{{ route('pengelola.meetings.index') }}" class="pd-btn ghost">
                Kembali
            </a>
        </div>
    </div>

    {{-- Informasi Pertemuan --}}
    <div class="pd-card">

        {{-- Ringkasan --}}
        <div class="pd-hero">
            <div>
                <p class="pd-hero-label">Pertemuan {{ $meeting->meeting_number }}</p>
                <h2 class="pd-hero-title">{{ $meeting->topic }}</h2>
                <p class="pd-hero-meta">
                    {{ $meeting->practicumClass->class_code ?? '-' }}
                    &middot;
                    {{ $meeting->practicumClass->practicum->name ?? '-' }}
                </p>
            </div>

            <div>
                @if ($meeting->status === 'terjadwal')
                    <span class="pd-badge ok"><i></i>Terjadwal</span>
                @elseif ($meeting->status === 'dibatalkan')
                    <span class="pd-badge off"><i></i>Dibatalkan</span>
                @else
                    <span class="pd-badge other">{{ ucfirst($meeting->status) }}</span>
                @endif
            </div>
        </div>

        <h3 class="pd-section">Informasi Pertemuan</h3>

        <div class="pd-grid">

            <div class="pd-item">
                <div class="pd-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9-4 9 4-9 4-9-4zm0 5l9 4 9-4M3 17l9 4 9-4"/>
                    </svg>
                </div>
                <div>
                    <p class="pd-item-label">Kelas Praktikum</p>
                    <p class="pd-item-value">{{ $meeting->practicumClass->class_code ?? '-' }}</p>
                </div>
            </div>

            <div class="pd-item">
                <div class="pd-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 016.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="pd-item-label">Nama Praktikum</p>
                    <p class="pd-item-value">{{ $meeting->practicumClass->practicum->name ?? '-' }}</p>
                </div>
            </div>

            <div class="pd-item">
                <div class="pd-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0v7m-6-4.5v-4l6 3.3 6-3.3v4"/>
                    </svg>
                </div>
                <div>
                    <p class="pd-item-label">Periode Akademik</p>
                    <p class="pd-item-value">{{ $meeting->practicumClass->academicPeriod->name ?? '-' }}</p>
                </div>
            </div>

            <div class="pd-item">
                <div class="pd-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                    </svg>
                </div>
                <div>
                    <p class="pd-item-label">Nomor Pertemuan</p>
                    <p class="pd-item-value">Pertemuan {{ $meeting->meeting_number }}</p>
                </div>
            </div>

            <div class="pd-item pd-full">
                <div class="pd-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/>
                    </svg>
                </div>
                <div>
                    <p class="pd-item-label">Topik Pertemuan</p>
                    <p class="pd-item-value">{{ $meeting->topic }}</p>
                </div>
            </div>

            <div class="pd-item">
                <div class="pd-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                    </svg>
                </div>
                <div>
                    <p class="pd-item-label">Tanggal</p>
                    <p class="pd-item-value">{{ $meeting->meeting_date?->translatedFormat('d F Y') ?? '-' }}</p>
                </div>
            </div>

            <div class="pd-item">
                <div class="pd-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                    </svg>
                </div>
                <div>
                    <p class="pd-item-label">Waktu Pelaksanaan</p>
                    <p class="pd-item-value">
                        {{ $meeting->start_time ? substr($meeting->start_time, 0, 5) : '-' }}
                        -
                        {{ $meeting->end_time ? substr($meeting->end_time, 0, 5) : '-' }}
                    </p>
                </div>
            </div>

            <div class="pd-item">
                <div class="pd-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="pd-item-label">Status Pertemuan</p>
                    <div style="margin-top: 6px;">
                        @if ($meeting->status === 'terjadwal')
                            <span class="pd-badge ok"><i></i>Terjadwal</span>
                        @elseif ($meeting->status === 'dibatalkan')
                            <span class="pd-badge off"><i></i>Dibatalkan</span>
                        @else
                            <span class="pd-badge other">{{ ucfirst($meeting->status) }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="pd-item pd-full">
                <div class="pd-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <div>
                    <p class="pd-item-label">Jumlah Data Absensi</p>
                    <p class="pd-item-value">{{ $meeting->attendances->count() }} data</p>
                </div>
            </div>

        </div>
    </div>

    {{-- Informasi Riwayat Absensi --}}
    <div class="pd-note">
        <div class="pd-note-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <h3>Informasi Riwayat Absensi</h3>
            <p>
                Data absensi yang terhubung dengan pertemuan ini tetap tersimpan.
                Pembatalan pertemuan tidak menghapus riwayat absensi.
            </p>
        </div>
    </div>

</div>
@endsection