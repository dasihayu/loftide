@php
    $postUrl = route('public.blog.show', $post);
    $postPublishedAt = $post->published_at ?? $post->created_at;
    $postModifiedAt = $post->updated_at ?? $postPublishedAt;
    $showUpdatedDate = $postPublishedAt !== null && $postModifiedAt !== null && $postModifiedAt->diffInDays($postPublishedAt) >= 1 && $postModifiedAt->isAfter($postPublishedAt);
    $postSchemas = [
        \App\Support\SeoSchema::blogPosting($post, $siteSettings, $postUrl),
        \App\Support\SeoSchema::breadcrumbs([
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Blog Engineering', 'url' => route('public.blog.index')],
            ['name' => $post->title, 'url' => $postUrl],
        ]),
    ];
@endphp

<x-layouts.public
    :title="$post->meta_title ?: ($post->title . ' — Blog ' . $siteSettings->site_name)"
    :metaDescription="$post->meta_description ?: ($post->excerpt ?: 'Catatan engineering oleh ' . $siteSettings->site_name . '.')"
    :canonical="$postUrl"
    :ogImage="$post->coverImageUrl()"
    ogType="article"
    :articlePublishedTime="$postPublishedAt?->toIso8601String()"
    :articleModifiedTime="$postModifiedAt?->toIso8601String()"
    :articleSection="$post->category ?: 'Engineering'"
    :schemas="$postSchemas"
>
    <article class="mx-auto max-w-3xl px-4 pt-8 sm:px-6 sm:pt-12 lg:px-8">
        <a
            href="{{ route('public.blog.index') }}"
            class="inline-flex items-center gap-1.5 font-mono text-xs font-medium text-ink-muted transition hover:text-primary"
        >
            <x-icon.arrow direction="left" />
            <span>Semua Catatan Engineering</span>
        </a>

        <header class="mt-6">
            <div class="flex flex-wrap items-center gap-2.5 font-mono text-xs text-ink-muted">
                @if ($post->category)
                    <span class="rounded-md border border-primary-200 bg-primary-soft px-2 py-0.5 text-primary-800">
                        {{ $post->category }}
                    </span>
                @endif
                @if ($postPublishedAt)
                    <time datetime="{{ $postPublishedAt->toDateString() }}" class="tabular-nums">{{ $postPublishedAt->locale('id')->translatedFormat('j F Y') }}</time>
                @endif
                @if ($showUpdatedDate)
                    <span>&middot;</span>
                    <span>Diperbarui <time datetime="{{ $postModifiedAt->toDateString() }}" class="tabular-nums">{{ $postModifiedAt->locale('id')->translatedFormat('j F Y') }}</time></span>
                @endif
                <span>&middot;</span>
                <span class="tabular-nums">{{ $post->reading_time_minutes }} mnt baca</span>
                @if ($post->author)
                    <span>&middot;</span>
                    <span>Oleh <strong class="font-semibold text-ink">{{ $post->author->name }}</strong></span>
                @endif
            </div>

            <h1 class="mt-4 text-2xl font-semibold leading-tight tracking-tight text-ink sm:text-4xl">
                {{ $post->title }}
            </h1>

            @if ($post->excerpt)
                <p class="mt-4 text-base leading-relaxed text-ink-muted sm:text-lg">
                    {{ $post->excerpt }}
                </p>
            @endif
        </header>

        @if ($post->coverImageUrl())
            <div class="mt-8 overflow-hidden rounded-2xl border border-line bg-surface">
                <img
                    src="{{ $post->coverImageUrl() }}"
                    alt="{{ $post->title }}"
                    width="1200"
                    height="675"
                    decoding="async"
                    fetchpriority="high"
                    class="w-full object-cover"
                >
            </div>
        @endif

        <div class="mt-6 rounded-2xl border border-line bg-surface p-5 sm:mt-8 sm:p-9">
            <div class="loftide-prose text-[15px]">
                {!! $post->content !!}
            </div>

            @if (is_array($post->tags) && count($post->tags) > 0)
                <div class="mt-8 flex flex-wrap items-center gap-2 border-t border-line pt-6">
                    @foreach ($post->tags as $tag)
                        <span class="rounded-md border border-line bg-surface-subtle px-2.5 py-1 font-mono text-xs text-ink-muted">
                            #{{ $tag }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>

        @if ($relatedPosts->isNotEmpty())
            <section class="mt-14 border-t border-line pt-10">
                <h2 class="font-mono text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">
                    Bacaan Lanjutan
                </h2>
                <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                    @foreach ($relatedPosts as $related)
                        <a
                            href="{{ route('public.blog.show', $related) }}"
                            class="group rounded-2xl border border-line bg-surface p-5 transition hover:border-primary-300"
                        >
                            <p class="font-mono text-[11px] text-primary-700">
                                {{ $related->category ?: 'Engineering' }} &middot; {{ $related->reading_time_minutes }}m
                            </p>
                            <h3 class="mt-1.5 text-base font-semibold text-ink transition group-hover:text-primary">
                                {{ $related->title }}
                            </h3>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
</x-layouts.public>
