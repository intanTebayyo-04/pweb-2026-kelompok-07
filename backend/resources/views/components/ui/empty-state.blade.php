<div class="ui-empty-state">
    <div class="ui-empty-icon">◇</div>
    <strong>{{ $title ?? 'Belum ada data' }}</strong>
    <p>{{ $description ?? 'Data belum tersedia.' }}</p>
    {{ $slot }}
</div>