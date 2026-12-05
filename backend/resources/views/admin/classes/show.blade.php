@extends('layouts.app')

@section('title', 'Detail Kelas Praktikum')
@section('page-title', 'Kelas Praktikum')

@section('content')
@include('admin.classes._styles')

<div class="page-header">
    <div>
        <h2 style="color:#183B66; font-size:20px; margin:0;">
            {{ $practicumClass->practicum->name }} - Kelas {{ $practicumClass->class_code }}
        </h2>
        <p class="page-description">
            {{ ucfirst($practicumClass->academicPeriod->semester) }} {{ $practicumClass->academicPeriod->academic_year }}
        </p>
    </div>

    <div>
        <a href="{{ route('admin.classes.index') }}" class="secondary-btn">Kembali</a>
        <a href="{{ route('admin.classes.edit', $practicumClass) }}" class="primary-btn">Edit kelas</a>
    </div>
</div>

<div class="form-card">
    <div class="info-grid">
        <div class="info-item">
            <span>Dosen pengampu</span>
            <strong>{{ $practicumClass->lecturer?->user?->name ?? '-' }}</strong>
        </div>
        <div class="info-item">
            <span>Asisten laboratorium</span>
            <strong>
                {{ $practicumClass->assistants->isEmpty()
                    ? 'Belum ada asisten'
                    : $practicumClass->assistants->map(fn ($a) => $a->user?->name)->filter()->implode(', ') }}
            </strong>
        </div>
        <div class="info-item">
            <span>Mahasiswa aktif</span>
            <strong>{{ $activeMemberships->count() }}</strong>
        </div>
    </div>
</div>

<div class="form-card">
    <h3 class="card-title">Tempatkan mahasiswa</h3>
    <p class="form-hint" style="margin:0 0 14px;">
        Hanya mahasiswa aktif yang belum punya kelas aktif pada praktikum dan periode ini yang muncul di daftar.
    </p>

    @if ($availableStudents->isEmpty())
        <p class="form-hint">Tidak ada mahasiswa yang tersedia untuk ditempatkan.</p>
    @else
        <form method="POST" action="{{ route('admin.classes.members.store', $practicumClass) }}" class="inline-form">
            @csrf
            <select name="student_id" class="form-control" style="min-width:280px;" required aria-label="Pilih mahasiswa">
                <option value="">Pilih mahasiswa</option>
                @foreach ($availableStudents as $student)
                    <option value="{{ $student->id }}">{{ $student->nim }} - {{ $student->full_name }}</option>
                @endforeach
            </select>
            <button type="submit" class="primary-btn">Tempatkan</button>
        </form>
        @error('student_id') <div class="form-error">{{ $message }}</div> @enderror
    @endif
</div>

<div class="table-card">
    <div class="card-head">
        <h3 class="card-title">Mahasiswa aktif di kelas ini</h3>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>NIM</th>
                    <th>Nama lengkap</th>
                    <th>Program studi</th>
                    <th>Pindahkan ke</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($activeMemberships as $index => $membership)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $membership->student->nim }}</td>
                        <td>{{ $membership->student->full_name }}</td>
                        <td>{{ $membership->student->program_studi }}</td>
                        <td>
                            @if ($transferTargets->isEmpty())
                                <span class="form-hint">Belum ada kelas lain pada praktikum dan periode ini.</span>
                            @else
                                <form method="POST"
                                      action="{{ route('admin.classes.members.transfer', [$practicumClass, $membership]) }}"
                                      class="inline-form"
                                      onsubmit="return confirm('Pindahkan {{ addslashes($membership->student->full_name) }} ke kelas tujuan? Riwayat kelas ini tetap tersimpan.')">
                                    @csrf
                                    <select name="target_class_id" class="form-control" required aria-label="Kelas tujuan">
                                        <option value="">Pilih kelas</option>
                                        @foreach ($transferTargets as $target)
                                            <option value="{{ $target->id }}">Kelas {{ $target->class_code }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="secondary-btn">Pindahkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5"><div class="empty-state">Belum ada mahasiswa aktif di kelas ini.</div></td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="table-card">
    <div class="card-head">
        <h3 class="card-title">Riwayat anggota kelas</h3>
        <p class="form-hint" style="margin:0;">Mahasiswa yang pernah dipindahkan dari kelas ini. Data presensi dan nilainya tetap tersimpan.</p>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama lengkap</th>
                    <th>Status</th>
                    <th>Terakhir diubah</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($historyMemberships as $membership)
                    <tr>
                        <td>{{ $membership->student->nim }}</td>
                        <td>{{ $membership->student->full_name }}</td>
                        <td><span class="status status-dipindahkan">{{ ucfirst($membership->status) }}</span></td>
                        <td>{{ $membership->updated_at->translatedFormat('d F Y, H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4"><div class="empty-state">Belum ada riwayat pemindahan.</div></td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
