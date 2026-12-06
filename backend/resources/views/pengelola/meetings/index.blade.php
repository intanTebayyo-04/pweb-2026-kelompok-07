@extends('layouts.app')

@section('title', 'Pertemuan Praktikum')

@section('content')

{{-- Styling lokal: tetap tampil rapi walaupun class Tailwind belum ter-build --}}
<style>
    .pm {
        --navy: #173a63;
        --navy-soft: #e8eef7;
        --blue: #2563eb;
        --blue-dark: #1d4ed8;
        --blue-soft: #eaf1ff;
        --text: #1e293b;
        --muted: #64748b;
        --faint: #94a3b8;
        --line: #e6ebf2;
        --surface: #ffffff;
        display: flex;
        flex-direction: column;
        gap: 28px;
        padding: 8px 0 40px;
        color: var(--text);
    }
    .pm * { box-sizing: border-box; }

    /* ---------- Header ---------- */
    .pm-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 20px; }
    .pm-crumb { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--faint); margin-bottom: 10px; }
    .pm-crumb b { color: var(--blue); font-weight: 600; }
    .pm-title { margin: 0; font-size: 28px; line-height: 1.2; font-weight: 800; letter-spacing: -0.02em; color: var(--navy); }
    .pm-sub { margin: 8px 0 0; font-size: 14px; color: var(--muted); }

    .pm-btn-primary {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 12px 20px; border-radius: 12px;
        background: var(--blue); color: #fff; font-size: 14px; font-weight: 600;
        text-decoration: none; white-space: nowrap;
        box-shadow: 0 8px 20px -6px rgba(37, 99, 235, .45);
        transition: transform .2s, background .2s, box-shadow .2s;
    }
    .pm-btn-primary:hover { background: var(--blue-dark); transform: translateY(-2px); box-shadow: 0 12px 24px -6px rgba(37, 99, 235, .5); }
    .pm-btn-primary svg { width: 18px; height: 18px; }

    /* ---------- Statistik ---------- */
    .pm-stats { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; }
    .pm-stat {
        position: relative; overflow: hidden;
        display: flex; align-items: center; justify-content: space-between; gap: 16px;
        padding: 24px 26px; border-radius: 18px;
        background: var(--surface); border: 1px solid var(--line);
        box-shadow: 0 1px 2px rgba(23, 58, 99, .04);
        transition: transform .2s, box-shadow .2s;
    }
    .pm-stat:hover { transform: translateY(-3px); box-shadow: 0 14px 28px -12px rgba(23, 58, 99, .18); }
    .pm-stat::before {
        content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 4px;
        background: var(--accent, var(--blue));
    }
    .pm-stat.is-navy { --accent: var(--navy); }
    .pm-stat-label { margin: 0; font-size: 13px; font-weight: 600; color: var(--muted); }
    .pm-stat-value { margin: 10px 0 6px; font-size: 36px; line-height: 1; font-weight: 800; letter-spacing: -0.02em; color: var(--navy); }
    .pm-stat-note { margin: 0; font-size: 12px; color: var(--faint); }
    .pm-stat-icon {
        flex-shrink: 0; width: 56px; height: 56px; border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        background: var(--blue-soft); color: var(--blue);
    }
    .pm-stat.is-navy .pm-stat-icon { background: var(--navy-soft); color: var(--navy); }
    .pm-stat-icon svg { width: 28px; height: 28px; }

    /* ---------- Kartu tabel ---------- */
    .pm-card { background: var(--surface); border: 1px solid var(--line); border-radius: 18px; overflow: hidden; box-shadow: 0 1px 2px rgba(23, 58, 99, .04); }
    .pm-card-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 22px 26px; border-bottom: 1px solid var(--line); }
    .pm-card-title { margin: 0; font-size: 18px; font-weight: 700; color: var(--navy); }
    .pm-card-desc { margin: 4px 0 0; font-size: 13px; color: var(--muted); }
    .pm-count {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 8px 14px; border-radius: 999px;
        background: var(--blue-soft); color: var(--blue-dark); font-size: 12px; font-weight: 600;
    }
    .pm-count i { width: 8px; height: 8px; border-radius: 50%; background: var(--blue); display: block; }

    .pm-scroll { overflow-x: auto; }
    .pm-table { width: 100%; min-width: 880px; border-collapse: collapse; }
    .pm-table th {
        padding: 14px 20px; text-align: left; white-space: nowrap;
        font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase;
        color: var(--muted); background: #f6f8fc; border-bottom: 1px solid var(--line);
    }
    .pm-table th.c, .pm-table td.c { text-align: center; }
    .pm-table td { padding: 18px 20px; font-size: 14px; color: #475569; border-bottom: 1px solid #f0f3f8; vertical-align: middle; }
    .pm-table tbody tr { transition: background .15s; }
    .pm-table tbody tr:hover { background: #f8faff; }
    .pm-table tbody tr:last-child td { border-bottom: 0; }

    .pm-no { color: var(--faint); font-weight: 500; }
    .pm-class {
        display: inline-block; padding: 6px 12px; border-radius: 8px;
        background: var(--navy-soft); color: var(--navy);
        font-size: 12px; font-weight: 700; letter-spacing: .03em; white-space: nowrap;
    }
    .pm-meet { font-weight: 600; color: var(--text); white-space: nowrap; }
    .pm-topic { max-width: 280px; line-height: 1.5; font-weight: 500; color: var(--text); }
    .pm-date { white-space: nowrap; }
    .pm-time { display: inline-flex; align-items: center; gap: 8px; white-space: nowrap; font-weight: 500; }
    .pm-time svg { width: 16px; height: 16px; color: var(--faint); }

    /* Status */
    .pm-badge { display: inline-flex; align-items: center; gap: 7px; padding: 6px 12px; border-radius: 999px; font-size: 12px; font-weight: 600; white-space: nowrap; }
    .pm-badge i { width: 6px; height: 6px; border-radius: 50%; display: block; background: currentColor; }
    .pm-badge.ok { background: #ecfdf5; color: #047857; box-shadow: inset 0 0 0 1px #a7f3d0; }
    .pm-badge.off { background: #fef2f2; color: #b91c1c; box-shadow: inset 0 0 0 1px #fecaca; }
    .pm-badge.other { background: #f1f5f9; color: #475569; box-shadow: inset 0 0 0 1px #e2e8f0; }

    /* Aksi */
    .pm-actions { display: flex; align-items: center; justify-content: center; gap: 8px; }
    .pm-actions form { margin: 0; }
    .pm-act {
        display: inline-flex; align-items: center; padding: 8px 14px; border-radius: 9px;
        font-size: 12px; font-weight: 600; cursor: pointer; text-decoration: none;
        border: 1px solid transparent; font-family: inherit; line-height: 1.2;
        transition: background .15s, border-color .15s;
    }
    .pm-act.detail { background: var(--blue-soft); color: var(--blue-dark); border-color: #d3e1ff; }
    .pm-act.detail:hover { background: #dbe7ff; border-color: #b9d0ff; }
    .pm-act.edit { background: #fff8e6; color: #b45309; border-color: #fde9b0; }
    .pm-act.edit:hover { background: #fff0c7; border-color: #fcd980; }
    .pm-act.del { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
    .pm-act.del:hover { background: #fee2e2; border-color: #fca5a5; }

    /* Kosong */
    .pm-empty { padding: 72px 24px; text-align: center; }
    .pm-empty-icon { width: 68px; height: 68px; margin: 0 auto; border-radius: 20px; display: flex; align-items: center; justify-content: center; background: var(--blue-soft); color: var(--blue); }
    .pm-empty-icon svg { width: 32px; height: 32px; }
    .pm-empty h3 { margin: 20px 0 6px; font-size: 17px; font-weight: 700; color: var(--navy); }
    .pm-empty p { margin: 0 0 22px; font-size: 14px; color: var(--muted); }

    /* Pagination */
    .pm-foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 16px 26px; border-top: 1px solid var(--line); background: #fbfcfe; }
    .pm-foot p { margin: 0; font-size: 13px; color: var(--faint); }
    .pm-foot p b { color: var(--text); font-weight: 600; }

    @media (max-width: 640px) {
        .pm-stats { grid-template-columns: 1fr; }
        .pm-title { font-size: 24px; }
    }
</style>

<div class="pm">

    {{-- HEADER --}}
    <div class="pm-head">
        <div>
            <div class="pm-crumb">
                <span>PresensiQ</span>
                <span>/</span>
                <span>Pengelola</span>
                <span>/</span>
                <b>Pertemuan</b>
            </div>
            <h1 class="pm-title">Pertemuan Praktikum</h1>
            <p class="pm-sub">Kelola jadwal dan informasi pertemuan praktikum dengan mudah.</p>
        </div>

        <a href="{{ route('pengelola.meetings.create') }}" class="pm-btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Pertemuan
        </a>
    </div>


    {{-- STATISTIK --}}
    <div class="pm-stats">

        <div class="pm-stat">
            <div>
                <p class="pm-stat-label">Total Pertemuan</p>
                <h2 class="pm-stat-value">{{ $meetings->total() }}</h2>
                <p class="pm-stat-note">Seluruh jadwal pertemuan</p>
            </div>
            <div class="pm-stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                </svg>
            </div>
        </div>

        <div class="pm-stat is-navy">
            <div>
                <p class="pm-stat-label">Kelas yang Ditugaskan</p>
                <h2 class="pm-stat-value">{{ $classes->count() }}</h2>
                <p class="pm-stat-note">Total kelas dalam tanggung jawabmu</p>
            </div>
            <div class="pm-stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 19.5A2.5 2.5 0 016.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
                </svg>
            </div>
        </div>

    </div>


    {{-- DAFTAR PERTEMUAN --}}
    <div class="pm-card">

        <div class="pm-card-head">
            <div>
                <h2 class="pm-card-title">Daftar Jadwal Pertemuan</h2>
                <p class="pm-card-desc">Informasi seluruh jadwal praktikum yang dikelola.</p>
            </div>
            <div class="pm-count">
                <i></i>
                {{ $meetings->total() }} Data Pertemuan
            </div>
        </div>

        <div class="pm-scroll">
            <table class="pm-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kelas</th>
                        <th>Pertemuan</th>
                        <th>Topik</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Status</th>
                        <th class="c">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($meetings as $meeting)
                        <tr>
                            {{-- Nomor --}}
                            <td class="pm-no">{{ $meetings->firstItem() + $loop->index }}</td>

                            {{-- Kelas --}}
                            <td>
                                <span class="pm-class">{{ $meeting->practicumClass->class_code ?? '-' }}</span>
                            </td>

                            {{-- Nomor Pertemuan --}}
                            <td>
                                <span class="pm-meet">Pertemuan {{ $meeting->meeting_number }}</span>
                            </td>

                            {{-- Topik --}}
                            <td>
                                <div class="pm-topic">{{ $meeting->topic }}</div>
                            </td>

                            {{-- Tanggal --}}
                            <td class="pm-date">{{ $meeting->meeting_date?->format('d M Y') ?? '-' }}</td>

                            {{-- Waktu --}}
                            <td>
                                <span class="pm-time">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                                    </svg>
                                    {{ $meeting->start_time ? substr($meeting->start_time, 0, 5) : '-' }}
                                    -
                                    {{ $meeting->end_time ? substr($meeting->end_time, 0, 5) : '-' }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td>
                                @if ($meeting->status === 'terjadwal')
                                    <span class="pm-badge ok"><i></i>Terjadwal</span>
                                @elseif ($meeting->status === 'dibatalkan')
                                    <span class="pm-badge off"><i></i>Dibatalkan</span>
                                @else
                                    <span class="pm-badge other">{{ ucfirst($meeting->status) }}</span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td>
                                <div class="pm-actions">

                                    {{-- Detail --}}
                                    <a href="{{ route('pengelola.meetings.show', $meeting->id) }}" class="pm-act detail">
                                        Detail
                                    </a>

                                    @if ($meeting->status !== 'dibatalkan')

                                        {{-- Edit --}}
                                        <a href="{{ route('pengelola.meetings.edit', $meeting->id) }}" class="pm-act edit">
                                            Edit
                                        </a>

                                        {{-- Batalkan --}}
                                        <form action="{{ route('pengelola.meetings.destroy', $meeting->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pertemuan ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="pm-act del">
                                                Batalkan
                                            </button>
                                        </form>

                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty

                        {{-- Kondisi Kosong --}}
                        <tr>
                            <td colspan="8">
                                <div class="pm-empty">
                                    <div class="pm-empty-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                                        </svg>
                                    </div>

                                    <h3>Belum Ada Pertemuan</h3>
                                    <p>Jadwal pertemuan praktikum belum tersedia.</p>

                                    <a href="{{ route('pengelola.meetings.create') }}" class="pm-btn-primary">
                                        <span>+</span>
                                        Tambah Pertemuan
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>


        {{-- PAGINATION --}}
        @if ($meetings->hasPages())
            <div class="pm-foot">
                <p>
                    Menampilkan
                    <b>{{ $meetings->firstItem() }}</b>
                    sampai
                    <b>{{ $meetings->lastItem() }}</b>
                    dari
                    <b>{{ $meetings->total() }}</b>
                    data
                </p>

                <div>
                    {{ $meetings->links() }}
                </div>
            </div>
        @endif

    </div>

</div>
@endsection