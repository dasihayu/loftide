{{-- Universal Support Attachment Preview Modal (prevents auto-download on click) --}}
<div
    data-attachment-preview-modal
    role="dialog"
    aria-modal="true"
    aria-labelledby="attachment-preview-title"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-ink/70 p-4 backdrop-blur-xs"
>
    <div
        data-attachment-preview-dialog
        class="flex max-h-[90vh] w-full max-w-4xl flex-col overflow-hidden rounded-2xl border border-line bg-surface shadow-2xl"
    >
        {{-- Modal Header --}}
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line bg-surface px-4 py-3.5 sm:px-5">
            <div class="flex min-w-0 items-center gap-2.5">
                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-primary-soft text-primary">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline stroke-linecap="round" stroke-linejoin="round" points="14 2 14 8 20 8" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <h3 id="attachment-preview-title" data-preview-title class="truncate text-sm font-semibold text-ink">
                        Pratinjau Lampiran
                    </h3>
                    <p data-preview-meta class="font-mono text-[11px] text-ink-muted"></p>
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                <a
                    href="#"
                    target="_blank"
                    rel="noopener noreferrer"
                    data-preview-open-tab
                    class="hidden items-center gap-1.5 rounded-lg border border-line bg-surface-subtle px-3 py-1.5 font-mono text-xs font-medium text-ink transition hover:border-primary/40 hover:text-primary"
                >
                    <span>Tab Baru</span>
                    <span aria-hidden="true">&nearr;</span>
                </a>
                <a
                    href="#"
                    download
                    data-preview-download
                    class="inline-flex items-center gap-1.5 rounded-lg bg-primary px-3 py-1.5 font-mono text-xs font-medium text-white transition hover:bg-primary-hover"
                >
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline stroke-linecap="round" stroke-linejoin="round" points="7 10 12 15 17 10" />
                        <line x1="12" y1="15" x2="12" y2="3" />
                    </svg>
                    <span>Unduh</span>
                </a>
                <button
                    type="button"
                    data-preview-close
                    aria-label="Tutup pratinjau"
                    class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg border border-line bg-surface text-ink-muted transition hover:bg-surface-muted hover:text-ink"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 6 6 18M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Modal Body --}}
        <div
            data-preview-body
            class="flex min-h-[300px] flex-1 items-center justify-center overflow-auto bg-surface-subtle p-4 sm:p-6"
        >
            <p class="font-mono text-xs text-ink-muted">Memuat pratinjau...</p>
        </div>
    </div>
</div>
