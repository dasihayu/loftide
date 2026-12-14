@php
    $packagePrice = trim((string) ($package['price'] ?? ''));
    $resolvedPrice = $packagePrice !== '' ? $packagePrice : 'Harga disepakati setelah lingkup jelas.';
    $seoTitle = $package['label'] . ' | Paket Layanan ' . $siteSettings->site_name;
    $packageWhatsappUrl = $siteSettings->whatsappUrl("Halo tim Loftide, saya ingin tanya dulu tentang paket {$package['label']}.");
@endphp

<x-layouts.public
    :title="$seoTitle"
    :metaDescription="$package['description']"
    :canonical="route('public.services.show', ['package' => $package['value']])"
>
    <section class="relative overflow-hidden border-b border-line bg-surface">
        <div
            class="pointer-events-none absolute inset-x-0 top-0 h-[320px] opacity-60"
            style="background: radial-gradient(70% 60% at 72% 15%, #eff3f2 0%, rgba(255,255,255,0) 75%);"
            aria-hidden="true"
        ></div>

        <div class="relative mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
            <a
                href="{{ route('public.services.index') }}"
                class="inline-flex items-center gap-2 font-mono text-xs font-semibold text-primary transition hover:text-primary-hover"
            >
                <span aria-hidden="true">&larr;</span>
                <span>Kembali ke semua paket</span>
            </a>

            <div class="mt-8 max-w-3xl">
                <p class="font-mono text-xs font-medium uppercase tracking-[0.14em] text-primary-600">
                    Detail Paket
                </p>
                <h1 class="mt-3 text-[30px] font-semibold leading-[1.12] tracking-[-0.03em] text-ink sm:text-5xl sm:leading-[1.06]">
                    {{ $package['label'] }}
                </h1>
                <p class="mt-4 text-[15px] leading-relaxed text-ink-muted sm:text-lg">
                    {{ $package['description'] }}
                </p>
            </div>
        </div>
    </section>

    <section class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-8">
            <article class="rounded-2xl border border-line bg-surface p-5 sm:p-7 lg:col-span-8">
                @if ($package['includes'] !== [])
                    <div>
                        <p class="font-mono text-xs font-semibold uppercase tracking-[0.12em] text-primary-700">
                            Yang Anda dapatkan
                        </p>
                        <ul class="mt-4 space-y-3 text-sm leading-relaxed text-ink sm:text-base">
                            @foreach ($package['includes'] as $item)
                                <li class="flex items-start gap-3">
                                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                                    </svg>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($package['excludes'] !== [])
                    <div class="mt-8 border-t border-line pt-6">
                        <p class="font-mono text-xs font-semibold uppercase tracking-[0.12em] text-ink-muted">
                            Tidak termasuk
                        </p>
                        <ul class="mt-4 space-y-3 text-sm leading-relaxed text-ink-muted sm:text-base">
                            @foreach ($package['excludes'] as $item)
                                <li class="flex items-start gap-3">
                                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-ink-muted/70" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" d="M6 12h12" />
                                    </svg>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </article>

            <aside class="flex flex-col rounded-2xl border border-primary-200 bg-primary-soft p-5 sm:p-7 lg:col-span-4">
                <p class="font-mono text-xs font-semibold uppercase tracking-[0.12em] text-primary-800">
                    Informasi Paket
                </p>

                <dl class="mt-5 space-y-5">
                    <div>
                        <dt class="text-sm text-primary-900/70">Harga</dt>
                        <dd class="mt-1 text-lg font-semibold leading-snug text-primary-950">
                            {{ $resolvedPrice }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-primary-900/70">Skema kerja</dt>
                        <dd class="mt-1 text-sm font-medium leading-relaxed text-primary-950">
                            {{ $package['basis'] }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-primary-900/70">Estimasi waktu</dt>
                        <dd class="mt-1 text-sm font-medium leading-relaxed text-primary-950">
                            {{ $package['timeline'] }}
                        </dd>
                    </div>
                </dl>

                <div class="mt-auto space-y-2.5 pt-7">
                    <a
                        href="{{ route('public.orders.create', ['paket' => $package['value']]) }}"
                        class="btn-sweep btn-sweep-primary inline-flex w-full items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-primary/30"
                    >
                        <span>{{ $package['cta'] }}</span>
                        <span class="btn-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                    @if ($packageWhatsappUrl)
                        <a
                            href="{{ $packageWhatsappUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-primary-300 bg-surface px-4 py-2.5 text-sm font-medium text-primary-900 transition hover:border-primary hover:text-primary"
                        >
                            <span>Tanya paket ini via WhatsApp</span>
                            <span aria-hidden="true">&nearr;</span>
                        </a>
                    @endif
                    <p class="pt-0.5 text-xs leading-relaxed text-primary-900/70">
                        Belum ada biaya saat mengisi form. Penawaran final disusun setelah lingkup kebutuhan disepakati.
                    </p>
                </div>
            </aside>
        </div>

        <div class="mt-8 border-t border-line pt-5">
            <a
                href="{{ route('public.services.index') }}"
                class="inline-flex items-center gap-2 font-mono text-xs font-semibold text-primary transition hover:text-primary-hover"
            >
                <span aria-hidden="true">&larr;</span>
                <span>Lihat paket lainnya</span>
            </a>
        </div>
    </section>
</x-layouts.public>
