@php
    $projectUrl = route('public.projects.show', $project);
    $projectPublishedAt = $project->published_at ?? $project->created_at;
    $projectModifiedAt = $project->updated_at ?? $projectPublishedAt;
    $projectSchemas = [
        \App\Support\SeoSchema::projectCaseStudy($project, $siteSettings, $projectUrl),
        \App\Support\SeoSchema::breadcrumbs([
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Karya Pilihan', 'url' => route('public.projects.index')],
            ['name' => $project->title, 'url' => $projectUrl],
        ]),
    ];
@endphp

<x-layouts.public
    :title="$project->title . ' | Studi Kasus | ' . $siteSettings->site_name"
    :metaDescription="$project->summary ?: 'Studi kasus pengembangan aplikasi dan desain digital oleh ' . $siteSettings->site_name . '.'"
    :canonical="$projectUrl"
    :ogImage="$project->coverImageUrl()"
    ogType="article"
    :articlePublishedTime="$projectPublishedAt?->toIso8601String()"
    :articleModifiedTime="$projectModifiedAt?->toIso8601String()"
    :articleSection="$project->category ?: 'Studi Kasus'"
    :schemas="$projectSchemas"
>
    <article class="mx-auto max-w-4xl px-4 pt-8 sm:px-6 sm:pt-12 lg:px-8">
        <a
            href="{{ route('public.projects.index') }}"
            class="inline-flex items-center gap-1.5 font-mono text-xs font-medium text-ink-muted transition hover:text-primary"
        >
            <x-icon.arrow direction="left" />
            <span>Semua Karya Pilihan</span>
        </a>

        <header class="mt-6">
            <div class="flex flex-wrap items-center gap-2.5 font-mono text-xs text-ink-muted">
                @if ($project->category)
                    <span class="rounded-md border border-primary-200 bg-primary-soft px-2 py-0.5 font-medium text-primary-800">
                        {{ $project->category }}
                    </span>
                @endif
                @if ($project->client_name)
                    <span>Klien: <strong class="font-medium text-ink">{{ $project->client_name }}</strong></span>
                @endif
                @if ($project->published_at)
                    <span>&middot;</span>
                    <time datetime="{{ $project->published_at->toDateString() }}" class="tabular-nums">{{ $project->published_at->locale('id')->translatedFormat('F Y') }}</time>
                @endif
            </div>

            <h1 class="mt-4 text-2xl font-semibold leading-tight tracking-tight text-ink sm:text-4xl">
                {{ $project->title }}
            </h1>

            @if ($project->summary)
                <p class="mt-4 text-base leading-relaxed text-ink-muted sm:text-lg">
                    {{ $project->summary }}
                </p>
            @endif

            @if ($project->live_url || $project->repository_url)
                <div class="mt-6 flex flex-wrap items-center gap-3">
                    @if ($project->live_url)
                        <a
                            href="{{ $project->live_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition hover:bg-primary-hover"
                        >
                            <span>Lihat Produk Live</span>
                            <x-icon.arrow direction="up-right" />
                        </a>
                    @endif
                    @if ($project->repository_url)
                        <a
                            href="{{ $project->repository_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 rounded-lg border border-line bg-surface px-4 py-2 text-sm font-medium text-ink transition hover:bg-surface-muted"
                        >
                            <i class="fa-brands fa-github text-sm" aria-hidden="true"></i>
                            <span>Lihat Repository</span>
                            <x-icon.arrow direction="up-right" />
                        </a>
                    @endif
                </div>
            @endif
        </header>

        @if ($project->coverImageUrl())
            <div class="mt-8 overflow-hidden rounded-2xl border border-line bg-surface">
                <img
                    src="{{ $project->coverImageUrl() }}"
                    alt="{{ $project->title }}"
                    width="1200"
                    height="675"
                    decoding="async"
                    fetchpriority="high"
                    class="w-full object-cover"
                >
            </div>
        @endif

        @if (is_array($project->tech_stack) && count($project->tech_stack) > 0)
            <div class="mt-8 rounded-2xl border border-line bg-surface p-5">
                <p class="font-mono text-[11px] font-semibold uppercase tracking-[0.12em] text-ink-muted">
                    Teknologi yang Dipakai
                </p>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ($project->tech_stack as $tech)
                        <span class="rounded-lg border border-line bg-surface-subtle px-2.5 py-1 font-mono text-xs font-medium text-ink">
                            {{ $tech }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($project->description)
            <div class="mt-6 rounded-2xl border border-line bg-surface p-5 sm:mt-8 sm:p-8">
                <div class="loftide-prose text-[15px]">
                    {!! $project->description !!}
                </div>
            </div>
        @endif

        {{-- Project Inquiry CTA --}}
        <div class="relative mt-8 overflow-hidden rounded-2xl border border-primary-700/60 bg-primary p-5 text-white shadow-sm sm:mt-10 sm:p-8">
            <x-public.cta-waves />

            <div class="relative z-10 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-lg font-semibold tracking-tight text-white">
                        Ingin membangun platform serupa atau upgrade arsitektur?
                    </h2>
                    <p class="mt-1 text-sm text-primary-100/85">
                        Bicara langsung dengan engineer yang membangun sistem seperti ini.
                    </p>
                </div>
                <a
                    href="{{ $siteSettings->contact_form_enabled ? route('home').'#contact' : route('public.orders.create') }}"
                    class="group inline-flex w-full shrink-0 items-center justify-center gap-1.5 rounded-xl bg-white px-4 py-2.5 text-center text-sm font-semibold text-primary-900 shadow-sm transition hover:-translate-y-0.5 hover:bg-primary-50 sm:w-auto"
                >
                    <span>Mulai Proyek</span>
                    <x-icon.arrow class="transition-transform duration-200 group-hover:translate-x-1" />
                </a>
            </div>
        </div>

        @if ($relatedProjects->isNotEmpty())
            <section class="mt-14 border-t border-line pt-10">
                <h2 class="font-mono text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">
                    Studi Kasus Lainnya
                </h2>
                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    @foreach ($relatedProjects as $related)
                        <a
                            href="{{ route('public.projects.show', $related) }}"
                            class="group rounded-2xl border border-line bg-surface p-5 transition hover:border-primary-300"
                        >
                            <p class="font-mono text-[11px] text-primary-700">
                                {{ $related->category ?: 'Case Study' }}
                            </p>
                            <h3 class="mt-1.5 text-base font-semibold text-ink transition group-hover:text-primary">
                                {{ $related->title }}
                            </h3>
                            @if ($related->summary)
                                <p class="mt-1.5 line-clamp-2 text-sm text-ink-muted">
                                    {{ $related->summary }}
                                </p>
                            @endif
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
</x-layouts.public>
