@props([
    'title',
    'subtitle' => null,
    'flush' => false,
])

<section {{ $attributes->merge(['class' => 'flex flex-col rounded-2xl border border-line bg-surface']) }}>
    <header class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-5 py-4">
        <div class="min-w-0">
            <h2 class="text-base font-semibold tracking-tight text-ink">
                {{ $title }}
            </h2>
            @if ($subtitle)
                <p class="mt-0.5 text-xs text-ink-muted">
                    {{ $subtitle }}
                </p>
            @endif
        </div>

        @isset($headerActions)
            <div class="flex items-center gap-2">
                {{ $headerActions }}
            </div>
        @endisset
    </header>

    <div class="{{ $flush ? '' : 'p-5' }} flex-1">
        {{ $slot }}
    </div>

    @isset($footer)
        <footer class="border-t border-line px-5 py-3.5">
            {{ $footer }}
        </footer>
    @endisset
</section>
