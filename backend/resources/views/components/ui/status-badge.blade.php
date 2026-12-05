@php
    $normalizedStatus = strtolower((string) $status);
    $statusClass = match ($normalizedStatus) {
        'aktif', 'active', 'selesai', 'hadir', 'lulus' => 'success',
        'nonaktif', 'inactive', 'gagal', 'tidak hadir' => 'danger',
        'menunggu', 'pending', 'proses' => 'warning',
        default => 'neutral',
    };
@endphp
<span class="ui-badge ui-badge-{{ $statusClass }}">
    {{ ucfirst($status) }}
</span>