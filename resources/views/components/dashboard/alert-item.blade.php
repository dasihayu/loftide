@props([
    'title',
    'detail',
    'timestamp' => null,
    'variant' => 'danger',
    'actionLabel' => null,
    'actionHref' => '#',
])

@php
    $styles = match ($variant) {
        'info' => [
            'wrapper' => 'border-line border-l-primary bg-primary-soft/60',
            'title' => 'text-primary-900',
            'detail' => 'text-ink-muted',
            'meta' => 'text-primary-700',
        ],
        'neutral' => [
            'wrapper' => 'border-line border-l-line-strong bg-surface-subtle',
            'title' => 'text-ink',
            'detail' => 'text-ink-muted',
            'meta' => 'text-ink-muted',
        ],
        default => [
            'wrapper' => 'border-danger/20 border-l-danger bg-danger-soft',
            'title' => 'text-danger',
            'detail' => 'text-danger/85',
            'meta' => 'text-danger/75',
        ],
    };
@endphp

<div {{ $attributes->merge(['class' => 'rounded-xl border border-l-4 px-4 py-3 ' . $styles['wrapper']]) }}>
    <div class="flex items-start justify-between gap-2">
        <p class="text-sm font-semibold leading-snug {{ $styles['title'] }}">
            {{ $title }}
        </p>
        @if ($timestamp)
            <span class="shrink-0 font-mono text-[11px] font-medium tabular-nums {{ $styles['meta'] }}">
                {{ $timestamp }}
            </span>
        @endif
    </div>

    <p class="mt-1 text-xs leading-relaxed {{ $styles['detail'] }}">
        {{ $detail }}
    </p>

    @if ($actionLabel)
        <a
            href="{{ $actionHref }}"
            class="mt-2 inline-flex items-center gap-1 font-mono text-[11px] font-semibold underline-offset-2 hover:underline {{ $styles['title'] }}"
        >
            <span>{{ $actionLabel }}</span>
            <span aria-hidden="true">&rarr;</span>
        </a>
    @endif
</div>
