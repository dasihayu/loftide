@props([
    'label',
    'value',
    'subvalue' => null,
    'delta' => null,
    'deltaTone' => 'positive',
    'unit' => null,
])

@php
    $deltaClasses = match ($deltaTone) {
        'danger' => 'text-danger bg-danger-soft border-danger/20',
        'neutral' => 'text-ink-muted bg-surface-subtle border-line',
        default => 'text-primary-700 bg-primary-soft border-primary-200/80',
    };
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col justify-between rounded-2xl border border-line bg-surface p-5']) }}>
    <div class="flex items-center justify-between gap-3">
        <span class="font-mono text-[11px] font-semibold uppercase tracking-[0.12em] text-ink-muted">
            {{ $label }}
        </span>

        @isset($icon)
            <span class="flex h-8 w-8 items-center justify-center rounded-lg border border-line bg-surface-subtle text-primary">
                {{ $icon }}
            </span>
        @endisset
    </div>

    <div class="mt-4 flex items-baseline gap-2">
        <span class="font-mono text-[32px] font-bold leading-none tracking-tight tabular-nums text-ink">
            {{ $value }}
        </span>
        @if ($unit)
            <span class="font-mono text-xs font-medium text-ink-muted">
                {{ $unit }}
            </span>
        @endif
    </div>

    <div class="mt-4 flex items-center justify-between gap-2 border-t border-line/80 pt-3">
        @if ($subvalue)
            <span class="font-mono text-xs tabular-nums text-ink-muted">
                {{ $subvalue }}
            </span>
        @else
            <span></span>
        @endif

        @if ($delta)
            <span class="inline-flex items-center rounded-md border px-2 py-0.5 font-mono text-[11px] font-semibold tabular-nums {{ $deltaClasses }}">
                {{ $delta }}
            </span>
        @endif
    </div>
</div>
