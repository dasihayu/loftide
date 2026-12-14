@php
    $activePackage = (string) data_get($filters, 'package', 'all');
    $activeStatus = (string) data_get($filters, 'status', 'all');
    $search = (string) data_get($filters, 'search', '');

    $countNew = (int) (data_get($counts, 'baru') ?? 0);
    $countDeal = (int) (data_get($counts, 'deal') ?? 0);
    $countCanceled = (int) (data_get($counts, 'batal') ?? 0);
    $countAll = (int) (data_get($counts, 'all') ?? $orders->total());
    $conversion = $countAll > 0 ? round($countDeal / $countAll * 100, 1) : 0;

    $hasFilter = ($activePackage !== 'all' && $activePackage !== '')
        || ($activeStatus !== 'all' && $activeStatus !== '')
        || $search !== '';
@endphp

<x-layouts.dashboard
    :title="'Pesanan - ' . config('app.name', 'Loftide')"
    section="Penjualan"
    heading="Pesanan"
    description="Pesanan masuk dari halaman /layanan dan form /pesanan."
    active="orders"
>
    <x-slot:actions>
        <a
            href="{{ route('orders.export', request()->query()) }}"
            class="inline-flex items-center gap-2 rounded-lg border border-line bg-surface px-3.5 py-2 text-sm font-medium text-ink transition hover:bg-surface-muted"
        >
            <svg class="h-4 w-4 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" />
            </svg>
            <span>Ekspor CSV</span>
        </a>
    </x-slot:actions>

    @if (session('status'))
        <div role="status" class="mb-6 flex items-center gap-2.5 rounded-xl border border-primary-200 bg-primary-soft px-4 py-3 text-sm text-primary-900">
            <span class="h-2 w-2 shrink-0 rounded-full bg-success"></span>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- KPI Strip --}}
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <x-dashboard.kpi-card
            label="Pesanan Baru"
            :value="str_pad((string) $countNew, 2, '0', STR_PAD_LEFT)"
            unit="baru"
            :subvalue="$countNew > 0 ? 'Perlu dihubungi' : 'Tidak ada antrean'"
            :delta="$countNew > 0 ? 'Follow up' : 'Clear'"
            :deltaTone="$countNew > 0 ? 'danger' : 'positive'"
        >
            <x-slot:icon>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 4h8a2 2 0 0 1 2 2v14l-6-3-6 3V6a2 2 0 0 1 2-2Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 8h6M9 12h4" />
                </svg>
            </x-slot:icon>
        </x-dashboard.kpi-card>

        <x-dashboard.kpi-card
            label="Total Pesanan"
            :value="str_pad((string) $countAll, 2, '0', STR_PAD_LEFT)"
            unit="pesanan"
            :subvalue="$countCanceled . ' dibatalkan'"
            delta="Pipeline"
            deltaTone="neutral"
        >
            <x-slot:icon>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 19h16M7 15v-4M12 15V7M17 15v-6" />
                </svg>
            </x-slot:icon>
        </x-dashboard.kpi-card>

        <x-dashboard.kpi-card
            label="Deal"
            :value="str_pad((string) $countDeal, 2, '0', STR_PAD_LEFT)"
            unit="deal"
            subvalue="Pesanan disepakati"
            :delta="$countDeal > 0 ? 'Closed won' : 'Belum ada'"
            :deltaTone="$countDeal > 0 ? 'positive' : 'neutral'"
        >
            <x-slot:icon>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                </svg>
            </x-slot:icon>
        </x-dashboard.kpi-card>

        <x-dashboard.kpi-card
            label="Konversi Kasar"
            :value="number_format($conversion, 1, ',', '.') . '%'"
            unit="deal"
            subvalue="Deal dibanding total pesanan"
            delta="Estimasi"
            deltaTone="neutral"
        >
            <x-slot:icon>
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 17 10 11l4 4 6-7" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 8h5v5" />
                </svg>
            </x-slot:icon>
        </x-dashboard.kpi-card>
    </div>

    {{-- Order List --}}
    <x-dashboard.panel
        class="mt-6"
        title="Daftar Pesanan"
        subtitle="Klik satu baris untuk melihat detail, lampiran, dan catatan internal."
        :flush="true"
    >
        <x-slot:headerActions>
            <form method="GET" action="{{ route('orders.index') }}" class="flex w-full flex-col gap-2.5 sm:w-auto sm:flex-row sm:flex-wrap sm:items-center">
                <div class="relative">
                    <input
                        type="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari kode, nama, email..."
                        aria-label="Cari pesanan"
                        class="w-full rounded-lg border border-line bg-surface py-1.5 pr-3 pl-8 text-xs text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20 sm:w-56"
                    >
                    <svg class="pointer-events-none absolute top-1/2 left-2.5 h-3.5 w-3.5 -translate-y-1/2 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                    </svg>
                </div>

                <select
                    name="package"
                    aria-label="Filter paket"
                    class="rounded-lg border border-line bg-surface px-2.5 py-1.5 text-xs text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                >
                    <option value="all">Semua paket</option>
                    @foreach ($packageOptions as $packageValue => $packageLabel)
                        <option value="{{ $packageValue }}" @selected($activePackage === $packageValue)>{{ $packageLabel }}</option>
                    @endforeach
                </select>

                <select
                    name="status"
                    aria-label="Filter status"
                    class="rounded-lg border border-line bg-surface px-2.5 py-1.5 text-xs text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                >
                    <option value="all">Semua status</option>
                    @foreach ($statusOptions as $statusValue => $statusLabel)
                        <option value="{{ $statusValue }}" @selected($activeStatus === $statusValue)>{{ $statusLabel }}</option>
                    @endforeach
                </select>

                <button
                    type="submit"
                    class="cursor-pointer rounded-lg border border-line bg-surface px-3 py-1.5 font-mono text-xs font-medium text-ink transition hover:bg-surface-muted"
                >
                    Terapkan
                </button>

                @if ($hasFilter)
                    <a href="{{ route('orders.index') }}" class="font-mono text-xs text-ink-muted hover:text-ink hover:underline">
                        Reset
                    </a>
                @endif
            </form>
        </x-slot:headerActions>

        @if ($orders->isEmpty())
            <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl border border-line bg-surface-subtle text-primary">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 4h8a2 2 0 0 1 2 2v14l-6-3-6 3V6a2 2 0 0 1 2-2Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 8h6M9 12h4" />
                    </svg>
                </span>
                <h3 class="mt-4 text-base font-semibold text-ink">
                    {{ $hasFilter ? 'Tidak ada pesanan yang cocok' : 'Belum ada pesanan' }}
                </h3>
                <p class="mt-1 max-w-sm text-sm text-ink-muted">
                    {{ $hasFilter ? 'Coba ubah kata kunci, paket, atau status.' : 'Pesanan dari halaman /layanan akan muncul di sini otomatis.' }}
                </p>
                @if ($hasFilter)
                    <a
                        href="{{ route('orders.index') }}"
                        class="mt-5 rounded-lg border border-line bg-surface px-3.5 py-2 text-sm font-medium text-ink transition hover:bg-surface-muted"
                    >
                        Hapus filter
                    </a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[880px] border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-line bg-surface-subtle/70 font-mono text-[11px] font-semibold uppercase tracking-[0.08em] text-ink-muted">
                            <th class="px-5 py-3">Kode</th>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Paket</th>
                            <th class="px-4 py-3">Anggaran</th>
                            <th class="px-4 py-3">Target</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Masuk</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr class="border-b border-line transition last:border-b-0 hover:bg-surface-muted/55 {{ $order->status === \App\Enums\OrderStatus::Baru ? 'bg-primary-soft/35' : '' }}">
                                <td class="px-5 py-3.5">
                                    <a href="{{ route('orders.show', $order) }}" class="font-mono text-xs font-semibold text-primary transition hover:underline">
                                        {{ $order->reference_code }}
                                    </a>
                                </td>
                                <td class="px-4 py-3.5">
                                    <a href="{{ route('orders.show', $order) }}" class="block truncate font-medium text-ink transition hover:text-primary">
                                        {{ $order->name }}
                                    </a>
                                    <p class="mt-0.5 truncate font-mono text-xs text-ink-muted">{{ $order->email }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex rounded-md border border-line bg-surface-subtle px-2 py-0.5 font-mono text-[11px] text-ink">
                                        {{ $order->packageLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 font-mono text-xs text-ink-muted">
                                    {{ config('packages.budget_ranges.' . $order->budget_range, $order->budget_range) }}
                                </td>
                                <td class="px-4 py-3.5 font-mono text-xs text-ink-muted">
                                    {{ $order->target_date?->locale('id')->translatedFormat('j M Y') ?? '—' }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 font-mono text-xs font-medium {{ $order->status?->textClass() ?? 'text-ink-muted' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $order->status?->dotClass() ?? 'bg-line-strong' }}"></span>
                                        {{ $order->statusLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-right font-mono text-xs tabular-nums text-ink-muted">
                                    {{ $order->created_at?->diffForHumans() }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <x-slot:footer>
                    {{ $orders->links() }}
                </x-slot:footer>
            @endif
        @endif
    </x-dashboard.panel>
</x-layouts.dashboard>
