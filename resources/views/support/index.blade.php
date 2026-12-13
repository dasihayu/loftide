@php
    $filterTabs = [
        ['key' => 'active', 'label' => 'Active', 'count' => $counts['active']],
        ['key' => 'unassigned', 'label' => 'Unassigned', 'count' => $counts['unassigned']],
        ['key' => 'mine', 'label' => 'Mine', 'count' => $counts['mine']],
        ['key' => 'resolved', 'label' => 'Resolved', 'count' => $counts['resolved']],
        ['key' => 'closed', 'label' => 'Closed', 'count' => $counts['closed']],
    ];
    $currentUser = auth()->user();
@endphp

<x-layouts.dashboard
    :title="'Live Support Desk - ' . $siteSettings->site_name"
    section="Communication"
    heading="Live Support Desk"
    description="Realtime customer chat queue powered by Laravel Reverb."
    active="support"
>
    <x-slot:actions>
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
            <span>CS KPI Reports</span>
            <span aria-hidden="true">&rarr;</span>
        </a>
    </x-slot:actions>

    @if (session('status'))
        <div role="status" class="mb-5 flex items-center gap-2.5 rounded-xl border border-primary-200 bg-primary-soft px-4 py-3 text-sm text-primary-900">
            <span class="h-2 w-2 shrink-0 rounded-full bg-success"></span>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- Realtime New Ticket Alert Banner (triggered via Reverb support.agents channel) --}}
    <div
        data-agent-queue-alert
        class="mb-5 hidden items-center justify-between gap-3 rounded-xl border border-primary-300 bg-primary px-4 py-3 text-sm text-white"
    >
        <div class="flex items-center gap-2.5">
            <span class="h-2 w-2 shrink-0 rounded-full bg-white"></span>
            <span data-agent-queue-alert-text>Ada aktivitas tiket pelanggan baru.</span>
        </div>
        <a
            href="{{ route('dashboard.support.index', ['filter' => $activeFilter]) }}"
            class="rounded-lg bg-white px-3 py-1 font-mono text-xs font-semibold text-primary transition hover:bg-primary-50"
        >
            Refresh Queue
        </a>
    </div>

    <div
        data-support-agent-desk
        class="grid grid-cols-1 gap-6 lg:grid-cols-12"
    >
        {{-- Left 4 Columns: Ticket Queue --}}
        <section class="flex flex-col overflow-hidden rounded-2xl border border-line bg-surface lg:col-span-4">
            <div class="border-b border-line p-4">
                <div class="inline-flex max-w-full overflow-x-auto rounded-lg border border-line bg-surface-subtle p-0.5">
                    @foreach ($filterTabs as $tab)
                        @php
                            $isTabActive = $activeFilter === $tab['key'];
                        @endphp
                        <a
                            href="{{ route('dashboard.support.index', array_filter(['filter' => $tab['key'], 'search' => $search !== '' ? $search : null])) }}"
                            class="shrink-0 rounded-md px-2 py-1 font-mono text-[11px] transition {{ $isTabActive ? 'bg-surface font-semibold text-primary shadow-2xs ring-1 ring-line' : 'font-medium text-ink-muted hover:text-ink' }}"
                        >
                            {{ $tab['label'] }} ({{ $tab['count'] }})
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

            <div class="max-h-[560px] flex-1 divide-y divide-line overflow-y-auto">
                @forelse ($tickets as $item)
                    @php
                        $isSelected = $activeTicket?->id === $item->id;
                    @endphp
                    <a
                        href="{{ route('dashboard.support.show', ['ticket' => $item, 'filter' => $activeFilter, 'search' => $search !== '' ? $search : null]) }}"
                        class="block px-4 py-3.5 transition {{ $isSelected ? 'bg-primary-soft/80 border-l-4 border-l-primary' : 'hover:bg-surface-muted/50' }}"
                    >
                        <div class="flex items-center justify-between gap-2 font-mono text-[11px]">
                            <span class="font-semibold text-primary">{{ $item->ticket_code }}</span>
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
                            <span>{{ $item->assignee ? 'CS: ' . $item->assignee->name : 'Unassigned' }}</span>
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
                        No support tickets match this filter.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Right 8 Columns: Active Live Chat Room --}}
        <section class="flex flex-col overflow-hidden rounded-2xl border border-line bg-surface lg:col-span-8">
            @if (! $activeTicket)
                <div class="flex min-h-[520px] flex-col items-center justify-center p-8 text-center">
                    <p class="text-base font-semibold text-ink">No ticket selected</p>
                    <p class="mt-1 text-sm text-ink-muted">
                        Select a ticket from the queue on the left.
                        @if ($siteSettings->live_support_enabled)
                            Or open <a href="{{ route('support.index') }}" target="_blank" class="text-primary underline">/support</a> to test creating one.
                        @else
                            Public Live Support is disabled in Site Settings.
                        @endif
                    </p>
                </div>
            @else
                <div
                    data-support-chat
                    data-chat-role="agent"
                    data-ticket-token="{{ $activeTicket->public_token }}"
                    data-last-message-id="{{ $activeTicket->messages->last()?->id ?? 0 }}"
                    data-messages-url="{{ route('dashboard.support.messages', $activeTicket) }}"
                    data-send-url="{{ route('dashboard.support.messages.store', $activeTicket) }}"
                    class="flex flex-1 flex-col"
                >
                    {{-- Ticket Header & Actions --}}
                    <div class="border-b border-line p-5">
                        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2 font-mono text-xs">
                                    <span class="rounded bg-primary-soft px-2 py-0.5 font-semibold text-primary">
                                        {{ $activeTicket->ticket_code }}
                                    </span>
                                    <span class="rounded border border-line bg-surface-subtle px-2 py-0.5 text-ink-muted">
                                        {{ $activeTicket->category }}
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
                                @if ($activeTicket->assigned_to !== $currentUser?->id)
                                    <form method="POST" action="{{ route('dashboard.support.claim', $activeTicket) }}">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="cursor-pointer rounded-lg border border-primary bg-primary px-3 py-1.5 font-mono text-xs font-medium text-white transition hover:bg-primary-hover"
                                        >
                                            Claim Ticket
                                        </button>
                                    </form>
                                @endif

                                @if (in_array($activeTicket->status, [\App\Enums\TicketStatus::Open, \App\Enums\TicketStatus::InProgress, \App\Enums\TicketStatus::WaitingCustomer], true))
                                    <form method="POST" action="{{ route('dashboard.support.resolve', $activeTicket) }}">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="cursor-pointer rounded-lg border border-line bg-surface px-3 py-1.5 font-mono text-xs font-medium text-primary transition hover:border-primary hover:bg-primary-soft"
                                        >
                                            Mark Resolved
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('dashboard.support.reopen', $activeTicket) }}">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="cursor-pointer rounded-lg border border-line bg-surface px-3 py-1.5 font-mono text-xs font-medium text-ink transition hover:bg-surface-muted"
                                        >
                                            Reopen
                                        </button>
                                    </form>
                                @endif

                                <a
                                    href="{{ route('support.show', $activeTicket) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    title="Open customer chat view"
                                    class="rounded-lg border border-line bg-surface-subtle px-2.5 py-1.5 font-mono text-xs text-ink-muted transition hover:text-ink"
                                >
                                    Tampilan Customer &nearr;
                                </a>
                            </div>
                        </div>

                        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-line pt-3 font-mono text-[11px] text-ink-muted">
                            <div class="flex flex-wrap items-center gap-4">
                                <span data-chat-agent>
                                    Assigned: <strong class="text-ink">{{ $activeTicket->assignee?->name ?? 'Unassigned' }}</strong>
                                </span>
                                <span>
                                    FRT: <strong class="text-ink">{{ \App\Models\SupportTicket::formatDuration($activeTicket->firstResponseSeconds()) }}</strong>
                                </span>
                                @if ($activeTicket->rating)
                                    <span class="font-semibold text-primary">
                                        Rating: {{ $activeTicket->rating->score }}/5 &#9733;
                                    </span>
                                @endif
                            </div>
                            <span data-chat-connection class="inline-flex items-center gap-1.5">
                                <span class="h-1.5 w-1.5 rounded-full bg-primary-400"></span>
                                <span>Connecting realtime...</span>
                            </span>
                        </div>
                    </div>

                    {{-- Live Message Stream --}}
                    <div
                        data-chat-messages
                        class="h-[380px] flex-1 space-y-3.5 overflow-y-auto bg-surface-subtle/60 px-5 py-5"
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
                                        <p class="whitespace-pre-line leading-relaxed">{{ $msg->body }}</p>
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
                                        <p class="mt-1 whitespace-pre-line leading-relaxed">{{ $msg->body }}</p>
                                        <p class="mt-1 font-mono text-[10px] text-ink-muted">
                                            {{ $msg->created_at?->format('H:i') }}
                                        </p>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    {{-- CS Reply Composer --}}
                    <div data-chat-composer-wrap class="{{ $activeTicket->isChatOpen() ? '' : 'hidden' }} border-t border-line bg-surface p-4">
                        <form
                            method="POST"
                            action="{{ route('dashboard.support.messages.store', $activeTicket) }}"
                            data-chat-form
                            class="flex items-end gap-2.5"
                        >
                            @csrf
                            <textarea
                                name="body"
                                rows="1"
                                required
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

                    <div data-chat-closed-wrap class="{{ $activeTicket->isChatOpen() ? 'hidden' : '' }} border-t border-line bg-surface px-5 py-3.5 font-mono text-xs text-ink-muted">
                        Ticket closed after customer rating. Click <strong class="text-ink">Reopen</strong> above to resume messaging.
                    </div>
                </div>
            @endif
        </section>
    </div>
</x-layouts.dashboard>
