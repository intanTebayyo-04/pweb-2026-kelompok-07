@extends('layouts.app')

@section('title', 'Kelas Praktikum')
@section('page-title', 'Kelas Praktikum')

@section('content')
@include('admin.classes._styles')

<div class="page-header">
    <div>
        <h2 style="color:#183B66; font-size:20px; margin:0;">Daftar Kelas Praktikum</h2>
        <p class="page-description">Kelola kelas, penempatan mahasiswa, serta dosen dan asisten pengampu.</p>
    </div>

    <a href="{{ route('admin.classes.create') }}" class="primary-btn">+ Tambah Kelas</a>
</div>

<form method="GET" action="{{ route('admin.classes.index') }}" class="toolbar">
    <div class="form-group">
        <label for="practicum_id">Praktikum</label>
        <select id="practicum_id" name="practicum_id" class="form-control">
            <option value="">Semua praktikum</option>
            @foreach ($practicums as $practicum)
                <option value="{{ $practicum->id }}" @selected(request('practicum_id') == $practicum->id)>
                    {{ $practicum->code }} - {{ $practicum->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="academic_period_id">Periode</label>
        <select id="academic_period_id" name="academic_period_id" class="form-control">
            <option value="">Semua periode</option>
            @foreach ($periods as $period)
                <option value="{{ $period->id }}" @selected(request('academic_period_id') == $period->id)>
                    {{ ucfirst($period->semester) }} {{ $period->academic_year }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="secondary-btn">Terapkan filter</button>
    @if (request()->hasAny(['practicum_id', 'academic_period_id']))
        <a href="{{ route('admin.classes.index') }}" class="secondary-btn">Reset</a>
    @endif
</form>

<div class="table-card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Praktikum</th>
                    <th>Periode</th>
                    <th>Kode Kelas</th>
                    <th>Dosen</th>
                    <th>Mahasiswa Aktif</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($classes as $index => $class)
                    <tr>
                        <td>{{ $classes->firstItem() + $index }}</td>
                        <td>{{ $class->practicum->name }}</td>
                        <td>{{ ucfirst($class->academicPeriod->semester) }} {{ $class->academicPeriod->academic_year }}</td>
                        <td><strong style="color:#183B66;">{{ $class->class_code }}</strong></td>
                        <td>{{ $class->lecturer?->user?->name ?? '-' }}</td>
                        <td>{{ $class->active_members_count }}</td>
                        <td>
                            <a href="{{ route('admin.classes.show', $class) }}" class="action-link">Detail</a>
                            <a href="{{ route('admin.classes.edit', $class) }}" class="action-link">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                Belum ada kelas praktikum. Klik "Tambah Kelas" untuk membuat kelas pertama.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">{{ $classes->links() }}</div>
</div>
@endsection
