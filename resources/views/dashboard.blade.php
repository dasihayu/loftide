@php
    $ledgerItems = [
        [
            'title' => 'Designing Zero-Downtime Payment Pipelines',
            'path' => '/blog/zero-downtime-payment-pipelines',
            'type' => 'blog',
            'typeLabel' => 'Blog',
            'status' => 'Published',
            'statusTone' => 'live',
            'views' => '3,410',
            'updated' => '2026-12-09',
        ],
        [
            'title' => 'KaryaPay Merchant Portal & Core API',
            'path' => '/projects/karyapay-core',
            'type' => 'project',
            'typeLabel' => 'Project',
            'status' => 'Published',
            'statusTone' => 'live',
            'views' => '2,890',
            'updated' => '2026-12-07',
        ],
        [
            'title' => 'Scalable Laravel Queues in Production',
            'path' => '/blog/scalable-laravel-queues',
            'type' => 'blog',
            'typeLabel' => 'Blog',
            'status' => 'Missing OG',
            'statusTone' => 'danger',
            'views' => '1,945',
            'updated' => '2026-12-05',
        ],
        [
            'title' => 'MedLink Telehealth Platform Redesign',
            'path' => '/projects/medlink-platform',
            'type' => 'project',
            'typeLabel' => 'Project',
            'status' => 'Published',
            'statusTone' => 'live',
            'views' => '2,120',
            'updated' => '2026-11-28',
        ],
        [
            'title' => 'Multi-Tenant Billing Architecture Notes',
            'path' => '/blog/multi-tenant-billing-notes',
            'type' => 'blog',
            'typeLabel' => 'Blog',
            'status' => 'Draft',
            'statusTone' => 'muted',
            'views' => '—',
            'updated' => '2026-12-10',
        ],
        [
            'title' => 'ArgoFleet Real-Time Logistics Dashboard',
            'path' => '/projects/argofleet-logistics',
            'type' => 'project',
            'typeLabel' => 'Project',
            'status' => 'Scheduled',
            'statusTone' => 'info',
            'views' => '—',
            'updated' => '2026-12-14',
        ],
    ];

    $emailItems = [
        [
            'sender' => 'Budi Santoso',
            'company' => 'KargoPlus',
            'subject' => 'API integration timeline & dedicated squad inquiry',
            'meta' => 'Inbound Lead',
            'time' => '2h ago',
            'unread' => true,
        ],
        [
            'sender' => 'Nadia Kusuma',
            'company' => 'Velora Health',
            'subject' => 'Q1 product sprint retainer scope & rate card',
            'meta' => 'Inbound Lead',
            'time' => '6h ago',
            'unread' => true,
        ],
        [
            'sender' => 'Raka Pratama',
            'company' => 'Nusantara FinTech',
            'subject' => 'Custom ERP & merchant mobile app estimation',
            'meta' => 'SLA Warning',
            'time' => '18h ago',
            'unread' => true,
        ],
        [
            'sender' => 'Product Update #14',
            'company' => '184 recipients',
            'subject' => 'Loftide Q4 Case Studies & Engineering Notes',
            'meta' => '61.2% open',
            'time' => '3d ago',
            'unread' => false,
        ],
    ];

    $landingSections = [
        ['name' => 'Hero & CTA', 'state' => 'Published', 'updated' => '2d ago'],
        ['name' => 'Selected Work', 'state' => '08 synced', 'updated' => '4d ago'],
        ['name' => 'Engineering Blog', 'state' => '12 synced', 'updated' => '2d ago'],
        ['name' => 'Contact & SMTP', 'state' => 'Active', 'updated' => 'Live'],
    ];
@endphp

<x-layouts.dashboard
    :title="'Overview - ' . config('app.name', 'Loftide')"
    section="Loftide"
    heading="Control Overview"
    description="Landing page telemetry, content publishing, and client email operations for loftide.com."
    active="dashboard"
