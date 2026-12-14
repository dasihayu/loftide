@php
    $statusTabs = [
        ['key' => 'all', 'label' => 'Semua', 'count' => $counts['all']],
        ['key' => 'active', 'label' => 'Aktif', 'count' => $counts['active']],
        ['key' => 'inactive', 'label' => 'Nonaktif', 'count' => $counts['inactive']],
    ];
@endphp

<x-layouts.dashboard
    :title="'FAQ - ' . config('app.name', 'Loftide')"
    section="Publikasi"
    heading="FAQ"
    description="Atur daftar pertanyaan yang sering diajukan yang tampil di beranda dan halaman layanan."
    active="faqs"
>
    <x-slot:actions>
        <a
            href="{{ route('faqs.create') }}"
            class="inline-flex items-center gap-2 rounded-lg bg-primary px-3.5 py-2 text-sm font-medium text-primary-foreground transition hover:bg-primary-hover focus:outline-none focus:ring-2 focus:ring-primary/30"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
            </svg>
            <span>FAQ Baru</span>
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

    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        <x-dashboard.kpi-card
            label="Total FAQ"
            :value="str_pad((string) $counts['all'], 2, '0', STR_PAD_LEFT)"
            unit="pertanyaan"
            :subvalue="$counts['active'] . ' aktif · ' . $counts['inactive'] . ' nonaktif'"
            delta="Publikasi"
            deltaTone="neutral"
        >
            <x-slot:icon>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 9.5a2.5 2.5 0 0 1 4.35 1.65c0 1.4-1.85 1.9-1.85 3.1M12 17h.01" />
                </svg>
            </x-slot:icon>
        </x-dashboard.kpi-card>

        <x-dashboard.kpi-card
            label="Tampil di Publik"
            :value="str_pad((string) $counts['active'], 2, '0', STR_PAD_LEFT)"
            unit="aktif"
            subvalue="Tampil sebelum CTA di beranda & layanan"
            delta="Aktif"
            deltaTone="positive"
        >
            <x-slot:icon>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 11 3 3L22 4" />
                </svg>
            </x-slot:icon>
        </x-dashboard.kpi-card>

        <x-dashboard.kpi-card
            label="Disembunyikan"
            :value="str_pad((string) $counts['inactive'], 2, '0', STR_PAD_LEFT)"
            unit="nonaktif"
            subvalue="Tersimpan sebagai draf internal"
            delta="Draf"
            deltaTone="neutral"
        >
            <x-slot:icon>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.58 10.58A2 2 0 0 0 12 14a2 2 0 0 0 1.42-.58M9.88 5.09A10.94 10.94 0 0 1 12 5c5 0 9.27 3.11 11 7.5a11.82 11.82 0 0 1-4.3 5.29M6.53 6.53A11.84 11.84 0 0 0 1 12.5C2.73 16.89 7 20 12 20c1.61 0 3.14-.33 4.53-.92" />
                </svg>
            </x-slot:icon>
        </x-dashboard.kpi-card>
    </div>

    <x-dashboard.panel
        class="mt-6"
        title="Daftar FAQ"
        subtitle="Diurutkan berdasarkan angka urutan terkecil, lalu waktu pembuatan."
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
                            href="{{ route('faqs.index', $tabParams) }}"
                            class="shrink-0 rounded-md px-2.5 py-1 font-mono text-xs transition {{ $isTabActive ? 'bg-surface font-semibold text-primary-800 shadow-2xs ring-1 ring-line' : 'font-medium text-ink-muted hover:text-ink' }}"
                        >
                            {{ $tab['label'] }} ({{ $tab['count'] }})
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('faqs.index') }}" class="flex w-full items-center gap-2 sm:w-auto">
                    @if ($activeStatus !== 'all')
                        <input type="hidden" name="status" value="{{ $activeStatus }}">
                    @endif
                    <div class="relative flex-1 sm:flex-initial">
                        <input
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Cari pertanyaan atau jawaban..."
                            aria-label="Cari FAQ"
                            class="w-full rounded-lg border border-line bg-surface py-1.5 pr-3 pl-8 text-xs text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20 sm:w-64"
                        >
                        <svg class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                        </svg>
                    </div>
                    @if ($search !== '')
                        <a
                            href="{{ route('faqs.index', $activeStatus !== 'all' ? ['status' => $activeStatus] : []) }}"
                            class="font-mono text-xs text-ink-muted hover:text-ink hover:underline"
                        >
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </x-slot:headerActions>

        @if ($faqs->isEmpty())
            <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl border border-line bg-surface-subtle text-primary">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 9.5a2.5 2.5 0 0 1 4.35 1.65c0 1.4-1.85 1.9-1.85 3.1M12 17h.01" />
                    </svg>
                </span>
                <h3 class="mt-4 text-base font-semibold text-ink">
                    {{ $search !== '' || $activeStatus !== 'all' ? 'Tidak ada FAQ yang cocok' : 'Belum ada FAQ' }}
                </h3>
                <p class="mt-1 max-w-sm text-sm text-ink-muted">
                    {{ $search !== '' || $activeStatus !== 'all' ? 'Coba ubah kata kunci pencarian atau filter status.' : 'Tambahkan pertanyaan yang sering ditanyakan klien agar mereka lebih yakin sebelum memesan.' }}
                </p>
                @if ($search === '' && $activeStatus === 'all')
                    <a
                        href="{{ route('faqs.create') }}"
                        class="mt-5 inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition hover:bg-primary-hover"
                    >
                        <span>Tambah FAQ Pertama</span>
                    </a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-line text-left text-sm">
                    <thead class="bg-surface-subtle/70 font-mono text-[11px] uppercase tracking-wider text-ink-muted">
                        <tr>
                            <th scope="col" class="w-20 px-5 py-3 font-medium">Urutan</th>
                            <th scope="col" class="px-5 py-3 font-medium">Pertanyaan &amp; Jawaban</th>
                            <th scope="col" class="w-32 px-5 py-3 font-medium">Status</th>
                            <th scope="col" class="w-48 px-5 py-3 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line bg-surface">
                        @foreach ($faqs as $faq)
                            <tr class="transition hover:bg-surface-subtle/40">
                                <td class="px-5 py-4 align-top font-mono text-xs font-semibold tabular-nums text-ink-muted">
                                    #{{ str_pad((string) $faq->sort_order, 2, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <p class="font-semibold text-ink">{{ $faq->question }}</p>
                                    <p class="mt-1 line-clamp-2 max-w-2xl text-xs leading-relaxed text-ink-muted">
                                        {{ $faq->answer }}
                                    </p>
                                </td>
                                <td class="px-5 py-4 align-top">
                                    <form method="POST" action="{{ route('faqs.toggle-active', $faq) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-md border px-2.5 py-1 font-mono text-[11px] font-medium transition {{ $faq->is_active ? 'border-success/25 bg-success-soft text-success hover:bg-success/15' : 'border-line bg-surface-subtle text-ink-muted hover:text-ink' }}"
                                        >
                                            <span class="h-1.5 w-1.5 rounded-full {{ $faq->is_active ? 'bg-success' : 'bg-line-strong' }}"></span>
                                            <span>{{ $faq->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                        </button>
                                    </form>
                                </td>
                                <td class="px-5 py-4 text-right align-top">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a
                                            href="{{ route('faqs.edit', $faq) }}"
                                            class="rounded-lg border border-line bg-surface px-3 py-1.5 text-xs font-medium text-ink transition hover:border-primary-300 hover:text-primary"
                                        >
                                            Ubah
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('faqs.destroy', $faq) }}"
                                            onsubmit="return confirm('Hapus FAQ ini?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="cursor-pointer rounded-lg border border-line bg-surface px-3 py-1.5 text-xs font-medium text-danger transition hover:border-danger/30 hover:bg-danger-soft"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($faqs->hasPages())
                <div class="border-t border-line px-5 py-4">
                    {{ $faqs->links() }}
                </div>
            @endif
        @endif
    </x-dashboard.panel>
</x-layouts.dashboard>
