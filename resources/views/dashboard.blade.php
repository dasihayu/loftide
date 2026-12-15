@php
    $blogLedgerCount = count(array_filter($ledgerItems, static fn (array $item): bool => $item['type'] === 'blog'));
    $projectLedgerCount = count(array_filter($ledgerItems, static fn (array $item): bool => $item['type'] === 'project'));

    $trafficDelta = null;
    $trafficDeltaTone = 'neutral';
    if ($gaReport['connected']) {
        if ($gaReport['delta_30d'] !== null) {
            $prefix = $gaReport['delta_30d'] >= 0 ? '+' : '';
            $trafficDelta = "{$prefix}{$gaReport['delta_30d']}%";
            $trafficDeltaTone = $gaReport['delta_30d'] >= 0 ? 'positive' : 'danger';
        } else {
            $trafficDelta = 'GA4 Live';
            $trafficDeltaTone = 'positive';
        }
    } else {
        $trafficDelta = $gaReport['status'] === 'error' ? 'GA4 Error' : 'Belum terhubung';
        $trafficDeltaTone = $gaReport['status'] === 'error' ? 'danger' : 'neutral';
    }
@endphp

<x-layouts.dashboard
    :title="'Ringkasan - ' . config('app.name', 'Loftide')"
    section="Loftide"
    heading="Control Overview"
    description="Ringkasan trafik GA4, publikasi konten, pesanan, dan pesan klien."
    active="dashboard"
