@props([
    'title' => null,
    'metaDescription' => null,
    'metaKeywords' => null,
    'canonical' => null,
    'ogImage' => null,
    'ogType' => 'website',
    'noindex' => false,
    'articlePublishedTime' => null,
    'articleModifiedTime' => null,
    'articleSection' => null,
    'schemas' => [],
])

@php
    $resolvedTitle = $title ?: $siteSettings->meta_title;
    $rawDescription = $metaDescription ?: ($siteSettings->meta_description ?: $siteSettings->hero_description);
    $resolvedDescription = $rawDescription ? \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $rawDescription))), 160) : null;
    $resolvedCanonical = $canonical ?: url()->current();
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
        <meta name="robots" content="{{ $noindex ? 'noindex, nofollow' : 'index, follow, max-image-preview:large' }}">

        @if (! $noindex && $resolvedCanonical)
            <link rel="canonical" href="{{ $resolvedCanonical }}">
        @endif

        <meta property="og:site_name" content="{{ $siteSettings->site_name }}">
        <meta property="og:locale" content="id_ID">
        <meta property="og:title" content="{{ $resolvedTitle }}">
        @if ($resolvedDescription)
            <meta property="og:description" content="{{ $resolvedDescription }}">
        @endif
        <meta property="og:type" content="{{ $ogType }}">
        @if (! $noindex && $resolvedCanonical)
            <meta property="og:url" content="{{ $resolvedCanonical }}">
        @endif
        <meta property="og:image" content="{{ $resolvedOgImage }}">
        <meta property="og:image:alt" content="{{ $resolvedTitle }}">
        @if ($ogType === 'article')
            @if ($articlePublishedTime)
                <meta property="article:published_time" content="{{ $articlePublishedTime }}">
            @endif
            @if ($articleModifiedTime)
                <meta property="article:modified_time" content="{{ $articleModifiedTime }}">
            @endif
            @if ($articleSection)
                <meta property="article:section" content="{{ $articleSection }}">
            @endif
        @endif

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $resolvedTitle }}">
        @if ($resolvedDescription)
            <meta name="twitter:description" content="{{ $resolvedDescription }}">
        @endif
        <meta name="twitter:image" content="{{ $resolvedOgImage }}">

        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
        <link rel="icon" type="{{ $siteSettings->faviconMimeType() }}" href="{{ $siteSettings->faviconUrl() }}">
        <link rel="apple-touch-icon" href="{{ $siteSettings->faviconUrl() }}">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @php
            $gaService = app(\App\Services\GoogleAnalyticsService::class);
            $gaMeasurementId = $gaService->shouldRenderTrackingScript() ? $gaService->measurementId() : null;
        @endphp
        @if ($gaMeasurementId)
            <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($gaMeasurementId) }}"></script>
            <script>
                window.dataLayer = window.dataLayer || [];
                function gtag(){dataLayer.push(arguments);}
                gtag('js', new Date());
                gtag('config', @json($gaMeasurementId));
            </script>
        @endif
        <x-seo.schema :schemas="$schemas" />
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
                            width="36"
                            height="36"
                            decoding="async"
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
                    <i class="fa-solid fa-bars text-base" aria-hidden="true"></i>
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
                                    width="36"
                                    height="36"
                                    loading="lazy"
                                    decoding="async"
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
                                                <i class="fa-brands fa-instagram text-sm" aria-hidden="true"></i>
                                                @break
                                            @case('dribbble')
                                                <i class="fa-brands fa-dribbble text-sm" aria-hidden="true"></i>
                                                @break
                                            @case('behance')
                                                <i class="fa-brands fa-behance text-sm" aria-hidden="true"></i>
                                                @break
                                            @case('linkedin')
                                                <i class="fa-brands fa-linkedin-in text-sm" aria-hidden="true"></i>
                                                @break
                                            @case('github')
                                                <i class="fa-brands fa-github text-sm" aria-hidden="true"></i>
                                                @break
                                            @case('x')
                                                <i class="fa-brands fa-x-twitter text-sm" aria-hidden="true"></i>
                                                @break
                                            @case('youtube')
                                                <i class="fa-brands fa-youtube text-sm" aria-hidden="true"></i>
                                                @break
                                            @case('tiktok')
                                                <i class="fa-brands fa-tiktok text-sm" aria-hidden="true"></i>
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
                                <i class="fa-solid fa-location-dot mt-1 w-4 shrink-0 text-center text-xs text-primary-300" aria-hidden="true"></i>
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
                                <p class="flex items-center gap-2.5 font-mono text-xs text-primary-200">
                                    <i class="fa-brands fa-whatsapp w-4 shrink-0 text-center text-sm text-[#25D366]" aria-hidden="true"></i>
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
            <i class="fa-solid fa-arrow-up text-sm" aria-hidden="true"></i>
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
                                <i class="fa-solid fa-xmark text-sm" aria-hidden="true"></i>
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
                            <i class="fa-solid fa-comments text-xs" aria-hidden="true"></i>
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
                            <i class="fa-brands fa-whatsapp text-sm" aria-hidden="true"></i>
                        </span>
                        <span class="hidden sm:inline">Tanya via WhatsApp</span>
                    </a>
                @endif
            </div>
        @endif
    </body>
</html>
