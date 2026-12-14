@php
    $seo = $seo ?? [];
    $seoTitle = $seo['title'] ?? ('Paket & Harga Layanan | ' . $siteSettings->site_name . ' Software Studio');
    $seoDescription = $seo['description'] ?? 'Empat paket Loftide: bantuan tugas dan IT, desain dan brand, aplikasi profesional, serta sewa vendor bulanan. Lingkup jelas, harga transparan.';
    $seoKeywords = $seo['keywords'] ?? 'jasa pembuatan aplikasi semarang, jasa desain brand, bantuan tugas IT, sewa vendor software house, jasa website perusahaan';
    $whatsappUrl = $siteSettings->whatsappUrl('Halo tim Loftide, saya ingin tanya cepat tentang paket layanan Loftide.');

    $fitSummary = [
        'bantuan-tugas' => 'Mahasiswa, UMKM, tim kecil',
        'desain-brand' => 'Bisnis baru, rebranding',
        'aplikasi-profesional' => 'Perusahaan, tim operasional',
        'vendor' => 'Vendor tetap, tambah kapasitas',
    ];

    $flowSteps = [
        [
            'num' => '01',
            'title' => 'Kirim kebutuhan',
            'description' => 'Isi form pesanan dengan tujuan, perkiraan anggaran, dan target waktu. Brief belum lengkap juga tidak masalah.',
        ],
        [
            'num' => '02',
            'title' => 'Diskusi lingkup',
            'description' => 'Kami hubungi Anda untuk memastikan batas pekerjaan, tenggat, dan hal yang tidak termasuk.',
        ],
        [
            'num' => '03',
            'title' => 'Penawaran dan mulai',
            'description' => 'Anda menerima rincian tertulis berisi harga, jadwal, dan hasil yang akan diserahkan sebelum pekerjaan dimulai.',
        ],
    ];
@endphp

