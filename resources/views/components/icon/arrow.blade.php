@props([
    'direction' => 'right',
])

@php
    $paths = [
        'right' => 'M4.5 12h15m0 0-5.5-5.5M19.5 12l-5.5 5.5',
        'left' => 'M19.5 12h-15m0 0 5.5 5.5M4.5 12l5.5-5.5',
        'up' => 'M12 19.5v-15m0 0-5.5 5.5M12 4.5l5.5 5.5',
        'down' => 'M12 4.5v15m0 0 5.5-5.5M12 19.5l-5.5-5.5',
        'up-right' => 'M6.5 17.5 17.5 6.5m0 0H9m8.5 0V15',
    ];

    $path = $paths[$direction] ?? $paths['right'];
    $classAttr = (string) $attributes->get('class', '');
    $hasCustomSize = preg_match('/\b(h|w|size)-/', $classAttr) === 1;
@endphp

<svg
    {{ $attributes->merge([
        'class' => 'inline-block shrink-0' . ($hasCustomSize ? '' : ' h-[1.1em] w-[1.1em]'),
        'viewBox' => '0 0 24 24',
        'fill' => 'none',
        'stroke' => 'currentColor',
        'stroke-width' => '2',
        'aria-hidden' => 'true',
    ]) }}
>
    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}" />
</svg>
