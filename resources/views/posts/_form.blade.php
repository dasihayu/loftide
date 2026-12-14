@php
    $isEditing = $post->exists;
    $selectedStatus = old('status', $post->status?->value ?? \App\Enums\PostStatus::Draft->value);
    $coverUrl = $post->coverImageUrl();
    $publishedAtValue = old('published_at', $post->published_at?->format('Y-m-d\TH:i'));
@endphp

<div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
    {{-- Left 8 Columns: Article Content & SEO Metadata --}}
    <div class="space-y-6 lg:col-span-8">
        <x-dashboard.panel
            title="Article Content"
            subtitle="Headline, slug, taxonomy, and body copy."
        >
            <div class="space-y-5">
                <div>
                    <label for="title" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                        Post Title <span class="text-danger">*</span>
                    </label>
                    <input
                        id="title"
                        name="title"
                        type="text"
                        value="{{ old('title', $post->title) }}"
                        required
                        autofocus
                        data-slug-source
                        placeholder="Contoh: Merancang Pipeline Pembayaran Tanpa Downtime"
                        class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >
                    @error('title')
                        <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="slug" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                        URL Slug
                    </label>
                    <div class="mt-1.5 flex overflow-hidden rounded-lg border border-line bg-surface focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20">
                        <span class="flex items-center border-r border-line bg-surface-subtle px-3 font-mono text-xs text-ink-muted">
                            /blog/
                        </span>
                        <input
                            id="slug"
                            name="slug"
                            type="text"
                            value="{{ old('slug', $post->slug) }}"
                            data-slug-target
                            data-slug-locked="{{ $isEditing ? 'true' : 'false' }}"
                            placeholder="dibuat-otomatis-dari-judul"
                            class="block w-full bg-surface px-3 py-2 font-mono text-sm text-ink outline-none placeholder:text-ink-muted/60"
                        >
                    </div>
                    <p class="mt-1 text-xs text-ink-muted">
                        Leave empty to auto-generate from the article title.
                    </p>
                    @error('slug')
                        <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="category" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Category
                        </label>
                        <input
                            id="category"
                            name="category"
                            type="text"
                            list="post-category-options"
                            value="{{ old('category', $post->category) }}"
                            placeholder="Contoh: Arsitektur, Engineering"
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                        <datalist id="post-category-options">
                            <option value="Architecture"></option>
                            <option value="Engineering"></option>
                            <option value="Product"></option>
                            <option value="DevOps"></option>
                            <option value="Case Study"></option>
                            <option value="Company"></option>
                        </datalist>
                        @error('category')
                            <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tags_input" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Tags
                        </label>
                        <input
                            id="tags_input"
                            name="tags_input"
                            type="text"
                            value="{{ old('tags_input', $post->tagsAsString()) }}"
                            placeholder="Laravel, PostgreSQL, Queues"
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 font-mono text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                        @error('tags')
                            <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                        @enderror
                        @error('tags.*')
                            <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="excerpt" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                        Excerpt
                    </label>
                    <textarea
                        id="excerpt"
                        name="excerpt"
                        rows="3"
                        maxlength="500"
                        placeholder="Ringkasan singkat yang tampil di halaman daftar blog."
                        class="mt-1.5 block w-full resize-y rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm leading-relaxed text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >{{ old('excerpt', $post->excerpt) }}</textarea>
                    @error('excerpt')
                        <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="content" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                        Body Content
                    </label>
                    <x-dashboard.rich-editor
                        id="content"
                        name="content"
                        :value="old('content', $post->content)"
                        placeholder="Tulis artikel engineering dengan judul, daftar, kutipan, dan blok kode..."
                        minHeight="min-h-[340px]"
                        :showReadingStats="true"
                    />
                    @error('content')
                        <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </x-dashboard.panel>

        <x-dashboard.panel
            title="SEO & Social Metadata"
            subtitle="Search engine snippet overrides and OpenGraph readiness."
        >
            <div class="space-y-5">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <label for="meta_title" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Meta Title
                        </label>
                        <span
                            data-char-count="meta_title"
                            class="font-mono text-[11px] tabular-nums text-ink-muted"
                        >
                            {{ mb_strlen((string) old('meta_title', $post->meta_title ?? '')) }} / 160
                        </span>
                    </div>
                    <input
                        id="meta_title"
                        name="meta_title"
                        type="text"
                        maxlength="160"
                        data-char-input="meta_title"
                        data-char-max="160"
                        value="{{ old('meta_title', $post->meta_title) }}"
                        placeholder="Otomatis pakai judul artikel jika dikosongkan"
                        class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >
                    @error('meta_title')
                        <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between gap-2">
                        <label for="meta_description" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Meta Description
                        </label>
                        <span
                            data-char-count="meta_description"
                            class="font-mono text-[11px] tabular-nums text-ink-muted"
                        >
                            {{ mb_strlen((string) old('meta_description', $post->meta_description ?? '')) }} / 320
                        </span>
                    </div>
                    <textarea
                        id="meta_description"
                        name="meta_description"
                        rows="3"
                        maxlength="320"
                        data-char-input="meta_description"
                        data-char-max="320"
                        placeholder="Ringkasan 140-160 karakter untuk hasil pencarian dan pratinjau tautan."
                        class="mt-1.5 block w-full resize-y rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm leading-relaxed text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >{{ old('meta_description', $post->meta_description) }}</textarea>
                    @error('meta_description')
                        <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </x-dashboard.panel>
    </div>

    {{-- Right 4 Columns: Publishing Controls & Cover/OG Image --}}
    <div class="space-y-6 lg:col-span-4">
        <x-dashboard.panel
            title="Publishing"
            subtitle="Lifecycle status and release timestamp."
        >
            <div class="space-y-4">
                <div>
                    <label for="status" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                        Status <span class="text-danger">*</span>
                    </label>
                    <select
                        id="status"
                        name="status"
                        class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >
                        @foreach ($statuses as $statusOption)
                            <option value="{{ $statusOption->value }}" @selected($selectedStatus === $statusOption->value)>
                                {{ $statusOption->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="published_at" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                        Publish / Schedule Date
                    </label>
                    <input
                        id="published_at"
                        name="published_at"
                        type="datetime-local"
                        value="{{ $publishedAtValue }}"
                        class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 font-mono text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >
                    <p class="mt-1 text-xs text-ink-muted">
                        Required for Scheduled posts. Auto-filled with current time when Published.
                    </p>
                    @error('published_at')
                        <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded-xl border border-line bg-surface-subtle px-3.5 py-3 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="font-mono uppercase tracking-wider text-ink-muted">Author</span>
                        <span class="font-medium text-ink">
                            {{ $post->author?->name ?? auth()->user()?->name }}
                        </span>
                    </div>
                    <div class="mt-2 flex items-center justify-between border-t border-line pt-2">
                        <span class="font-mono uppercase tracking-wider text-ink-muted">SEO Check</span>
                        @if ($isEditing && ! $post->hasMissingSeoMeta())
                            <span class="font-mono font-medium text-primary-700">Complete</span>
                        @else
                            <span class="font-mono font-medium text-danger">Needs OG + Meta</span>
                        @endif
                    </div>
                </div>
            </div>

            <x-slot:footer>
                <div class="flex items-center justify-end gap-2.5">
                    <a
                        href="{{ route('posts.index') }}"
                        class="rounded-lg border border-line bg-surface px-4 py-2 text-sm font-medium text-ink transition hover:bg-surface-muted"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="cursor-pointer rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition hover:bg-primary-hover focus:outline-none focus:ring-2 focus:ring-primary/30"
                    >
                        {{ $isEditing ? 'Perbarui Artikel' : 'Simpan Artikel' }}
                    </button>
                </div>
            </x-slot:footer>
        </x-dashboard.panel>

        <x-dashboard.panel
            title="Cover &amp; OG Image"
            subtitle="Used as article hero and social link preview (max 4 MB)."
        >
            <div class="space-y-3.5">
                <div class="relative aspect-[16/10] w-full overflow-hidden rounded-xl border border-dashed border-line-strong bg-surface-subtle">
                    <img
                        data-cover-preview
                        src="{{ $coverUrl ?? '' }}"
                        alt="Post cover preview"
                        class="h-full w-full object-cover {{ $coverUrl ? '' : 'hidden' }}"
                    >
                    <div
                        data-cover-placeholder
                        class="flex h-full flex-col items-center justify-center px-4 text-center {{ $coverUrl ? 'hidden' : '' }}"
                    >
                        <svg class="h-6 w-6 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <circle cx="8.5" cy="10.5" r="1.5" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 16-5-5-4 4-2-2-5 5" />
                        </svg>
                        <span class="mt-2 font-mono text-xs text-ink-muted">No cover / OG image</span>
                    </div>
                </div>

                <div>
                    <input
                        id="cover_image"
                        name="cover_image"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        data-cover-input
                        class="block w-full cursor-pointer rounded-lg border border-line bg-surface px-3 py-2 text-xs text-ink-muted file:mr-3 file:cursor-pointer file:rounded-md file:border-0 file:bg-primary-soft file:px-2.5 file:py-1 file:font-mono file:text-xs file:font-medium file:text-primary-800 hover:file:bg-primary-100"
                    >
                    @error('cover_image')
                        <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>

                @if ($isEditing && $coverUrl)
                    <label class="flex cursor-pointer items-center gap-2 text-xs text-danger">
                        <input
                            type="checkbox"
                            name="remove_cover_image"
                            value="1"
                            @checked(old('remove_cover_image'))
                            class="h-3.5 w-3.5 rounded border-danger/40 accent-danger"
                        >
                        <span>Hapus cover image yang ada saat disimpan</span>
                    </label>
                @endif
            </div>
        </x-dashboard.panel>
    </div>
</div>
