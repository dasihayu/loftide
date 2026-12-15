@php
    $statusBorder = match ($order->status) {
        \App\Enums\OrderStatus::Deal => 'border-success/20 bg-success-soft',
        \App\Enums\OrderStatus::Batal => 'border-line bg-surface-subtle',
        default => 'border-primary-200 bg-primary-soft',
    };
    $publicBadgeTextClass = $order->status?->publicTextClass() ?? 'text-ink-muted';
    $publicDotClass = $order->status?->publicDotClass() ?? 'bg-line-strong';
    $orderStatusUrl = route('public.orders.show', $order);
    $orderWhatsappUrl = $siteSettings->whatsappUrl(
        "Halo tim Loftide, saya {$order->name} baru mengirim pesanan {$order->reference_code} untuk paket {$order->packageLabel()}. Mohon dibantu proses ya."
    );
    $pipelineSteps = [
        \App\Enums\OrderStatus::Baru,
        \App\Enums\OrderStatus::Dihubungi,
        \App\Enums\OrderStatus::PenawaranDikirim,
        \App\Enums\OrderStatus::Deal,
    ];
    $currentStepIndex = array_search($order->status, $pipelineSteps, true);
@endphp

<x-layouts.public
    :title="'Status Pesanan ' . $order->reference_code . ' — ' . $siteSettings->site_name"
    metaDescription="Pantau status pesanan Loftide dengan kode referensi Anda."
