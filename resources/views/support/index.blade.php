@php
    $filterTabs = [
        ['key' => 'active', 'label' => 'Aktif', 'count' => $counts['active']],
        ['key' => 'unassigned', 'label' => 'Belum Diklaim', 'count' => $counts['unassigned']],
        ['key' => 'mine', 'label' => 'Milik Saya', 'count' => $counts['mine']],
        ['key' => 'resolved', 'label' => 'Selesai', 'count' => $counts['resolved']],
        ['key' => 'closed', 'label' => 'Ditutup', 'count' => $counts['closed']],
    ];
    $currentUser = auth()->user();
    $isOwnedByCurrentUser = $activeTicket !== null && $currentUser !== null && $activeTicket->isClaimedBy($currentUser);
@endphp

<x-layouts.dashboard
    :title="'Live Support Desk - ' . $siteSettings->site_name"
    section="Komunikasi"
    heading="Live Support Desk"
    description="Antrean live chat pelanggan secara real-time. Klaim tiket terlebih dahulu untuk mulai membalas."
    active="support"
    :fixed-viewport="true"
>
    <x-slot:actions>
        <button
            type="button"
            data-sound-toggle
            title="Aktifkan atau matikan suara notifikasi pesan masuk"
            class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-line bg-surface px-3 py-2 font-mono text-xs font-medium text-ink transition hover:bg-surface-muted"
        >
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5 6 9H2v6h4l5 4V5Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.54 8.46a5 5 0 0 1 0 7.07M19.07 4.93a10 10 0 0 1 0 14.14" />
            </svg>
            <span data-sound-toggle-label>Suara: Aktif</span>
        </button>

        <button
            type="button"
            data-browser-notify-btn
            title="Aktifkan notifikasi desktop browser"
            class="hidden cursor-pointer items-center gap-1.5 rounded-lg border border-line bg-surface px-3 py-2 font-mono text-xs font-medium text-ink-muted transition hover:bg-surface-muted hover:text-ink"
        >
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 0 1-3.46 0" />
            </svg>
            <span data-browser-notify-label>Notifikasi Browser</span>
        </button>

        <form method="POST" action="{{ route('dashboard.support.availability') }}">
            @csrf
            @method('PATCH')
            <button
                type="submit"
                class="inline-flex cursor-pointer items-center gap-2 rounded-lg border px-3.5 py-2 font-mono text-xs font-medium transition {{ $currentUser?->is_available ? 'border-primary-200 bg-primary-soft text-primary' : 'border-line bg-surface text-ink-muted hover:text-ink' }}"
            >
                <span class="h-2 w-2 rounded-full {{ $currentUser?->is_available ? 'bg-success' : 'bg-line-strong' }}"></span>
                <span>{{ $currentUser?->is_available ? 'CS Online' : 'CS Away' }}</span>
            </button>
        </form>

        <a
            href="{{ route('dashboard.support.reports') }}"
            class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-surface px-3.5 py-2 text-sm font-medium text-ink transition hover:bg-surface-muted"
        >
            <span>Laporan KPI CS</span>
            <x-icon.arrow />
        </a>
    </x-slot:actions>

    @if (session('status'))
        <div role="status" class="mb-3 flex shrink-0 items-center gap-2.5 rounded-xl border border-primary-200 bg-primary-soft px-4 py-2.5 text-sm text-primary-900">
            <span class="h-2 w-2 shrink-0 rounded-full bg-success"></span>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="mb-3 flex shrink-0 items-center gap-2.5 rounded-xl border border-danger/30 bg-danger/5 px-4 py-2.5 text-sm text-danger">
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    {{-- Realtime New Ticket / Incoming Message Alert Banner --}}
    <div
        data-agent-queue-alert
        class="mb-3 hidden shrink-0 items-center justify-between gap-3 rounded-xl border border-primary-300 bg-primary px-4 py-2.5 text-sm text-white"
    >
        <div class="flex items-center gap-2.5">
            <span class="h-2 w-2 shrink-0 rounded-full bg-white"></span>
            <span data-agent-queue-alert-text>Ada aktivitas tiket pelanggan baru.</span>
        </div>
        <button
            type="button"
            data-agent-queue-alert-dismiss
            class="cursor-pointer rounded-lg bg-white/15 px-3 py-1 font-mono text-xs font-semibold text-white transition hover:bg-white/25"
        >
            Tutup
        </button>
    </div>

    <div
        data-support-agent-desk
        data-agent-id="{{ $currentUser?->id }}"
        data-queue-url="{{ route('dashboard.support.queue') }}"
        data-active-filter="{{ $activeFilter }}"
        data-active-search="{{ $search }}"
        data-active-ticket-id="{{ $activeTicket?->id ?? '' }}"
        class="grid grid-cols-1 gap-5 lg:min-h-0 lg:flex-1 lg:grid-cols-12 lg:overflow-hidden"
    >
        {{-- Left 4 Columns: Ticket Queue --}}
        <section class="flex h-[420px] flex-col overflow-hidden rounded-2xl border border-line bg-surface lg:col-span-4 lg:h-full lg:min-h-0">
            <div class="shrink-0 border-b border-line p-4">
                <div class="inline-flex max-w-full overflow-x-auto rounded-lg border border-line bg-surface-subtle p-0.5">
                    @foreach ($filterTabs as $tab)
                        @php
                            $isTabActive = $activeFilter === $tab['key'];
                        @endphp
                        <a
                            href="{{ route('dashboard.support.index', array_filter(['filter' => $tab['key'], 'search' => $search !== '' ? $search : null])) }}"
                            class="shrink-0 rounded-md px-2 py-1 font-mono text-[11px] transition {{ $isTabActive ? 'bg-surface font-semibold text-primary shadow-2xs ring-1 ring-line' : 'font-medium text-ink-muted hover:text-ink' }}"
                        >
                            {{ $tab['label'] }} (<span data-queue-count="{{ $tab['key'] }}">{{ $tab['count'] }}</span>)
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('dashboard.support.index') }}" class="mt-3">
                    <input type="hidden" name="filter" value="{{ $activeFilter }}">
                    <input
                        type="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari kode, email, telepon..."
                        class="block w-full rounded-lg border border-line bg-surface-subtle px-3 py-1.5 text-xs text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:bg-surface focus:ring-2 focus:ring-primary/20"
                    >
                </form>
            </div>

            <div data-agent-queue-list class="min-h-0 flex-1 divide-y divide-line overflow-y-auto overscroll-contain">
                @forelse ($tickets as $item)
                    @php
                        $isSelected = $activeTicket?->id === $item->id;
                        $unreadCount = (int) ($item->unread_count ?? 0);
                    @endphp
                    <a
                        href="{{ route('dashboard.support.show', array_filter(['ticket' => $item, 'filter' => $activeFilter, 'search' => $search !== '' ? $search : null])) }}"
                        data-queue-item-id="{{ $item->id }}"
                        class="block px-4 py-3.5 transition {{ $isSelected ? 'bg-primary-soft/80 border-l-4 border-l-primary' : 'hover:bg-surface-muted/50' }}"
                    >
                        <div class="flex items-center justify-between gap-2 font-mono text-[11px]">
                            <div class="flex items-center gap-1.5">
                                <span class="font-semibold text-primary">{{ $item->ticket_code }}</span>
                                @if ($unreadCount > 0 && ! $isSelected)
                                    <span class="inline-flex h-4 min-w-[16px] items-center justify-center rounded-full bg-danger px-1 text-[10px] font-bold text-white">
                                        {{ $unreadCount }}
                                    </span>
                                @endif
                            </div>
                            <span class="inline-flex items-center gap-1 {{ $item->status->textClass() }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $item->status->dotClass() }}"></span>
                                {{ $item->status->label() }}
                            </span>
                        </div>
                        <p class="mt-1 truncate text-sm font-semibold text-ink">
                            {{ $item->subject }}
                        </p>
                        <p class="mt-0.5 truncate font-mono text-[11px] text-ink-muted">
                            {{ $item->customerDisplayName() }} &middot; {{ $item->customer_phone }}
                        </p>
                        <div class="mt-2 flex items-center justify-between gap-2 font-mono text-[10px] text-ink-muted">
                            <span>{{ $item->assignee ? 'Milik Anda (' . $item->assignee->name . ')' : 'Belum Diklaim' }}</span>
                            <span>
                                @if ($item->rating)
                                    <span class="font-semibold text-primary">{{ $item->rating->score }}/5 &#9733;</span>
                                @else
                                    {{ $item->last_message_at?->diffForHumans(short: true) }}
                                @endif
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="px-5 py-12 text-center text-sm text-ink-muted">
                        Belum ada tiket dukungan untuk filter ini.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Right 8 Columns: Active Live Chat Room --}}
        <section class="flex h-[640px] flex-col overflow-hidden rounded-2xl border border-line bg-surface lg:col-span-8 lg:h-full lg:min-h-0">
            @if (! $activeTicket)
                <div class="flex flex-1 flex-col items-center justify-center p-8 text-center">
                    <p class="text-base font-semibold text-ink">Belum ada tiket yang dipilih</p>
                    <p class="mt-1 text-sm text-ink-muted">
                        Pilih tiket dari antrean di sebelah kiri.
                        @if ($siteSettings->live_support_enabled)
                            Atau buka <a href="{{ route('support.index') }}" target="_blank" class="text-primary underline">/support</a> untuk menguji pembuatan tiket baru.
                        @else
                            Live Support publik sedang dinonaktifkan sementara.
                        @endif
                    </p>
                </div>
            @else
                <div
                    data-support-chat
                    data-chat-role="agent"
                    data-current-agent-id="{{ $currentUser?->id }}"
                    data-is-claimed-by-me="{{ $isOwnedByCurrentUser ? '1' : '0' }}"
                    data-ticket-token="{{ $activeTicket->public_token }}"
                    data-last-message-id="{{ $activeTicket->messages->last()?->id ?? 0 }}"
                    data-messages-url="{{ route('dashboard.support.messages', $activeTicket) }}"
                    data-send-url="{{ route('dashboard.support.messages.store', $activeTicket) }}"
                    class="flex min-h-0 flex-1 flex-col overflow-hidden"
                >
                    {{-- Live Warning if Another CS Claims This Unassigned Ticket --}}
                    <div
                        data-claimed-by-other-banner
                        class="hidden shrink-0 items-center justify-between gap-3 border-b border-danger/20 bg-danger/10 px-5 py-3 text-xs font-medium text-danger"
                    >
                        <span>Tiket ini baru saja diklaim oleh CS lain dan tidak lagi dapat diakses dari akun Anda.</span>
                        <a href="{{ route('dashboard.support.index') }}" class="shrink-0 rounded-lg bg-danger px-3 py-1 font-mono text-[11px] font-semibold text-white">
                            Kembali ke Antrean
                        </a>
                    </div>

                    {{-- Ticket Header & Actions --}}
                    <div class="shrink-0 border-b border-line p-4 sm:p-5">
                        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2 font-mono text-xs">
                                    <span class="rounded bg-primary-soft px-2 py-0.5 font-semibold text-primary">
                                        {{ $activeTicket->ticket_code }}
                                    </span>
                                    <span class="rounded border border-line bg-surface-subtle px-2 py-0.5 text-ink-muted">
                                        {{ \App\Http\Requests\Support\CreateSupportTicketRequest::categoryLabel($activeTicket->category) }}
                                    </span>
                                    <span data-chat-status class="inline-flex items-center gap-1.5 font-medium {{ $activeTicket->status->textClass() }}">
                                        <span data-chat-status-dot class="h-1.5 w-1.5 rounded-full {{ $activeTicket->status->dotClass() }}"></span>
                                        <span data-chat-status-label>{{ $activeTicket->status->label() }}</span>
                                    </span>
                                </div>
                                <h2 class="mt-2 text-lg font-semibold tracking-tight text-ink">
                                    {{ $activeTicket->subject }}
                                </h2>
                                <div class="mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 font-mono text-xs text-ink-muted">
                                    <span>{{ $activeTicket->customerDisplayName() }}</span>
                                    <a href="mailto:{{ $activeTicket->customer_email }}" class="text-primary hover:underline">{{ $activeTicket->customer_email }}</a>
                                    <a href="tel:{{ $activeTicket->customer_phone }}" class="hover:underline">{{ $activeTicket->customer_phone }}</a>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                @if (! $activeTicket->isClaimed())
                                    <form method="POST" action="{{ route('dashboard.support.claim', $activeTicket) }}">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="cursor-pointer rounded-lg border border-primary bg-primary px-3 py-1.5 font-mono text-xs font-medium text-white transition hover:bg-primary-hover"
                                        >
                                            Klaim Tiket
                                        </button>
                                    </form>
                                @elseif ($isOwnedByCurrentUser)
                                    @if (in_array($activeTicket->status, [\App\Enums\TicketStatus::Open, \App\Enums\TicketStatus::InProgress, \App\Enums\TicketStatus::WaitingCustomer], true))
                                        <form method="POST" action="{{ route('dashboard.support.resolve', $activeTicket) }}">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="cursor-pointer rounded-lg border border-line bg-surface px-3 py-1.5 font-mono text-xs font-medium text-primary transition hover:border-primary hover:bg-primary-soft"
                                            >
                                                Tandai Selesai
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('dashboard.support.reopen', $activeTicket) }}">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="cursor-pointer rounded-lg border border-line bg-surface px-3 py-1.5 font-mono text-xs font-medium text-ink transition hover:bg-surface-muted"
                                            >
                                                Buka Kembali
                                            </button>
                                        </form>
                                    @endif

                                    <a
                                        href="{{ route('support.show', $activeTicket) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        title="Buka tampilan ruang chat pelanggan"
                                        class="inline-flex items-center gap-1 rounded-lg border border-line bg-surface-subtle px-2.5 py-1.5 font-mono text-xs text-ink-muted transition hover:text-ink"
                                    >
                                        <span>Tampilan Pelanggan</span>
                                        <x-icon.arrow direction="up-right" />
                                    </a>
                                @endif
                            </div>
                        </div>

                        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-line pt-3 font-mono text-[11px] text-ink-muted">
                            <div class="flex flex-wrap items-center gap-4">
                                <span data-chat-agent>
                                    Ditugaskan: <strong class="text-ink">{{ $activeTicket->assignee?->name ?? 'Belum diklaim' }}</strong>
                                </span>
                                <span>
                                    FRT: <strong class="text-ink">{{ \App\Models\SupportTicket::formatDuration($activeTicket->firstResponseSeconds()) }}</strong>
                                </span>
                                @if ($activeTicket->rating)
                                    <span class="font-semibold text-primary">
                                        Penilaian: {{ $activeTicket->rating->score }}/5 &#9733;
                                    </span>
                                @endif
                            </div>
                            <span data-chat-connection class="inline-flex items-center gap-1.5">
                                <span class="h-1.5 w-1.5 rounded-full bg-primary-400"></span>
                                <span>Menghubungkan realtime...</span>
                            </span>
                        </div>
                    </div>

                    {{-- Live Message Stream --}}
                    <div
                        data-chat-messages
                        class="min-h-0 flex-1 space-y-3.5 overflow-y-auto overscroll-contain bg-surface-subtle/60 px-5 py-5"
                    >
                        @foreach ($activeTicket->messages as $msg)
                            @if ($msg->sender_type === \App\Enums\MessageSenderType::System)
                                <div data-message-id="{{ $msg->id }}" class="flex justify-center">
                                    <span class="rounded-full border border-line bg-surface px-3.5 py-1 text-center font-mono text-[11px] text-ink-muted">
                                        {{ $msg->body }}
                                    </span>
                                </div>
                            @elseif ($msg->sender_type === \App\Enums\MessageSenderType::Agent)
                                <div data-message-id="{{ $msg->id }}" class="flex justify-end">
                                    <div class="max-w-[80%] rounded-2xl rounded-br-sm bg-primary px-4 py-2.5 text-sm text-white">
                                        @if ($msg->hasAttachment())
                                            @php $attachmentUrl = route('dashboard.support.attachments.show', [$activeTicket, $msg]); @endphp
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
                                            {{ $msg->sender?->name ?? 'Support' }} &middot; {{ $msg->created_at?->format('H:i') }}
                                        </p>
                                    </div>
                                </div>
                            @else
                                <div data-message-id="{{ $msg->id }}" class="flex justify-start">
                                    <div class="max-w-[80%] rounded-2xl rounded-bl-sm border border-line bg-surface px-4 py-2.5 text-sm text-ink">
                                        <p class="font-mono text-[11px] font-semibold text-primary">
                                            {{ $activeTicket->customerDisplayName() }}
                                        </p>
                                        @if ($msg->hasAttachment())
                                            @php $attachmentUrl = route('dashboard.support.attachments.show', [$activeTicket, $msg]); @endphp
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
                                            <p class="mt-1 whitespace-pre-line leading-relaxed">{{ $msg->body }}</p>
                                        @endif
                                        <p class="mt-1 font-mono text-[10px] text-ink-muted">
                                            {{ $msg->created_at?->format('H:i') }}
                                        </p>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    {{-- Claim-First Gate OR CS Reply Composer --}}
                    @if (! $isOwnedByCurrentUser)
                        <div data-claim-required-wrap class="flex shrink-0 flex-col items-start justify-between gap-3 border-t border-line bg-primary-soft/60 px-5 py-4 sm:flex-row sm:items-center">
                            <div>
                                <p class="text-sm font-semibold text-ink">Klaim tiket terlebih dahulu untuk membalas</p>
                                <p class="mt-0.5 text-xs text-ink-muted">
                                    Setelah diklaim, tiket ini menjadi milik Anda dan tidak dapat dilihat atau diklaim oleh CS lain.
                                </p>
                            </div>
                            <form method="POST" action="{{ route('dashboard.support.claim', $activeTicket) }}" class="shrink-0">
                                @csrf
                                <button
                                    type="submit"
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-xl bg-primary px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-primary-hover"
                                >
                                    <span>Klaim Tiket &amp; Mulai Balas</span>
                                </button>
                            </form>
                        </div>
                    @else
                        <div data-chat-composer-wrap class="{{ $activeTicket->isChatOpen() ? '' : 'hidden' }} shrink-0 border-t border-line bg-surface p-4">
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
                                action="{{ route('dashboard.support.messages.store', $activeTicket) }}"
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
                                    placeholder="Balas ke {{ $activeTicket->customerDisplayName() }}... (Enter untuk kirim)"
                                    class="max-h-32 min-h-[42px] flex-1 resize-none rounded-xl border border-line bg-surface-subtle px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:bg-surface focus:ring-2 focus:ring-primary/20"
                                ></textarea>
                                <button
                                    type="submit"
                                    data-chat-submit
                                    class="inline-flex h-[42px] shrink-0 cursor-pointer items-center justify-center rounded-xl bg-primary px-4 text-sm font-medium text-white transition hover:bg-primary-hover disabled:opacity-50"
                                >
                                    Kirim Balasan
                                </button>
                            </form>
                            <p data-chat-error class="mt-1.5 hidden text-xs text-danger"></p>
                        </div>

                        <div data-chat-closed-wrap class="{{ $activeTicket->isChatOpen() ? 'hidden' : '' }} shrink-0 border-t border-line bg-surface px-5 py-3.5 font-mono text-xs text-ink-muted">
                            Tiket ditutup setelah pelanggan memberi penilaian. Klik <strong class="text-ink">Buka Kembali</strong> di atas untuk melanjutkan percakapan.
                        </div>
                    @endif
                </div>
            @endif
        </section>
    </div>

    <x-support.attachment-preview-modal />
</x-layouts.dashboard>
