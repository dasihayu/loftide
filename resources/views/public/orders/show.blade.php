@php
    $statusBorder = match ($order->status) {
        \App\Enums\OrderStatus::Deal => 'border-success/20 bg-success-soft',
        \App\Enums\OrderStatus::Batal => 'border-line bg-surface-subtle',
        default => 'border-primary-200 bg-primary-soft',
    };
@endphp

<x-layouts.public
    :title="'Status Pesanan ' . $order->reference_code . ' — ' . $siteSettings->site_name"
    metaDescription="Pantau status pesanan Loftide dengan kode referensi Anda."
>
    <section class="border-b border-line bg-surface">
        <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="font-mono text-xs font-medium uppercase tracking-[0.14em] text-primary-600">
                    Status Pesanan
                </p>
                <a
                    href="{{ route('public.services.index') }}"
                    class="font-mono text-xs font-medium text-ink-muted transition hover:text-primary"
                >
                    Lihat paket layanan &rarr;
                </a>
            </div>

            <h1 class="mt-3 text-2xl font-semibold tracking-[-0.02em] text-ink sm:text-4xl">
                Pesanan Anda sudah tercatat.
            </h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-ink-muted sm:text-base">
                Simpan tautan halaman ini. Anda bisa membukanya lagi kapan saja untuk melihat status terbaru tanpa perlu akun.
            </p>

            <div class="mt-6 flex flex-col gap-3 rounded-2xl border border-line bg-surface-subtle px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-ink-muted">
                        Kode referensi
                    </p>
                    <p class="mt-1 font-mono text-xl font-bold tracking-tight text-ink">
                        {{ $order->reference_code }}
                    </p>
                </div>
                <span class="inline-flex w-fit items-center gap-1.5 rounded-md border px-2.5 py-1 font-mono text-xs font-medium {{ $statusBorder }} {{ $order->status?->textClass() ?? 'text-ink-muted' }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $order->status?->dotClass() ?? 'bg-line-strong' }}"></span>
                    {{ $order->statusLabel() }}
                </span>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-3xl px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">
        <div class="space-y-5">
            <div class="rounded-2xl border border-line bg-surface p-5 sm:p-6">
                <div class="flex items-start gap-3">
                    <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $order->status?->dotClass() ?? 'bg-line-strong' }}" aria-hidden="true"></span>
                    <div>
                        <h2 class="text-base font-semibold tracking-tight text-ink">
                            Status saat ini: {{ $order->statusLabel() }}
                        </h2>
                        <p class="mt-1 text-sm leading-relaxed text-ink-muted">
                            {{ $order->statusDescription() }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-line bg-surface">
                <div class="border-b border-line px-5 py-4 sm:px-6">
                    <h2 class="text-base font-semibold tracking-tight text-ink">
                        Ringkasan pesanan
                    </h2>
                </div>
                <dl class="divide-y divide-line text-sm">
                    <div class="flex flex-col gap-1 px-5 py-3.5 sm:flex-row sm:items-start sm:justify-between sm:gap-6 sm:px-6">
                        <dt class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Paket</dt>
                        <dd class="font-medium text-ink sm:text-right">{{ $order->packageLabel() }}</dd>
                    </div>
                    <div class="flex flex-col gap-1 px-5 py-3.5 sm:flex-row sm:items-start sm:justify-between sm:gap-6 sm:px-6">
                        <dt class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Yang ingin dicapai</dt>
                        <dd class="max-w-lg whitespace-pre-line leading-relaxed text-ink sm:text-right">{{ $order->goal }}</dd>
                    </div>
                    <div class="flex flex-col gap-1 px-5 py-3.5 sm:flex-row sm:items-start sm:justify-between sm:gap-6 sm:px-6">
                        <dt class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Perkiraan anggaran</dt>
                        <dd class="text-ink sm:text-right">{{ config('packages.budget_ranges.' . $order->budget_range, $order->budget_range) }}</dd>
                    </div>
                    <div class="flex flex-col gap-1 px-5 py-3.5 sm:flex-row sm:items-start sm:justify-between sm:gap-6 sm:px-6">
                        <dt class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Target selesai</dt>
                        <dd class="font-mono text-xs text-ink sm:text-right">
                            {{ $order->target_date?->locale('id')->translatedFormat('j F Y') ?? 'Belum ditentukan' }}
                        </dd>
                    </div>
                    <div class="flex flex-col gap-1 px-5 py-3.5 sm:flex-row sm:items-start sm:justify-between sm:gap-6 sm:px-6">
                        <dt class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Dikirim pada</dt>
                        <dd class="font-mono text-xs text-ink sm:text-right">
                            {{ $order->created_at?->locale('id')->translatedFormat('j F Y, H:i') }}
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-2xl border border-line bg-surface">
                <div class="border-b border-line px-5 py-4 sm:px-6">
                    <h2 class="text-base font-semibold tracking-tight text-ink">
                        Kontak
                    </h2>
                </div>
                <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2 sm:p-6">
                    <div>
                        <p class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Nama</p>
                        <p class="mt-1 text-sm font-medium text-ink">{{ $order->name }}</p>
                    </div>
                    <div>
                        <p class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Email</p>
                        <p class="mt-1 truncate font-mono text-sm text-ink">{{ $order->email }}</p>
                    </div>
                    <div>
                        <p class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">WhatsApp</p>
                        <p class="mt-1 font-mono text-sm text-ink">{{ $order->whatsapp ?: 'Tidak diisi' }}</p>
                    </div>
                    <div>
                        <p class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Kontak Loftide</p>
                        <p class="mt-1 truncate font-mono text-sm">
                            <a href="mailto:{{ $siteSettings->contact_email }}" class="text-primary hover:underline">{{ $siteSettings->contact_email }}</a>
                        </p>
                    </div>
                </div>
            </div>

            @php
                $whatsappDigits = $siteSettings->whatsapp_enabled
                    ? preg_replace('/\D+/', '', (string) $siteSettings->whatsapp_number)
                    : null;
                $orderWhatsappUrl = $whatsappDigits
                    ? 'https://wa.me/'.$whatsappDigits.'?text='.rawurlencode("Halo tim Loftide, saya ingin menanyakan pesanan {$order->reference_code}.")
                    : null;
            @endphp

            <div class="rounded-2xl border border-line bg-surface-subtle px-5 py-4 text-sm text-ink-muted">
                Ada pertanyaan tentang pesanan ini? Sebutkan kode
                <span class="font-mono font-semibold text-ink">{{ $order->reference_code }}</span>
                @if ($siteSettings->live_support_enabled)
                    saat menghubungi <a href="{{ route('support.index') }}" class="font-medium text-primary hover:underline">Live Support</a>
                    agar tim langsung menemukan datanya.
                @elseif ($orderWhatsappUrl)
                    saat menghubungi kami lewat <a href="{{ $orderWhatsappUrl }}" target="_blank" rel="noopener noreferrer" class="font-medium text-primary hover:underline">WhatsApp</a> atau email agar tim langsung menemukan datanya.
                @else
                    saat menghubungi tim kami melalui email.
                @endif
            </div>
        </div>
    </section>
</x-layouts.public>
