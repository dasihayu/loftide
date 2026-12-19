@php
    $seo = $seo ?? [];
    $seoTitle = $seo['title'] ?? ('Paket dan Layanan | ' . $siteSettings->site_name . ' Software Studio');
    $seoDescription = $seo['description'] ?? 'Empat paket Loftide: bantuan tugas dan IT, desain dan brand, aplikasi profesional, serta sewa vendor bulanan. Lingkup jelas, penawaran tertulis sebelum mulai.';
    $seoKeywords = $seo['keywords'] ?? 'jasa pembuatan aplikasi semarang, jasa desain brand, bantuan tugas IT, sewa vendor software house, jasa website perusahaan';
    $whatsappUrl = $siteSettings->whatsappUrl('Halo tim Loftide, saya ingin tanya cepat tentang paket layanan Loftide.');

    $fitSummary = [
        'bantuan-tugas' => 'Mahasiswa, UMKM, tim kecil',
        'desain-brand' => 'Bisnis baru, rebranding',
        'aplikasi-profesional' => 'Perusahaan, tim operasional',
        'vendor' => 'Vendor tetap, tambah kapasitas',
    ];

    $packageIcons = [
        'bantuan-tugas' => 'fa-solid fa-screwdriver-wrench',
        'desain-brand' => 'fa-solid fa-palette',
        'aplikasi-profesional' => 'fa-solid fa-laptop-code',
        'vendor' => 'fa-solid fa-handshake',
    ];

    $flowSteps = [
        [
            'num' => '01',
            'icon' => 'fa-solid fa-paper-plane',
            'title' => 'Kirim kebutuhan',
            'description' => 'Isi form pesanan dengan tujuan, perkiraan anggaran, dan target waktu. Brief belum lengkap juga tidak masalah.',
        ],
        [
            'num' => '02',
            'icon' => 'fa-solid fa-comments',
            'title' => 'Diskusi lingkup',
            'description' => 'Kami hubungi Anda untuk memastikan batas pekerjaan, tenggat, dan hal yang tidak termasuk.',
        ],
        [
            'num' => '03',
            'icon' => 'fa-solid fa-file-lines',
            'title' => 'Penawaran dan mulai',
            'description' => 'Anda menerima rincian tertulis berisi penawaran, jadwal, dan hasil yang akan diserahkan sebelum pekerjaan dimulai.',
        ],
    ];
    $serviceSchemas = [
        \App\Support\SeoSchema::servicesList($packages, $siteSettings),
        \App\Support\SeoSchema::breadcrumbs([
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Paket dan Layanan', 'url' => route('public.services.index')],
        ]),
    ];
@endphp

<x-layouts.public
    :title="$seoTitle"
    :metaDescription="$seoDescription"
    :canonical="route('public.services.index')"
    :schemas="$serviceSchemas"