<x-layouts.public
    :title="$seoTitle"
    :metaDescription="$seoDescription"
    :metaKeywords="$seoKeywords"
    :canonical="route('public.services.index')"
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
                <p class="font-mono text-xs font-medium uppercase tracking-[0.14em] text-primary-600">
                    Paket &amp; Layanan
                </p>

                <h1 class="mt-4 text-[30px] font-semibold leading-[1.12] tracking-[-0.03em] text-ink sm:text-5xl sm:leading-[1.06]">
                    Pilih cara kami bekerja sama dengan Anda.
                </h1>

                <p class="mt-4 max-w-2xl text-[15px] leading-relaxed text-ink-muted sm:text-lg">
                    Empat paket untuk empat kebutuhan yang berbeda, dari bantuan cepat sampai tim yang bekerja bersama Anda setiap bulan. Setiap paket punya lingkup yang jelas, jadi Anda tahu apa yang dikerjakan dan kapan selesai.
                </p>


                <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a
                        href="{{ route('public.orders.create') }}"
                        class="btn-sweep btn-sweep-primary inline-flex w-full items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-primary/30 sm:w-auto"
                    >
                        <span>Ajukan Kebutuhan</span>
                        <span class="btn-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                    <a
                        href="#paket"
                        class="btn-sweep btn-sweep-outline inline-flex w-full items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-medium sm:w-auto"
                    >
                        <span>Bandingkan Paket</span>
                        <span class="btn-arrow" aria-hidden="true">&darr;</span>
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
                    <p class="font-mono text-xs font-medium uppercase tracking-[0.14em] text-primary-600">
                        Pilih Paket
                    </p>
                    <h2 class="mt-2 max-w-xl text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                        Temukan layanan yang sesuai kebutuhan Anda.
                    </h2>
                </div>
                <p class="max-w-sm text-sm leading-relaxed text-ink-muted">
                    Skema kerja dan harga menyesuaikan lingkup kebutuhan, dari bantuan satu kali hingga kolaborasi bulanan.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-12">
            @foreach ($packages as $package)
                @php
                    $isFeaturedPackage = $package['value'] === 'bantuan-tugas';
                    $packagePrice = trim((string) ($package['price'] ?? ''));
                    $includes = $package['includes'] ?? [];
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
                        <h2 class="text-lg font-semibold tracking-tight text-ink">
                            {{ $package['label'] }}
                        </h2>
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

                        <div class="mt-auto pt-5">
                            @if (! empty($package['timeline']))
                                <p class="mb-2.5 border-t border-line pt-2.5 font-mono text-xs leading-relaxed text-ink-muted">
                                    Estimasi waktu: <span class="font-medium text-ink">{{ $package['timeline'] }}</span>
                                </p>
                            @endif

                            <a
                                href="{{ route('public.orders.create', ['paket' => $package['value']]) }}"
                                class="btn-sweep btn-sweep-primary inline-flex w-full items-center justify-center gap-1.5 rounded-lg px-3 py-2.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-primary/30"
                            >
                                <span>{{ $package['cta'] }}</span>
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

            {{-- Custom Card --}}
            <div class="mt-6 overflow-hidden rounded-2xl border border-primary-200 bg-primary-soft">
                <div class="flex flex-col items-start justify-between gap-4 p-5 sm:flex-row sm:items-center sm:p-6">
                    <div>
                        <h2 class="text-lg font-semibold tracking-tight text-primary-900">
                            Butuh campuran?
                        </h2>
                        <p class="mt-1.5 max-w-2xl text-sm leading-relaxed text-primary-900/80">
                            Desain sekaligus aplikasi, atau bantuan lepas yang tidak masuk satu paket? Ceritakan kebutuhannya, kami susun penawaran yang sesuai.
                        </p>
                    </div>
                    <div class="flex w-full shrink-0 flex-col gap-2.5 sm:w-auto sm:flex-row">
                        <a
                            href="{{ route('public.orders.create', ['paket' => 'belum-yakin']) }}"
                            class="btn-sweep btn-sweep-primary inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-medium sm:w-auto"
                        >
                            <span>Ceritakan Kebutuhan</span>
                            <span class="btn-arrow" aria-hidden="true">&rarr;</span>
                        </a>
                        @if ($whatsappUrl)
                            <a
                                href="{{ $whatsappUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-xl border border-primary-300 bg-surface px-4 py-2.5 text-sm font-medium text-primary-900 transition hover:border-primary hover:text-primary sm:w-auto"
                            >
                                <span>Tanya via WhatsApp</span>
                                <span aria-hidden="true">&nearr;</span>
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
            <p class="font-mono text-xs font-medium uppercase tracking-[0.14em] text-primary-600">
                Alur Kerja
            </p>
            <h2 class="mt-2 text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                Tiga langkah dari kebutuhan ke pekerjaan.
            </h2>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
            @foreach ($flowSteps as $step)
                <div class="rounded-2xl border border-line bg-surface p-5">
                    <span class="font-mono text-sm font-semibold text-primary">{{ $step['num'] }}</span>
                    <h3 class="mt-2 text-base font-semibold text-ink">{{ $step['title'] }}</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-ink-muted">{{ $step['description'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- FAQ --}}
    <section class="mx-auto max-w-6xl px-4 pt-12 sm:px-6 sm:pt-16 lg:px-8">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-10">
            <div class="lg:col-span-4">
                <p class="font-mono text-xs font-medium uppercase tracking-[0.14em] text-primary-600">
                    FAQ
                </p>
                <h2 class="mt-2 text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                    Pertanyaan yang sering diajukan
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-ink-muted">
                    Hal yang paling sering ditanyakan sebelum mulai bekerja sama.
                </p>
            </div>

            <div class="space-y-3 lg:col-span-8">
                @foreach ($faqs as $faq)
                    <details class="group rounded-xl border border-line bg-surface px-5 py-4">
                        <summary class="flex cursor-pointer list-none items-start justify-between gap-4 text-left">
                            <h3 class="text-sm font-semibold leading-snug text-ink">
                                {{ $faq['question'] }}
                            </h3>
                            <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded border border-line text-ink-muted transition group-open:rotate-45" aria-hidden="true">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                                </svg>
                            </span>
                        </summary>
                        <p class="mt-3 border-t border-line pt-3 text-sm leading-relaxed text-ink-muted">
                            {{ $faq['answer'] }}
                        </p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA Penutup --}}
    <section class="mx-auto max-w-6xl px-4 pt-12 pb-4 sm:px-6 sm:pt-16 lg:px-8">
        <div class="overflow-hidden rounded-2xl bg-primary px-5 py-8 text-white sm:px-8 sm:py-10">
            <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                <div class="max-w-2xl">
                    <p class="font-mono text-xs font-medium uppercase tracking-[0.14em] text-primary-200">
                        Langkah Pertama
                    </p>
                    <h2 class="mt-2 text-2xl font-semibold leading-tight tracking-tight text-white sm:text-3xl">
                        Ceritakan kebutuhan Anda, kami bantu tentukan paketnya.
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-primary-100/85">
                        Belum yakin harus pilih yang mana? Isi form seadanya. Kami bantu merapikan lingkup sebelum ada penawaran.
                    </p>
                </div>

                <div class="flex w-full shrink-0 flex-col gap-3 sm:w-auto sm:flex-row">
                    <a
                        href="{{ route('public.orders.create') }}"
                        class="inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-medium text-primary transition hover:bg-primary-50 md:w-auto"
                    >
                        <span>Ajukan Kebutuhan</span>
                        <span class="btn-arrow" aria-hidden="true">&rarr;</span>
                    </a>
                    @if ($whatsappUrl)
                        <a
                            href="{{ $whatsappUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-xl border border-white/25 bg-white/10 px-5 py-3 text-sm font-medium text-white transition hover:bg-white/20 md:w-auto"
                        >
                            <span>Tanya via WhatsApp</span>
                            <span aria-hidden="true">&nearr;</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
