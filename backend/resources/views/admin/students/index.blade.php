@extends('layouts.app')

@section('title', 'Data Mahasiswa')
@section('page-title', 'Data Mahasiswa')

@section('content')
<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .page-description {
        color: #64748B;
        font-size: 14px;
        margin-top: 6px;
    }

    .primary-btn {
        display: inline-block;
        background: #3478C8;
        color: white;
        padding: 11px 17px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .primary-btn:hover {
        background: #183B66;
    }

    .table-card {
        background: white;
        border: 1px solid #E5EAF1;
        border-radius: 12px;
        overflow: hidden;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    th, td {
        padding: 15px 18px;
        text-align: left;
        border-bottom: 1px solid #E5EAF1;
        font-size: 13px;
    }

    th {
        background: #F7F9FC;
        color: #475569;
        font-weight: 600;
    }

    td {
        color: #334155;
    }

    .serial {
        color: #183B66;
        font-weight: 600;
    }

    .action-link {
        color: #3478C8;
        text-decoration: none;
        font-weight: 600;
        margin-right: 10px;
    }

    .status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-aktif {
        background: #DCFCE7;
        color: #166534;
    }

    .status-nonaktif {
        background: #FEE2E2;
        color: #991B1B;
    }

    .toggle-btn {
        border: none;
        background: none;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
    }

    .deactivate-btn {
        color: #DC2626;
    }

    .activate-btn {
        color: #15803D;
    }

    .alert-success {
        background: #DCFCE7;
        color: #166534;
        padding: 13px 16px;
        border-radius: 8px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .alert-error {
        background: #FEE2E2;
        color: #991B1B;
        padding: 13px 16px;
        border-radius: 8px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .empty-state {
        text-align: center;
        padding: 45px 20px;
        color: #64748B;
    }

    .pagination {
        padding: 16px;
    }
</style>

<div class="page-header">
    <div>
        <h2 style="color:#183B66; font-size:20px; margin:0;">
            Daftar Mahasiswa
        </h2>

        <p class="page-description">
            Kelola identitas, akun, status, dan nomor seri mahasiswa.
        </p>
    </div>

    <a href="{{ route('admin.students.create') }}" class="primary-btn">
        + Tambah Mahasiswa
    </a>
</div>

@if (session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert-error">
        {{ session('error') }}
    </div>
@endif

<div class="table-card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>NIM</th>
                    <th>Nama Lengkap</th>
                    <th>Program Studi</th>
                    <th>Email</th>
                    <th>Nomor Seri</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($students as $index => $student)
                    <tr>
                        <td>{{ $students->firstItem() + $index }}</td>
                        <td>{{ $student->nim }}</td>
                        <td>{{ $student->full_name }}</td>
                        <td>{{ $student->program_studi }}</td>
                        <td>{{ $student->user?->email ?? '-' }}</td>

                        <td class="serial">
                            {{ $student->serialNumber?->serial_number ?? 'Belum diterbitkan' }}
                        </td>

                        <td>
                            <span class="status {{ $student->status === 'aktif' ? 'status-aktif' : 'status-nonaktif' }}">
                                {{ ucfirst($student->status) }}
                            </span>
                        </td>

                        <td>
                            <a
                                href="{{ route('admin.students.edit', $student) }}"
                                class="action-link"
                            >
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.students.toggle-status', $student) }}"
                                method="POST"
                                style="display:inline;"
                                onsubmit="return confirm('Yakin ingin {{ $student->status === 'aktif' ? 'menonaktifkan' : 'mengaktifkan kembali' }} mahasiswa ini?')"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="toggle-btn {{ $student->status === 'aktif' ? 'deactivate-btn' : 'activate-btn' }}"
                                >
                                    {{ $student->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                Belum ada data mahasiswa.
                                Silakan tambahkan mahasiswa terlebih dahulu.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $students->links() }}
    </div>
</div>
@endsection