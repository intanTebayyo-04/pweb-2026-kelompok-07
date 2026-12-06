<div class="ui-stat-card">
    <div class="ui-stat-label">{{ $label }}</div>
    <div class="ui-stat-value">{{ $value }}</div>
    @isset($description)
        <div class="ui-stat-description">{{ $description }}</div>
    @endisset
</div>