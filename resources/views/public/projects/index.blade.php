@php
    $projectsTitle = $selectedCategory !== ''
        ? "Portofolio {$selectedCategory} | Studi Kasus {$siteSettings->site_name}"
        : "Portofolio dan Studi Kasus Aplikasi Web | {$siteSettings->site_name}";
    $projectsSchemas = [
        \App\Support\SeoSchema::breadcrumbs([
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Karya Pilihan', 'url' => route('public.projects.index')],
        ]),
    ];
@endphp

<x-layouts.public
    :title="$projectsTitle"
    metaDescription="Jelajahi portofolio website, sistem operasional, API, dan studi kasus pengembangan produk digital bersama tim desain dan engineering Loftide."
    :canonical="route('public.projects.index', array_filter([
        'category' => $selectedCategory !== '' ? $selectedCategory : null,
        'page' => $projects->currentPage() > 1 ? $projects->currentPage() : null,
    ], static fn ($value) => $value !== null))"
    :schemas="$projectsSchemas"
>
    <section class="border-b border-line bg-surface">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
            <h1 class="text-2xl font-semibold tracking-tight text-ink sm:text-4xl">
                Karya Pilihan
            </h1>
            <p class="mt-2.5 max-w-2xl text-sm leading-relaxed text-ink-muted sm:mt-3 sm:text-base">
                Platform produksi, alur keuangan, dan sistem operasional yang dibangun bersama tim produk yang ambisius.
            </p>

            @if ($categories->isNotEmpty())
                <div class="-mx-4 mt-5 flex items-center gap-2 overflow-x-auto px-4 pb-1 sm:mx-0 sm:mt-6 sm:flex-wrap sm:overflow-visible sm:px-0 sm:pb-0">
                    <a
                        href="{{ route('public.projects.index') }}"
                        class="shrink-0 rounded-lg border px-3 py-1.5 font-mono text-xs transition {{ $selectedCategory === '' ? 'border-primary bg-primary text-primary-foreground' : 'border-line bg-surface-subtle text-ink-muted hover:text-ink' }}"
                    >
                        Semua
                    </a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('public.projects.index', ['category' => $category]) }}"
                            class="shrink-0 rounded-lg border px-3 py-1.5 font-mono text-xs transition {{ $selectedCategory === $category ? 'border-primary bg-primary text-primary-foreground' : 'border-line bg-surface-subtle text-ink-muted hover:text-ink' }}"
                        >
                            {{ $category }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 pt-8 sm:px-6 sm:pt-12 lg:px-8">
        @if ($projects->isEmpty())
            <div class="rounded-2xl border border-line bg-surface p-12 text-center text-sm text-ink-muted">
                Tidak ada proyek yang dipublikasikan untuk kategori ini.
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($projects as $project)
                    <article class="group flex flex-col overflow-hidden rounded-2xl border border-line bg-surface transition hover:border-primary-300">
                        <a href="{{ route('public.projects.show', $project) }}" class="relative block aspect-[16/10] overflow-hidden border-b border-line bg-primary-950">
                            @if ($project->coverImageUrl())
                                <img
                                    src="{{ $project->coverImageUrl() }}"
                                    alt="{{ $project->title }}"
                                    width="800"
                                    height="500"
                                    loading="lazy"
                                    decoding="async"
                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                                >
                            @else
                                <div class="relative flex h-full w-full flex-col justify-between bg-gradient-to-br from-primary-900 via-primary-800 to-primary-950 p-5 text-white">
                                    <svg class="pointer-events-none absolute inset-0 h-full w-full opacity-25" viewBox="0 0 400 250" preserveAspectRatio="none" aria-hidden="true">
                                        <path fill="none" stroke="#bdd0d5" stroke-width="1.2" d="M0,170 C90,130 160,210 260,165 C330,135 370,155 400,145" />
                                        <path fill="none" stroke="#507080" stroke-width="1.2" d="M0,195 C100,155 180,230 280,190 C340,165 375,180 400,170" />
                                    </svg>
                                    <span class="relative font-mono text-[10px] font-semibold uppercase tracking-[0.14em] text-primary-200">
                                        {{ $project->category ?: 'Studi Kasus' }}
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

                            <h2 class="mt-2.5 text-base font-semibold leading-snug tracking-tight text-ink transition group-hover:text-primary">
                                <a href="{{ route('public.projects.show', $project) }}">
                                    {{ $project->title }}
                                </a>
                            </h2>

                            @if ($project->summary)
                                <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-ink-muted">
                                    {{ $project->summary }}
                                </p>
                            @endif

                            @if (is_array($project->tech_stack) && count($project->tech_stack) > 0)
                                <div class="mt-4 flex flex-wrap gap-1.5 border-t border-line pt-3.5">
                                    @foreach (array_slice($project->tech_stack, 0, 4) as $tech)
                                        <span class="rounded-md border border-line bg-surface-subtle px-2 py-0.5 font-mono text-[10px] text-ink">
                                            {{ $tech }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($projects->hasPages())
                <div class="mt-10">
                    {{ $projects->links() }}
                </div>
            @endif
        @endif
    </section>
</x-layouts.public>
