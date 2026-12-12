@props([
    'id',
    'name',
    'value' => '',
    'placeholder' => 'Start writing...',
    'minHeight' => 'min-h-[320px]',
    'showReadingStats' => false,
])

<div
    data-rich-editor
    class="mt-1.5 overflow-hidden rounded-xl border border-line bg-surface transition focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/20"
>
    {{-- WYSIWYG Toolbar --}}
    <div
        role="toolbar"
        aria-label="Formatting options"
        class="flex flex-wrap items-center justify-between gap-2 border-b border-line bg-surface-subtle px-2.5 py-2"
    >
        <div class="flex flex-wrap items-center gap-0.5">
            {{-- Block Styles --}}
            <button
                type="button"
                data-rich-cmd="formatBlock"
                data-rich-val="p"
                title="Paragraph"
                class="rich-btn rounded-md px-2 py-1 font-mono text-xs font-medium text-ink-muted transition hover:bg-surface-muted hover:text-ink"
            >
                P
            </button>
            <button
                type="button"
                data-rich-cmd="formatBlock"
                data-rich-val="h2"
                title="Heading 2"
                class="rich-btn rounded-md px-2 py-1 font-mono text-xs font-semibold text-ink-muted transition hover:bg-surface-muted hover:text-ink"
            >
                H2
            </button>
            <button
                type="button"
                data-rich-cmd="formatBlock"
                data-rich-val="h3"
                title="Heading 3"
                class="rich-btn rounded-md px-2 py-1 font-mono text-xs font-semibold text-ink-muted transition hover:bg-surface-muted hover:text-ink"
            >
                H3
            </button>

            <span class="mx-1 h-4 w-px bg-line" aria-hidden="true"></span>

            {{-- Inline Styles --}}
            <button
                type="button"
                data-rich-cmd="bold"
                title="Bold (Ctrl/Cmd+B)"
                class="rich-btn rounded-md px-2 py-1 font-mono text-xs font-bold text-ink-muted transition hover:bg-surface-muted hover:text-ink"
            >
                B
            </button>
            <button
                type="button"
                data-rich-cmd="italic"
                title="Italic (Ctrl/Cmd+I)"
                class="rich-btn rounded-md px-2 py-1 font-serif text-xs italic text-ink-muted transition hover:bg-surface-muted hover:text-ink"
            >
                I
            </button>
            <button
                type="button"
                data-rich-cmd="underline"
                title="Underline (Ctrl/Cmd+U)"
                class="rich-btn rounded-md px-2 py-1 font-mono text-xs underline text-ink-muted transition hover:bg-surface-muted hover:text-ink"
            >
                U
            </button>
            <button
                type="button"
                data-rich-cmd="inlineCode"
                title="Inline code"
                class="rich-btn rounded-md px-1.5 py-1 font-mono text-[11px] font-medium text-ink-muted transition hover:bg-surface-muted hover:text-ink"
            >
                `code`
            </button>

            <span class="mx-1 h-4 w-px bg-line" aria-hidden="true"></span>

            {{-- Lists & Blocks --}}
            <button
                type="button"
                data-rich-cmd="insertUnorderedList"
                title="Bullet list"
                aria-label="Bullet list"
                class="rich-btn inline-flex h-7 w-7 items-center justify-center rounded-md text-ink-muted transition hover:bg-surface-muted hover:text-ink"
            >
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="M9 6h11M9 12h11M9 18h11" />
                    <circle cx="4.5" cy="6" r="1.25" fill="currentColor" stroke="none" />
                    <circle cx="4.5" cy="12" r="1.25" fill="currentColor" stroke="none" />
                    <circle cx="4.5" cy="18" r="1.25" fill="currentColor" stroke="none" />
                </svg>
            </button>
            <button
                type="button"
                data-rich-cmd="insertOrderedList"
                title="Numbered list"
                aria-label="Numbered list"
                class="rich-btn inline-flex h-7 w-7 items-center justify-center rounded-md text-ink-muted transition hover:bg-surface-muted hover:text-ink"
            >
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="M10 6h10M10 12h10M10 18h10M4 5h1v4M4 9h2M4 14h2l-2 3h2" />
                </svg>
            </button>
            <button
                type="button"
                data-rich-cmd="formatBlock"
                data-rich-val="blockquote"
                title="Blockquote"
                aria-label="Blockquote"
                class="rich-btn inline-flex h-7 w-7 items-center justify-center rounded-md text-ink-muted transition hover:bg-surface-muted hover:text-ink"
            >
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 7H6a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h2v3H5M20 7h-4a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h2v3h-3" />
                </svg>
            </button>
            <button
                type="button"
                data-rich-cmd="codeBlock"
                title="Code block"
                aria-label="Code block"
                class="rich-btn inline-flex h-7 w-7 items-center justify-center rounded-md text-ink-muted transition hover:bg-surface-muted hover:text-ink"
            >
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8 9-3 3 3 3M16 9l3 3-3 3M13 7l-2 10" />
                </svg>
            </button>
            <button
                type="button"
                data-rich-cmd="insertHorizontalRule"
                title="Horizontal divider"
                aria-label="Horizontal divider"
                class="rich-btn inline-flex h-7 w-7 items-center justify-center rounded-md text-ink-muted transition hover:bg-surface-muted hover:text-ink"
            >
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" d="M4 12h16" />
                </svg>
            </button>

            <span class="mx-1 h-4 w-px bg-line" aria-hidden="true"></span>

            {{-- Link, Clear, Undo/Redo --}}
            <button
                type="button"
                data-rich-link-toggle
                title="Insert link"
                aria-label="Insert link"
                class="rich-btn inline-flex h-7 w-7 items-center justify-center rounded-md text-ink-muted transition hover:bg-surface-muted hover:text-ink"
            >
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                </svg>
            </button>
            <button
                type="button"
                data-rich-cmd="removeFormat"
                title="Clear formatting"
                aria-label="Clear formatting"
                class="rich-btn inline-flex h-7 w-7 items-center justify-center rounded-md text-ink-muted transition hover:bg-surface-muted hover:text-ink"
            >
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7V4h16v3M9 20h6M12 4v16M3 21 21 3" />
                </svg>
            </button>
            <button
                type="button"
                data-rich-cmd="undo"
                title="Undo"
                aria-label="Undo"
                class="rich-btn inline-flex h-7 w-7 items-center justify-center rounded-md text-ink-muted transition hover:bg-surface-muted hover:text-ink"
            >
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 14 4 9l5-5M4 9h10.5a5.5 5.5 0 0 1 0 11H11" />
                </svg>
            </button>
            <button
                type="button"
                data-rich-cmd="redo"
                title="Redo"
                aria-label="Redo"
                class="rich-btn inline-flex h-7 w-7 items-center justify-center rounded-md text-ink-muted transition hover:bg-surface-muted hover:text-ink"
            >
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 14 5-5-5-5M20 9H9.5a5.5 5.5 0 0 0 0 11H13" />
                </svg>
            </button>
        </div>

        <div class="flex items-center gap-2.5">
            @if ($showReadingStats)
                <span
                    data-rich-stats
                    class="font-mono text-[11px] tabular-nums text-ink-muted"
                >
                    0 kata · 1 mnt baca
                </span>
            @endif

            <button
                type="button"
                data-rich-source-toggle
                aria-pressed="false"
                class="cursor-pointer rounded-md border border-line bg-surface px-2 py-1 font-mono text-[11px] font-medium text-ink-muted transition hover:border-line-strong hover:text-ink"
            >
                &lt;/&gt; HTML
            </button>
        </div>
    </div>

    {{-- Inline Link Insertion Bar (Hidden until toggled) --}}
    <div
        data-rich-link-bar
        class="hidden flex-wrap items-center gap-2 border-b border-line bg-primary-soft/60 px-3 py-2"
    >
        <input
            type="url"
            data-rich-link-input
            placeholder="https://loftide.com/..."
            aria-label="Link URL"
            class="min-w-[220px] flex-1 rounded-md border border-line bg-surface px-2.5 py-1 font-mono text-xs text-ink outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
        >
        <button
            type="button"
            data-rich-link-apply
            class="cursor-pointer rounded-md bg-primary px-2.5 py-1 font-mono text-xs font-medium text-primary-foreground transition hover:bg-primary-hover"
        >
            Terapkan
        </button>
        <button
            type="button"
            data-rich-link-remove
            class="cursor-pointer rounded-md border border-line bg-surface px-2.5 py-1 font-mono text-xs text-danger transition hover:bg-danger-soft"
        >
            Lepas Link
        </button>
        <button
            type="button"
            data-rich-link-cancel
            class="cursor-pointer rounded-md px-2 py-1 font-mono text-xs text-ink-muted hover:text-ink"
        >
            Batal
        </button>
    </div>

    {{-- Visual WYSIWYG Surface --}}
    <div
        data-rich-surface
        contenteditable="true"
        role="textbox"
        aria-multiline="true"
        data-placeholder="{{ $placeholder }}"
        class="loftide-prose {{ $minHeight }} cursor-text px-4 py-3.5 text-sm text-ink outline-none"
    ></div>

    {{-- Raw HTML Source Editor (Hidden unless HTML mode active) --}}
    <textarea
        data-rich-source
        rows="14"
        spellcheck="false"
        aria-label="HTML source code"
        class="hidden {{ $minHeight }} w-full resize-y bg-surface-subtle px-4 py-3.5 font-mono text-xs leading-relaxed text-ink outline-none"
    ></textarea>

    {{-- Synced Form Payload --}}
    <textarea
        id="{{ $id }}"
        name="{{ $name }}"
        data-rich-input
        class="hidden"
    >{{ $value }}</textarea>
</div>
