@props(['value'])
@php
    $key = mb_strtolower((string)$value);
    [$color, $label] = match($key) {
        'activo' => ['green','Activo'],
        'aprobado' => ['green','Aprobado'],
        'pendiente' => ['yellow','Pendiente'],
        'anulado' => ['secondary','Anulado'],
        default => ['secondary', ucfirst($key)],
    };
@endphp
<span class="status-badge status-{{ $color }}"><span class="status-dot"></span>{{ $label }}</span>
