@php
    $variant = $variant ?? 'primary';
    $type = $type ?? 'button';
@endphp
<button type="{{ $type }}" {{ $attributes->merge(['class' => 'ui-button ui-button-' . $variant]) }}>
    {{ $slot }}
</button>