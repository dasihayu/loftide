<x-layouts.dashboard
    :title="$inquiry->subject . ' - Inbox - ' . config('app.name', 'Loftide')"
    section="Inbox & Leads"
    :heading="$inquiry->subject"
    :description="'Inquiry from ' . $inquiry->name . ($inquiry->company ? ' · ' . $inquiry->company : '')"
    active="inbox"
>
    <x-slot:actions>
        <span
            data-unsaved-badge
            class="hidden items-center gap-1.5 rounded-lg border border-danger/25 bg-danger-soft px-2.5 py-1.5 font-mono text-xs font-medium text-danger"
        >
            <span class="h-1.5 w-1.5 rounded-full bg-danger"></span>
            Unsaved reply
        </span>
        <a
            href="{{ route('inquiries.index') }}"
            class="inline-flex items-center gap-2 rounded-lg border border-line bg-surface px-3.5 py-2 text-sm font-medium text-ink transition hover:bg-surface-muted"
        >
            <x-icon.arrow direction="left" />
            <span>Kembali ke Inbox</span>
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

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Left 8 Columns: Original Message, Reply Log & Direct Reply Composer --}}
        <div class="space-y-6 lg:col-span-8">
            <x-dashboard.panel
                title="Client Message"
                :subtitle="'Diterima ' . $inquiry->created_at?->format('Y-m-d H:i') . ' (' . $inquiry->created_at?->locale('id')->diffForHumans() . ')'"
            >
                <x-slot:headerActions>
                    <span class="inline-flex items-center gap-1.5 rounded-md border border-line bg-surface-subtle px-2.5 py-1 font-mono text-xs font-medium {{ $inquiry->status->textClass() }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $inquiry->status->dotClass() }}"></span>
                        {{ $inquiry->status->label() }}
                    </span>
                </x-slot:headerActions>

                <div class="whitespace-pre-line text-sm leading-relaxed text-ink">{{ $inquiry->message }}</div>
            </x-dashboard.panel>

            @if ($inquiry->replied_at && $inquiry->reply_body)
                <x-dashboard.panel
                    title="Balasan Terakhir Terkirim"
                    :subtitle="'Dikirim ' . $inquiry->replied_at->format('Y-m-d H:i') . ($inquiry->replier ? ' oleh ' . $inquiry->replier->name : '')"
                >
                    <x-slot:headerActions>
                        <span class="rounded-md border border-primary-200 bg-primary-soft px-2 py-0.5 font-mono text-[11px] font-medium text-primary-800">
                            Delivered
                        </span>
                    </x-slot:headerActions>

                    @if ($inquiry->reply_subject)
                        <p class="mb-3 border-b border-line pb-2.5 font-mono text-xs text-ink-muted">
                            Subject: <span class="font-medium text-ink">{{ $inquiry->reply_subject }}</span>
                        </p>
                    @endif

                    <div class="loftide-prose text-sm">
                        {!! $inquiry->reply_body !!}
                    </div>
                </x-dashboard.panel>
            @endif

            {{-- Direct Email Reply Form --}}
            <form
                method="POST"
                action="{{ route('inquiries.reply', $inquiry) }}"
                data-unsaved-guard
            >
                @csrf
                <x-dashboard.panel
                    :title="$inquiry->replied_at ? 'Kirim Balasan Lanjutan' : 'Balas lewat Email'"
                    :subtitle="'Dispatches directly to ' . $inquiry->email . ' via configured mail transport.'"
                >
                    <div class="space-y-5">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                    Recipient
                                </label>
                                <div class="mt-1.5 rounded-lg border border-line bg-surface-subtle px-3.5 py-2 font-mono text-sm text-ink">
                                    {{ $inquiry->email }}
                                </div>
                            </div>

                            <div>
                                <label for="reply_subject" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                    Subject <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="reply_subject"
                                    name="reply_subject"
                                    type="text"
                                    required
                                    value="{{ old('reply_subject', $inquiry->defaultReplySubject()) }}"
                                    class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                                >
                                @error('reply_subject')
                                    <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="reply_body" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Pesan Balasan <span class="text-danger">*</span>
                            </label>
                            <x-dashboard.rich-editor
                                id="reply_body"
                                name="reply_body"
                                :value="old('reply_body', '')"
                                placeholder="Tulis balasan, usulan jadwal, atau detail panggilan diskusi..."
                                minHeight="min-h-[220px]"
                            />
                            @error('reply_body')
                                <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <x-slot:footer>
                        <div class="flex items-center justify-between gap-3">
                            <span class="font-mono text-xs text-ink-muted">
                                From: {{ config('mail.from.address') }}
                            </span>
                            <button
                                type="submit"
                                class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition hover:bg-primary-hover focus:outline-none focus:ring-2 focus:ring-primary/30"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M22 2 11 13M22 2l-7 20-4-9-9-4 20-7Z" />
                                </svg>
                                <span>Kirim Balasan</span>
                            </button>
                        </div>
                    </x-slot:footer>
                </x-dashboard.panel>
            </form>
        </div>

        {{-- Right 4 Columns: Lead Metadata & Thread Controls --}}
        <div class="space-y-6 lg:col-span-4">
            <x-dashboard.panel
                title="Lead Profile"
                subtitle="Identitas pengirim dan waktu percakapan."
            >
                <dl class="space-y-3.5 text-sm">
                    <div class="flex items-start justify-between gap-3 border-b border-line pb-3">
                        <dt class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Nama</dt>
                        <dd class="text-right font-medium text-ink">{{ $inquiry->name }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 border-b border-line pb-3">
                        <dt class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Email</dt>
                        <dd class="truncate text-right font-mono text-xs text-primary">
                            <a href="mailto:{{ $inquiry->email }}" class="hover:underline">{{ $inquiry->email }}</a>
                        </dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 border-b border-line pb-3">
                        <dt class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Company</dt>
                        <dd class="text-right text-ink">{{ $inquiry->company ?: '—' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 border-b border-line pb-3">
                        <dt class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Received</dt>
                        <dd class="text-right font-mono text-xs tabular-nums text-ink-muted">
                            {{ $inquiry->created_at?->format('Y-m-d H:i') }}
                        </dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Balasan Terakhir</dt>
                        <dd class="text-right font-mono text-xs tabular-nums text-ink-muted">
                            {{ $inquiry->replied_at ? $inquiry->replied_at->format('Y-m-d H:i') : 'Belum dibalas' }}
                        </dd>
                    </div>
                </dl>
            </x-dashboard.panel>

            <x-dashboard.panel
                title="Thread Actions"
                subtitle="Manage inbox status or remove inquiry."
            >
                <div class="space-y-2.5">
                    @if ($inquiry->status !== \App\Enums\InquiryStatus::Unread)
                        <form method="POST" action="{{ route('inquiries.status', $inquiry) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ \App\Enums\InquiryStatus::Unread->value }}">
                            <button
                                type="submit"
                                class="w-full cursor-pointer rounded-lg border border-line bg-surface px-3.5 py-2 text-left font-mono text-xs font-medium text-ink transition hover:bg-surface-muted"
                            >
                                Mark as Unread
                            </button>
                        </form>
                    @endif

                    @if ($inquiry->status !== \App\Enums\InquiryStatus::Archived)
                        <form method="POST" action="{{ route('inquiries.status', $inquiry) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ \App\Enums\InquiryStatus::Archived->value }}">
                            <button
                                type="submit"
                                class="w-full cursor-pointer rounded-lg border border-line bg-surface px-3.5 py-2 text-left font-mono text-xs font-medium text-ink transition hover:bg-surface-muted"
                            >
                                Archive Inquiry
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('inquiries.status', $inquiry) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ \App\Enums\InquiryStatus::Read->value }}">
                            <button
                                type="submit"
                                class="w-full cursor-pointer rounded-lg border border-line bg-surface px-3.5 py-2 text-left font-mono text-xs font-medium text-ink transition hover:bg-surface-muted"
                            >
                                Restore to Inbox
                            </button>
                        </form>
                    @endif

                    <form
                        method="POST"
                        action="{{ route('inquiries.destroy', $inquiry) }}"
                        onsubmit="return confirm('Hapus pertanyaan dari {{ addslashes($inquiry->name) }}? Tindakan ini tidak bisa dibatalkan.');"
                    >
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="w-full cursor-pointer rounded-lg border border-danger/25 bg-danger-soft px-3.5 py-2 text-left font-mono text-xs font-medium text-danger transition hover:bg-danger hover:text-white"
                        >
                            Hapus Pertanyaan
                        </button>
                    </form>
                </div>
            </x-dashboard.panel>
        </div>
    </div>
</x-layouts.dashboard>
