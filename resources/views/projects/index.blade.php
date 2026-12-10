@php
    $statusTabs = [
        ['key' => 'all', 'label' => 'All', 'count' => $counts['all']],
        ['key' => 'published', 'label' => 'Published', 'count' => $counts['published']],
        ['key' => 'draft', 'label' => 'Draft', 'count' => $counts['draft']],
        ['key' => 'archived', 'label' => 'Archived', 'count' => $counts['archived']],
    ];
@endphp

<x-layouts.dashboard
    :title="'Projects - ' . config('app.name', 'Loftide')"
    section="Publishing"
    heading="Projects"
    description="Manage portfolio case studies, featured landing showcase, and publication status."
    active="projects"
>
    <x-slot:actions>
        <a
            href="{{ route('projects.create') }}"
            class="inline-flex items-center gap-2 rounded-lg bg-primary px-3.5 py-2 text-sm font-medium text-primary-foreground transition hover:bg-primary-hover focus:outline-none focus:ring-2 focus:ring-primary/30"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
            </svg>
            <span>New Project</span>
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
            label="Total Projects"
            :value="str_pad((string) $counts['all'], 2, '0', STR_PAD_LEFT)"
            unit="entries"
            :subvalue="$counts['draft'] . ' draft · ' . $counts['archived'] . ' archived'"
            delta="Portfolio"
            deltaTone="neutral"
        >
            <x-slot:icon>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 9 4.5-9 4.5-9-4.5L12 3Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="m3 12 9 4.5 9-4.5M3 16.5 12 21l9-4.5" />
                </svg>
            </x-slot:icon>
        </x-dashboard.kpi-card>

        <x-dashboard.kpi-card
            label="Published Live"
            :value="str_pad((string) $counts['published'], 2, '0', STR_PAD_LEFT)"
            unit="live"
            subvalue="Ready for loftide.com showcase"
            delta="Visible"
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
            label="Featured Showcase"
            :value="str_pad((string) $counts['featured'], 2, '0', STR_PAD_LEFT)"
            unit="pinned"
            subvalue="Highlighted on landing page"
            delta="Landing"
            deltaTone="positive"
        >
            <x-slot:icon>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2Z" />
                </svg>
            </x-slot:icon>
        </x-dashboard.kpi-card>
    </div>

    {{-- Projects Ledger Panel --}}
    <x-dashboard.panel
        class="mt-6"
        title="Portfolio Ledger"
        subtitle="Ordered by sort priority, then most recently updated."
        :flush="true"
    >
        <x-slot:headerActions>
            <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:flex-wrap sm:items-center">
                {{-- Status Tabs --}}
                <div class="inline-flex max-w-full overflow-x-auto rounded-lg border border-line bg-surface-subtle p-0.5">
                    @foreach ($statusTabs as $tab)
                        @php
                            $isTabActive = $activeStatus === $tab['key'];
                            $tabParams = array_filter([
                                'status' => $tab['key'] === 'all' ? null : $tab['key'],
                                'search' => $search !== '' ? $search : null,
                            ]);
                        @endphp
                        <a
                            href="{{ route('projects.index', $tabParams) }}"
                            class="shrink-0 rounded-md px-2.5 py-1 font-mono text-xs transition {{ $isTabActive ? 'bg-surface font-semibold text-primary-800 shadow-2xs ring-1 ring-line' : 'font-medium text-ink-muted hover:text-ink' }}"
                        >
                            {{ $tab['label'] }} ({{ $tab['count'] }})
                        </a>
                    @endforeach
                </div>

                {{-- Search Form --}}
                <form method="GET" action="{{ route('projects.index') }}" class="flex w-full items-center gap-2 sm:w-auto">
                    @if ($activeStatus !== 'all')
                        <input type="hidden" name="status" value="{{ $activeStatus }}">
                    @endif
                    <div class="relative flex-1 sm:flex-initial">
                        <input
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Search title, client, slug..."
                            aria-label="Search projects"
                            class="w-full rounded-lg border border-line bg-surface py-1.5 pr-3 pl-8 text-xs text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20 sm:w-64"
                        >
                        <svg class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                        </svg>
                    </div>
                    @if ($search !== '')
                        <a
                            href="{{ route('projects.index', $activeStatus !== 'all' ? ['status' => $activeStatus] : []) }}"
                            class="font-mono text-xs text-ink-muted hover:text-ink hover:underline"
                        >
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </x-slot:headerActions>

        @if ($projects->isEmpty())
            <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl border border-line bg-surface-subtle text-primary">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 9 4.5-9 4.5-9-4.5L12 3Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="m3 12 9 4.5 9-4.5M3 16.5 12 21l9-4.5" />
                    </svg>
                </span>
                <h3 class="mt-4 text-base font-semibold text-ink">
                    {{ $search !== '' || $activeStatus !== 'all' ? 'No matching projects found' : 'No projects yet' }}
                </h3>
                <p class="mt-1 max-w-sm text-sm text-ink-muted">
                    {{ $search !== '' || $activeStatus !== 'all' ? 'Try adjusting your search query or switching status filter.' : 'Create your first client project case study to showcase on loftide.com.' }}
                </p>
                <div class="mt-5 flex items-center gap-2.5">
                    @if ($search !== '' || $activeStatus !== 'all')
                        <a
                            href="{{ route('projects.index') }}"
                            class="rounded-lg border border-line bg-surface px-3.5 py-2 text-sm font-medium text-ink transition hover:bg-surface-muted"
                        >
                            Clear filters
                        </a>
                    @endif
                    <a
                        href="{{ route('projects.create') }}"
                        class="rounded-lg bg-primary px-3.5 py-2 text-sm font-medium text-primary-foreground transition hover:bg-primary-hover"
                    >
                        New Project
                    </a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-line bg-surface-subtle/70 font-mono text-[11px] font-semibold uppercase tracking-[0.08em] text-ink-muted">
                            <th class="px-5 py-3">Project</th>
                            <th class="px-4 py-3">Client &amp; Category</th>
                            <th class="px-4 py-3">Tech Stack</th>
                            <th class="px-4 py-3 text-center">Featured</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Order</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $project)
                            <tr class="border-b border-line transition last:border-b-0 hover:bg-surface-muted/55">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3.5">
                                        @if ($project->coverImageUrl())
                                            <img
                                                src="{{ $project->coverImageUrl() }}"
                                                alt="{{ $project->title }}"
                                                class="h-11 w-16 shrink-0 rounded-lg border border-line bg-surface-subtle object-cover"
                                            >
                                        @else
                                            <div class="flex h-11 w-16 shrink-0 items-center justify-center rounded-lg border border-line bg-surface-subtle font-mono text-[11px] font-semibold uppercase text-primary-700">
                                                {{ mb_strtoupper(mb_substr($project->category ?: $project->title, 0, 3)) }}
                                            </div>
                                        @endif

                                        <div class="min-w-0">
                                            <a
                                                href="{{ route('projects.edit', $project) }}"
                                                class="block truncate font-semibold text-ink transition hover:text-primary"
                                            >
                                                {{ $project->title }}
                                            </a>
                                            <p class="mt-0.5 truncate font-mono text-xs text-ink-muted">
                                                /projects/{{ $project->slug }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 py-3.5">
                                    <p class="font-medium text-ink">
                                        {{ $project->client_name ?: 'Internal / Confidential' }}
                                    </p>
                                    @if ($project->category)
                                        <p class="mt-0.5 font-mono text-[11px] text-ink-muted">
                                            {{ $project->category }}
                                        </p>
                                    @endif
                                </td>

                                <td class="px-4 py-3.5">
                                    @if (is_array($project->tech_stack) && count($project->tech_stack) > 0)
                                        <div class="flex max-w-[220px] flex-wrap gap-1">
                                            @foreach (array_slice($project->tech_stack, 0, 3) as $tech)
                                                <span class="rounded-md border border-line bg-surface-subtle px-1.5 py-0.5 font-mono text-[11px] text-ink">
                                                    {{ $tech }}
                                                </span>
                                            @endforeach
                                            @if (count($project->tech_stack) > 3)
                                                <span class="rounded-md border border-line bg-surface-muted px-1.5 py-0.5 font-mono text-[11px] text-ink-muted">
                                                    +{{ count($project->tech_stack) - 3 }}
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="font-mono text-xs text-ink-muted">—</span>
                                    @endif
                                </td>

                                <td class="px-4 py-3.5 text-center">
                                    <form method="POST" action="{{ route('projects.toggle-featured', $project) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            title="{{ $project->is_featured ? 'Remove from featured' : 'Mark as featured' }}"
                                            class="inline-flex cursor-pointer items-center gap-1 rounded-md border px-2 py-1 font-mono text-[11px] font-medium transition {{ $project->is_featured ? 'border-primary bg-primary text-primary-foreground hover:bg-primary-hover' : 'border-line bg-surface text-ink-muted hover:border-line-strong hover:text-ink' }}"
                                        >
                                            <svg class="h-3 w-3" viewBox="0 0 24 24" fill="{{ $project->is_featured ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2Z" />
                                            </svg>
                                            <span>{{ $project->is_featured ? 'Featured' : 'Pin' }}</span>
                                        </button>
                                    </form>
                                </td>

                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 font-mono text-xs font-medium {{ $project->status->textClass() }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $project->status->dotClass() }}"></span>
                                        {{ $project->status->label() }}
                                    </span>
                                </td>

                                <td class="px-4 py-3.5 text-right font-mono text-xs tabular-nums text-ink-muted">
                                    {{ str_pad((string) $project->sort_order, 2, '0', STR_PAD_LEFT) }}
                                </td>

                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        @if ($project->live_url)
                                            <a
                                                href="{{ $project->live_url }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                title="Open live URL"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-line bg-surface text-ink-muted transition hover:border-line-strong hover:text-ink"
                                            >
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14 21 3" />
                                                </svg>
                                            </a>
                                        @endif

                                        <a
                                            href="{{ route('projects.edit', $project) }}"
                                            class="inline-flex items-center rounded-lg border border-line bg-surface px-2.5 py-1.5 font-mono text-xs font-medium text-ink transition hover:border-primary-300 hover:bg-primary-soft hover:text-primary-800"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('projects.destroy', $project) }}"
                                            onsubmit="return confirm('Delete project {{ addslashes($project->title) }}? This action cannot be undone.');"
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

            @if ($projects->hasPages())
                <x-slot:footer>
                    {{ $projects->links() }}
                </x-slot:footer>
            @endif
        @endif
    </x-dashboard.panel>
</x-layouts.dashboard>
