@props([
    'title' => 'Dashboard - ' . config('app.name', 'Loftide'),
    'heading' => null,
    'description' => null,
    'section' => 'Workspace',
    'active' => 'dashboard',
])

@php
    $user = auth()->user();
    $initials = collect(explode(' ', trim((string) ($user?->name ?? 'LF'))))
        ->filter()
        ->take(2)
        ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');

    $navGroups = [
        [
            'label' => 'Workspace',
            'items' => [
                [
                    'key' => 'dashboard',
                    'label' => 'Ringkasan',
                    'href' => route('dashboard'),
                    'badge' => null,
                    'icon' => 'grid',
                    'ready' => true,
                ],
                [
                    'key' => 'landing',
                    'label' => 'Halaman Utama',
                    'href' => route('home'),
                    'badge' => 'LIVE',
                    'badgeTone' => 'live',
                    'icon' => 'layout',
                    'ready' => true,
                    'external' => true,
                ],
            ],
        ],
        [
            'label' => 'Publikasi',
            'items' => [
                [
                    'key' => 'blog',
                    'label' => 'Artikel Blog',
                    'href' => route('posts.index'),
                    'badge' => str_pad((string) \App\Models\Post::query()->count(), 2, '0', STR_PAD_LEFT),
                    'badgeTone' => 'muted',
                    'icon' => 'document',
                    'ready' => true,
                ],
                [
                    'key' => 'projects',
                    'label' => 'Proyek',
                    'href' => route('projects.index'),
                    'badge' => str_pad((string) \App\Models\Project::query()->count(), 2, '0', STR_PAD_LEFT),
                    'badgeTone' => 'muted',
                    'icon' => 'layers',
                    'ready' => true,
                ],
                [
                    'key' => 'short',
                    'label' => 'Short Links',
                    'href' => route('short.index'),
                    'badge' => str_pad((string) \App\Models\ShortPage::query()->count(), 2, '0', STR_PAD_LEFT),
                    'badgeTone' => 'muted',
                    'icon' => 'link',
                    'ready' => true,
                ],
            ],
        ],
        [
            'label' => 'Komunikasi',
            'items' => [
                [
                    'key' => 'support',
                    'label' => 'Live Support',
                    'href' => route('dashboard.support.index'),
                    'badge' => str_pad((string) \App\Models\SupportTicket::query()->active()->count(), 2, '0', STR_PAD_LEFT),
                    'badgeTone' => \App\Models\SupportTicket::query()->unassigned()->count() > 0 ? 'accent' : 'muted',
                    'icon' => 'chat',
                    'ready' => true,
                ],
                [
                    'key' => 'support_reports',
                    'label' => 'Laporan KPI CS',
                    'href' => route('dashboard.support.reports'),
                    'badge' => null,
                    'icon' => 'chart',
                    'ready' => true,
                ],
                [
                    'key' => 'inbox',
                    'label' => 'Inbox & Prospek',
                    'href' => route('inquiries.index'),
                    'badge' => str_pad((string) \App\Models\Inquiry::query()->unread()->count(), 2, '0', STR_PAD_LEFT),
                    'badgeTone' => \App\Models\Inquiry::query()->unread()->count() > 0 ? 'accent' : 'muted',
                    'icon' => 'inbox',
                    'ready' => true,
                ],
            ],
        ],
        [
            'label' => 'Penjualan',
            'items' => [
                [
                    'key' => 'orders',
                    'label' => 'Pesanan',
                    'href' => route('orders.index'),
                    'badge' => str_pad((string) \App\Models\Order::query()->where('status', 'baru')->count(), 2, '0', STR_PAD_LEFT),
                    'badgeTone' => \App\Models\Order::query()->where('status', 'baru')->count() > 0 ? 'accent' : 'muted',
                    'icon' => 'orders',
                    'ready' => true,
                ],
            ],
        ],
        [
            'label' => 'Sistem',
            'items' => [
                [
                    'key' => 'settings',
                    'label' => 'Pengaturan',
                    'href' => route('settings.edit'),
                    'badge' => null,
                    'icon' => 'sliders',
                    'ready' => true,
                ],
            ],
        ],
    ];
@endphp

