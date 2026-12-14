@php
    $capabilities = $siteSettings->resolvedCapabilities();
    $contactSocials = $siteSettings->socialLinks();
    $whatsappUrl = $siteSettings->whatsappUrl();
    $primaryCtaUrl = $siteSettings->contact_form_enabled ? '#contact' : route('public.orders.create');
@endphp

<x-layouts.public
    :title="$siteSettings->meta_title"
    :metaDescription="$siteSettings->meta_description"
>
    {{-- Hero Section with Staggered Entrance & Animated Ocean Horizon --}}
    <section class="relative overflow-hidden bg-surface pt-10 sm:pt-20">
        {{-- Subtle Marine Atmospheric Radial Tint --}}
        <div
            class="pointer-events-none absolute inset-x-0 top-0 h-[360px] opacity-60 sm:h-[440px]"
            style="background: radial-gradient(70% 60% at 72% 15%, #eff3f2 0%, rgba(255,255,255,0) 75%);"
            aria-hidden="true"
        ></div>

        <div class="relative mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <h1
                    style="--hero-i: 0;"
                    class="hero-stagger text-[30px] font-semibold leading-[1.12] tracking-[-0.03em] text-ink sm:text-5xl sm:leading-[1.06] lg:text-[58px]"
                >
                    {{ $siteSettings->hero_headline }}
                </h1>

                <p
                    style="--hero-i: 1;"
                    class="hero-stagger mt-3.5 font-mono text-xs font-medium tracking-wide text-primary-700 sm:text-sm"
                >
                    {{ $siteSettings->services_line }}
                </p>

                @if ($siteSettings->hero_description)
                    <p
                        style="--hero-i: 2;"
                        class="hero-stagger mt-4 max-w-2xl text-[15px] leading-relaxed text-ink-muted sm:mt-5 sm:text-lg"
                    >
                        {{ $siteSettings->hero_description }}
                    </p>
                @endif

                <div
                    style="--hero-i: 3;"
                    class="hero-stagger mt-7 flex flex-col gap-3 sm:mt-8 sm:flex-row sm:items-center"
                >
                    <a
                        href="{{ $primaryCtaUrl }}"
                        class="btn-sweep btn-sweep-primary inline-flex w-full items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-primary/30 sm:w-auto"
                    >
                        <span>{{ $siteSettings->hero_primary_cta_label }}</span>
                        <span class="btn-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                    <a
                        href="#work"
                        class="btn-sweep btn-sweep-outline inline-flex w-full items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-medium sm:w-auto"
                    >
                        <span>{{ $siteSettings->hero_secondary_cta_label }}</span>
                        <span class="btn-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div
                    style="--hero-i: 4;"
                    class="hero-stagger mt-10 hidden items-center gap-2 font-mono text-[11px] uppercase tracking-[0.14em] text-ink-muted sm:inline-flex"
                >
                    <a href="#capabilities" class="inline-flex items-center gap-2 transition hover:text-primary">
                        <span>Gulir untuk jelajahi</span>
                        <span class="scroll-cue-arrow" aria-hidden="true">&darr;</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Full-Width Layered Animated SVG Ocean Wave Horizon --}}
        <div class="pointer-events-none relative mt-10 h-20 w-full overflow-hidden sm:mt-16 sm:h-32" aria-hidden="true">
            <svg class="wave-layer wave-layer-deep absolute bottom-0 left-0 h-20 w-[200%] sm:h-32" viewBox="0 0 1440 120" preserveAspectRatio="none">
                <path fill="#eff3f2" fill-opacity="0.9" d="M0,56 C180,8 540,104 720,56 C900,8 1260,104 1440,56 L1440,120 L0,120 Z" />
            </svg>
            <svg class="wave-layer wave-layer-slow absolute bottom-0 left-0 h-20 w-[200%] sm:h-32" viewBox="0 0 1440 120" preserveAspectRatio="none">
                <path fill="#507080" fill-opacity="0.45" d="M0,66 C180,114 540,18 720,66 C900,114 1260,18 1440,66 L1440,120 L0,120 Z" />
            </svg>
            <svg class="wave-layer wave-layer-medium absolute bottom-0 left-0 h-20 w-[200%] sm:h-32" viewBox="0 0 1440 120" preserveAspectRatio="none">
                <path fill="#205060" fill-opacity="0.68" d="M0,74 C90,34 270,108 360,74 C450,34 630,108 720,74 C810,34 990,108 1080,74 C1170,34 1350,108 1440,74 L1440,120 L0,120 Z" />
            </svg>
            <svg class="wave-layer wave-layer-fast absolute bottom-0 left-0 h-20 w-[200%] sm:h-32" viewBox="0 0 1440 120" preserveAspectRatio="none">
                <path fill="#103040" d="M0,86 C180,46 540,116 720,86 C900,46 1260,116 1440,86 L1440,120 L0,120 Z" />
            </svg>
        </div>
    </section>

    {{-- Capabilities Band: Full-Row Inversion Hover --}}
    <section id="capabilities" class="relative overflow-hidden bg-primary text-white">
        <div class="relative mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-20 lg:px-8">
            <div data-reveal="up" class="flex flex-col justify-between gap-4 md:flex-row md:items-end md:gap-6">
                <div>
                    <p class="font-mono text-xs font-medium uppercase tracking-[0.14em] text-primary-200">
                        Layanan
                    </p>
                    <h2 class="mt-2 text-2xl font-semibold tracking-tight text-white sm:text-3xl">
                        {{ $siteSettings->capabilities_heading }}
                    </h2>
                </div>
                @if ($siteSettings->capabilities_description)
                    <p class="max-w-md text-sm leading-relaxed text-primary-100/85">
                        {{ $siteSettings->capabilities_description }}
                    </p>
                @endif
            </div>

            {{-- Interactive Expandable Capabilities (Revealed on Hover / Tap) --}}
            <div data-reveal-group data-capability-list class="mt-8 space-y-3 sm:mt-10 sm:space-y-3.5">
                @foreach ($capabilities as $item)
                    <button
                        type="button"
                        data-reveal="up"
                        data-capability-item
                        aria-expanded="false"
                        class="capability-row block w-full p-5 text-left focus:outline-none focus:ring-2 focus:ring-white/40 sm:p-6"
                    >
                        <div class="flex items-center justify-between gap-4">
                            <div class="flex items-baseline gap-4">
                                <span class="cap-num font-mono text-sm font-semibold tabular-nums">
                                    {{ $item['num'] }}
                                </span>
                                <h3 class="text-lg font-semibold tracking-tight sm:text-xl">
                                    {{ $item['title'] }}
                                </h3>
                            </div>

                            <span class="cap-plus inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-current/20" aria-hidden="true">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                                </svg>
                            </span>
                        </div>

                        <div class="cap-body">
                            <div class="cap-body-inner">
                                <div class="mt-4 grid grid-cols-1 gap-4 border-t border-line/80 pt-4 lg:grid-cols-12 lg:items-center lg:gap-6">
                                    <p class="cap-desc text-sm leading-relaxed lg:col-span-8 lg:pl-9">
                                        {{ $item['description'] }}
                                    </p>

                                    @if (! empty($item['tags']))
                                        <div class="flex flex-wrap gap-1.5 lg:col-span-4 lg:justify-end">
                                            @foreach ($item['tags'] as $tag)
                                                <span class="cap-tag-pill rounded-md border px-2 py-0.5 font-mono text-[11px]">
                                                    {{ $tag }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </button>
                @endforeach
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-x-4 gap-y-2 font-mono text-[11px] text-primary-200/75">
                <p>Arahkan kursor atau ketuk layanan untuk melihat detailnya.</p>
                <a href="{{ route('public.services.index') }}" class="font-semibold text-primary-100 underline-offset-2 transition hover:text-white hover:underline">
                    Lihat paket dan harga &rarr;
                </a>
            </div>
        </div>

        {{-- Smooth Layered Wave Transition Out of Deep Teal Band --}}
        <div class="pointer-events-none relative h-16 w-full overflow-hidden sm:h-24" aria-hidden="true">
            <svg class="wave-layer wave-layer-slow absolute bottom-0 left-0 h-16 w-[200%] sm:h-24" viewBox="0 0 1440 120" preserveAspectRatio="none">
                <path fill="#507080" fill-opacity="0.35" d="M0,48 C180,98 540,6 720,48 C900,98 1260,6 1440,48 L1440,120 L0,120 Z" />
            </svg>
            <svg class="wave-layer wave-layer-medium absolute bottom-0 left-0 h-16 w-[200%] sm:h-24" viewBox="0 0 1440 120" preserveAspectRatio="none">
                <path fill="#eff3f2" fill-opacity="0.55" d="M0,66 C90,26 270,104 360,66 C450,26 630,104 720,66 C810,26 990,104 1080,66 C1170,26 1350,104 1440,66 L1440,120 L0,120 Z" />
            </svg>
            <svg class="wave-layer wave-layer-fast absolute bottom-0 left-0 h-16 w-[200%] sm:h-24" viewBox="0 0 1440 120" preserveAspectRatio="none">
                <path fill="#eff3f2" d="M0,80 C180,38 540,114 720,80 C900,38 1260,114 1440,80 L1440,120 L0,120 Z" />
            </svg>
        </div>
    </section>

    {{-- Paket: kartu detail seperti /layanan, CTA langsung ke form pesanan --}}
    @if (! empty($packageTeasers))
        <section id="paket" class="border-b border-line bg-surface-subtle">
            <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
                <div data-reveal="up" class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <p class="font-mono text-xs font-medium uppercase tracking-[0.14em] text-primary-600">
                            Paket
                        </p>
                        <h2 class="mt-2 max-w-xl text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                            Empat titik masuk. Pilih yang paling dekat dengan kebutuhan Anda.
                        </h2>
                    </div>
                    <p class="max-w-sm text-sm leading-relaxed text-ink-muted">
                        Skema kerja dan harga disesuaikan dengan lingkup kebutuhan, dari satu kali pengerjaan hingga kolaborasi bulanan.
                    </p>
                </div>

                @php
                    $fitSummary = [
                        'bantuan-tugas' => 'Mahasiswa, UMKM, tim kecil',
                        'desain-brand' => 'Bisnis baru, rebranding',
                        'aplikasi-profesional' => 'Perusahaan, tim operasional',
                        'vendor' => 'Vendor tetap, tambah kapasitas',
                    ];
                @endphp

                <div data-reveal-group class="mt-8 grid grid-cols-1 gap-4 sm:mt-10 sm:grid-cols-2 sm:gap-5 lg:grid-cols-12">
                    @foreach ($packageTeasers as $package)
                        @php
                            $isFeaturedPackage = $package['value'] === 'bantuan-tugas';
                            $packagePrice = trim((string) ($package['price'] ?? ''));
                            $packageCopy = (array) config('packages.packages.' . $package['value'], []);
                            $includes = array_values((array) ($packageCopy['includes'] ?? []));
                            $timeline = (string) ($packageCopy['timeline'] ?? '');
                            $cta = (string) ($packageCopy['cta'] ?? 'Pesan paket ini');
                        @endphp

                        <article
                            data-reveal="up"
                            id="paket-{{ $package['value'] }}"
                            class="flex scroll-mt-24 flex-col overflow-hidden rounded-2xl border bg-surface transition duration-300 hover:border-primary-300 {{ $isFeaturedPackage ? 'border-primary-300 ring-1 ring-primary-200 sm:col-span-2 lg:col-span-12 lg:grid lg:grid-cols-12' : 'border-line lg:col-span-4' }}"
                        >
                            {{-- Ilustrasi pola kartu, sama seperti kartu di /layanan --}}
                            <div class="relative h-16 overflow-hidden border-b border-line bg-primary-950 {{ $isFeaturedPackage ? 'lg:col-span-5 lg:h-full lg:min-h-[340px] lg:border-b-0 lg:border-r' : '' }}">
                                <svg
                                    class="absolute inset-0 h-full w-full opacity-40"
                                    viewBox="0 0 400 120"
                                    preserveAspectRatio="none"
                                    role="img"
                                    aria-label="Ilustrasi paket {{ $package['label'] }} Loftide"
                                >
                                    <path fill="none" stroke="#bdd0d5" stroke-width="1.2" d="M0,82 C80,52 150,104 240,74 C310,50 360,68 400,58" />
                                    <path fill="none" stroke="#507080" stroke-width="1.2" d="M0,98 C90,68 170,112 260,88 C330,68 370,82 400,74" />
                                    <path fill="none" stroke="#eff3f2" stroke-width="1" d="M0,112 C100,88 190,118 280,102 C340,92 375,100 400,94" />
                                </svg>
                                <div class="relative flex h-full items-center justify-between px-4 {{ $isFeaturedPackage ? 'lg:flex-col lg:items-start lg:justify-between lg:p-8' : '' }}">
                                    <span class="font-mono text-[11px] font-semibold uppercase tracking-[0.16em] text-primary-200 {{ $isFeaturedPackage ? 'rounded-full border border-primary-300/40 bg-primary-900/70 px-3 py-1 text-white' : '' }}">
                                        @if ($isFeaturedPackage)
                                            Best Seller
                                        @else
                                            Paket {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                        @endif
                                    </span>
                                    <span class="font-mono text-xl font-bold tracking-tight text-white/85 {{ $isFeaturedPackage ? 'lg:text-5xl' : '' }}" aria-hidden="true">
                                        {{ mb_strtoupper(mb_substr($package['label'], 0, 2)) }}<span class="text-primary-300">.</span>
                                    </span>
                                </div>
                            </div>

                            <div class="flex flex-1 flex-col p-4 {{ $isFeaturedPackage ? 'lg:col-span-7 lg:p-8' : '' }}">
                                <h3 class="text-lg font-semibold tracking-tight text-ink">
                                    {{ $package['label'] }}
                                </h3>
                                <p class="mt-2 text-sm leading-relaxed text-ink-muted">
                                    {{ $package['description'] }}
                                </p>

                                @if (! empty($fitSummary[$package['value']] ?? null))
                                    <p class="mt-2 font-mono text-xs leading-relaxed text-ink-muted">
                                        Cocok untuk: <span class="font-medium text-ink">{{ $fitSummary[$package['value']] }}</span>
                                    </p>
                                @endif

                                @if ($packagePrice !== '')
                                    <div class="mt-3 rounded-lg border border-line bg-surface-subtle px-3 py-2.5">
                                        <p class="font-mono text-xs font-semibold uppercase tracking-[0.12em] text-ink-muted">
                                            Harga
                                        </p>
                                        <p class="mt-1 text-base font-semibold leading-snug text-ink">
                                            {{ $packagePrice }}
                                        </p>
                                    </div>
                                @endif

                                @if ($includes !== [])
                                    <div class="mt-3 border-t border-line pt-2.5">
                                        <p class="font-mono text-xs font-semibold uppercase tracking-[0.12em] text-ink-muted">
                                            Yang Anda dapatkan
                                        </p>
                                        <ul class="mt-2 space-y-2 text-sm leading-relaxed text-ink">
                                            @foreach ($includes as $item)
                                                <li class="flex items-start gap-2">
                                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                                                    </svg>
                                                    <span>{{ $item }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="mt-auto pt-4">
                                    @if ($timeline !== '')
                                        <p class="mb-2.5 border-t border-line pt-2.5 font-mono text-xs leading-relaxed text-ink-muted">
                                            Estimasi waktu: <span class="font-medium text-ink">{{ $timeline }}</span>
                                        </p>
                                    @endif

                                    <a
                                        href="{{ route('public.orders.create', ['paket' => $package['value']]) }}"
                                        class="btn-sweep btn-sweep-primary inline-flex w-full items-center justify-center gap-1.5 rounded-lg px-3 py-2.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-primary/30"
                                    >
                                        <span>{{ $cta }}</span>
                                        <span class="btn-arrow" aria-hidden="true">&rarr;</span>
                                    </a>

                                    <a
                                        href="{{ route('public.services.show', ['package' => $package['value']]) }}"
                                        class="mt-2.5 inline-flex w-full items-center justify-center gap-1 font-mono text-xs font-medium text-ink-muted transition hover:text-primary"
                                    >
                                        <span>Detail lengkap paket</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-6 flex flex-col items-start justify-end gap-3 border-t border-line pt-5 sm:flex-row sm:items-center">
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                        <a
                            href="{{ route('public.services.index') }}"
                            class="inline-flex items-center gap-1.5 font-mono text-xs font-semibold text-primary transition hover:text-primary-hover"
                        >
                            <span>Pelajari lebih detail</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a
                            href="{{ route('public.orders.create') }}"
                            class="inline-flex items-center gap-1.5 font-mono text-xs font-medium text-ink-muted transition hover:text-primary"
                        >
                            <span>Belum yakin? Ceritakan kebutuhan Anda</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        @if ($whatsappUrl)
                            <a
                                href="{{ $siteSettings->whatsappUrl('Halo tim Loftide, saya ingin tanya cepat tentang paket layanan Loftide.') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 font-mono text-xs font-medium text-ink-muted transition hover:text-primary"
                            >
                                <span>Tanya cepat via WhatsApp</span>
                                <span aria-hidden="true">&nearr;</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Selected Work: satu studi kasus unggulan, sisanya grid pendukung --}}
    <section id="work" class="mx-auto max-w-6xl px-4 pt-14 sm:px-6 sm:pt-24 lg:px-8">
        <div data-reveal="up" class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="font-mono text-xs font-medium uppercase tracking-[0.14em] text-primary-600">
                    Karya Pilihan
                </p>
                <h2 class="mt-2 text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                    Pengalaman digital terbaru yang sudah kami luncurkan.
                </h2>
            </div>

            <a
                href="{{ route('public.projects.index') }}"
                class="inline-flex items-center gap-1.5 font-mono text-xs font-semibold text-primary transition hover:text-primary-hover"
            >
                <span>Lihat semua proyek</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        @if ($featuredProjects->isEmpty())
            <div data-reveal="up" class="mt-8 rounded-2xl border border-line bg-surface p-10 text-center text-sm text-ink-muted">
                Studi kasus yang sudah dipublikasikan akan muncul di sini otomatis setelah ditambahkan dari dashboard Loftide.
            </div>
        @else
            <div data-project-carousel class="mt-8" role="region" aria-roledescription="carousel" aria-label="Karya pilihan">
                <div data-project-carousel-controls hidden class="mb-4 flex justify-end gap-2">
                    <button
                        type="button"
                        data-project-carousel-previous
                        aria-label="Lihat karya sebelumnya"
                        aria-controls="featured-projects-carousel"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-line bg-surface text-ink transition hover:border-primary-300 hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                        </svg>
                    </button>
                    <button
                        type="button"
                        data-project-carousel-next
                        aria-label="Lihat karya berikutnya"
                        aria-controls="featured-projects-carousel"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-line bg-surface text-ink transition hover:border-primary-300 hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary/30"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                        </svg>
                    </button>
                </div>

                <div
                    id="featured-projects-carousel"
                    data-project-carousel-track
                    data-reveal-group
                    class="project-carousel-track grid grid-flow-col gap-5 overflow-x-auto scroll-smooth"
                    role="group"
                    aria-label="Daftar karya pilihan"
                    tabindex="0"
                >
                    @foreach ($featuredProjects as $project)
                        <article
                            data-project-carousel-slide
                            data-reveal="up"
                            class="group flex min-w-0 snap-start flex-col overflow-hidden rounded-2xl border border-line bg-surface transition duration-300 hover:-translate-y-0.5 hover:border-primary-300"
                            role="group"
                            aria-roledescription="slide"
                            aria-label="Karya {{ $loop->iteration }} dari {{ $loop->count }}"
                        >
                            <a href="{{ route('public.projects.show', $project) }}" class="relative block aspect-[16/10] overflow-hidden border-b border-line bg-primary-950">
                                @if ($project->coverImageUrl())
                                    <img
                                        src="{{ $project->coverImageUrl() }}"
                                        alt="{{ $project->title }}"
                                        class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                                    >
                                @else
                                    <div class="relative flex h-full w-full flex-col justify-between bg-gradient-to-br from-primary-900 via-primary-800 to-primary-950 p-5 text-white">
                                        <svg class="pointer-events-none absolute inset-0 h-full w-full opacity-25" viewBox="0 0 400 250" preserveAspectRatio="none" aria-hidden="true">
                                            <path fill="none" stroke="#bdd0d5" stroke-width="1.2" d="M0,170 C90,130 160,210 260,165 C330,135 370,155 400,145" />
                                            <path fill="none" stroke="#507080" stroke-width="1.2" d="M0,195 C100,155 180,230 280,190 C340,165 375,180 400,170" />
                                            <path fill="none" stroke="#eff3f2" stroke-width="1" d="M0,220 C110,185 200,245 300,210 C350,192 380,205 400,195" />
                                        </svg>
                                        <span class="relative font-mono text-[10px] font-semibold uppercase tracking-[0.14em] text-primary-200">
                                            {{ $project->category ?: 'Case Study' }}
                                        </span>
                                        <span class="relative font-mono text-2xl font-bold tracking-tight text-white/90">
                                            {{ mb_strtoupper(mb_substr($project->title, 0, 2)) }}<span class="text-primary-300">.</span>
                                        </span>
                                    </div>
                                @endif
                            </a>

                            <div class="flex flex-1 flex-col p-5">
                                <div class="flex items-center justify-between gap-2 font-mono text-[11px] text-ink-muted">
                                    <span>{{ $project->client_name ?: 'Kolaborasi Klien' }}</span>
                                    @if ($project->category)
                                        <span class="rounded border border-line bg-surface-subtle px-1.5 py-0.5 text-[10px] text-primary-700">
                                            {{ $project->category }}
                                        </span>
                                    @endif
                                </div>

                                <h3 class="mt-2.5 text-base font-semibold leading-snug tracking-tight text-ink transition group-hover:text-primary">
                                    <a href="{{ route('public.projects.show', $project) }}">
                                        {{ $project->title }}
                                    </a>
                                </h3>

                                @if ($project->summary)
                                    <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-ink-muted">
                                        {{ $project->summary }}
                                    </p>
                                @endif

                                @if (is_array($project->tech_stack) && count($project->tech_stack) > 0)
                                    <div class="mt-4 flex flex-wrap gap-1.5 border-t border-line pt-3.5">
                                        @foreach (array_slice($project->tech_stack, 0, 3) as $tech)
                                            <span class="rounded-md border border-line bg-surface-subtle px-2 py-0.5 font-mono text-[10px] text-ink">
                                                {{ $tech }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <a
                                    href="{{ route('public.projects.show', $project) }}"
                                    class="mt-4 inline-flex items-center gap-1.5 font-mono text-xs font-semibold text-primary transition-all hover:gap-2.5"
                                >
                                    <span>Baca studi kasus</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    {{-- Jurnal: daftar baca dua kolom, bukan grid kartu --}}
    <section id="blog" class="mx-auto max-w-6xl px-4 pt-14 sm:px-6 sm:pt-24 lg:px-8">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-12">
            <div data-reveal="left" class="lg:col-span-4">
                <p class="font-mono text-xs font-medium uppercase tracking-[0.14em] text-primary-600">
                    Jurnal &amp; Catatan
                </p>
                <h2 class="mt-2 text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                    Catatan lapangan dari tim desain &amp; engineering kami.
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-ink-muted">
                    Proses kerja, keputusan teknis, dan pelajaran dari proyek yang sedang atau sudah kami kerjakan.
                </p>
                <a
                    href="{{ route('public.blog.index') }}"
                    class="mt-5 inline-flex items-center gap-1.5 font-mono text-xs font-semibold text-primary transition-all hover:gap-2.5 hover:text-primary-hover"
                >
                    <span>Baca semua artikel</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>

            <div data-reveal="right" class="lg:col-span-8">
                @if ($latestPosts->isEmpty())
                    <div data-reveal="up" class="rounded-2xl border border-line bg-surface p-10 text-center text-sm text-ink-muted">
                        Artikel yang dipublikasikan dari CMS akan muncul di sini secara otomatis.
                    </div>
                @else
                    <div data-reveal-group class="border-t border-line">
                        @foreach ($latestPosts as $post)
                            <article data-reveal="up" class="group border-b border-line">
                                <a
                                    href="{{ route('public.blog.show', $post) }}"
                                    class="flex items-start justify-between gap-4 py-5 sm:gap-6 sm:py-6"
                                >
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 font-mono text-[11px] text-ink-muted">
                                            <span class="text-primary-700">{{ $post->category ?: 'Engineering' }}</span>
                                            <span class="tabular-nums">
                                                {{ ($post->published_at ?? $post->created_at)?->locale('id')->translatedFormat('j F Y') }}
                                            </span>
                                            <span class="tabular-nums">{{ $post->reading_time_minutes }} mnt baca</span>
                                        </div>

                                        <h3 class="mt-2 text-base font-semibold leading-snug tracking-tight text-ink transition group-hover:text-primary sm:text-lg">
                                            {{ $post->title }}
                                        </h3>

                                        @if ($post->excerpt)
                                            <p class="mt-1.5 line-clamp-2 text-sm leading-relaxed text-ink-muted">
                                                {{ $post->excerpt }}
                                            </p>
                                        @endif
                                    </div>

                                    <span
                                        class="mt-1 shrink-0 font-mono text-lg text-ink-muted transition-all group-hover:translate-x-0.5 group-hover:text-primary"
                                        aria-hidden="true"
                                    >
                                        &rarr;
                                    </span>
                                </a>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- FAQ dinamis dari dashboard, tampil sebelum CTA penutup --}}
    <x-public.faq-section :faqs="$faqs" id="faq" class="pt-14 sm:pt-24" />

    @if ($siteSettings->contact_form_enabled)
    {{-- Contact / Start a Project Section (Submits Directly to Dashboard Inbox) --}}
    <section id="contact" class="mx-auto max-w-6xl px-4 pt-14 sm:px-6 sm:pt-24 lg:px-8">
        <div data-reveal="scale" class="overflow-hidden rounded-2xl border border-line bg-surface">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                {{-- Left 5 Columns: Engagement Info --}}
                <div class="flex flex-col justify-between border-b border-line bg-primary p-5 text-white sm:p-8 lg:col-span-5 lg:border-r lg:border-b-0 lg:p-10">
                    <div>
                        <p class="font-mono text-xs font-medium uppercase tracking-[0.14em] text-primary-200">
                            Mulai Proyek
                        </p>
                        <h2 class="mt-3 text-2xl font-semibold leading-tight tracking-tight text-white sm:text-3xl">
                            {{ $siteSettings->contact_heading }}
                        </h2>
                        @if ($siteSettings->contact_description)
                            <p class="mt-3 text-sm leading-relaxed text-primary-100/85">
                                {{ $siteSettings->contact_description }}
                            </p>
                        @endif

                        <ol class="mt-8 space-y-4 border-t border-white/15 pt-6 text-sm">
                            <li class="flex items-start gap-3">
                                <span class="font-mono text-xs font-semibold text-primary-300">01</span>
                                <span class="text-primary-100">Panggilan diskusi awal dalam 24 jam.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="font-mono text-xs font-semibold text-primary-300">02</span>
                                <span class="text-primary-100">Proposal desain &amp; arsitektur yang jelas dengan target tahap.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="font-mono text-xs font-semibold text-primary-300">03</span>
                                <span class="text-primary-100">Demo mingguan di Figma, staging, dan production.</span>
                            </li>
                        </ol>
                    </div>

                    <div class="mt-8 space-y-3 border-t border-white/15 pt-6 text-xs text-primary-200">
                        <div class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-primary-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.686 7-11a7 7 0 1 0-14 0c0 5.314 7 11 7 11Z" />
                                <circle cx="12" cy="10" r="2.5" />
                            </svg>
                            <div>
                                <p class="font-medium text-white">{{ $siteSettings->location }}</p>
                                @if ($siteSettings->location_detail)
                                    <p class="font-mono text-[11px] text-primary-300/90">{{ $siteSettings->location_detail }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 pt-1 font-mono">
                            <a href="mailto:{{ $siteSettings->contact_email }}" class="text-white underline underline-offset-2">{{ $siteSettings->contact_email }}</a>
                            @if ($whatsappUrl)
                                <span class="text-white/30">&middot;</span>
                                <a
                                    href="{{ $whatsappUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-white underline underline-offset-2"
                                >
                                    WhatsApp &nearr;
                                </a>
                            @endif
                        </div>

                        @if ($contactSocials !== [])
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 pt-2 font-mono text-[11px] text-primary-200">
                                @foreach ($contactSocials as $platform => $url)
                                    <a
                                        href="{{ $url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="capitalize transition hover:text-white hover:underline"
                                    >
                                        {{ $platform }}
                                    </a>
                                    @if (! $loop->last)
                                        <span class="text-white/25">/</span>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Right 7 Columns: Public Inquiry Form --}}
                <div class="p-5 sm:p-8 lg:col-span-7 lg:p-10">
                    @if (session('inquiry_sent'))
                        <div
                            role="status"
                            class="mb-6 rounded-xl border border-primary-200 bg-primary-soft px-4 py-3.5 text-sm text-primary-900"
                        >
                            <div class="flex items-start gap-2.5">
                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-success"></span>
                                <span>{{ session('inquiry_sent') }}</span>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('public.inquiries.store') }}" class="space-y-5">
                        @csrf

                        {{-- Honeypot anti-spam field --}}
                        <div class="hidden" aria-hidden="true">
                            <label for="website">Website</label>
                            <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="inquiry-name" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                    Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="inquiry-name"
                                    name="name"
                                    type="text"
                                    required
                                    value="{{ old('name') }}"
                                    placeholder="Budi Santoso"
                                    class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                                >
                                @error('name')
                                    <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="inquiry-email" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                    Email Kerja <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="inquiry-email"
                                    name="email"
                                    type="email"
                                    required
                                    value="{{ old('email') }}"
                                    placeholder="budi@perusahaan.com"
                                    class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 font-mono text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                                >
                                @error('email')
                                    <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="inquiry-company" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                    Perusahaan / Organisasi
                                </label>
                                <input
                                    id="inquiry-company"
                                    name="company"
                                    type="text"
                                    value="{{ old('company') }}"
                                    placeholder="PT Contoh"
                                    class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                                >
                                @error('company')
                                    <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="inquiry-subject" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                    Topik Proyek <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="inquiry-subject"
                                    name="subject"
                                    type="text"
                                    required
                                    value="{{ old('subject') }}"
                                    placeholder="Redesign website, UI/UX, atau pembuatan aplikasi"
                                    class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                                >
                                @error('subject')
                                    <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="inquiry-message" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Project Details <span class="text-danger">*</span>
                            </label>
                            <textarea
                                id="inquiry-message"
                                name="message"
                                rows="5"
                                required
                                placeholder="Ceritakan apa yang ingin Anda desain atau bangun, target waktu, dan konteks lainnya..."
                                class="mt-1.5 block w-full resize-y rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm leading-relaxed text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col-reverse gap-3 pt-1 sm:flex-row sm:items-center sm:justify-between sm:gap-4">
                            <span class="text-center font-mono text-xs text-ink-muted sm:text-left">
                                Langsung ke Inbox Loftide
                            </span>
                            <button
                                type="submit"
                                class="btn-sweep btn-sweep-primary inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-primary/30 sm:w-auto sm:py-2.5"
                            >
                                <span>Kirim Pertanyaan</span>
                                <span class="btn-arrow" aria-hidden="true">&rarr;</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    @else
    {{-- Closing Order & WhatsApp CTA --}}
    <section class="mx-auto max-w-6xl px-4 pt-14 sm:px-6 sm:pt-24 lg:px-8">
        <div data-reveal="scale" class="overflow-hidden rounded-2xl bg-primary px-5 py-8 text-white sm:px-8 sm:py-10 lg:px-10">
            <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                <div class="max-w-2xl">
                    <p class="font-mono text-xs font-medium uppercase tracking-[0.14em] text-primary-200">
                        Mulai Pesanan
                    </p>
                    <h2 class="mt-2 text-2xl font-semibold leading-tight tracking-tight text-white sm:text-3xl">
                        {{ $siteSettings->contact_heading }}
                    </h2>
                    @if ($siteSettings->contact_description)
                        <p class="mt-2 text-sm leading-relaxed text-primary-100/85">
                            {{ $siteSettings->contact_description }}
                        </p>
                    @endif
                    <p class="mt-3 font-mono text-xs text-primary-200/90">
                        Isi form pesanan untuk dapat kode referensi &amp; penawaran tertulis, atau tanya cepat dulu lewat WhatsApp.
                    </p>
                </div>

                <div class="flex w-full shrink-0 flex-col gap-3 sm:w-auto sm:flex-row">
                    <a
                        href="{{ route('public.orders.create') }}"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-medium text-primary transition hover:bg-primary-50 sm:w-auto"
                    >
                        <span>{{ $siteSettings->hero_primary_cta_label }}</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    @if ($whatsappUrl)
                        <a
                            href="{{ $siteSettings->whatsappUrl('Halo tim Loftide, saya ingin tanya cepat sebelum memesan layanan.') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-medium text-white transition hover:bg-white/20 sm:w-auto"
                        >
                            <span>Tanya via WhatsApp</span>
                            <span aria-hidden="true">&nearr;</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
    @endif
</x-layouts.public>