>
    <section class="border-b border-line bg-surface">
        <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
            <div class="flex justify-end">
                <a
                    href="{{ route('public.services.index') }}"
                    class="inline-flex items-center gap-1.5 font-mono text-xs font-medium text-ink-muted transition hover:text-primary"
                >
                    <span>Lihat paket layanan</span>
                    <x-icon.arrow />
                </a>
            </div>

            @if (session('status'))
                <div
                    role="status"
                    class="mt-5 rounded-xl border border-primary-200 bg-primary-soft px-4 py-3 text-sm text-primary-900"
                >
                    <div class="flex items-start gap-2.5">
                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-success"></span>
                        <span>
                            {{ session('status') }} Salinan tautan juga dikirim ke <strong class="font-mono font-medium">{{ $order->email }}</strong>.
                        </span>
                    </div>
                </div>
            @endif

            <h1 class="mt-4 text-2xl font-semibold tracking-[-0.02em] text-ink sm:text-4xl">
                Pesanan Anda sudah tercatat.
            </h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-ink-muted sm:text-base">
                Simpan tautan halaman ini atau cek email konfirmasi Anda. Anda bisa membukanya lagi kapan saja untuk memantau status terbaru tanpa perlu akun.
            </p>

            <div class="mt-6 flex flex-col gap-4 rounded-2xl border border-line bg-surface-subtle px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-ink-muted">
                        Kode referensi
                    </p>
                    <div class="mt-1 flex flex-wrap items-center gap-2.5">
                        <p class="font-mono text-xl font-bold tracking-tight text-ink">
                            {{ $order->reference_code }}
                        </p>
                        <span class="inline-flex w-fit items-center gap-1.5 rounded-md border px-2.5 py-1 font-mono text-xs font-medium {{ $statusBorder }} {{ $publicBadgeTextClass }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $publicDotClass }}"></span>
                            {{ $order->statusLabel() }}
                        </span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        data-copy-text="{{ $order->reference_code }}"
                        data-copy-label="Salin kode"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-line bg-surface px-3 py-1.5 font-mono text-xs text-ink transition hover:border-primary-300 hover:text-primary"
                    >
                        <i class="fa-regular fa-copy text-[11px]" aria-hidden="true"></i>
                        <span data-copy-label-el>Salin kode</span>
                    </button>
                    <button
                        type="button"
                        data-copy-text="{{ $orderStatusUrl }}"
                        data-copy-label="Salin tautan"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-line bg-surface px-3 py-1.5 font-mono text-xs text-ink transition hover:border-primary-300 hover:text-primary"
                    >
                        <i class="fa-solid fa-link text-[11px]" aria-hidden="true"></i>
                        <span data-copy-label-el>Salin tautan</span>
                    </button>
                </div>
            </div>

            @if ($orderWhatsappUrl && $order->status !== \App\Enums\OrderStatus::Batal)
                <div class="relative mt-4 overflow-hidden rounded-2xl border border-primary-700/60 bg-primary p-5 text-white shadow-sm">
                    <x-public.cta-waves />

                    <div class="relative z-10 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                        <div>
                            <p class="text-base font-semibold tracking-tight text-white">
                                Konfirmasi cepat lewat WhatsApp
                            </p>
                            <p class="mt-1 text-xs leading-relaxed text-primary-100/85">
                                Kode <span class="font-mono font-semibold text-white">{{ $order->reference_code }}</span> dan paket Anda sudah terisi otomatis di pesan WhatsApp.
                            </p>
                        </div>
                        <a
                            href="{{ $orderWhatsappUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-primary-900 shadow-sm transition hover:-translate-y-0.5 hover:bg-primary-50 sm:w-auto"
                        >
                            <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#25D366] text-white" aria-hidden="true">
                                <i class="fa-brands fa-whatsapp text-xs"></i>
                            </span>
                            <span>Konfirmasi via WhatsApp</span>
                            <x-icon.arrow direction="up-right" />
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section class="mx-auto max-w-3xl px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">
        <div class="space-y-5">
            <div class="rounded-2xl border border-line bg-surface p-5 sm:p-6">
                <div class="flex items-start gap-3">
                    <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $publicDotClass }}" aria-hidden="true"></span>
                    <div>
                        <h2 class="text-base font-semibold tracking-tight text-ink">
                            Status saat ini: {{ $order->statusLabel() }}
                        </h2>
                        <p class="mt-1 text-sm leading-relaxed text-ink-muted">
                            {{ $order->statusDescription() }}
                        </p>
                    </div>
                </div>

                @if ($currentStepIndex !== false)
                    <ol class="mt-5 grid grid-cols-2 gap-2.5 border-t border-line pt-4 sm:grid-cols-4" aria-label="Tahapan pesanan">
                        @foreach ($pipelineSteps as $stepIndex => $step)
                            @php
                                $isDone = $stepIndex < $currentStepIndex;
                                $isCurrent = $stepIndex === $currentStepIndex;
                            @endphp
                            <li class="rounded-xl border px-3 py-2.5 {{ $isCurrent ? 'border-primary-300 bg-primary-soft' : ($isDone ? 'border-line bg-surface-subtle' : 'border-line/70 bg-surface') }}">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.12em] {{ $isCurrent ? 'text-primary' : 'text-ink-muted' }}">
                                        0{{ $stepIndex + 1 }} {{ $isDone ? '· Selesai' : ($isCurrent ? '· Sekarang' : '') }}
                                    </p>
                                    @if ($isDone)
                                        <i class="fa-solid fa-circle-check text-xs text-success" aria-hidden="true"></i>
                                    @elseif ($isCurrent)
                                        <i class="fa-solid fa-circle-dot text-xs text-primary" aria-hidden="true"></i>
                                    @endif
                                </div>
                                <p class="mt-1 text-xs font-semibold {{ $isCurrent || $isDone ? 'text-ink' : 'text-ink-muted' }}">
                                    {{ $step->label() }}
                                </p>
                            </li>
                        @endforeach
                    </ol>
                @endif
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
                    @if ($order->attachments->isNotEmpty())
                        <div class="flex flex-col gap-1 px-5 py-3.5 sm:flex-row sm:items-start sm:justify-between sm:gap-6 sm:px-6">
                            <dt class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Lampiran diterima</dt>
                            <dd class="space-y-1 sm:text-right">
                                @foreach ($order->attachments as $attachment)
                                    <p class="font-mono text-xs text-ink">{{ $attachment->original_name }}</p>
                                @endforeach
                            </dd>
                        </div>
                    @endif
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

            <div class="rounded-2xl border border-line bg-surface-subtle px-5 py-4 text-sm text-ink-muted">
                Ada pertanyaan tambahan tentang pesanan ini? Sebutkan kode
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
