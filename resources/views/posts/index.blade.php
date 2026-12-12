@php
    $filterTabs = [
        ['key' => 'all', 'label' => 'Semua', 'count' => $counts['all']],
        ['key' => 'published', 'label' => 'Dipublikasikan', 'count' => $counts['published']],
        ['key' => 'draft', 'label' => 'Draf', 'count' => $counts['draft']],
        ['key' => 'scheduled', 'label' => 'Terjadwal', 'count' => $counts['scheduled']],
        ['key' => 'missing_seo', 'label' => 'Missing SEO', 'count' => $counts['missing_seo']],
    ];
@endphp

<x-layouts.dashboard
    :title="'Artikel Blog - ' . config('app.name', 'Loftide')"
    section="Publishing"
    heading="Artikel Blog"
    description="Write engineering notes, manage publication schedules, and audit SEO metadata for loftide.com."
    active="blog"
>
    <x-slot:actions>
        <a
            href="{{ route('posts.create') }}"
            class="inline-flex items-center gap-2 rounded-lg bg-primary px-3.5 py-2 text-sm font-medium text-primary-foreground transition hover:bg-primary-hover focus:outline-none focus:ring-2 focus:ring-primary/30"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
            </svg>
            <span>Artikel Baru</span>
        </a>
    </x-slot:actions>

    @if (session('status'))
        <div
            role="status"
            class="mb-6 flex items-center justify-between gap-3 rounded-xl border border-primary-200 bg-primary-soft px-4 py-3 text-sm text-primary-900"
        >
            <div class="flex items-center gap-2.5">
                <span class="h-2 w-2 shrink-0 rounded-full bg-success"></span>
                <span>{{ session('status') }}</span>
            </div>
        </div>
    @endif

    {{-- Top 3-Column KPI Strip --}}
    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <x-dashboard.kpi-card
            label="Total Posts"
            :value="str_pad((string) $counts['all'], 2, '0', STR_PAD_LEFT)"
            unit="articles"
            :subvalue="$counts['draft'] . ' draft · ' . $counts['scheduled'] . ' scheduled'"
            delta="Editorial"
            deltaTone="neutral"
        >
            <x-slot:icon>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v5h5M9 13h6M9 17h4" />
                </svg>
            </x-slot:icon>
        </x-dashboard.kpi-card>

        <x-dashboard.kpi-card
            label="Sudah Live"
            :value="str_pad((string) $counts['published'], 2, '0', STR_PAD_LEFT)"
            unit="live"
            subvalue="Indexed on loftide.com/blog"
            delta="Active"
            deltaTone="positive"
        >
            <x-slot:icon>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 11 3 3L22 4" />
                </svg>
            </x-slot:icon>
        </x-dashboard.kpi-card>

        <x-dashboard.kpi-card
            label="SEO Meta Alerts"
            :value="str_pad((string) $counts['missing_seo'], 2, '0', STR_PAD_LEFT)"
            unit="posts"
            subvalue="Missing OG image or meta description"
            :delta="$counts['missing_seo'] > 0 ? 'Perlu tindakan' : 'Aman'"
            :deltaTone="$counts['missing_seo'] > 0 ? 'danger' : 'positive'"
        >
            <x-slot:icon>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                </svg>
            </x-slot:icon>
        </x-dashboard.kpi-card>
    </div>

    {{-- Blog Posts Ledger Panel --}}
    <x-dashboard.panel
        class="mt-6"
        title="Editorial Ledger"
        subtitle="Articles ordered by publication date and latest revision."
        :flush="true"
    >
        <x-slot:headerActions>
            <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:flex-wrap sm:items-center">
                {{-- Status Filter Tabs --}}
                <div class="inline-flex max-w-full overflow-x-auto rounded-lg border border-line bg-surface-subtle p-0.5">
                    @foreach ($filterTabs as $tab)
                        @php
                            $isTabActive = $activeFilter === $tab['key'];
                            $tabParams = array_filter([
                                'status' => $tab['key'] === 'all' ? null : $tab['key'],
                                'search' => $search !== '' ? $search : null,
                            ]);
                        @endphp
                        <a
                            href="{{ route('posts.index', $tabParams) }}"
                            class="shrink-0 rounded-md px-2.5 py-1 font-mono text-xs transition {{ $isTabActive ? 'bg-surface font-semibold text-primary-800 shadow-2xs ring-1 ring-line' : 'font-medium text-ink-muted hover:text-ink' }}"
                        >
                            {{ $tab['label'] }} ({{ $tab['count'] }})
                        </a>
                    @endforeach
                </div>

                {{-- Search Form --}}
                <form method="GET" action="{{ route('posts.index') }}" class="flex w-full items-center gap-2 sm:w-auto">
                    @if ($activeFilter !== 'all')
                        <input type="hidden" name="status" value="{{ $activeFilter }}">
                    @endif
                    <div class="relative flex-1 sm:flex-initial">
                        <input
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Cari judul, kategori, slug..."
                            aria-label="Cari artikel blog"
                            class="w-full rounded-lg border border-line bg-surface py-1.5 pr-3 pl-8 text-xs text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20 sm:w-64"
                        >
                        <svg class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                        </svg>
                    </div>
                    @if ($search !== '')
                        <a
                            href="{{ route('posts.index', $activeFilter !== 'all' ? ['status' => $activeFilter] : []) }}"
                            class="font-mono text-xs text-ink-muted hover:text-ink hover:underline"
                        >
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </x-slot:headerActions>

        @if ($posts->isEmpty())
            <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl border border-line bg-surface-subtle text-primary">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v5h5M9 13h6M9 17h4" />
                    </svg>
                </span>
                <h3 class="mt-4 text-base font-semibold text-ink">
                    {{ $search !== '' || $activeFilter !== 'all' ? 'Tidak ada artikel yang cocok' : 'Belum ada artikel' }}
                </h3>
                <p class="mt-1 max-w-sm text-sm text-ink-muted">
                    {{ $search !== '' || $activeFilter !== 'all' ? 'Coba ubah kata kunci pencarian atau ganti filter.' : 'Tulis artikel engineering atau catatan teknis pertama Anda untuk loftide.com.' }}
                </p>
                <div class="mt-5 flex items-center gap-2.5">
                    @if ($search !== '' || $activeFilter !== 'all')
                        <a
                            href="{{ route('posts.index') }}"
                            class="rounded-lg border border-line bg-surface px-3.5 py-2 text-sm font-medium text-ink transition hover:bg-surface-muted"
                        >
                            Clear filters
                        </a>
                    @endif
                    <a
                        href="{{ route('posts.create') }}"
                        class="rounded-lg bg-primary px-3.5 py-2 text-sm font-medium text-primary-foreground transition hover:bg-primary-hover"
                    >
                        Artikel Baru
                    </a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-line bg-surface-subtle/70 font-mono text-[11px] font-semibold uppercase tracking-[0.08em] text-ink-muted">
                            <th class="px-5 py-3">Article</th>
                            <th class="px-4 py-3">Kategori &amp; Tags</th>
                            <th class="px-4 py-3">Read</th>
                            <th class="px-4 py-3">SEO</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Date</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($posts as $post)
                            <tr class="border-b border-line transition last:border-b-0 hover:bg-surface-muted/55">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3.5">
                                        @if ($post->coverImageUrl())
                                            <img
                                                src="{{ $post->coverImageUrl() }}"
                                                alt="{{ $post->title }}"
                                                class="h-11 w-16 shrink-0 rounded-lg border border-line bg-surface-subtle object-cover"
                                            >
                                        @else
                                            <div class="flex h-11 w-16 shrink-0 items-center justify-center rounded-lg border border-line bg-surface-subtle font-mono text-[11px] font-semibold uppercase text-primary-700">
                                                {{ mb_strtoupper(mb_substr($post->category ?: 'LOG', 0, 3)) }}
                                            </div>
                                        @endif

                                        <div class="min-w-0">
                                            <a
                                                href="{{ route('posts.edit', $post) }}"
                                                class="block truncate font-semibold text-ink transition hover:text-primary"
                                            >
                                                {{ $post->title }}
                                            </a>
                                            <p class="mt-0.5 truncate font-mono text-xs text-ink-muted">
                                                /blog/{{ $post->slug }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 py-3.5">
                                    <p class="font-medium text-ink">
                                        {{ $post->category ?: 'Uncategorized' }}
                                    </p>
                                    @if (is_array($post->tags) && count($post->tags) > 0)
                                        <div class="mt-1 flex max-w-[200px] flex-wrap gap-1">
                                            @foreach (array_slice($post->tags, 0, 2) as $tag)
                                                <span class="rounded-md border border-line bg-surface-subtle px-1.5 py-0.5 font-mono text-[10px] text-ink-muted">
                                                    {{ $tag }}
                                                </span>
                                            @endforeach
                                            @if (count($post->tags) > 2)
                                                <span class="font-mono text-[10px] text-ink-muted">
                                                    +{{ count($post->tags) - 2 }}
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                </td>

                                <td class="px-4 py-3.5 font-mono text-xs tabular-nums text-ink-muted">
                                    {{ $post->reading_time_minutes }}m
                                </td>

                                <td class="px-4 py-3.5">
                                    @if ($post->hasMissingSeoMeta())
                                        <span class="inline-flex items-center gap-1 rounded-md border border-danger/20 bg-danger-soft px-2 py-0.5 font-mono text-[11px] font-medium text-danger">
                                            Missing OG/Meta
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-md border border-primary-200/80 bg-primary-soft px-2 py-0.5 font-mono text-[11px] font-medium text-primary-700">
                                            Complete
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 font-mono text-xs font-medium {{ $post->status->textClass() }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $post->status->dotClass() }}"></span>
                                        {{ $post->status->label() }}
                                    </span>
                                </td>

                                <td class="px-4 py-3.5 text-right font-mono text-xs tabular-nums text-ink-muted">
                                    {{ ($post->published_at ?? $post->updated_at)?->format('Y-m-d') }}
                                </td>

                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        @if ($post->status !== \App\Enums\PostStatus::Published)
                                            <form method="POST" action="{{ route('posts.publish', $post) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="inline-flex cursor-pointer items-center rounded-lg border border-primary bg-primary px-2.5 py-1.5 font-mono text-xs font-medium text-primary-foreground transition hover:bg-primary-hover"
                                                >
                                                    Publish
                                                </button>
                                            </form>
                                        @endif

                                        <a
                                            href="{{ route('posts.edit', $post) }}"
                                            class="inline-flex items-center rounded-lg border border-line bg-surface px-2.5 py-1.5 font-mono text-xs font-medium text-ink transition hover:border-primary-300 hover:bg-primary-soft hover:text-primary-800"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('posts.destroy', $post) }}"
                                            onsubmit="return confirm('Hapus artikel {{ addslashes($post->title) }}? Tindakan ini tidak bisa dibatalkan.');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="inline-flex cursor-pointer items-center rounded-lg border border-line bg-surface px-2.5 py-1.5 font-mono text-xs font-medium text-ink-muted transition hover:border-danger/30 hover:bg-danger-soft hover:text-danger"
                                            >
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($posts->hasPages())
                <x-slot:footer>
                    {{ $posts->links() }}
                </x-slot:footer>
            @endif
        @endif
    </x-dashboard.panel>
</x-layouts.dashboard>