>
    <x-slot:actions>
        <button
            type="button"
            data-template-notice="Project editor module will be connected next."
            class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-line bg-surface px-3.5 py-2 text-sm font-medium text-ink transition hover:border-line-strong hover:bg-surface-muted/70"
        >
            <svg class="h-4 w-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 9 4.5-9 4.5-9-4.5L12 3Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="m3 12 9 4.5 9-4.5" />
            </svg>
            <span>Add Project</span>
        </button>

        <button
            type="button"
            data-template-notice="Blog post editor module will be connected next."
            class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-primary px-3.5 py-2 text-sm font-medium text-primary-foreground transition hover:bg-primary-hover focus:outline-none focus:ring-2 focus:ring-primary/30"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
            </svg>
            <span>New Blog Post</span>
        </button>
    </x-slot:actions>

    {{-- Subtle Non-Intrusive Template Feedback Banner (Hidden until triggered) --}}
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
            Dismiss
        </button>
    </div>

    {{-- 12-Column Primary Grid --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Top Row: 3 KPI Cards (4 Columns Each) --}}
        <x-dashboard.kpi-card
            class="lg:col-span-4"
            label="Published Assets"
            value="20"
            unit="live"
            subvalue="12 blog · 08 projects"
            delta="+3 / 30d"
            deltaTone="positive"
        >
            <x-slot:icon>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v5h5M9 13h6M9 17h4" />
                </svg>
            </x-slot:icon>
        </x-dashboard.kpi-card>

        <x-dashboard.kpi-card
            class="lg:col-span-4"
            label="Landing Traffic (30d)"
            value="14,820"
            unit="visits"
            subvalue="56 leads · 3.8% CVR"
            delta="+11.4%"
            deltaTone="positive"
        >
            <x-slot:icon>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12h4l3-7 4 14 3-7h4" />
                </svg>
            </x-slot:icon>
        </x-dashboard.kpi-card>

        <x-dashboard.kpi-card
            class="lg:col-span-4"
            label="Email & Lead Queue"
            value="99.4%"
            unit="delivered"
            subvalue="412 sent · 03 unread"
            delta="3 pending"
            deltaTone="danger"
        >
            <x-slot:icon>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="14" rx="2" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6" />
                </svg>
            </x-slot:icon>
        </x-dashboard.kpi-card>

        {{-- Middle Row Left (8 Columns): Smooth Area Chart --}}
        <x-dashboard.panel
            class="lg:col-span-8"
            title="Landing Page Traffic & Lead Velocity"
            subtitle="Smoothed daily sessions across loftide.com, blog articles, and project case studies."
        >
            <x-slot:headerActions>
                <div
                    role="group"
                    aria-label="Chart date range"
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
            </x-slot:headerActions>

            {{-- Legend & Active Point Readout --}}
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-4 text-xs text-ink-muted">
                    <span class="inline-flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-xs bg-primary"></span>
                        <span>Page Views</span>
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <span class="h-0.5 w-3.5 rounded-full bg-primary-400"></span>
                        <span>Inquiry Trend</span>
                    </span>
                </div>

                <div
                    data-chart-readout
                    class="font-mono text-xs tabular-nums text-ink-muted"
                >
                    Hover chart to inspect daily metrics
                </div>
            </div>

            {{-- Responsive Smooth Area Chart Container --}}
            <div class="relative w-full" data-traffic-chart-wrap>
                <svg
                    data-traffic-chart
                    viewBox="0 0 760 250"
                    class="h-[250px] w-full overflow-visible select-none"
                    role="img"
                    aria-label="Landing page traffic area chart"
                >
                    <defs>
                        <linearGradient id="loftideAreaFill" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#113a4c" stop-opacity="0.22" />
                            <stop offset="100%" stop-color="#113a4c" stop-opacity="0.01" />
                        </linearGradient>
                    </defs>

                    <g data-chart-grid></g>
                    <path data-chart-area fill="url(#loftideAreaFill)" d="" />
                    <path data-chart-line fill="none" stroke="#113a4c" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" d="" />
                    <path data-chart-secondary fill="none" stroke="#5594af" stroke-width="1.5" stroke-dasharray="4 4" stroke-linecap="round" d="" />
                    <g data-chart-axes></g>
                    <line data-chart-crosshair x1="0" y1="16" x2="0" y2="214" stroke="#113a4c" stroke-width="1" stroke-dasharray="3 3" opacity="0" />
                    <circle data-chart-dot cx="0" cy="0" r="4.5" fill="#ffffff" stroke="#113a4c" stroke-width="2.5" opacity="0" />
                    <g data-chart-hitboxes></g>
                </svg>
            </div>

            <x-slot:footer>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-ink-muted">
                            Peak Session Day
                        </p>
                        <p data-stat-peak class="mt-1 font-mono text-sm font-semibold tabular-nums text-ink">
                            742 visits
                        </p>
                    </div>
                    <div class="border-l border-line pl-4">
                        <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-ink-muted">
                            Daily Average
                        </p>
                        <p data-stat-avg class="mt-1 font-mono text-sm font-semibold tabular-nums text-ink">
                            494 visits
                        </p>
                    </div>
                    <div class="border-l border-line pl-4">
                        <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-ink-muted">
                            Lead Inquiries
                        </p>
                        <p data-stat-leads class="mt-1 font-mono text-sm font-semibold tabular-nums text-primary-700">
                            56 leads
                        </p>
                    </div>
                </div>
            </x-slot:footer>
        </x-dashboard.panel>

        {{-- Middle Row Right (4 Columns): Alerts & Action Queue --}}
        <x-dashboard.panel
            class="lg:col-span-4"
            title="Alerts & Action Queue"
            subtitle="Items requiring editorial or client response."
        >
            <x-slot:headerActions>
                <span class="rounded-md border border-danger/20 bg-danger-soft px-2 py-0.5 font-mono text-[11px] font-semibold tabular-nums text-danger">
                    2 urgent
                </span>
            </x-slot:headerActions>

            <div class="space-y-3">
                <x-dashboard.alert-item
                    variant="danger"
                    title="3 Unanswered Client Inquiries"
                    detail="Oldest inquiry from Nusantara FinTech has been waiting 18h without a reply."
                    timestamp="18h"
                    actionLabel="Open inbox"
                    actionHref="#email-dispatch"
                />

                <x-dashboard.alert-item
                    variant="danger"
                    title="Missing OG Meta on Blog Post"
                    detail="/blog/scalable-laravel-queues is live without a social preview image."
                    timestamp="SEO"
                    actionLabel="Inspect entry"
                    actionHref="#content-ledger"
                />

                <x-dashboard.alert-item
                    variant="info"
                    title="Newsletter Broadcast Queued"
                    detail="Q4 Engineering Digest scheduled for 184 verified contacts tomorrow at 09:00."
                    timestamp="Queued"
                    actionLabel="Review email"
                    actionHref="#email-dispatch"
                />

                <x-dashboard.alert-item
                    variant="neutral"
                    title="Landing Hero Copy Draft"
                    detail="Updated enterprise stack highlights saved as draft pending review."
                    timestamp="2d ago"
                />
            </div>
        </x-dashboard.panel>

        {{-- Bottom Row Left (8 Columns): Publishing Ledger Table --}}
        <x-dashboard.panel
            id="content-ledger"
            class="lg:col-span-8"
            title="Publishing Ledger"
            subtitle="Recent blog posts and client project case studies on loftide.com."
            :flush="true"
        >
            <x-slot:headerActions>
                <div
                    role="tablist"
                    aria-label="Filter content type"
                    class="inline-flex rounded-lg border border-line bg-surface-subtle p-0.5"
                >
                    <button
                        type="button"
                        role="tab"
                        aria-selected="true"
                        data-ledger-filter="all"
                        class="cursor-pointer rounded-md bg-surface px-2.5 py-1 font-mono text-xs font-semibold text-primary-800 shadow-2xs ring-1 ring-line transition"
                    >
                        All (6)
                    </button>
                    <button
                        type="button"
                        role="tab"
                        aria-selected="false"
                        data-ledger-filter="blog"
                        class="cursor-pointer rounded-md px-2.5 py-1 font-mono text-xs font-medium text-ink-muted transition hover:text-ink"
                    >
                        Blog (3)
                    </button>
                    <button
                        type="button"
                        role="tab"
                        aria-selected="false"
                        data-ledger-filter="project"
                        class="cursor-pointer rounded-md px-2.5 py-1 font-mono text-xs font-medium text-ink-muted transition hover:text-ink"
                    >
                        Projects (3)
                    </button>
                </div>
            </x-slot:headerActions>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-line bg-surface-subtle/70 font-mono text-[11px] font-semibold uppercase tracking-[0.08em] text-ink-muted">
                            <th class="px-5 py-3">Entry</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Views</th>
                            <th class="px-5 py-3 text-right">Updated</th>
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
                                    <p class="font-medium text-ink">
                                        {{ $entry['title'] }}
                                    </p>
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
        </x-dashboard.panel>

        {{-- Bottom Row Right (4 Columns): Email Dispatch & Landing Health --}}
        <div class="flex flex-col gap-6 lg:col-span-4">
            <x-dashboard.panel
                id="email-dispatch"
                title="Inbox & Email Dispatch"
                subtitle="Latest client leads and outbound updates."
                :flush="true"
            >
                <x-slot:headerActions>
                    <button
                        type="button"
                        data-open-composer
                        class="cursor-pointer rounded-lg border border-line bg-surface px-2.5 py-1 font-mono text-xs font-medium text-primary-700 transition hover:border-primary-300 hover:bg-primary-soft"
                    >
                        Compose
                    </button>
                </x-slot:headerActions>

                <ul class="divide-y divide-line">
                    @foreach ($emailItems as $mail)
                        <li class="px-5 py-3.5 transition hover:bg-surface-muted/55">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex min-w-0 items-center gap-2">
                                    @if ($mail['unread'])
                                        <span class="h-2 w-2 shrink-0 rounded-full bg-primary" title="Unread"></span>
                                    @endif
                                    <p class="truncate text-sm font-semibold text-ink">
                                        {{ $mail['sender'] }}
                                    </p>
                                </div>
                                <span class="shrink-0 font-mono text-[11px] tabular-nums text-ink-muted">
                                    {{ $mail['time'] }}
                                </span>
                            </div>

                            <p class="mt-1 truncate text-xs text-ink-muted">
                                {{ $mail['subject'] }}
                            </p>

                            <div class="mt-2 flex items-center justify-between gap-2">
                                <span class="font-mono text-[11px] text-ink-muted">
                                    {{ $mail['company'] }}
                                </span>
                                <span class="font-mono text-[11px] font-medium {{ $mail['meta'] === 'SLA Warning' ? 'text-danger' : 'text-primary-700' }}">
                                    {{ $mail['meta'] }}
                                </span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </x-dashboard.panel>

            {{-- Compact Landing Page Sections Module Status --}}
            <x-dashboard.panel
                id="landing-sections"
                title="Landing Page Modules"
                subtitle="Live section sync on loftide.com."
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

    {{-- Reusable Slide-Over Modal Template: Quick Email Composer --}}
    <div
        data-composer-modal
        class="fixed inset-0 z-50 hidden"
        role="dialog"
        aria-modal="true"
        aria-labelledby="composer-title"
    >
        <div
            data-composer-backdrop
            class="fixed inset-0 bg-primary-950/35 backdrop-blur-[1px]"
            aria-hidden="true"
        ></div>

        <div class="fixed inset-y-0 right-0 flex w-full max-w-md flex-col border-l border-line bg-surface shadow-lg">
            <div class="flex h-16 items-center justify-between border-b border-line px-6">
                <div>
                    <h2 id="composer-title" class="text-base font-semibold tracking-tight text-ink">
                        Compose Email
                    </h2>
                    <p class="font-mono text-[11px] text-ink-muted">
                        From: hello@loftide.com
                    </p>
                </div>

                <button
                    type="button"
                    data-close-composer
                    class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg border border-line text-ink-muted transition hover:bg-surface-muted hover:text-ink"
                    aria-label="Close composer"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form data-composer-form class="flex flex-1 flex-col justify-between overflow-y-auto p-6">
                <div class="space-y-4">
                    <div>
                        <label for="composer-channel" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Dispatch Type
                        </label>
                        <select
                            id="composer-channel"
                            name="channel"
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                            <option value="direct">Direct Client Reply</option>
                            <option value="broadcast">Newsletter Broadcast (184 contacts)</option>
                            <option value="proposal">Project Proposal Follow-Up</option>
                        </select>
                    </div>

                    <div>
                        <label for="composer-to" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Recipient
                        </label>
                        <input
                            id="composer-to"
                            name="to"
                            type="email"
                            placeholder="client@company.com"
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 font-mono text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                    </div>

                    <div>
                        <label for="composer-subject" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Subject
                        </label>
                        <input
                            id="composer-subject"
                            name="subject"
                            type="text"
                            placeholder="Re: Loftide project discovery & timeline"
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                    </div>

                    <div>
                        <label for="composer-body" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Message
                        </label>
                        <textarea
                            id="composer-body"
                            name="body"
                            rows="7"
                            placeholder="Write your reply or campaign update..."
                            class="mt-1.5 block w-full resize-none rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm leading-relaxed text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                        ></textarea>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-2.5 border-t border-line pt-4">
                    <button
                        type="button"
                        data-close-composer
                        class="cursor-pointer rounded-lg border border-line bg-surface px-4 py-2 text-sm font-medium text-ink transition hover:bg-surface-muted"
                    >
                        Cancel
                    </button>
                    <button
                        type="submit"
                        class="cursor-pointer rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition hover:bg-primary-hover focus:outline-none focus:ring-2 focus:ring-primary/30"
                    >
                        Queue Email
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.dashboard>
