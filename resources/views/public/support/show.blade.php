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
                &larr; Support Center
            </a>

            <span class="font-mono text-xs text-ink-muted">
                Simpan URL ini untuk melanjutkan kapan saja
            </span>
        </div>

        @if (session('status'))
            <div role="status" class="mb-4 rounded-xl border border-primary-200 bg-primary-soft px-4 py-3 text-sm text-primary-900">
                {{ session('status') }}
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
                        <span class="text-primary-200">{{ $ticket->category }}</span>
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
                                <p class="whitespace-pre-line leading-relaxed">{{ $msg->body }}</p>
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
                                <p class="mt-1 whitespace-pre-line leading-relaxed text-ink">{{ $msg->body }}</p>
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

                    <div class="flex items-center gap-2" role="radiogroup" aria-label="Star rating">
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
                            5 / 5 — Sangat baik
                        </span>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        @foreach ($ratingTags as $tag)
                            <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-line bg-surface px-2.5 py-1.5 font-mono text-xs text-ink transition has-[:checked]:border-primary has-[:checked]:bg-primary has-[:checked]:text-white">
                                <input type="checkbox" name="tags[]" value="{{ $tag }}" class="hidden">
                                <span>{{ $tag }}</span>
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
                        <span class="btn-arrow" aria-hidden="true">&rarr;</span>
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
                                        {{ $tag }}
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
                <form
                    method="POST"
                    action="{{ route('support.messages.store', $ticket) }}"
                    data-chat-form
                    class="flex items-end gap-2.5"
                >
                    @csrf
                    <textarea
                        name="body"
                        rows="1"
                        required
                        data-chat-input
                        placeholder="Ketik pesan Anda... (Enter untuk kirim)"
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
</x-layouts.public>