>
    {{-- Hero --}}
    <section class="relative overflow-hidden border-b border-line bg-surface">
        <div
            class="pointer-events-none absolute inset-x-0 top-0 h-[320px] opacity-60"
            style="background: radial-gradient(70% 60% at 72% 15%, #eff3f2 0%, rgba(255,255,255,0) 75%);"
            aria-hidden="true"
        ></div>

        <div class="relative mx-auto max-w-6xl px-4 pt-10 pb-10 sm:px-6 sm:pt-16 sm:pb-14 lg:px-8">
            <div class="max-w-3xl">
                <h1 class="text-[30px] font-semibold leading-[1.12] tracking-[-0.03em] text-ink sm:text-5xl sm:leading-[1.06]">
                    Pilih cara kami bekerja sama dengan Anda.
                </h1>

                <p class="mt-4 max-w-2xl text-[15px] leading-relaxed text-ink-muted sm:text-lg">
                    Empat paket untuk empat kebutuhan yang berbeda, dari bantuan cepat sampai tim yang bekerja bersama Anda setiap bulan. Setiap paket punya lingkup yang jelas, jadi Anda tahu apa yang dikerjakan dan kapan selesai.
                </p>

                <div class="mt-5 flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-line bg-surface-subtle px-3 py-1 font-mono text-[11px] text-ink">
                        <i class="fa-solid fa-shield-halved text-primary" aria-hidden="true"></i>
                        <span>Lingkup transparan</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-line bg-surface-subtle px-3 py-1 font-mono text-[11px] text-ink">
                        <i class="fa-solid fa-file-lines text-primary" aria-hidden="true"></i>
                        <span>Penawaran tertulis sebelum mulai</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-line bg-surface-subtle px-3 py-1 font-mono text-[11px] text-ink">
                        <i class="fa-regular fa-clock text-primary" aria-hidden="true"></i>
                        <span>Estimasi waktu terukur</span>
                    </span>
                </div>

                <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a
                        href="{{ route('public.orders.create') }}"
                        class="btn-sweep btn-sweep-primary inline-flex w-full items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-primary/30 sm:w-auto"
                    >
                        <span>Ajukan Kebutuhan</span>
                        <x-icon.arrow class="btn-arrow" />
                    </a>
                    <a
                        href="#paket"
                        class="btn-sweep btn-sweep-outline inline-flex w-full items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-medium sm:w-auto"
                    >
                        <span>Bandingkan Paket</span>
                        <x-icon.arrow direction="down" class="btn-arrow" />
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Package Cards --}}
    <section id="paket" class="border-b border-line bg-surface-subtle">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
            <div class="mb-8 flex flex-col justify-between gap-4 sm:mb-10 sm:flex-row sm:items-end">
                <div>
                    <h2 class="max-w-xl text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                        Temukan layanan yang sesuai kebutuhan Anda.
                    </h2>
                </div>
                <p class="max-w-sm text-sm leading-relaxed text-ink-muted">
                    Skema kerja dan penawaran menyesuaikan lingkup kebutuhan, dari bantuan satu kali hingga kolaborasi bulanan.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-12">
            @foreach ($packages as $package)
                @php
                    $isFeaturedPackage = $package['value'] === 'bantuan-tugas';
                    $includes = $package['includes'] ?? [];
                    $packageIcon = $packageIcons[$package['value']] ?? 'fa-solid fa-cubes';
                @endphp

                <article
                    id="paket-{{ $package['value'] }}"
                    class="flex scroll-mt-24 flex-col overflow-hidden rounded-2xl border bg-surface transition duration-300 hover:border-primary-300 {{ $isFeaturedPackage ? 'border-primary-300 ring-1 ring-primary-200 sm:col-span-2 lg:col-span-12 lg:grid lg:grid-cols-12' : 'border-line lg:col-span-4' }}"
                >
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
                            <span class="inline-flex items-center gap-1.5 font-mono text-[11px] font-semibold uppercase tracking-[0.16em] text-primary-200 {{ $isFeaturedPackage ? 'rounded-full border border-primary-300/40 bg-primary-900/70 px-3 py-1 text-white' : '' }}">
                                @if ($isFeaturedPackage)
                                    <i class="fa-solid fa-star text-[10px] text-amber-300" aria-hidden="true"></i>
                                    <span>Best Seller</span>
                                @else
                                    <span>Paket {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                @endif
                            </span>
                            <span class="inline-flex items-center justify-center rounded-xl border border-white/15 bg-white/10 text-white backdrop-blur-xs {{ $isFeaturedPackage ? 'h-10 w-10 text-base lg:h-16 lg:w-16 lg:rounded-2xl lg:text-2xl' : 'h-10 w-10 text-base' }}" aria-hidden="true">
                                <i class="{{ $packageIcon }}"></i>
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-1 flex-col p-4 {{ $isFeaturedPackage ? 'lg:col-span-7 lg:p-8' : '' }}">
                        <h2 class="text-lg font-semibold tracking-tight text-ink">
                            {{ $package['label'] }}
                        </h2>
                        <p class="mt-2 text-sm leading-relaxed text-ink-muted">
                            {{ $package['description'] }}
                        </p>

                        @if (! empty($fitSummary[$package['value']] ?? null))
                            <p class="mt-2 font-mono text-xs leading-relaxed text-ink-muted">
                                Cocok untuk: <span class="text-ink">{{ $fitSummary[$package['value']] }}</span>
                            </p>
                        @endif

                        @if ($includes !== [])
                            <div class="mt-3 border-t border-line pt-2.5">
                                <p class="font-mono text-xs font-semibold uppercase tracking-[0.12em] text-ink-muted">
                                    Yang Anda dapatkan
                                </p>
                                <ul class="mt-2 space-y-2 text-sm leading-relaxed text-ink">
                                    @foreach ($includes as $item)
                                        <li class="flex items-start gap-2">
                                            <i class="fa-solid fa-circle-check mt-1 shrink-0 text-xs text-primary" aria-hidden="true"></i>
                                            <span>{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mt-auto pt-5">
                            @if (! empty($package['timeline']))
                                <p class="mb-2.5 border-t border-line pt-2.5 font-mono text-xs leading-relaxed text-ink-muted">
                                    Estimasi waktu: <span class="text-ink">{{ $package['timeline'] }}</span>
                                </p>
                            @endif

                            <a
                                href="{{ route('public.orders.create', ['paket' => $package['value']]) }}"
                                class="btn-sweep btn-sweep-primary inline-flex w-full items-center justify-center gap-1.5 rounded-lg px-3 py-2.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-primary/30"
                            >
                                <span>{{ $package['cta'] }}</span>
                                <x-icon.arrow class="btn-arrow" />
                            </a>

                            <a
                                href="{{ route('public.services.show', ['package' => $package['value']]) }}"
                                class="mt-2.5 inline-flex w-full items-center justify-center gap-1 font-mono text-xs font-medium text-ink-muted transition hover:text-primary"
                            >
                                <span>Detail lengkap paket</span>
                                <x-icon.arrow />
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
            </div>

            {{-- Custom Card (disamakan desainnya dengan CTA penutup di halaman beranda) --}}
            <div data-reveal="scale" class="relative mt-6 overflow-hidden rounded-2xl border border-primary-700/60 bg-primary px-5 py-8 text-white shadow-sm sm:px-8 sm:py-11 lg:px-10">
                <x-public.cta-waves />

                <div class="relative z-10 flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                    <div class="max-w-2xl">
                        <h2 class="text-2xl font-semibold leading-tight tracking-tight text-white sm:text-3xl">
                            Butuh campuran?
                        </h2>
                        <p class="mt-2 text-sm leading-relaxed text-primary-100/85">
                            Desain sekaligus aplikasi, atau bantuan lepas yang tidak masuk satu paket? Ceritakan kebutuhannya, kami susun penawaran yang sesuai.
                        </p>
                    </div>

                    <div class="flex w-full shrink-0 flex-col gap-3 sm:w-auto sm:flex-row">
                        <a
                            href="{{ route('public.orders.create', ['paket' => 'belum-yakin']) }}"
                            class="group inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-medium text-primary shadow-sm transition hover:-translate-y-0.5 hover:bg-primary-50 sm:w-auto"
                        >
                            <span>Ceritakan Kebutuhan</span>
                            <x-icon.arrow class="transition-transform duration-200 group-hover:translate-x-1" />
                        </a>
                        @if ($whatsappUrl)
                            <a
                                href="{{ $whatsappUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-medium text-white backdrop-blur-xs transition hover:-translate-y-0.5 hover:bg-white/20 sm:w-auto"
                            >
                                <i class="fa-brands fa-whatsapp text-base text-[#25D366]" aria-hidden="true"></i>
                                <span>Tanya via WhatsApp</span>
                                <x-icon.arrow direction="up-right" />
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Alur Kerja --}}
    <section class="mx-auto max-w-6xl px-4 pt-12 sm:px-6 sm:pt-16 lg:px-8">
        <div class="max-w-2xl">
            <h2 class="text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                Tiga langkah dari kebutuhan ke pekerjaan.
            </h2>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
            @foreach ($flowSteps as $step)
                <div class="rounded-2xl border border-line bg-surface p-5">
                    <div class="flex items-center justify-between gap-3">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-primary-200 bg-primary-soft text-sm text-primary" aria-hidden="true">
                            <i class="{{ $step['icon'] }}"></i>
                        </span>
                        <span class="font-mono text-xs font-semibold text-primary-600">{{ $step['num'] }}</span>
                    </div>
                    <h3 class="mt-4 text-base font-semibold text-ink">{{ $step['title'] }}</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-ink-muted">{{ $step['description'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- FAQ --}}
    <x-public.faq-section :faqs="$faqs" id="faq" class="pt-12 sm:pt-16" />

    {{-- CTA Penutup --}}
    <section class="mx-auto max-w-6xl px-4 pt-12 pb-4 sm:px-6 sm:pt-16 lg:px-8">
        <div class="relative overflow-hidden rounded-2xl border border-primary-700/60 bg-primary px-5 py-8 text-white shadow-sm sm:px-8 sm:py-11">
            <x-public.cta-waves />

            <div class="relative z-10 flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                <div class="max-w-2xl">
                    <h2 class="text-2xl font-semibold leading-tight tracking-tight text-white sm:text-3xl">
                        Ceritakan kebutuhan Anda, kami bantu tentukan paketnya.
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-primary-100/85">
                        Belum yakin harus pilih yang mana? Isi form seadanya. Kami bantu merapikan lingkup sebelum ada penawaran.
                    </p>
                </div>

                <div class="flex w-full shrink-0 flex-col gap-3 sm:w-auto sm:flex-row">
                    <a
                        href="{{ route('public.orders.create') }}"
                        class="group inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-medium text-primary shadow-sm transition hover:-translate-y-0.5 hover:bg-primary-50 md:w-auto"
                    >
                        <span>Ajukan Kebutuhan</span>
                        <x-icon.arrow class="transition-transform duration-200 group-hover:translate-x-1" />
                    </a>
                    @if ($whatsappUrl)
                        <a
                            href="{{ $whatsappUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-medium text-white backdrop-blur-xs transition hover:-translate-y-0.5 hover:bg-white/20 md:w-auto"
                        >
                            <i class="fa-brands fa-whatsapp text-base text-[#25D366]" aria-hidden="true"></i>
                            <span>Tanya via WhatsApp</span>
                            <x-icon.arrow direction="up-right" />
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
