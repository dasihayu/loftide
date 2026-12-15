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
                    <i class="fa-regular fa-file-lines text-sm" aria-hidden="true"></i>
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
                    <x-icon.arrow direction="up-right" />
                </a>
                <a
                    href="#"
                    download
                    data-preview-download
                    class="inline-flex items-center gap-1.5 rounded-lg bg-primary px-3 py-1.5 font-mono text-xs font-medium text-white transition hover:bg-primary-hover"
                >
                    <i class="fa-solid fa-download text-xs" aria-hidden="true"></i>
                    <span>Unduh</span>
                </a>
                <button
                    type="button"
                    data-preview-close
                    aria-label="Tutup pratinjau"
                    class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg border border-line bg-surface text-ink-muted transition hover:bg-surface-muted hover:text-ink"
                >
                    <i class="fa-solid fa-xmark text-sm" aria-hidden="true"></i>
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
