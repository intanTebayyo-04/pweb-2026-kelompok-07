@extends('layouts.app')

@section('title', $title)
@section('page-title', $title)

@push('styles')
<style>
    .mod-header { margin-bottom: 20px; }
    .mod-header h2 { font-family: 'Poppins', sans-serif; font-size: 20px; color: var(--navy); }
    .mod-header p { margin-top: 4px; font-size: 13px; color: var(--muted); }
    .mod-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 22px; }
    .mod-card { background: var(--white); border: 1px solid var(--border); border-radius: 12px; padding: 18px 20px; }
    .mod-card-label { font-size: 12px; color: var(--muted); font-weight: 500; }
    .mod-card-val { font-family: 'Poppins', sans-serif; font-size: 22px; font-weight: 700; color: var(--navy); margin: 6px 0 4px; }
    .mod-card-note { font-size: 11px; color: #8793A3; }
    .mod-table-wrap { background: var(--white); border: 1px solid var(--border); border-radius: 12px; overflow-x: auto; }
    .mod-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 13px; }
    .mod-table th { background: #F8FAFC; color: var(--muted); font-size: 11px; text-transform: uppercase; letter-spacing: .5px; padding: 13px 16px; border-bottom: 1px solid var(--border); }
    .mod-table td { padding: 13px 16px; border-bottom: 1px solid var(--border); color: var(--text); }
    .mod-table tr:last-child td { border-bottom: none; }
    .mod-badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; background: #E8F7EE; color: #176B3A; }
    .mod-form { background: var(--white); border: 1px solid var(--border); border-radius: 12px; padding: 22px; max-width: 600px; }
    .mod-group { margin-bottom: 16px; }
    .mod-group label { display: block; font-size: 12px; font-weight: 600; color: var(--text); margin-bottom: 6px; }
    .mod-input { width: 100%; padding: 10px 12px; border: 1px solid var(--border); border-radius: 8px; font-size: 13px; }
    .mod-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .mod-btn { background: var(--primary); color: white; border: none; border-radius: 8px; padding: 10px 18px; font-size: 13px; font-weight: 600; cursor: pointer; }
    .mod-btn:hover { background: var(--navy); }
</style>
@endpush

@section('content')
<div class="mod-header">
    <h2>{{ $title }}</h2>
    <p>{{ $subtitle }}</p>
</div>

@if (!empty($stats))
    <div class="mod-stats">
        @foreach ($stats as $stat)
            <div class="mod-card">
                <div class="mod-card-label">{{ $stat['label'] }}</div>
                <div class="mod-card-val">{{ $stat['value'] }}</div>
                <div class="mod-card-note">{{ $stat['note'] }}</div>
            </div>
        @endforeach
    </div>
@endif

@if (!empty($isSettings))
    <form method="POST" action="{{ route('admin.settings.update') }}" class="mod-form">
        @csrf
        <div class="mod-group">
            <label>Periode Akademik Aktif</label>
            <input type="text" name="active_period" value="{{ $settings['active_period'] }}" class="mod-input">
        </div>
        <div class="mod-grid-2">
            <div class="mod-group">
                <label>Minimal Kehadiran (%)</label>
                <input type="number" name="min_attendance" min="0" max="100" value="{{ $settings['min_attendance'] }}" class="mod-input">
            </div>
            <div class="mod-group">
                <label>Toleransi Keterlambatan (Menit)</label>
                <input type="number" name="late_tolerance" min="0" max="120" value="{{ $settings['late_tolerance'] }}" class="mod-input">
            </div>
        </div>
        <div class="mod-group">
            <label>Status Pengisian Presensi</label>
            <select name="allow_attendance" class="mod-input">
                <option value="1" {{ ($settings['allow_attendance'] ?? '1') === '1' ? 'selected' : '' }}>Dibuka untuk Pengelola</option>
                <option value="0" {{ ($settings['allow_attendance'] ?? '1') === '0' ? 'selected' : '' }}>Ditutup Sementara</option>
            </select>
        </div>
        <button type="submit" class="mod-btn">Simpan Pengaturan</button>
    </form>
@else
    <div class="mod-table-wrap">
        <table class="mod-table">
            <thead>
                <tr>
                    @foreach ($columns as $col)
                        <th>{{ $col }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                    <tr>
                        @foreach ($row as $index => $cell)
                            <td>
                                @if ($index === count($row) - 1)
                                    <span class="mod-badge">{{ $cell }}</span>
                                @elseif ($index === 1)
                                    <strong>{{ $cell }}</strong>
                                @else
                                    {{ $cell }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($columns) }}" style="text-align: center; color: var(--muted); padding: 28px;">
                            Belum ada data pada modul ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endif
@endsection