<x-layouts.app :title="$title">
    <div class="flex min-h-dvh bg-surface-subtle text-ink">
        {{-- Mobile Sidebar Backdrop --}}
        <div
            data-sidebar-backdrop
            class="fixed inset-0 z-30 hidden bg-primary-950/35 backdrop-blur-[1px] transition-opacity lg:hidden"
            aria-hidden="true"
        ></div>

        {{-- Sidebar Navigation --}}
        <aside
            data-sidebar-panel
            aria-label="Primary Navigation"
            class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-primary-700/80 bg-primary-800 text-primary-100 transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
        >
            {{-- Brand Header --}}
            <div class="flex h-16 shrink-0 items-center justify-between border-b border-primary-700/80 px-5">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 focus:outline-none">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-lg">
                        <img
                            src="{{ asset('images/loftide-white.png') }}"
                            alt="{{ $siteSettings->site_name }} logo"
                            class="h-full w-full scale-125 object-contain"
                        >
                    </span>
                    <span class="flex flex-col">
                        <span class="text-[15px] font-semibold leading-tight tracking-tight text-white">
                            {{ $siteSettings->site_name }}
                        </span>
                        <span class="font-mono text-[10px] font-medium uppercase tracking-[0.14em] text-primary-200">
                            CMS Studio
                        </span>
                    </span>
                </a>

                <button
                    type="button"
                    data-sidebar-close
                    class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg text-primary-200 transition hover:bg-primary-700 hover:text-white lg:hidden"
                    aria-label="Close navigation"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Nav Groups --}}
            <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-5">
                @foreach ($navGroups as $group)
                    <div>
                        <p class="mb-2 px-3 font-mono text-[10px] font-semibold uppercase tracking-[0.14em] text-primary-300">
                            {{ $group['label'] }}
                        </p>
                        <ul class="space-y-1">
                            @foreach ($group['items'] as $item)
                                @php
                                    $isActive = $active === $item['key'];
                                @endphp
                                <li>
                                    <a
                                        href="{{ $item['href'] }}"
                                        @if (! $item['ready'])
                                            data-nav-section="{{ $item['key'] }}"
                                        @endif
                                        class="group flex items-center justify-between rounded-xl px-3 py-2 text-sm font-medium transition {{ $isActive ? 'bg-primary-700 text-white ring-1 ring-inset ring-primary-500/60' : 'text-primary-100/85 hover:bg-primary-700/60 hover:text-white' }}"
                                        @if ($isActive) aria-current="page" @endif
                                    >
                                        <span class="flex items-center gap-2.5">
                                            @switch($item['icon'])
                                                @case('grid')
                                                    <svg class="h-4 w-4 shrink-0 {{ $isActive ? 'text-white' : 'text-primary-200 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                        <rect x="3" y="3" width="7" height="7" rx="1.5" />
                                                        <rect x="14" y="3" width="7" height="7" rx="1.5" />
                                                        <rect x="3" y="14" width="7" height="7" rx="1.5" />
                                                        <rect x="14" y="14" width="7" height="7" rx="1.5" />
                                                    </svg>
                                                    @break
                                                @case('layout')
                                                    <svg class="h-4 w-4 shrink-0 {{ $isActive ? 'text-white' : 'text-primary-200 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                        <rect x="3" y="4" width="18" height="16" rx="2" />
                                                        <path d="M3 9h18M9 9v11" />
                                                    </svg>
                                                    @break
                                                @case('document')
                                                    <svg class="h-4 w-4 shrink-0 {{ $isActive ? 'text-white' : 'text-primary-200 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v5h5M9 13h6M9 17h4" />
                                                    </svg>
                                                    @break
                                                @case('layers')
                                                    <svg class="h-4 w-4 shrink-0 {{ $isActive ? 'text-white' : 'text-primary-200 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 9 4.5-9 4.5-9-4.5L12 3Z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m3 12 9 4.5 9-4.5M3 16.5 12 21l9-4.5" />
                                                    </svg>
                                                    @break
                                                @case('link')
                                                    <svg class="h-4 w-4 shrink-0 {{ $isActive ? 'text-white' : 'text-primary-200 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                                                    </svg>
                                                    @break
                                                @case('chat')
                                                    <svg class="h-4 w-4 shrink-0 {{ $isActive ? 'text-white' : 'text-primary-200 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 0 1-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8Z" />
                                                    </svg>
                                                    @break
                                                @case('chart')
                                                    <svg class="h-4 w-4 shrink-0 {{ $isActive ? 'text-white' : 'text-primary-200 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 19h16M7 15v-4M12 15V7M17 15v-6" />
                                                    </svg>
                                                    @break
                                                @case('inbox')
                                                    <svg class="h-4 w-4 shrink-0 {{ $isActive ? 'text-white' : 'text-primary-200 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13V6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v7m-18 0 2.5 6a1.5 1.5 0 0 0 1.4.9h10.2a1.5 1.5 0 0 0 1.4-.9L21 13m-18 0h5.5l1.5 2.5h4L15.5 13H21" />
                                                    </svg>
                                                    @break
                                                @case('mail')
                                                    <svg class="h-4 w-4 shrink-0 {{ $isActive ? 'text-white' : 'text-primary-200 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                        <rect x="3" y="5" width="18" height="14" rx="2" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6" />
                                                    </svg>
                                                    @break
                                                @case('orders')
                                                    <svg class="h-4 w-4 shrink-0 {{ $isActive ? 'text-white' : 'text-primary-200 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 4h8a2 2 0 0 1 2 2v14l-6-3-6 3V6a2 2 0 0 1 2-2Z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 8h6M9 12h4" />
                                                    </svg>
                                                    @break
                                                @case('sliders')
                                                    <svg class="h-4 w-4 shrink-0 {{ $isActive ? 'text-white' : 'text-primary-200 group-hover:text-white' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h9m4 0h3M4 12h3m4 0h9M4 18h11m4 0h1" />
                                                        <circle cx="15" cy="6" r="2" />
                                                        <circle cx="9" cy="12" r="2" />
                                                        <circle cx="17" cy="18" r="2" />
                                                    </svg>
                                                    @break
                                            @endswitch
                                            <span>{{ $item['label'] }}</span>
                                        </span>

                                        @if ($item['badge'])
                                            @if (($item['badgeTone'] ?? null) === 'live')
                                                <span class="inline-flex items-center gap-1.5 font-mono text-[10px] font-semibold tracking-wider text-primary-100">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-success"></span>
                                                    {{ $item['badge'] }}
                                                </span>
                                            @elseif (($item['badgeTone'] ?? null) === 'accent')
                                                <span class="rounded-md bg-primary-600/80 px-1.5 py-0.5 font-mono text-[11px] font-semibold tabular-nums text-white ring-1 ring-inset ring-primary-400/50">
                                                    {{ $item['badge'] }}
                                                </span>
                                            @else
                                                <span class="font-mono text-[11px] font-medium tabular-nums text-primary-200">
                                                    {{ $item['badge'] }}
                                                </span>
                                            @endif
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>

            {{-- Environment Status Strip --}}
            <div class="mx-3 mb-3 rounded-xl border border-primary-700 bg-primary-900/50 px-3.5 py-3">
                <div class="flex items-center justify-between">
                    <span class="font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-primary-200">
                        Production
                    </span>
                    <span class="inline-flex items-center gap-1.5 font-mono text-[11px] font-medium text-primary-100">
                        <span class="h-1.5 w-1.5 rounded-full bg-success"></span>
                        200 OK
                    </span>
                </div>
                <p class="mt-1 truncate font-mono text-xs text-white">
                    loftide.com
                </p>
            </div>

            {{-- Authenticated User Footer --}}
            @if ($user)
                <div class="shrink-0 border-t border-primary-700/80 p-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex min-w-0 items-center gap-2.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-primary-600 bg-primary-700 font-mono text-xs font-semibold text-white">
                                {{ $initials }}
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium leading-tight text-white">
                                    {{ $user->name }}
                                </p>
                                <p class="truncate font-mono text-[11px] text-primary-200">
                                    {{ $user->email }}
                                </p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                            @csrf
                            <button
                                type="submit"
                                title="Keluar"
                                aria-label="Keluar"
                                class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg border border-primary-600 bg-primary-700/70 text-primary-100 transition hover:border-danger/50 hover:bg-danger/20 hover:text-white"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </aside>

        {{-- Main Shell --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Top Utility Bar --}}
            <header class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between gap-3 border-b border-primary-700 bg-primary-800/95 px-4 text-primary-100 backdrop-blur-xs sm:px-6 lg:px-8">
                <div class="flex min-w-0 flex-1 items-center gap-3">
                    <button
                        type="button"
                        data-sidebar-open
                        class="inline-flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-lg border border-primary-600 bg-primary-700 text-primary-100 transition hover:bg-primary-600 lg:hidden"
                        aria-label="Open navigation"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div class="flex min-w-0 items-center gap-2 text-sm">
                        <span class="hidden shrink-0 font-medium text-primary-200 sm:inline">{{ $section }}</span>
                        <span class="hidden shrink-0 text-primary-500 sm:inline">/</span>
                        <span class="truncate font-semibold text-white">{{ $heading ?? 'Dashboard' }}</span>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-2.5">
                    <div class="hidden items-center gap-2 rounded-lg border border-primary-700 bg-primary-900/50 px-3 py-1.5 sm:flex">
                        <span class="h-2 w-2 rounded-full bg-success"></span>
                        <span class="font-mono text-xs font-medium text-primary-200">
                            SMTP &amp; Web <span class="text-white">Operational</span>
                        </span>
                    </div>

                    <a
                        href="{{ route('inquiries.index') }}"
                        class="inline-flex items-center gap-2 rounded-lg border border-primary-600 bg-primary-700 px-3 py-1.5 text-xs font-medium text-primary-100 transition hover:border-primary-500 hover:bg-primary-600"
                    >
                        <svg class="h-3.5 w-3.5 text-primary-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13V6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v7m-18 0 2.5 6a1.5 1.5 0 0 0 1.4.9h10.2a1.5 1.5 0 0 0 1.4-.9L21 13m-18 0h5.5l1.5 2.5h4L15.5 13H21" />
                        </svg>
                        <span>Inbox</span>
                    </a>
                </div>
            </header>

            {{-- Main Content Area --}}
            <main class="mx-auto w-full max-w-[1440px] flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                @if ($heading)
                    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h1 class="text-2xl font-semibold tracking-tight text-ink">
                                {{ $heading }}
                            </h1>
                            @if ($description)
                                <p class="mt-1 text-sm text-ink-muted">
                                    {{ $description }}
                                </p>
                            @endif
                        </div>

                        @isset($actions)
                            <div class="flex flex-wrap items-center gap-2">
                                {{ $actions }}
                            </div>
                        @endisset
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    {{-- Reusable Unsaved Changes Confirmation Modal --}}
    <div
        data-unsaved-modal
        class="fixed inset-0 z-50 hidden items-center justify-center p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="unsaved-modal-title"
    >
        <div
            data-unsaved-backdrop
            class="fixed inset-0 bg-primary-950/40 backdrop-blur-[1px]"
            aria-hidden="true"
        ></div>

        <div class="relative z-10 w-full max-w-md rounded-2xl border border-line bg-surface p-6 shadow-lg">
            <div class="flex items-start gap-3.5">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-danger/20 bg-danger-soft text-danger">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                    </svg>
                </span>
                <div>
                    <h2 id="unsaved-modal-title" class="text-base font-semibold tracking-tight text-ink">
                        Unsaved changes
                    </h2>
                    <p class="mt-1 text-sm leading-relaxed text-ink-muted">
                        Perubahan yang belum disimpan akan hilang jika kamu meninggalkan halaman ini.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-2.5 border-t border-line pt-4">
                <button
                    type="button"
                    data-unsaved-stay
                    class="cursor-pointer rounded-lg border border-line bg-surface px-4 py-2 text-sm font-medium text-ink transition hover:bg-surface-muted focus:outline-none focus:ring-2 focus:ring-primary/20"
                >
                    Tetap di Halaman
                </button>
                <button
                    type="button"
                    data-unsaved-leave
                    class="cursor-pointer rounded-lg bg-danger px-4 py-2 text-sm font-medium text-white transition hover:bg-danger/90 focus:outline-none focus:ring-2 focus:ring-danger/30"
                >
                    Tinggalkan Halaman
                </button>
            </div>
        </div>
    </div>
</x-layouts.app>
