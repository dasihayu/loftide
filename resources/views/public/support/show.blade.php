@php
    $lastMessageId = $ticket->messages->last()?->id ?? 0;
@endphp

<x-layouts.public
    :title="$ticket->ticket_code . ' — Live Support — ' . $siteSettings->site_name"
    :metaDescription="'Sesi dukungan langsung ' . $ticket->ticket_code . ' dengan ' . $siteSettings->site_name"
>
    <section class="mx-auto max-w-4xl px-4 pt-6 sm:px-6 sm:pt-10 lg:px-8">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <a
                href="{{ route('support.index') }}"
                class="inline-flex items-center gap-1.5 font-mono text-xs font-medium text-ink-muted transition hover:text-primary"
            >
                <x-icon.arrow direction="left" />
                <span>Pusat Bantuan</span>
            </a>

            <span class="font-mono text-xs text-ink-muted">
                Tautan tiket ini juga dikirim ke email Anda
            </span>
        </div>

        @if (session('status'))
            <div role="status" class="mb-4 rounded-xl border border-primary-200 bg-primary-soft px-4 py-3 text-sm text-primary-900">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="mb-4 rounded-xl border border-danger/30 bg-danger/5 px-4 py-3 text-sm text-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <div
            data-support-chat
            data-chat-role="customer"
            data-ticket-token="{{ $ticket->public_token }}"
            data-last-message-id="{{ $lastMessageId }}"
            data-messages-url="{{ route('support.messages', $ticket) }}"
            data-send-url="{{ route('support.messages.store', $ticket) }}"
            class="overflow-hidden rounded-2xl border border-line bg-surface shadow-xs"
        >
            {{-- Chat Header --}}
            <div class="flex flex-col justify-between gap-3 border-b border-line bg-primary px-5 py-4 text-white sm:flex-row sm:items-center sm:px-6">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 font-mono text-xs">
                        <span class="rounded bg-white/15 px-2 py-0.5 font-semibold text-white">
                            {{ $ticket->ticket_code }}
                        </span>
                        <span class="text-primary-200">{{ \App\Http\Requests\Support\CreateSupportTicketRequest::categoryLabel($ticket->category) }}</span>
                        <span class="text-white/30">&middot;</span>
                        <span data-chat-status class="inline-flex items-center gap-1.5 font-medium text-primary-100">
                            <span data-chat-status-dot class="h-1.5 w-1.5 rounded-full {{ $ticket->status->dotClass() }}"></span>
                            <span data-chat-status-label>{{ $ticket->status->label() }}</span>
                        </span>
                    </div>
                    <h1 class="mt-1.5 truncate text-base font-semibold tracking-tight text-white sm:text-lg">
                        {{ $ticket->subject }}
                    </h1>
                </div>

                <div class="flex shrink-0 flex-col items-start text-left font-mono text-[11px] sm:items-end sm:text-right">
                    <span data-chat-agent class="text-primary-100">
                        {{ $ticket->assignee ? 'Spesialis: ' . $ticket->assignee->name : 'Menunggu spesialis...' }}
                    </span>
                    <span data-chat-connection class="mt-0.5 inline-flex items-center gap-1.5 text-primary-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-primary-300"></span>
                        <span>Menghubungkan realtime...</span>
                    </span>
                </div>
            </div>

            {{-- Messages Stream --}}
            <div
                data-chat-messages
                class="h-[420px] space-y-3.5 overflow-y-auto bg-surface-subtle/60 px-4 py-5 sm:h-[460px] sm:px-6"
            >
                @foreach ($ticket->messages as $msg)
                    @if ($msg->sender_type === \App\Enums\MessageSenderType::System)
                        <div data-message-id="{{ $msg->id }}" class="flex justify-center">
                            <span class="rounded-full border border-line bg-surface px-3.5 py-1 text-center font-mono text-[11px] text-ink-muted">
                                {{ $msg->body }}
                            </span>
                        </div>
                    @elseif ($msg->sender_type === \App\Enums\MessageSenderType::Customer)
                        <div data-message-id="{{ $msg->id }}" class="flex justify-end">
                            <div class="max-w-[82%] rounded-2xl rounded-br-sm bg-primary px-4 py-2.5 text-sm text-white sm:max-w-[72%]">
                                @if ($msg->hasAttachment())
                                    @php $attachmentUrl = route('support.attachments.show', [$ticket, $msg]); @endphp
                                    @if ($msg->isImageAttachment())
                                        <button
                                            type="button"
                                            data-attachment-preview
                                            data-preview-url="{{ $attachmentUrl }}"
                                            data-attachment-name="{{ $msg->attachment_name }}"
                                            data-attachment-mime="{{ $msg->attachment_mime }}"
                                            data-attachment-size="{{ $msg->humanAttachmentSize() }}"
                                            data-attachment-is-image="1"
                                            class="group mb-2 block w-full cursor-pointer overflow-hidden rounded-xl border border-white/20 text-left"
                                        >
                                            <img src="{{ $attachmentUrl }}" alt="{{ $msg->attachment_name }}" class="max-h-56 w-full object-cover transition group-hover:opacity-95">
                                        </button>
                                    @else
                                        <button
                                            type="button"
                                            data-attachment-preview
                                            data-preview-url="{{ $attachmentUrl }}"
                                            data-attachment-name="{{ $msg->attachment_name }}"
                                            data-attachment-mime="{{ $msg->attachment_mime }}"
                                            data-attachment-size="{{ $msg->humanAttachmentSize() }}"
                                            data-attachment-is-image="0"
                                            class="mb-2 flex w-full cursor-pointer items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-3 py-2 text-left text-xs text-white transition hover:bg-white/15"
                                        >
                                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                                            </svg>
                                            <span class="min-w-0 flex-1 truncate font-medium">{{ $msg->attachment_name }}</span>
                                            <span class="shrink-0 font-mono text-[10px] text-primary-200">{{ $msg->humanAttachmentSize() }}</span>
                                            <span class="shrink-0 rounded bg-white/15 px-1.5 py-0.5 font-mono text-[10px] font-semibold">Pratinjau</span>
                                        </button>
                                    @endif
                                @endif
                                @if (filled($msg->body))
                                    <p class="whitespace-pre-line leading-relaxed">{{ $msg->body }}</p>
                                @endif
                                <p class="mt-1 text-right font-mono text-[10px] text-primary-200">
                                    Anda &middot; {{ $msg->created_at?->format('H:i') }}
                                </p>
                            </div>
                        </div>
                    @else
                        <div data-message-id="{{ $msg->id }}" class="flex justify-start">
                            <div class="max-w-[82%] rounded-2xl rounded-bl-sm border border-line bg-surface px-4 py-2.5 text-sm text-ink sm:max-w-[72%]">
                                <p class="font-mono text-[11px] font-semibold text-primary">
                                    {{ $msg->sender?->name ?? 'Loftide Support' }}
                                </p>
                                @if ($msg->hasAttachment())
                                    @php $attachmentUrl = route('support.attachments.show', [$ticket, $msg]); @endphp
                                    @if ($msg->isImageAttachment())
                                        <button
                                            type="button"
                                            data-attachment-preview
                                            data-preview-url="{{ $attachmentUrl }}"
                                            data-attachment-name="{{ $msg->attachment_name }}"
                                            data-attachment-mime="{{ $msg->attachment_mime }}"
                                            data-attachment-size="{{ $msg->humanAttachmentSize() }}"
                                            data-attachment-is-image="1"
                                            class="group mt-1.5 mb-1.5 block w-full cursor-pointer overflow-hidden rounded-xl border border-line text-left"
                                        >
                                            <img src="{{ $attachmentUrl }}" alt="{{ $msg->attachment_name }}" class="max-h-56 w-full object-cover transition group-hover:opacity-95">
                                        </button>
                                    @else
                                        <button
                                            type="button"
                                            data-attachment-preview
                                            data-preview-url="{{ $attachmentUrl }}"
                                            data-attachment-name="{{ $msg->attachment_name }}"
                                            data-attachment-mime="{{ $msg->attachment_mime }}"
                                            data-attachment-size="{{ $msg->humanAttachmentSize() }}"
                                            data-attachment-is-image="0"
                                            class="mt-1.5 mb-1.5 flex w-full cursor-pointer items-center gap-2 rounded-xl border border-line bg-surface-subtle px-3 py-2 text-left text-xs text-ink transition hover:border-primary/40 hover:bg-primary-soft/50"
                                        >
                                            <svg class="h-4 w-4 shrink-0 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                                            </svg>
                                            <span class="min-w-0 flex-1 truncate font-medium">{{ $msg->attachment_name }}</span>
                                            <span class="shrink-0 font-mono text-[10px] text-ink-muted">{{ $msg->humanAttachmentSize() }}</span>
                                            <span class="shrink-0 rounded bg-primary-soft px-1.5 py-0.5 font-mono text-[10px] font-semibold text-primary">Pratinjau</span>
                                        </button>
                                    @endif
                                @endif
                                @if (filled($msg->body))
                                    <p class="mt-1 whitespace-pre-line leading-relaxed text-ink">{{ $msg->body }}</p>
                                @endif
                                <p class="mt-1 font-mono text-[10px] text-ink-muted">
                                    {{ $msg->created_at?->format('H:i') }}
                                </p>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            {{-- CS Rating Card (Shown when Resolved & Unrated, or popped live via Reverb) --}}
            <div
                data-rating-panel
                class="{{ $ticket->canBeRated() ? '' : 'hidden' }} border-t border-line bg-primary-soft/60 p-5 sm:p-6"
            >
                <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="font-mono text-[11px] font-semibold uppercase tracking-[0.12em] text-primary">
                            Nilai Pengalaman Support Anda
                        </p>
                        <p class="mt-0.5 text-sm text-ink-muted">
                            Bagaimana {{ $ticket->assignee?->name ?? 'spesialis dukungan kami' }} menangani tiket Anda?
                        </p>
                    </div>
                </div>

                <form
                    method="POST"
                    action="{{ route('support.rating.store', $ticket) }}"
                    data-rating-form
                    class="mt-4 space-y-4"
                >
                    @csrf
                    <input type="hidden" name="score" value="{{ old('score', 5) }}" data-rating-score-input>

                    <div class="flex items-center gap-2" role="radiogroup" aria-label="Penilaian bintang">
                        @for ($star = 1; $star <= 5; $star++)
                            <button
                                type="button"
                                data-rating-star="{{ $star }}"
                                aria-label="Beri nilai {{ $star }} dari 5 bintang"
                                class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-xl border border-primary bg-primary text-lg text-white transition hover:scale-105"
                            >
                                &#9733;
                            </button>
                        @endfor
                        <span data-rating-label class="ml-2 font-mono text-xs font-semibold text-primary">
                            5 / 5 — Luar biasa
                        </span>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        @foreach ($ratingTags as $tag)
                            <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-line bg-surface px-2.5 py-1.5 font-mono text-xs text-ink transition has-[:checked]:border-primary has-[:checked]:bg-primary has-[:checked]:text-white">
                                <input type="checkbox" name="tags[]" value="{{ $tag }}" class="hidden">
                                <span>{{ \App\Models\SupportRating::tagLabel($tag) }}</span>
                            </label>
                        @endforeach
                    </div>

                    <div>
                        <textarea
                            name="feedback"
                            rows="2"
                            placeholder="Masukan opsional untuk spesialis kami..."
                            class="block w-full resize-none rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >{{ old('feedback') }}</textarea>
                    </div>

                    <button
                        type="submit"
                        class="btn-sweep btn-sweep-primary inline-flex cursor-pointer items-center gap-2 rounded-xl px-4 py-2 text-sm font-medium"
                    >
                        <span>Kirim Penilaian &amp; Tutup Tiket</span>
                        <x-icon.arrow class="btn-arrow" />
                    </button>
                </form>
            </div>

            {{-- Existing Rating Confirmation --}}
            @if ($ticket->rating)
                <div class="border-t border-line bg-primary-soft/50 px-5 py-4 sm:px-6">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="font-mono text-xs font-semibold text-primary">
                            Nilai {{ $ticket->rating->score }}/5 &#9733; &mdash; Terima kasih atas masukan Anda!
                        </p>
                        @if (is_array($ticket->rating->tags) && count($ticket->rating->tags) > 0)
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($ticket->rating->tags as $tag)
                                    <span class="rounded border border-primary-200 bg-surface px-2 py-0.5 font-mono text-[10px] text-primary">
                                        {{ \App\Models\SupportRating::tagLabel($tag) }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    @if ($ticket->rating->feedback)
                        <p class="mt-1.5 text-xs text-ink-muted">
                            &ldquo;{{ $ticket->rating->feedback }}&rdquo;
                        </p>
                    @endif
                </div>
            @endif

            {{-- Composer Footer --}}
            <div data-chat-composer-wrap class="{{ $ticket->isChatOpen() ? '' : 'hidden' }} border-t border-line bg-surface p-4 sm:px-6">
                <div
                    data-chat-file-preview
                    class="mb-2.5 hidden items-center justify-between gap-2 rounded-xl border border-primary-200 bg-primary-soft/60 px-3 py-2 text-xs text-primary-900"
                >
                    <div class="flex min-w-0 items-center gap-2">
                        <svg class="h-4 w-4 shrink-0 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                        </svg>
                        <span data-chat-file-name class="truncate font-medium"></span>
                        <span data-chat-file-size class="shrink-0 font-mono text-[10px] text-primary"></span>
                    </div>
                    <div class="flex shrink-0 items-center gap-1.5">
                        <button
                            type="button"
                            data-chat-file-preview-btn
                            class="cursor-pointer rounded-md border border-primary/25 bg-surface px-2 py-0.5 font-mono text-[11px] font-medium text-primary transition hover:bg-primary hover:text-white"
                        >
                            Pratinjau
                        </button>
                        <button
                            type="button"
                            data-chat-file-clear
                            aria-label="Hapus lampiran"
                            class="cursor-pointer rounded-md px-1.5 py-0.5 font-mono text-xs text-primary hover:bg-primary/10"
                        >
                            &times;
                        </button>
                    </div>
                </div>

                <form
                    method="POST"
                    action="{{ route('support.messages.store', $ticket) }}"
                    enctype="multipart/form-data"
                    data-chat-form
                    class="flex items-end gap-2"
                >
                    @csrf
                    <label
                        title="Lampirkan gambar atau file (maks. 5 MB)"
                        class="inline-flex h-[42px] w-[42px] shrink-0 cursor-pointer items-center justify-center rounded-xl border border-line bg-surface-subtle text-ink-muted transition hover:border-primary hover:bg-primary-soft hover:text-primary"
                    >
                        <input
                            type="file"
                            name="attachment"
                            data-chat-file-input
                            accept=".jpg,.jpeg,.png,.webp,.gif,.pdf,.doc,.docx,.zip,.txt"
                            class="hidden"
                        >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48" />
                        </svg>
                        <span class="sr-only">Lampirkan file</span>
                    </label>
                    <textarea
                        name="body"
                        rows="1"
                        data-chat-input
                        placeholder="Ketik pesan Anda atau lampirkan file... (Enter untuk kirim)"
                        class="max-h-32 min-h-[42px] flex-1 resize-none rounded-xl border border-line bg-surface-subtle px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:bg-surface focus:ring-2 focus:ring-primary/20"
                    ></textarea>
                    <button
                        type="submit"
                        data-chat-submit
                        class="inline-flex h-[42px] shrink-0 cursor-pointer items-center justify-center gap-1.5 rounded-xl bg-primary px-4 text-sm font-medium text-white transition hover:bg-primary-hover disabled:opacity-50"
                    >
                        <span>Kirim</span>
                    </button>
                </form>
                <p data-chat-error class="mt-1.5 hidden text-xs text-danger"></p>
            </div>

            <div data-chat-closed-wrap class="{{ $ticket->isChatOpen() ? 'hidden' : '' }} flex flex-col items-center justify-between gap-3 border-t border-line bg-surface px-5 py-4 sm:flex-row sm:px-6">
                <p class="font-mono text-xs text-ink-muted">
                    Tiket dukungan ini sudah ditutup. Butuh bantuan lagi?
                </p>
                <a
                    href="{{ route('support.index') }}"
                    class="rounded-lg bg-primary px-3.5 py-2 text-xs font-medium text-white transition hover:bg-primary-hover"
                >
                    Buka Tiket Baru
                </a>
            </div>
        </div>
    </section>

    <x-support.attachment-preview-modal />
</x-layouts.public>
