@php
    $statusBorder = match ($order->status) {
        \App\Enums\OrderStatus::Deal => 'border-success/20 bg-success-soft',
        \App\Enums\OrderStatus::Batal => 'border-line bg-surface-subtle',
        default => 'border-primary-200 bg-primary-soft',
    };

    $formatSize = static function (int $bytes): string {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1, ',', '.') . ' MB';
        }

        return number_format(max($bytes, 0) / 1024, 0, ',', '.') . ' KB';
    };

    $attachments = $order->attachments ?? collect();
@endphp

<x-layouts.dashboard
    :title="$order->reference_code . ' - Pesanan - ' . config('app.name', 'Loftide')"
    section="Pesanan"
    :heading="$order->reference_code"
    :description="'Pesanan dari ' . $order->name . ' · masuk ' . $order->created_at?->locale('id')->translatedFormat('j F Y, H:i')"
    active="orders"
>
    <x-slot:actions>
        <a
            href="{{ route('orders.index') }}"
            class="inline-flex items-center gap-2 rounded-lg border border-line bg-surface px-3.5 py-2 text-sm font-medium text-ink transition hover:bg-surface-muted"
        >
            <x-icon.arrow direction="left" />
            <span>Kembali ke Pesanan</span>
        </a>
    </x-slot:actions>

    @if (session('status'))
        <div role="status" class="mb-6 flex items-center gap-2.5 rounded-xl border border-primary-200 bg-primary-soft px-4 py-3 text-sm text-primary-900">
            <span class="h-2 w-2 shrink-0 rounded-full bg-success"></span>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Left: brief, attachments, note --}}
        <div class="space-y-6 lg:col-span-8">
            <x-dashboard.panel
                title="Kebutuhan Klien"
                :subtitle="'Paket: ' . $order->packageLabel() . ' · Anggaran: ' . config('packages.budget_ranges.' . $order->budget_range, $order->budget_range)"
            >
                <x-slot:headerActions>
                    <span class="inline-flex items-center gap-1.5 rounded-md border px-2.5 py-1 font-mono text-xs font-medium {{ $statusBorder }} {{ $order->status?->textClass() ?? 'text-ink-muted' }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $order->status?->dotClass() ?? 'bg-line-strong' }}"></span>
                        {{ $order->statusLabel() }}
                    </span>
                </x-slot:headerActions>

                <p class="font-mono text-[11px] font-semibold uppercase tracking-[0.12em] text-ink-muted">
                    Yang ingin dicapai
                </p>
                <div class="mt-2 whitespace-pre-line text-sm leading-relaxed text-ink">{{ $order->goal }}</div>

                <dl class="mt-5 grid grid-cols-1 gap-3 border-t border-line pt-4 text-sm sm:grid-cols-2">
                    <div class="flex items-center justify-between gap-3 rounded-lg bg-surface-subtle px-3 py-2.5">
                        <dt class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Target selesai</dt>
                        <dd class="font-mono text-xs font-medium text-ink">
                            {{ $order->target_date?->locale('id')->translatedFormat('j F Y') ?? 'Belum ditentukan' }}
                        </dd>
                    </div>
                    <div class="flex items-center justify-between gap-3 rounded-lg bg-surface-subtle px-3 py-2.5">
                        <dt class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Sumber</dt>
                        <dd class="font-mono text-xs font-medium text-ink">{{ $order->source ?: 'website' }}</dd>
                    </div>
                </dl>

                @if ($order->utm_source || $order->utm_medium || $order->utm_campaign)
                    <p class="mt-3 font-mono text-[11px] text-ink-muted">
                        UTM:
                        <span class="text-ink">{{ $order->utm_source ?: '—' }}</span> /
                        <span class="text-ink">{{ $order->utm_medium ?: '—' }}</span> /
                        <span class="text-ink">{{ $order->utm_campaign ?: '—' }}</span>
                    </p>
                @endif
            </x-dashboard.panel>

            <x-dashboard.panel
                title="Lampiran"
                :subtitle="$attachments->isEmpty() ? 'Klien tidak mengirim lampiran.' : $attachments->count() . ' file dari klien, disimpan privat.'"
            >
                @if ($attachments->isEmpty())
                    <p class="text-sm text-ink-muted">Tidak ada lampiran pada pesanan ini.</p>
                @else
                    <ul class="space-y-2.5">
                        @foreach ($attachments as $attachment)
                            <li class="flex flex-col gap-2 rounded-xl border border-line bg-surface-subtle px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                                <div class="flex min-w-0 items-start gap-3">
                                    <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-line bg-surface text-primary">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 11.5-8.5 8.5a5 5 0 0 1-7-7L14 4.5a3.5 3.5 0 0 1 5 5L10.5 18a2 2 0 0 1-3-3l8-8" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-medium text-ink">{{ $attachment->original_name }}</p>
                                        <p class="mt-0.5 font-mono text-[11px] text-ink-muted">
                                            {{ $attachment->mime_type ?: 'file' }} &middot; {{ $formatSize((int) $attachment->size) }}
                                        </p>
                                    </div>
                                </div>

                                <a
                                    href="{{ route('orders.attachment', [$order, $attachment]) }}"
                                    class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-line bg-surface px-2.5 py-1.5 font-mono text-xs font-medium text-primary transition hover:border-primary-300 hover:bg-primary-soft"
                                >
                                    <span>Unduh</span>
                                    <x-icon.arrow direction="down" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-dashboard.panel>

            <form method="POST" action="{{ route('orders.note', $order) }}">
                @csrf
                @method('PATCH')
                <x-dashboard.panel
                    title="Catatan Internal"
                    subtitle="Hanya terlihat oleh tim. Tidak ditampilkan di halaman status klien."
                >
                    <label for="internal_note" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                        Catatan
                    </label>
                    <textarea
                        id="internal_note"
                        name="internal_note"
                        rows="5"
                        placeholder="Hasil telepon, kesepakatan harga, atau hal yang perlu diingat tim..."
                        class="mt-1.5 block w-full resize-y rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm leading-relaxed text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >{{ old('internal_note', $order->internal_note) }}</textarea>
                    @error('internal_note')
                        <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                    @enderror

                    <x-slot:footer>
                        <div class="flex items-center justify-between gap-3">
                            <span class="font-mono text-xs text-ink-muted">
                                {{ $order->updated_at?->locale('id')->diffForHumans() }}
                            </span>
                            <button
                                type="submit"
                                class="inline-flex cursor-pointer items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition hover:bg-primary-hover focus:outline-none focus:ring-2 focus:ring-primary/30"
                            >
                                Simpan Catatan
                            </button>
                        </div>
                    </x-slot:footer>
                </x-dashboard.panel>
            </form>
        </div>

        {{-- Right: profile, pipeline, ticket --}}
        <div class="space-y-6 lg:col-span-4">
            <x-dashboard.panel
                title="Profil Klien"
                subtitle="Kontak yang bisa dihubungi untuk menindaklanjuti pesanan."
            >
                <dl class="space-y-3.5 text-sm">
                    <div class="flex items-start justify-between gap-3 border-b border-line pb-3">
                        <dt class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Nama</dt>
                        <dd class="text-right font-medium text-ink">{{ $order->name }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 border-b border-line pb-3">
                        <dt class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Email</dt>
                        <dd class="min-w-0 truncate text-right font-mono text-xs">
                            <a href="mailto:{{ $order->email }}" class="text-primary hover:underline">{{ $order->email }}</a>
                        </dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 border-b border-line pb-3">
                        <dt class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">WhatsApp</dt>
                        <dd class="text-right font-mono text-xs text-ink">
                            {{ $order->whatsapp ?: '—' }}
                        </dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 border-b border-line pb-3">
                        <dt class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Paket</dt>
                        <dd class="text-right font-medium text-ink">{{ $order->packageLabel() }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Masuk</dt>
                        <dd class="text-right font-mono text-xs tabular-nums text-ink-muted">
                            {{ $order->created_at?->format('Y-m-d H:i') }}
                        </dd>
                    </div>
                </dl>

                <div class="mt-4 flex flex-wrap gap-2 border-t border-line pt-4">
                    <a
                        href="mailto:{{ $order->email }}?subject={{ rawurlencode('Pesanan ' . $order->reference_code) }}"
                        class="inline-flex items-center rounded-lg border border-line bg-surface px-2.5 py-1.5 font-mono text-xs font-medium text-ink transition hover:bg-surface-muted"
                    >
                        Kirim Email
                    </a>
                    @if ($order->whatsapp)
                        <a
                            href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->whatsapp) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1 rounded-lg border border-line bg-surface px-2.5 py-1.5 font-mono text-xs font-medium text-primary transition hover:border-primary-300 hover:bg-primary-soft"
                        >
                            <span>WhatsApp</span>
                            <x-icon.arrow direction="up-right" />
                        </a>
                    @endif
                </div>
            </x-dashboard.panel>

            <x-dashboard.panel
                title="Pipeline Pesanan"
                subtitle="Ubah status setelah klien dihubungi atau penawaran dikirim."
            >
                <form method="POST" action="{{ route('orders.status', $order) }}" class="space-y-3">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="status" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Status
                        </label>
                        <select
                            id="status"
                            name="status"
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                            @foreach ($statusOptions as $statusValue => $statusLabel)
                                <option value="{{ $statusValue }}" @selected($order->status?->value === $statusValue)>{{ $statusLabel }}</option>
                            @endforeach
                        </select>
                        @error('status')
                            <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition hover:bg-primary-hover focus:outline-none focus:ring-2 focus:ring-primary/30"
                    >
                        Perbarui Status
                    </button>
                </form>

                <p class="mt-3 flex flex-wrap items-center gap-1 border-t border-line pt-3 font-mono text-[11px] text-ink-muted">
                    <span>Alur: Baru</span>
                    <x-icon.arrow />
                    <span>Dihubungi</span>
                    <x-icon.arrow />
                    <span>Penawaran Dikirim</span>
                    <x-icon.arrow />
                    <span>Deal / Batal.</span>
                </p>
            </x-dashboard.panel>

            <x-dashboard.panel
                title="Tiket Support"
                subtitle="Buat tiket dari pesanan ini agar percakapan lanjutan tercatat di satu tempat."
            >
                <form method="POST" action="{{ route('orders.ticket', $order) }}">
                    @csrf
                    <p class="text-sm leading-relaxed text-ink-muted">
                        Nama, email, nomor telepon, paket, dan subjek akan diisi otomatis dari pesanan ini.
                    </p>
                    <button
                        type="submit"
                        class="mt-3 inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg border border-line bg-surface px-4 py-2 text-sm font-medium text-ink transition hover:border-primary-300 hover:bg-primary-soft hover:text-primary-800 focus:outline-none focus:ring-2 focus:ring-primary/20"
                    >
                        Buat Tiket Support
                    </button>
                </form>
            </x-dashboard.panel>
        </div>
    </div>
</x-layouts.dashboard>
