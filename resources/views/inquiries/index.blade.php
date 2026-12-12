@php
    $statusTabs = [
        ['key' => 'all', 'label' => 'Semua', 'count' => $counts['all']],
        ['key' => 'unread', 'label' => 'Belum dibaca', 'count' => $counts['unread']],
        ['key' => 'read', 'label' => 'Sudah dibaca', 'count' => $counts['read']],
        ['key' => 'replied', 'label' => 'Replied', 'count' => $counts['replied']],
        ['key' => 'archived', 'label' => 'Diarsipkan', 'count' => $counts['archived']],
    ];
@endphp

<x-layouts.dashboard
    :title="'Inbox & Leads - ' . config('app.name', 'Loftide')"
    section="Communication"
    heading="Inbox & Leads"
    description="Review incoming client inquiries from loftide.com and reply directly via email."
    active="inbox"
>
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

    {{-- Top 3-Column KPI Strip --}}
    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <x-dashboard.kpi-card
            label="Pertanyaan Belum Dibaca"
            :value="str_pad((string) $counts['unread'], 2, '0', STR_PAD_LEFT)"
            unit="waiting"
            subvalue="Requires first response"
            :delta="$counts['unread'] > 0 ? 'Needs reply' : 'Inbox clear'"
            :deltaTone="$counts['unread'] > 0 ? 'danger' : 'positive'"
        >
            <x-slot:icon>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13V6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v7m-18 0 2.5 6a1.5 1.5 0 0 0 1.4.9h10.2a1.5 1.5 0 0 0 1.4-.9L21 13m-18 0h5.5l1.5 2.5h4L15.5 13H21" />
                </svg>
            </x-slot:icon>
        </x-dashboard.kpi-card>

        <x-dashboard.kpi-card
            label="Total Client Leads"
            :value="str_pad((string) $counts['all'], 2, '0', STR_PAD_LEFT)"
            unit="threads"
            :subvalue="$counts['read'] . ' read · ' . $counts['archived'] . ' archived'"
            delta="Inbox"
            deltaTone="neutral"
        >
            <x-slot:icon>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="14" rx="2" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4 7 8 6 8-6" />
                </svg>
            </x-slot:icon>
        </x-dashboard.kpi-card>

        <x-dashboard.kpi-card
            label="Replied Threads"
            :value="str_pad((string) $counts['replied'], 2, '0', STR_PAD_LEFT)"
            unit="sent"
            subvalue="Responded via Laravel Mail"
            delta="Tracked"
            deltaTone="positive"
        >
            <x-slot:icon>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M22 2 11 13M22 2l-7 20-4-9-9-4 20-7Z" />
                </svg>
            </x-slot:icon>
        </x-dashboard.kpi-card>
    </div>

    {{-- Inquiries Table Panel --}}
    <x-dashboard.panel
        class="mt-6"
        title="Pertanyaan Klien"
        subtitle="Click any thread to inspect full details and send a direct email reply."
        :flush="true"
    >
        <x-slot:headerActions>
            <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:flex-wrap sm:items-center">
                <div class="inline-flex max-w-full overflow-x-auto rounded-lg border border-line bg-surface-subtle p-0.5">
                    @foreach ($statusTabs as $tab)
                        @php
                            $isTabActive = $activeStatus === $tab['key'];
                            $tabParams = array_filter([
                                'status' => $tab['key'] === 'all' ? null : $tab['key'],
                                'search' => $search !== '' ? $search : null,
                            ]);
                        @endphp
                        <a
                            href="{{ route('inquiries.index', $tabParams) }}"
                            class="shrink-0 rounded-md px-2.5 py-1 font-mono text-xs transition {{ $isTabActive ? 'bg-surface font-semibold text-primary-800 shadow-2xs ring-1 ring-line' : 'font-medium text-ink-muted hover:text-ink' }}"
                        >
                            {{ $tab['label'] }} ({{ $tab['count'] }})
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('inquiries.index') }}" class="flex w-full items-center gap-2 sm:w-auto">
                    @if ($activeStatus !== 'all')
                        <input type="hidden" name="status" value="{{ $activeStatus }}">
                    @endif
                    <div class="relative flex-1 sm:flex-initial">
                        <input
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Cari nama, perusahaan, subjek..."
                            aria-label="Cari pertanyaan"
                            class="w-full rounded-lg border border-line bg-surface py-1.5 pr-3 pl-8 text-xs text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20 sm:w-64"
                        >
                        <svg class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                        </svg>
                    </div>
                    @if ($search !== '')
                        <a
                            href="{{ route('inquiries.index', $activeStatus !== 'all' ? ['status' => $activeStatus] : []) }}"
                            class="font-mono text-xs text-ink-muted hover:text-ink hover:underline"
                        >
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </x-slot:headerActions>

        @if ($inquiries->isEmpty())
            <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl border border-line bg-surface-subtle text-primary">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13V6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v7m-18 0 2.5 6a1.5 1.5 0 0 0 1.4.9h10.2a1.5 1.5 0 0 0 1.4-.9L21 13m-18 0h5.5l1.5 2.5h4L15.5 13H21" />
                    </svg>
                </span>
                <h3 class="mt-4 text-base font-semibold text-ink">
                    {{ $search !== '' || $activeStatus !== 'all' ? 'Tidak ada pertanyaan yang cocok' : 'Inbox kosong' }}
                </h3>
                <p class="mt-1 max-w-sm text-sm text-ink-muted">
                    {{ $search !== '' || $activeStatus !== 'all' ? 'Coba ubah kata kunci pencarian atau ganti filter status.' : 'Pertanyaan klien dari halaman utama Loftide akan muncul di sini.' }}
                </p>
                @if ($search !== '' || $activeStatus !== 'all')
                    <a
                        href="{{ route('inquiries.index') }}"
                        class="mt-5 rounded-lg border border-line bg-surface px-3.5 py-2 text-sm font-medium text-ink transition hover:bg-surface-muted"
                    >
                        Clear filters
                    </a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-line bg-surface-subtle/70 font-mono text-[11px] font-semibold uppercase tracking-[0.08em] text-ink-muted">
                            <th class="px-5 py-3">Lead</th>
                            <th class="px-4 py-3">Subject &amp; Message</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Received</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($inquiries as $inquiry)
                            @php
                                $isUnread = $inquiry->status === \App\Enums\InquiryStatus::Unread;
                            @endphp
                            <tr class="border-b border-line transition last:border-b-0 hover:bg-surface-muted/55 {{ $isUnread ? 'bg-primary-soft/35' : '' }}">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-start gap-2.5">
                                        @if ($isUnread)
                                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-danger" title="Unread"></span>
                                        @endif
                                        <div class="min-w-0">
                                            <a
                                                href="{{ route('inquiries.show', $inquiry) }}"
                                                class="block truncate {{ $isUnread ? 'font-semibold text-ink' : 'font-medium text-ink' }} transition hover:text-primary"
                                            >
                                                {{ $inquiry->name }}
                                            </a>
                                            <p class="mt-0.5 truncate font-mono text-xs text-ink-muted">
                                                {{ $inquiry->company ?: $inquiry->email }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="max-w-md px-4 py-3.5">
                                    <a
                                        href="{{ route('inquiries.show', $inquiry) }}"
                                        class="block truncate {{ $isUnread ? 'font-semibold text-ink' : 'font-medium text-ink' }} transition hover:text-primary"
                                    >
                                        {{ $inquiry->subject }}
                                    </a>
                                    <p class="mt-0.5 truncate text-xs text-ink-muted">
                                        {{ \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', $inquiry->message) ?? '', 110) }}
                                    </p>
                                </td>

                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 font-mono text-xs font-medium {{ $inquiry->status->textClass() }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $inquiry->status->dotClass() }}"></span>
                                        {{ $inquiry->status->label() }}
                                    </span>
                                </td>

                                <td class="px-4 py-3.5 text-right font-mono text-xs tabular-nums text-ink-muted">
                                    {{ $inquiry->created_at?->diffForHumans() }}
                                </td>

                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a
                                            href="{{ route('inquiries.show', $inquiry) }}"
                                            class="inline-flex items-center rounded-lg border border-line bg-surface px-2.5 py-1.5 font-mono text-xs font-medium text-ink transition hover:border-primary-300 hover:bg-primary-soft hover:text-primary-800"
                                        >
                                            Open
                                        </a>

                                        @if ($inquiry->status !== \App\Enums\InquiryStatus::Archived)
                                            <form method="POST" action="{{ route('inquiries.status', $inquiry) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="{{ \App\Enums\InquiryStatus::Archived->value }}">
                                                <button
                                                    type="submit"
                                                    class="inline-flex cursor-pointer items-center rounded-lg border border-line bg-surface px-2.5 py-1.5 font-mono text-xs font-medium text-ink-muted transition hover:border-line-strong hover:text-ink"
                                                >
                                                    Archive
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
                                                class="inline-flex cursor-pointer items-center rounded-lg border border-line bg-surface px-2.5 py-1.5 font-mono text-xs font-medium text-ink-muted transition hover:border-danger/30 hover:bg-danger-soft hover:text-danger"
                                            >
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($inquiries->hasPages())
                <x-slot:footer>
                    {{ $inquiries->links() }}
                </x-slot:footer>
            @endif
        @endif
    </x-dashboard.panel>
</x-layouts.dashboard>
