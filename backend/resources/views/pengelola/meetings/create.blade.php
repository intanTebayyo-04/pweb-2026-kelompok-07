@extends('layouts.app')

@section('title', 'Tambah Pertemuan')

@section('content')

<style>
    .pf {
        --navy: #173a63;
        --blue: #2563eb;
        --blue-dark: #1d4ed8;
        --text: #1e293b;
        --muted: #64748b;
        --faint: #94a3b8;
        --line: #dfe5ee;
        --danger: #dc2626;
        max-width: 760px;
        display: flex;
        flex-direction: column;
        gap: 24px;
        padding: 8px 0 40px;
        color: var(--text);
    }
    .pf * { box-sizing: border-box; }

    .pf-crumb { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; font-size: 13px; color: var(--faint); margin-bottom: 10px; }
    .pf-crumb b { color: var(--blue); font-weight: 600; }
    .pf-title { margin: 0; font-size: 28px; line-height: 1.2; font-weight: 800; letter-spacing: -0.02em; color: var(--navy); }
    .pf-sub { margin: 8px 0 0; font-size: 14px; color: var(--muted); }

    .pf-card {
        background: #fff; border: 1px solid #e6ebf2; border-radius: 18px;
        box-shadow: 0 1px 2px rgba(23, 58, 99, .04); overflow: hidden;
    }
    .pf-body { padding: 28px; display: flex; flex-direction: column; gap: 22px; }

    .pf-section { display: flex; align-items: center; gap: 10px; margin: 0; font-size: 12px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--navy); }
    .pf-section::after { content: ""; flex: 1; height: 1px; background: #e6ebf2; }

    .pf-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; }
    .pf-full { grid-column: 1 / -1; }

    .pf-field { display: flex; flex-direction: column; gap: 8px; }
    .pf-label { font-size: 13px; font-weight: 600; color: var(--text); }
    .pf-label span { color: var(--danger); margin-left: 2px; }

    .pf-input {
        width: 100%; height: 46px; padding: 0 14px;
        border: 1px solid var(--line); border-radius: 12px;
        background: #fff; color: var(--text);
        font-size: 14px; font-family: inherit;
        outline: none; transition: border-color .15s, box-shadow .15s, background .15s;
    }
    .pf-input::placeholder { color: #a8b3c4; }
    .pf-input:hover { border-color: #c7d1e0; }
    .pf-input:focus { border-color: var(--blue); box-shadow: 0 0 0 4px rgba(37, 99, 235, .12); }
    .pf-input.is-error { border-color: var(--danger); background: #fffafa; }
    .pf-input.is-error:focus { box-shadow: 0 0 0 4px rgba(220, 38, 38, .12); }
    select.pf-input { cursor: pointer; }
    .pf-error { margin: 0; font-size: 12px; font-weight: 500; color: var(--danger); }

    .pf-warn {
        display: flex; align-items: flex-start; gap: 10px;
        margin: 0; padding: 12px 14px; border-radius: 12px;
        background: #fffbeb; border: 1px solid #fde68a;
        font-size: 13px; font-weight: 500; color: #b45309;
    }
    .pf-warn svg { width: 18px; height: 18px; flex-shrink: 0; margin-top: 1px; }

    .pf-foot {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: 12px;
        padding: 18px 28px; border-top: 1px solid #e6ebf2; background: #fbfcfe;
    }
    .pf-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        height: 44px; padding: 0 22px; border-radius: 12px;
        font-size: 14px; font-weight: 600; font-family: inherit;
        text-decoration: none; cursor: pointer; border: 1px solid transparent;
        transition: transform .2s, background .2s, box-shadow .2s, border-color .2s;
    }
    .pf-btn.ghost { background: #fff; color: var(--muted); border-color: var(--line); }
    .pf-btn.ghost:hover { background: #f6f8fc; color: var(--text); border-color: #c7d1e0; }
    .pf-btn.primary { background: var(--blue); color: #fff; box-shadow: 0 8px 20px -6px rgba(37, 99, 235, .45); }
    .pf-btn.primary:hover { background: var(--blue-dark); transform: translateY(-2px); }
    .pf-btn.primary:disabled { opacity: .5; cursor: not-allowed; transform: none; box-shadow: none; }
    .pf-btn svg { width: 18px; height: 18px; }

    @media (max-width: 640px) {
        .pf-grid { grid-template-columns: 1fr; }
        .pf-body { padding: 20px; }
        .pf-foot { padding: 16px 20px; flex-direction: column-reverse; }
        .pf-btn { width: 100%; }
        .pf-title { font-size: 24px; }
    }
</style>

<div class="pf">

    {{-- Header --}}
    <div>
        <div class="pf-crumb">
            <span>PresensiQ</span>
            <span>/</span>
            <span>Pengelola</span>
            <span>/</span>
            <b>Pertemuan Praktikum</b>
        </div>
        <h1 class="pf-title">Tambah Pertemuan</h1>
        <p class="pf-sub">Masukkan informasi jadwal pertemuan praktikum.</p>
    </div>

    {{-- Form --}}
    <form action="{{ route('pengelola.meetings.store') }}" method="POST" class="pf-card">
        @csrf

        <div class="pf-body">

            <h2 class="pf-section">Informasi Pertemuan</h2>

            <div class="pf-grid">

                {{-- Pilih Kelas --}}
                <div class="pf-field pf-full">
                    <label for="class_id" class="pf-label">Kelas Praktikum <span>*</span></label>

                    <select name="class_id"
                            id="class_id"
                            required
                            class="pf-input @error('class_id') is-error @enderror">

                        <option value="">-- Pilih Kelas --</option>

                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}"
                                {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->class_code }}
                                - {{ $class->practicum->name ?? 'Praktikum' }}
                                - {{ $class->academicPeriod->name ?? 'Periode' }}
                            </option>
                        @endforeach
                    </select>

                    @error('class_id')
                        <p class="pf-error">{{ $message }}</p>
                    @enderror

                    @if ($classes->isEmpty())
                        <p class="pf-warn">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/>
                            </svg>
                            Belum ada kelas yang ditugaskan kepada Anda.
                        </p>
                    @endif
                </div>

                {{-- Nomor Pertemuan --}}
                <div class="pf-field">
                    <label for="meeting_number" class="pf-label">Nomor Pertemuan <span>*</span></label>

                    <input type="number"
                           name="meeting_number"
                           id="meeting_number"
                           min="1"
                           value="{{ old('meeting_number') }}"
                           required
                           placeholder="Contoh: 1"
                           class="pf-input @error('meeting_number') is-error @enderror">

                    @error('meeting_number')
                        <p class="pf-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tanggal --}}
                <div class="pf-field">
                    <label for="meeting_date" class="pf-label">Tanggal Pertemuan <span>*</span></label>

                    <input type="date"
                           name="meeting_date"
                           id="meeting_date"
                           value="{{ old('meeting_date') }}"
                           required
                           class="pf-input @error('meeting_date') is-error @enderror">

                    @error('meeting_date')
                        <p class="pf-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Topik --}}
                <div class="pf-field pf-full">
                    <label for="topic" class="pf-label">Topik Pertemuan <span>*</span></label>

                    <input type="text"
                           name="topic"
                           id="topic"
                           value="{{ old('topic') }}"
                           required
                           maxlength="255"
                           placeholder="Contoh: Pengenalan Dasar Pemrograman Web"
                           class="pf-input @error('topic') is-error @enderror">

                    @error('topic')
                        <p class="pf-error">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <h2 class="pf-section">Waktu Pelaksanaan</h2>

            {{-- Waktu --}}
            <div class="pf-grid">

                <div class="pf-field">
                    <label for="start_time" class="pf-label">Waktu Mulai <span>*</span></label>

                    <input type="time"
                           name="start_time"
                           id="start_time"
                           value="{{ old('start_time') }}"
                           required
                           class="pf-input @error('start_time') is-error @enderror">

                    @error('start_time')
                        <p class="pf-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pf-field">
                    <label for="end_time" class="pf-label">Waktu Selesai <span>*</span></label>

                    <input type="time"
                           name="end_time"
                           id="end_time"
                           value="{{ old('end_time') }}"
                           required
                           class="pf-input @error('end_time') is-error @enderror">

                    @error('end_time')
                        <p class="pf-error">{{ $message }}</p>
                    @enderror
                </div>

            </div>

        </div>

        {{-- Tombol --}}
        <div class="pf-foot">
            <a href="{{ route('pengelola.meetings.index') }}" class="pf-btn ghost">
                Kembali
            </a>

            <button type="submit"
                    {{ $classes->isEmpty() ? 'disabled' : '' }}
                    class="pf-btn primary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Pertemuan
            </button>
        </div>
    </form>

</div>
@endsection