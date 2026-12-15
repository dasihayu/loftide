@props([
    'direction' => 'right',
])

@php
    $icons = [
        'right' => 'fa-solid fa-arrow-right',
        'left' => 'fa-solid fa-arrow-left',
        'up' => 'fa-solid fa-arrow-up',
        'down' => 'fa-solid fa-arrow-down',
        'up-right' => 'fa-solid fa-arrow-up-right-from-square',
    ];

    $iconClass = $icons[$direction] ?? $icons['right'];
    $sizeClass = $direction === 'up-right' ? 'text-[0.82em]' : 'text-[0.9em]';
@endphp

<i
    {{ $attributes->merge([
        'class' => $iconClass . ' ' . $sizeClass . ' shrink-0 leading-none',
        'aria-hidden' => 'true',
    ]) }}
></i>
