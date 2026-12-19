@php
    $blogTitle = $selectedCategory !== ''
        ? "Artikel {$selectedCategory} | Blog Engineering {$siteSettings->site_name}"
        : "Blog Engineering dan Catatan Produk Digital | {$siteSettings->site_name}";
    $blogSchemas = [
        \App\Support\SeoSchema::breadcrumbs([
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Blog Engineering', 'url' => route('public.blog.index')],
        ]),
    ];
@endphp

<x-layouts.public
    :title="$blogTitle"
    metaDescription="Artikel teknis, catatan arsitektur Laravel, desain UI/UX, dan pelajaran pengiriman produk software dari tim engineering Loftide."
    :canonical="route('public.blog.index', array_filter([
        'category' => $selectedCategory !== '' ? $selectedCategory : null,
        'page' => $posts->currentPage() > 1 ? $posts->currentPage() : null,
    ], static fn ($value) => $value !== null))"
    :schemas="$blogSchemas"
>
    <section class="border-b border-line bg-surface">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
            <h1 class="text-2xl font-semibold tracking-tight text-ink sm:text-4xl">
                Catatan Lapangan dan Arsitektur
            </h1>
            <p class="mt-2.5 max-w-2xl text-sm leading-relaxed text-ink-muted sm:mt-3 sm:text-base">
                Pelajaran praktis seputar Laravel, antrean terdistribusi, ketahanan database, dan cara merilis produk software dengan tenang.
            </p>

            @if ($categories->isNotEmpty())
                <div class="-mx-4 mt-5 flex items-center gap-2 overflow-x-auto px-4 pb-1 sm:mx-0 sm:mt-6 sm:flex-wrap sm:overflow-visible sm:px-0 sm:pb-0">
                    <a
                        href="{{ route('public.blog.index') }}"
                        class="shrink-0 rounded-lg border px-3 py-1.5 font-mono text-xs transition {{ $selectedCategory === '' ? 'border-primary bg-primary text-primary-foreground' : 'border-line bg-surface-subtle text-ink-muted hover:text-ink' }}"
                    >
                        Semua
                    </a>
                    @foreach ($categories as $category)
                        <a
                            href="{{ route('public.blog.index', ['category' => $category]) }}"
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
        @if ($posts->isEmpty())
            <div class="rounded-2xl border border-line bg-surface p-12 text-center text-sm text-ink-muted">
                Tidak ada artikel yang dipublikasikan untuk kategori ini.
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <article class="group flex flex-col justify-between overflow-hidden rounded-2xl border border-line bg-surface transition hover:border-primary-300">
                        @if ($post->coverImageUrl())
                            <a href="{{ route('public.blog.show', $post) }}" class="block aspect-[16/9] overflow-hidden border-b border-line bg-surface-subtle">
                                <img
                                    src="{{ $post->coverImageUrl() }}"
                                    alt="{{ $post->title }}"
                                    width="800"
                                    height="450"
                                    loading="lazy"
                                    decoding="async"
                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                                >
                            </a>
                        @endif

                        <div class="flex flex-1 flex-col justify-between p-6">
                            <div>
                                <div class="flex items-center justify-between gap-2 font-mono text-[11px] text-ink-muted">
                                    <span class="text-primary-700">{{ $post->category ?: 'Engineering' }}</span>
                                    <span class="tabular-nums">{{ $post->reading_time_minutes }} mnt baca</span>
                                </div>

                                <h2 class="mt-3 text-base font-semibold leading-snug tracking-tight text-ink transition group-hover:text-primary">
                                    <a href="{{ route('public.blog.show', $post) }}">
                                        {{ $post->title }}
                                    </a>
                                </h2>

                                @if ($post->excerpt)
                                    <p class="mt-2.5 line-clamp-3 text-sm leading-relaxed text-ink-muted">
                                        {{ $post->excerpt }}
                                    </p>
                                @endif
                            </div>

                            <div class="mt-5 flex items-center justify-between border-t border-line pt-4 font-mono text-xs">
                                @php $postDate = $post->published_at ?? $post->created_at; @endphp
                                @if ($postDate)
                                    <time datetime="{{ $postDate->toDateString() }}" class="tabular-nums text-ink-muted">
                                        {{ $postDate->locale('id')->translatedFormat('j F Y') }}
                                    </time>
                                @endif
                                <a
                                    href="{{ route('public.blog.show', $post) }}"
                                    class="inline-flex items-center gap-1 font-medium text-primary transition hover:text-primary-hover"
                                >
                                    <span>Baca</span>
                                    <span class="sr-only"> artikel {{ $post->title }}</span>
                                    <x-icon.arrow />
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($posts->hasPages())
                <div class="mt-10">
                    {{ $posts->links() }}
                </div>
            @endif
        @endif
    </section>
</x-layouts.public>