>
    <x-slot:actions>
        <a
            href="{{ route('projects.create') }}"
            class="inline-flex items-center gap-2 rounded-lg border border-line bg-surface px-3.5 py-2 text-sm font-medium text-ink transition hover:border-line-strong hover:bg-surface-muted/70"
        >
            <i class="fa-solid fa-layer-group text-xs text-primary" aria-hidden="true"></i>
            <span>Tambah Proyek</span>
        </a>

        <a
            href="{{ route('posts.create') }}"
            class="inline-flex items-center gap-2 rounded-lg bg-primary px-3.5 py-2 text-sm font-medium text-primary-foreground transition hover:bg-primary-hover focus:outline-none focus:ring-2 focus:ring-primary/30"
        >
            <i class="fa-solid fa-plus text-xs" aria-hidden="true"></i>
            <span>Artikel Baru</span>
        </a>
    </x-slot:actions>

    {{-- Subtle Non-Intrusive Feedback Banner --}}
    <div
        data-notice-banner
        role="status"
        class="mb-6 hidden items-center justify-between gap-3 rounded-xl border border-primary-200 bg-primary-soft px-4 py-3 text-sm text-primary-900"
    >
        <div class="flex items-center gap-2.5">
            <span class="h-2 w-2 shrink-0 rounded-full bg-primary"></span>
            <span data-notice-text></span>
        </div>
        <button
            type="button"
            data-notice-dismiss
            class="cursor-pointer font-mono text-xs font-medium text-primary-700 hover:underline"
        >
            Tutup
        </button>
    </div>

    {{-- 12-Column Primary Grid --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Top Row: 3 Real KPI Cards --}}
        <x-dashboard.kpi-card
            class="lg:col-span-4"
            label="Aset Terpublikasi"
            :value="number_format($publishedTotal)"
            unit="live"
            :subvalue="$publishedPostsCount . ' blog · ' . $publishedProjectsCount . ' proyek'"
            :delta="'+' . $publishedRecent30d . ' / 30h'"
            :deltaTone="$publishedRecent30d > 0 ? 'positive' : 'neutral'"
        >
            <x-slot:icon>
                <i class="fa-regular fa-file-lines text-sm" aria-hidden="true"></i>
            </x-slot:icon>
        </x-dashboard.kpi-card>

        <x-dashboard.kpi-card
            class="lg:col-span-4"
            label="Traffic Website (30h)"
            :value="$gaReport['connected'] ? number_format((int) $gaReport['total_30d']) : '—'"
            :unit="$gaReport['connected'] ? 'views' : 'GA4'"
            :subvalue="$gaReport['connected']
                ? ($leads30d . ' leads' . ($conversionRate !== null ? ' · ' . $conversionRate . '% CVR' : ''))
                : ($leads30d . ' leads (30h) · aktifkan GA4 API')"
            :delta="$trafficDelta"
            :deltaTone="$trafficDeltaTone"
        >
            <x-slot:icon>
                <i class="fa-solid fa-chart-column text-sm" aria-hidden="true"></i>
            </x-slot:icon>
        </x-dashboard.kpi-card>

        <x-dashboard.kpi-card
            class="lg:col-span-4"
            label="Pesanan & Inbox"
            :value="number_format($leads30d)"
            unit="30h"
            :subvalue="$orders30d . ' pesanan · ' . $inquiries30d . ' pesan'"
            :delta="$pendingLeadsCount > 0 ? $pendingLeadsCount . ' menunggu' : 'Semua terbalas'"
            :deltaTone="$pendingLeadsCount > 0 ? 'danger' : 'positive'"
        >
            <x-slot:icon>
                <i class="fa-solid fa-inbox text-sm" aria-hidden="true"></i>
            </x-slot:icon>
        </x-dashboard.kpi-card>

        {{-- Middle Row Left (8 Columns): Smooth Area Chart --}}
        <x-dashboard.panel
            class="lg:col-span-8"
            title="Traffic Website & Tren Leads"
            :subtitle="$gaReport['connected']
                ? 'Data pageviews harian dari Google Analytics 4 dipadukan dengan pesanan & inquiry masuk.'
                : 'Menampilkan tren pesanan & inquiry harian. Hubungkan GA4 Data API di .env untuk menarik data kunjungan.'"
        >
            <x-slot:headerActions>
                <div class="flex flex-wrap items-center gap-2">
                    <span
                        data-ga-status="{{ $gaReport['status'] }}"
                        class="inline-flex items-center gap-1.5 rounded-md border px-2 py-1 font-mono text-[10px] {{ $gaReport['connected'] ? 'border-primary-200 bg-primary-soft text-primary-800' : 'border-line bg-surface-subtle text-ink-muted' }}"
                    >
                        <span class="h-1.5 w-1.5 rounded-full {{ $gaReport['connected'] ? 'bg-success' : ($gaReport['status'] === 'error' ? 'bg-danger' : 'bg-line-strong') }}"></span>
                        <span>{{ $gaReport['connected'] ? 'GA4 Live' : ($gaReport['status'] === 'error' ? 'GA4 Error' : 'GA4 Offline') }}</span>
                    </span>

                    <div
                        role="group"
                        aria-label="Rentang tanggal grafik"
                        class="inline-flex rounded-lg border border-line bg-surface-subtle p-0.5"
                    >
                        <button
                            type="button"
                            data-chart-range="7d"
                            class="cursor-pointer rounded-md px-2.5 py-1 font-mono text-xs font-medium text-ink-muted transition hover:text-ink"
                        >
                            7D
                        </button>
                        <button
                            type="button"
                            data-chart-range="30d"
                            aria-pressed="true"
                            class="cursor-pointer rounded-md bg-surface px-2.5 py-1 font-mono text-xs font-semibold text-primary-800 shadow-2xs ring-1 ring-line transition"
                        >
                            30D
                        </button>
                        <button
                            type="button"
                            data-chart-range="90d"
                            class="cursor-pointer rounded-md px-2.5 py-1 font-mono text-xs font-medium text-ink-muted transition hover:text-ink"
                        >
                            90D
                        </button>
                    </div>
                </div>
            </x-slot:headerActions>

            {{-- Legend & Active Point Readout --}}
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-4 text-xs text-ink-muted">
                    <span class="inline-flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-xs bg-primary"></span>
                        <span>Kunjungan (GA4)</span>
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <span class="h-0.5 w-3.5 rounded-full bg-primary-400"></span>
                        <span>Pesanan &amp; Inquiry</span>
                    </span>
                </div>

                <div
                    data-chart-readout
                    class="font-mono text-xs tabular-nums text-ink-muted"
                >
                    Arahkan kursor ke grafik untuk detail harian
                </div>
            </div>

            {{-- Responsive Smooth Area Chart Container --}}
            <div class="relative w-full" data-traffic-chart-wrap>
                <svg
                    data-traffic-chart
                    data-chart-datasets='@json($chartDatasets)'
                    viewBox="0 0 760 250"
                    class="h-[250px] w-full overflow-visible select-none"
                    role="img"
                    aria-label="Grafik trafik halaman dan tren leads"
                >
                    <defs>
                        <linearGradient id="loftideAreaFill" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#205060" stop-opacity="0.24" />
                            <stop offset="100%" stop-color="#205060" stop-opacity="0.01" />
                        </linearGradient>
                    </defs>

                    <g data-chart-grid></g>
                    <path data-chart-area fill="url(#loftideAreaFill)" d="" />
                    <path data-chart-line fill="none" stroke="#103040" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" d="" />
                    <path data-chart-secondary fill="none" stroke="#507080" stroke-width="1.5" stroke-dasharray="4 4" stroke-linecap="round" d="" />
                    <g data-chart-axes></g>
                    <line data-chart-crosshair x1="0" y1="16" x2="0" y2="214" stroke="#103040" stroke-width="1" stroke-dasharray="3 3" opacity="0" />
                    <circle data-chart-dot cx="0" cy="0" r="4.5" fill="#ffffff" stroke="#103040" stroke-width="2.5" opacity="0" />
                    <g data-chart-hitboxes></g>
                </svg>
            </div>

            <x-slot:footer>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-ink-muted">
                            Puncak Kunjungan
                        </p>
                        <p data-stat-peak class="mt-1 font-mono text-sm font-semibold tabular-nums text-ink">
                            0 views
                        </p>
                    </div>
                    <div class="border-l border-line pl-4">
                        <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-ink-muted">
                            Rata-Rata Periode
                        </p>
                        <p data-stat-avg class="mt-1 font-mono text-sm font-semibold tabular-nums text-ink">
                            0 views
                        </p>
                    </div>
                    <div class="border-l border-line pl-4">
                        <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-ink-muted">
                            Leads Masuk
                        </p>
                        <p data-stat-leads class="mt-1 font-mono text-sm font-semibold tabular-nums text-primary-700">
                            {{ $leads30d }} leads
                        </p>
                    </div>
                </div>
            </x-slot:footer>
        </x-dashboard.panel>

        {{-- Middle Row Right (4 Columns): Real Alerts & Action Queue --}}
        <x-dashboard.panel
            class="lg:col-span-4"
            title="Perhatian & Antrean"
            subtitle="Hal yang memerlukan tindak lanjut editorial atau klien."
        >
            <x-slot:headerActions>
                @if ($urgentAlertsCount > 0)
                    <span class="rounded-md border border-danger/20 bg-danger-soft px-2 py-0.5 font-mono text-[11px] font-semibold tabular-nums text-danger">
                        {{ $urgentAlertsCount }} mendesak
                    </span>
                @else
                    <span class="rounded-md border border-primary-200 bg-primary-soft px-2 py-0.5 font-mono text-[11px] font-semibold text-primary-700">
                        Terkendali
                    </span>
                @endif
            </x-slot:headerActions>

            <div class="space-y-3">
                @foreach ($alerts as $alert)
                    <x-dashboard.alert-item
                        :variant="$alert['variant']"
                        :title="$alert['title']"
                        :detail="$alert['detail']"
                        :timestamp="$alert['timestamp']"
                        :actionLabel="$alert['actionLabel']"
                        :actionHref="$alert['actionHref']"
                    />
                @endforeach
            </div>
        </x-dashboard.panel>

        {{-- Bottom Row Left (8 Columns): Real Publishing Ledger Table --}}
        <x-dashboard.panel
            id="content-ledger"
            class="lg:col-span-8"
            title="Publikasi Terbaru"
            subtitle="Artikel blog dan proyek terbaru beserta kunjungan dari GA4 (90 hari terakhir)."
            :flush="true"
        >
            <x-slot:headerActions>
                <div
                    role="tablist"
                    aria-label="Filter jenis konten"
                    class="inline-flex rounded-lg border border-line bg-surface-subtle p-0.5"
                >
                    <button
                        type="button"
                        role="tab"
                        aria-selected="true"
                        data-ledger-filter="all"
                        class="cursor-pointer rounded-md bg-surface px-2.5 py-1 font-mono text-xs font-semibold text-primary-800 shadow-2xs ring-1 ring-line transition"
                    >
                        Semua ({{ count($ledgerItems) }})
                    </button>
                    <button
                        type="button"
                        role="tab"
                        aria-selected="false"
                        data-ledger-filter="blog"
                        class="cursor-pointer rounded-md px-2.5 py-1 font-mono text-xs font-medium text-ink-muted transition hover:text-ink"
                    >
                        Blog ({{ $blogLedgerCount }})
                    </button>
                    <button
                        type="button"
                        role="tab"
                        aria-selected="false"
                        data-ledger-filter="project"
                        class="cursor-pointer rounded-md px-2.5 py-1 font-mono text-xs font-medium text-ink-muted transition hover:text-ink"
                    >
                        Proyek ({{ $projectLedgerCount }})
                    </button>
                </div>
            </x-slot:headerActions>

            @if ($ledgerItems === [])
                <div class="px-5 py-10 text-center text-sm text-ink-muted">
                    Belum ada artikel atau proyek yang dibuat.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm">
                        <thead>
                            <tr class="border-b border-line bg-surface-subtle/70 font-mono text-[11px] font-semibold uppercase tracking-[0.08em] text-ink-muted">
                                <th class="px-5 py-3">Entri</th>
                                <th class="px-4 py-3">Tipe</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Dilihat</th>
                                <th class="px-5 py-3 text-right">Diperbarui</th>
                            </tr>
                        </thead>
                        <tbody data-ledger-body>
                            @foreach ($ledgerItems as $entry)
                                @php
                                    $statusClasses = match ($entry['statusTone']) {
                                        'live' => 'text-primary-700',
                                        'danger' => 'text-danger',
                                        'info' => 'text-primary-600',
                                        default => 'text-ink-muted',
                                    };
                                    $dotClasses = match ($entry['statusTone']) {
                                        'live' => 'bg-success',
                                        'danger' => 'bg-danger',
                                        'info' => 'bg-primary-400',
                                        default => 'bg-line-strong',
                                    };
                                @endphp
                                <tr
                                    data-ledger-row
                                    data-ledger-type="{{ $entry['type'] }}"
                                    class="border-b border-line transition last:border-b-0 hover:bg-surface-muted/55"
                                >
                                    <td class="px-5 py-3.5">
                                        <a href="{{ $entry['editUrl'] }}" class="font-medium text-ink transition hover:text-primary">
                                            {{ $entry['title'] }}
                                        </a>
                                        <p class="mt-0.5 font-mono text-xs text-ink-muted">
                                            {{ $entry['path'] }}
                                        </p>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex rounded-md border border-line bg-surface-subtle px-2 py-0.5 font-mono text-[11px] font-medium text-ink">
                                            {{ $entry['typeLabel'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex items-center gap-1.5 font-mono text-xs font-medium {{ $statusClasses }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $dotClasses }}"></span>
                                            {{ $entry['status'] }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-mono text-xs font-medium tabular-nums text-ink">
                                        {{ $entry['views'] }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right font-mono text-xs tabular-nums text-ink-muted">
                                        {{ $entry['updated'] }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-dashboard.panel>

        {{-- Bottom Row Right (4 Columns): Real Recent Leads & Landing Modules --}}
        <div class="flex flex-col gap-6 lg:col-span-4">
            <x-dashboard.panel
                id="email-dispatch"
                title="Pesanan & Inbox Terbaru"
                subtitle="Aktivitas pesanan dan pertanyaan klien terakhir."
                :flush="true"
            >
                <x-slot:headerActions>
                    <a
                        href="{{ route('orders.index') }}"
                        class="rounded-lg border border-line bg-surface px-2.5 py-1 font-mono text-xs font-medium text-primary-700 transition hover:border-primary-300 hover:bg-primary-soft"
                    >
                        Lihat semua
                    </a>
                </x-slot:headerActions>

                @if ($inboxFeed === [])
                    <div class="px-5 py-8 text-center text-xs text-ink-muted">
                        Belum ada pesanan atau pesan masuk.
                    </div>
                @else
                    <ul class="divide-y divide-line">
                        @foreach ($inboxFeed as $item)
                            <li>
                                <a href="{{ $item['href'] }}" class="block px-5 py-3.5 transition hover:bg-surface-muted/55">
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex min-w-0 items-center gap-2">
                                            @if ($item['unread'])
                                                <span class="h-2 w-2 shrink-0 rounded-full bg-primary" title="Perlu ditindaklanjuti"></span>
                                            @endif
                                            <p class="truncate text-sm font-semibold text-ink">
                                                {{ $item['sender'] }}
                                            </p>
                                        </div>
                                        <span class="shrink-0 font-mono text-[11px] tabular-nums text-ink-muted">
                                            {{ $item['time'] }}
                                        </span>
                                    </div>

                                    <p class="mt-1 truncate text-xs text-ink-muted">
                                        {{ $item['subject'] }}
                                    </p>

                                    <div class="mt-2 flex items-center justify-between gap-2">
                                        <span class="truncate font-mono text-[11px] text-ink-muted">
                                            {{ $item['company'] }}
                                        </span>
                                        <span class="shrink-0 font-mono text-[11px] font-medium {{ $item['isUrgent'] ? 'text-danger' : 'text-primary-700' }}">
                                            {{ $item['meta'] }}
                                        </span>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-dashboard.panel>

            {{-- Live Landing Page Modules Status --}}
            <x-dashboard.panel
                id="landing-sections"
                title="Status Modul Publik"
                subtitle="Sinkronisasi konten dan tracking publik."
                :flush="true"
            >
                <ul class="divide-y divide-line">
                    @foreach ($landingSections as $block)
                        <li class="flex items-center justify-between px-5 py-3 text-xs">
                            <span class="font-medium text-ink">{{ $block['name'] }}</span>
                            <span class="flex items-center gap-3 font-mono tabular-nums">
                                <span class="text-primary-700">{{ $block['state'] }}</span>
                                <span class="text-ink-muted">{{ $block['updated'] }}</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </x-dashboard.panel>
        </div>
    </div>
</x-layouts.dashboard>
