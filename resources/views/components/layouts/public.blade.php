@props([
    'title' => null,
    'metaDescription' => null,
    'metaKeywords' => null,
    'canonical' => null,
    'ogImage' => null,
    'ogType' => 'website',
])

@php
    $resolvedTitle = $title ?: $siteSettings->meta_title;
    $resolvedDescription = $metaDescription ?: ($siteSettings->meta_description ?: $siteSettings->hero_description);
    $resolvedOgImage = $ogImage ?: $siteSettings->ogImageUrl();
    $whatsappUrl = $siteSettings->whatsappUrl();
    $socials = $siteSettings->socialLinks();
    $primaryCtaUrl = $siteSettings->contact_form_enabled ? route('home').'#contact' : route('public.orders.create');
    $showFloatingSupport = $siteSettings->live_support_enabled && ! request()->routeIs('support.*');
    $floatingSupportAgentsCount = 0;
    $floatingActiveTicket = null;

    if ($showFloatingSupport) {
        $floatingSupportAgentsCount = \App\Models\User::query()->where('is_available', true)->count();
        $floatingSupportToken = (string) request()->cookie(\App\Http\Controllers\PublicSupportController::TICKET_COOKIE, '');
        if ($floatingSupportToken !== '') {
            $floatingActiveTicket = \App\Models\SupportTicket::query()
                ->where('public_token', $floatingSupportToken)
                ->first();
        }
    }
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $resolvedTitle }}</title>
        @if ($resolvedDescription)
            <meta name="description" content="{{ $resolvedDescription }}">
        @endif
        @if ($metaKeywords || $siteSettings->meta_keywords)
            <meta name="keywords" content="{{ $metaKeywords ?: $siteSettings->meta_keywords }}">
        @endif

        @if ($canonical)
            <link rel="canonical" href="{{ $canonical }}">
        @endif

        <meta property="og:title" content="{{ $resolvedTitle }}">
        @if ($resolvedDescription)
            <meta property="og:description" content="{{ $resolvedDescription }}">
        @endif
        <meta property="og:type" content="{{ $ogType }}">
        <meta property="og:image" content="{{ $resolvedOgImage }}">

        <link rel="icon" type="{{ $siteSettings->faviconMimeType() }}" href="{{ $siteSettings->faviconUrl() }}">
        <link rel="apple-touch-icon" href="{{ $siteSettings->faviconUrl() }}">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-dvh flex-col overflow-x-clip bg-surface-subtle text-ink antialiased selection:bg-primary-100 selection:text-primary-900">
        {{-- Smart Auto-Hide Sticky Public Header --}}
        <header data-public-header class="public-header sticky top-0 z-40 shrink-0 border-b border-transparent bg-surface/92 backdrop-blur-md">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 focus:outline-none sm:gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-surface sm:h-9 sm:w-9">
                        <img
                            src="{{ $siteSettings->logoUrl() }}"
                            alt="{{ $siteSettings->site_name }} logo"
                            class="h-full w-full scale-125 object-contain"
                        >
                    </span>
                    <span class="flex flex-col">
                        <span class="text-[15px] font-semibold leading-tight tracking-tight text-ink">
                            {{ $siteSettings->site_name }}
                        </span>
                        <span class="font-mono text-[10px] font-medium uppercase tracking-[0.14em] text-ink-muted">
                            {{ $siteSettings->site_subtitle }}
                        </span>
                    </span>
                </a>

                <nav aria-label="Navigasi utama" class="hidden items-center gap-7 text-sm font-medium text-ink-muted md:flex">
                    <a
                        href="{{ route('public.services.index') }}"
                        class="transition hover:text-ink {{ request()->routeIs('public.services.*') ? 'font-semibold text-primary' : '' }}"
                    >
                        Layanan
                    </a>
                    <a
                        href="{{ route('public.projects.index') }}"
                        class="transition hover:text-ink {{ request()->routeIs('public.projects.*') ? 'font-semibold text-primary' : '' }}"
                    >
                        Karya
                    </a>
                    <a
                        href="{{ route('public.blog.index') }}"
                        class="transition hover:text-ink {{ request()->routeIs('public.blog.*') ? 'font-semibold text-primary' : '' }}"
                    >
                        Blog
                    </a>
                    @if ($siteSettings->live_support_enabled)
                        <a
                            href="{{ route('support.index') }}"
                            class="transition hover:text-ink {{ request()->routeIs('support.*') ? 'font-semibold text-primary' : '' }}"
                        >
                            Support
                        </a>
                    @endif
                    @if ($siteSettings->contact_form_enabled)
                        <a href="{{ route('home') }}#contact" class="transition hover:text-ink">
                            Kontak
                        </a>
                    @endif
                </nav>

                <div class="hidden items-center gap-2.5 md:flex">
                    <a
                        href="{{ $primaryCtaUrl }}"
                        class="btn-sweep btn-sweep-primary inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-primary/30"
                    >
                        <span>{{ $siteSettings->hero_primary_cta_label }}</span>
                        <x-icon.arrow class="btn-arrow" />
                    </a>
                </div>

                {{-- Mobile Menu Toggle --}}
                <button
                    type="button"
                    data-public-nav-toggle
                    aria-expanded="false"
                    aria-label="Buka/tutup menu navigasi"
                    class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-lg border border-line bg-surface text-ink transition hover:bg-surface-muted md:hidden"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>

            {{-- Mobile Nav Drawer --}}
            <div data-public-nav-menu class="hidden border-t border-line bg-surface px-4 py-3 shadow-md md:hidden">
                <nav aria-label="Navigasi mobile" class="flex flex-col space-y-1 text-sm font-medium">
                    <a
                        href="{{ route('public.services.index') }}"
                        class="rounded-lg px-3 py-2.5 transition {{ request()->routeIs('public.services.*') ? 'bg-primary-soft font-semibold text-primary-900' : 'text-ink-muted hover:bg-surface-muted hover:text-ink' }}"
                    >
                        Layanan
                    </a>
                    <a
                        href="{{ route('public.projects.index') }}"
                        class="rounded-lg px-3 py-2.5 transition {{ request()->routeIs('public.projects.*') ? 'bg-primary-soft font-semibold text-primary-900' : 'text-ink-muted hover:bg-surface-muted hover:text-ink' }}"
                    >
                        Karya
                    </a>
                    <a
                        href="{{ route('public.blog.index') }}"
                        class="rounded-lg px-3 py-2.5 transition {{ request()->routeIs('public.blog.*') ? 'bg-primary-soft font-semibold text-primary-900' : 'text-ink-muted hover:bg-surface-muted hover:text-ink' }}"
                    >
                        Blog
                    </a>
                    @if ($siteSettings->live_support_enabled)
                        <a
                            href="{{ route('support.index') }}"
                            class="rounded-lg px-3 py-2.5 transition {{ request()->routeIs('support.*') ? 'bg-primary-soft font-semibold text-primary-900' : 'text-ink-muted hover:bg-surface-muted hover:text-ink' }}"
                        >
                            Support
                        </a>
                    @endif
                    @if ($siteSettings->contact_form_enabled)
                        <a href="{{ route('home') }}#contact" class="rounded-lg px-3 py-2.5 text-ink-muted transition hover:bg-surface-muted hover:text-ink">
                            Kontak
                        </a>
                    @endif
                    <div class="pt-2.5">
                        <a href="{{ $primaryCtaUrl }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-center text-sm font-medium text-primary-foreground transition hover:bg-primary-hover">
                            <span>{{ $siteSettings->hero_primary_cta_label }}</span>
                            <x-icon.arrow />
                        </a>
                    </div>
                </nav>
            </div>
        </header>

        <main class="flex-1 overflow-x-clip pb-14 sm:pb-20">
            {{ $slot }}
        </main>

        {{-- Sticky-Bottom Maritime Footer with Animated Wave Crest --}}
        <footer class="relative mt-auto shrink-0 overflow-hidden bg-primary-950 text-white">
            {{-- Layered Animated Ocean Wave Horizon --}}
            <div class="pointer-events-none relative -mt-px h-16 w-full overflow-hidden bg-surface-subtle sm:h-24" aria-hidden="true">
                <svg class="wave-layer wave-layer-slow absolute bottom-0 left-0 h-16 w-[200%] sm:h-24" viewBox="0 0 1440 120" preserveAspectRatio="none">
                    <path fill="#507080" fill-opacity="0.45" d="M0,56 C180,10 540,102 720,56 C900,10 1260,102 1440,56 L1440,120 L0,120 Z" />
                </svg>
                <svg class="wave-layer wave-layer-medium absolute bottom-0 left-0 h-16 w-[200%] sm:h-24" viewBox="0 0 1440 120" preserveAspectRatio="none">
                    <path fill="#205060" fill-opacity="0.72" d="M0,70 C90,32 270,106 360,70 C450,32 630,106 720,70 C810,32 990,106 1080,70 C1170,32 1350,106 1440,70 L1440,120 L0,120 Z" />
                </svg>
                <svg class="wave-layer wave-layer-fast absolute bottom-0 left-0 h-16 w-[200%] sm:h-24" viewBox="0 0 1440 120" preserveAspectRatio="none">
                    <path fill="#071923" d="M0,84 C180,44 540,116 720,84 C900,44 1260,116 1440,84 L1440,120 L0,120 Z" />
                </svg>
            </div>

            <div class="mx-auto max-w-6xl px-4 pt-10 pb-24 sm:px-6 sm:pt-12 sm:pb-10 lg:px-8">
                <div class="grid grid-cols-1 gap-8 md:grid-cols-12 md:gap-10">
                    <div class="md:col-span-5">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center overflow-hidden rounded-lg bg-white p-0.5">
                                <img
                                    src="{{ $siteSettings->logoUrl() }}"
                                    alt="{{ $siteSettings->site_name }}"
                                    class="h-full w-full scale-125 object-contain"
                                >
                            </span>
                            <div>
                                <p class="text-base font-semibold tracking-tight text-white">{{ $siteSettings->site_name }}</p>
                                <p class="font-mono text-[10px] uppercase tracking-[0.14em] text-primary-300">
                                    {{ $siteSettings->tagline }}
                                </p>
                            </div>
                        </div>
                        <p class="mt-4 max-w-sm text-sm leading-relaxed text-primary-200/85">
                            {{ $siteSettings->footer_description ?: $siteSettings->hero_headline }}
                            <span class="mt-1.5 block font-mono text-xs text-primary-300">{{ $siteSettings->services_line }}</span>
                        </p>

                        @if ($socials !== [])
                            <div class="mt-5 flex flex-wrap items-center gap-2" aria-label="Social media links">
                                @foreach ($socials as $platform => $url)
                                    <a
                                        href="{{ $url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="{{ $siteSettings->site_name }} on {{ ucfirst($platform) }}"
                                        title="{{ ucfirst($platform) }}"
                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-white/15 bg-white/5 text-primary-100 transition hover:border-white/30 hover:bg-white/15 hover:text-white"
                                    >
                                        @switch($platform)
                                            @case('instagram')
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                    <rect x="3" y="3" width="18" height="18" rx="5" />
                                                    <circle cx="12" cy="12" r="4" />
                                                    <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
                                                </svg>
                                                @break
                                            @case('dribbble')
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                    <circle cx="12" cy="12" r="9" />
                                                    <path stroke-linecap="round" d="M8.56 3.69c4.37 5.5 6 9.4 7.03 16.57M19.12 7.56c-3.5 3.24-8.1 4.69-16.06 4.74M20.9 13.84c-5.4-1.15-10.35.42-14.25 5.42" />
                                                </svg>
                                                @break
                                            @case('behance')
                                                <span class="font-mono text-[11px] font-bold">Bē</span>
                                                @break
                                            @case('linkedin')
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                    <rect x="3" y="3" width="18" height="18" rx="3" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 11v5M8 8v.01M12 16v-5m0 2a2 2 0 0 1 4 0v3" />
                                                </svg>
                                                @break
                                            @case('github')
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.48 2 2 6.59 2 12.25c0 4.53 2.87 8.37 6.84 9.73.5.09.68-.22.68-.49 0-.24-.01-.88-.01-1.72-2.78.62-3.37-1.37-3.37-1.37-.45-1.18-1.11-1.5-1.11-1.5-.91-.64.07-.63.07-.63 1 .07 1.53 1.06 1.53 1.06.89 1.57 2.34 1.12 2.91.85.09-.66.35-1.12.63-1.37-2.22-.26-4.56-1.14-4.56-5.07 0-1.12.39-2.03 1.03-2.75-.1-.26-.45-1.3.1-2.71 0 0 .84-.28 2.75 1.05A9.38 9.38 0 0 1 12 6.84c.85 0 1.71.12 2.51.35 1.91-1.33 2.75-1.05 2.75-1.05.55 1.41.2 2.45.1 2.71.64.72 1.03 1.63 1.03 2.75 0 3.94-2.34 4.81-4.57 5.06.36.32.68.94.68 1.9 0 1.37-.01 2.48-.01 2.82 0 .27.18.59.69.49A10.26 10.26 0 0 0 22 12.25C22 6.59 17.52 2 12 2Z" />
                                                </svg>
                                                @break
                                            @case('x')
                                                <span class="font-mono text-xs font-bold">X</span>
                                                @break
                                            @case('youtube')
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                    <rect x="3" y="6" width="18" height="12" rx="3" />
                                                    <path fill="currentColor" stroke="none" d="m10 9.5 5 2.5-5 2.5v-5Z" />
                                                </svg>
                                                @break
                                            @case('tiktok')
                                                <span class="font-mono text-[10px] font-bold">TT</span>
                                                @break
                                        @endswitch
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="md:col-span-3">
                        <p class="font-mono text-[11px] font-semibold uppercase tracking-[0.14em] text-primary-300">
                            Navigasi
                        </p>
                        <ul class="mt-3.5 grid grid-cols-2 gap-x-4 gap-y-2.5 text-sm text-primary-100/85 md:grid-cols-1">
                            <li><a href="{{ route('public.services.index') }}" class="transition hover:text-white">Layanan</a></li>
                            <li><a href="{{ route('public.projects.index') }}" class="transition hover:text-white">Karya Pilihan</a></li>
                            <li><a href="{{ route('public.blog.index') }}" class="transition hover:text-white">Blog Engineering</a></li>
                            @if ($siteSettings->live_support_enabled)
                                <li><a href="{{ route('support.index') }}" class="transition hover:text-white">Live Support</a></li>
                            @endif
                            <li><a href="{{ $primaryCtaUrl }}" class="transition hover:text-white">{{ $siteSettings->hero_primary_cta_label }}</a></li>
                        </ul>
                    </div>

                    <div class="md:col-span-4">
                        <p class="font-mono text-[11px] font-semibold uppercase tracking-[0.14em] text-primary-300">
                            Lokasi &amp; Kontak
                        </p>
                        <div class="mt-3.5 space-y-3 text-sm">
                            <div class="flex items-start gap-2.5 text-primary-100">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-primary-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.686 7-11a7 7 0 1 0-14 0c0 5.314 7 11 7 11Z" />
                                    <circle cx="12" cy="10" r="2.5" />
                                </svg>
                                <div>
                                    <p class="font-medium text-white">{{ $siteSettings->location }}</p>
                                    @if ($siteSettings->location_detail)
                                        <p class="font-mono text-xs text-primary-300/85">{{ $siteSettings->location_detail }}</p>
                                    @endif
                                </div>
                            </div>

                            <p class="font-mono text-sm text-white">
                                <a href="mailto:{{ $siteSettings->contact_email }}" class="hover:underline">{{ $siteSettings->contact_email }}</a>
                            </p>

                            @if ($whatsappUrl)
                                <p class="font-mono text-xs text-primary-200">
                                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-primary-200 transition hover:text-white hover:underline">
                                        <span>Chat lewat WhatsApp</span>
                                        <x-icon.arrow direction="up-right" />
                                    </a>
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="mt-10 flex flex-col items-start justify-between gap-2 border-t border-white/10 pt-6 font-mono text-xs text-primary-300/80 sm:mt-12 sm:flex-row sm:items-center sm:gap-4">
                    <p>&copy; {{ now()->year }} {{ $siteSettings->site_name }}. Hak cipta dilindungi.</p>
                    <p>{{ $siteSettings->location }}</p>
                </div>
            </div>
        </footer>

        {{-- Floating Back-to-Top Button --}}
        <button
            type="button"
            data-back-to-top
            aria-label="Kembali ke atas"
            title="Kembali ke atas"
            aria-hidden="true"
            tabindex="-1"
            class="back-to-top fixed bottom-4 left-4 z-30 inline-flex h-11 w-11 cursor-pointer items-center justify-center rounded-full border border-line bg-surface/95 text-ink shadow-lg backdrop-blur-md hover:border-primary/40 hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary/40 sm:bottom-5 sm:left-5"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m-6 6 6-6 6 6" />
            </svg>
        </button>

        {{-- Floating Support Mini-Widget & WhatsApp CTA Stack --}}
        @if ($showFloatingSupport || $whatsappUrl)
            <div class="fixed right-4 bottom-4 z-40 flex flex-col items-end gap-2.5 sm:right-5 sm:bottom-5" data-support-widget>
                @if ($showFloatingSupport)
                    {{-- Expandable Mini Live Support Panel --}}
                    <div
                        data-support-widget-panel
                        class="hidden w-[calc(100vw-2rem)] max-w-sm overflow-hidden rounded-2xl border border-line bg-surface shadow-2xl"
                        role="dialog"
                        aria-label="Live Support {{ $siteSettings->site_name }}"
                    >
                        <div class="flex items-start justify-between gap-3 bg-primary px-4 py-3.5 text-white">
                            <div>
                                <div class="inline-flex items-center gap-1.5 font-mono text-[11px] text-primary-100">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $floatingSupportAgentsCount > 0 ? 'bg-success' : 'bg-primary-300' }}"></span>
                                    <span>{{ $floatingSupportAgentsCount > 0 ? $floatingSupportAgentsCount . ' CS Online' : 'Tim Sedang Offline' }}</span>
                                </div>
                                <p class="mt-1 text-sm font-semibold text-white">Live Support {{ $siteSettings->site_name }}</p>
                                <p class="text-[11px] text-primary-200">Tanya cepat tanpa perlu buat akun.</p>
                            </div>
                            <button
                                type="button"
                                data-support-widget-close
                                aria-label="Tutup jendela Live Support"
                                class="cursor-pointer rounded-lg p-1 text-primary-200 transition hover:bg-white/10 hover:text-white"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 6 6 18M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div class="space-y-3 p-4">
                            @if ($floatingActiveTicket)
                                <a
                                    href="{{ route('support.show', $floatingActiveTicket) }}"
                                    class="flex items-center justify-between gap-2 rounded-xl border border-primary-200 bg-primary-soft px-3.5 py-2.5 text-xs transition hover:border-primary"
                                >
                                    <div class="min-w-0">
                                        <p class="font-mono text-[11px] font-semibold text-primary">
                                            Lanjutkan {{ $floatingActiveTicket->ticket_code }}
                                        </p>
                                        <p class="mt-0.5 truncate text-ink-muted">{{ $floatingActiveTicket->subject }}</p>
                                    </div>
                                    <x-icon.arrow class="shrink-0 text-primary" />
                                </a>
                            @endif

                            <form method="POST" action="{{ route('support.store') }}" class="space-y-2.5">
                                @csrf
                                <input type="hidden" name="source" value="widget">
                                <input type="hidden" name="category" value="General">
                                <input type="hidden" name="package" value="belum-yakin">
                                <div class="hidden" aria-hidden="true">
                                    <input name="website" type="text" tabindex="-1" autocomplete="off">
                                </div>

                                <div class="grid grid-cols-2 gap-2">
                                    <input
                                        name="customer_email"
                                        type="email"
                                        required
                                        placeholder="Email Anda *"
                                        class="block w-full rounded-lg border border-line bg-surface-subtle px-3 py-2 text-xs text-ink outline-none placeholder:text-ink-muted/70 focus:border-primary focus:bg-surface focus:ring-2 focus:ring-primary/20"
                                    >
                                    <input
                                        name="customer_phone"
                                        type="tel"
                                        required
                                        placeholder="No. WA / Telp *"
                                        class="block w-full rounded-lg border border-line bg-surface-subtle px-3 py-2 text-xs text-ink outline-none placeholder:text-ink-muted/70 focus:border-primary focus:bg-surface focus:ring-2 focus:ring-primary/20"
                                    >
                                </div>

                                <input
                                    name="customer_name"
                                    type="text"
                                    placeholder="Nama Anda (opsional)"
                                    class="block w-full rounded-lg border border-line bg-surface-subtle px-3 py-2 text-xs text-ink outline-none placeholder:text-ink-muted/70 focus:border-primary focus:bg-surface focus:ring-2 focus:ring-primary/20"
                                >

                                <textarea
                                    name="message"
                                    rows="2"
                                    required
                                    placeholder="Tulis pertanyaan singkat Anda..."
                                    class="block w-full resize-none rounded-lg border border-line bg-surface-subtle px-3 py-2 text-xs text-ink outline-none placeholder:text-ink-muted/70 focus:border-primary focus:bg-surface focus:ring-2 focus:ring-primary/20"
                                ></textarea>

                                <button
                                    type="submit"
                                    class="inline-flex w-full cursor-pointer items-center justify-center gap-1.5 rounded-xl bg-primary px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-primary-hover"
                                >
                                    <span>Mulai Live Chat</span>
                                    <x-icon.arrow />
                                </button>
                            </form>

                            <div class="border-t border-line pt-2.5 text-center">
                                <a href="{{ route('support.index') }}" class="inline-flex items-center gap-1 font-mono text-[11px] font-medium text-ink-muted transition hover:text-primary">
                                    <span>Pilih paket &amp; topik lengkap di Pusat Bantuan</span>
                                    <x-icon.arrow />
                                </a>
                            </div>
                        </div>
                    </div>

                    <button
                        type="button"
                        data-support-widget-toggle
                        aria-expanded="false"
                        aria-label="Buka Live Support {{ $siteSettings->site_name }}"
                        class="group inline-flex h-12 w-12 cursor-pointer items-center justify-center rounded-full border border-line bg-surface text-sm font-medium text-ink shadow-lg transition hover:-translate-y-0.5 hover:border-primary/40 hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary/40 sm:h-auto sm:w-auto sm:gap-2.5 sm:px-4 sm:py-2.5"
                    >
                        <span class="relative flex h-7 w-7 items-center justify-center rounded-full bg-primary text-white sm:h-6 sm:w-6">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            </svg>
                            @if ($floatingSupportAgentsCount > 0)
                                <span class="absolute -top-0.5 -right-0.5 h-2.5 w-2.5 rounded-full border-2 border-surface bg-success"></span>
                            @endif
                        </span>
                        <span class="hidden sm:inline">Live Support</span>
                    </button>
                @endif

                @if ($whatsappUrl)
                    <a
                        href="{{ $whatsappUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Chat dengan {{ $siteSettings->site_name }} di WhatsApp"
                        class="group inline-flex h-12 w-12 items-center justify-center rounded-full border border-white/15 bg-primary text-sm font-medium text-white shadow-lg transition hover:-translate-y-0.5 hover:bg-primary-hover focus:outline-none focus:ring-2 focus:ring-primary/40 sm:h-auto sm:w-auto sm:gap-2.5 sm:px-4 sm:py-3"
                    >
                        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-[#25D366] text-white sm:h-6 sm:w-6">
                            <svg class="h-4 w-4 sm:h-3.5 sm:w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.49 0 .14 5.35.14 11.92c0 2.1.55 4.15 1.59 5.96L0 24l6.3-1.65a11.88 11.88 0 0 0 5.75 1.47h.01c6.57 0 11.92-5.35 11.92-11.92 0-3.18-1.24-6.17-3.46-8.42ZM12.06 21.8h-.01a9.87 9.87 0 0 1-5.04-1.38l-.36-.21-3.74.98 1-3.65-.24-.38a9.86 9.86 0 0 1-1.52-5.24c0-5.46 4.44-9.9 9.91-9.9 2.64 0 5.13 1.03 7 2.9a9.84 9.84 0 0 1 2.9 7.01c0 5.46-4.45 9.87-9.9 9.87Zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.47 1.07 2.89 1.22 3.09.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35Z" />
                            </svg>
                        </span>
                        <span class="hidden sm:inline">Tanya via WhatsApp</span>
                    </a>
                @endif
            </div>
        @endif
    </body>
</html>
