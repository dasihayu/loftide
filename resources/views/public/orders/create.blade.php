@php
    $activePackageValue = (string) old('package', $selectedPackage);
    $activePackage = $packageDetails[$activePackageValue] ?? reset($packageDetails);
    $selectedLabel = $activePackage['label'] ?? ($packageOptions[$selectedPackage] ?? null);
    $inputClass = 'mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20';
    $labelClass = 'block text-xs font-medium uppercase tracking-wider text-ink-muted';
    $whatsappUrl = $activePackage['whatsapp_url'] ?? $siteSettings->whatsappUrl('Halo tim Loftide, saya ingin tanya cepat dulu sebelum mengisi form pesanan.');
@endphp

<x-layouts.public
    :title="'Ajukan Pesanan — ' . $siteSettings->site_name"
    metaDescription="Ceritakan kebutuhan Anda dan pilih paket Loftide. Kami balas dengan lingkup serta penawaran tertulis."
>
    {{-- Header --}}
    <section class="border-b border-line bg-surface">
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8">
            <a
                href="{{ route('public.services.index') }}"
                class="inline-flex items-center gap-1.5 font-mono text-xs font-medium text-ink-muted transition hover:text-primary"
            >
                &larr; Kembali ke paket layanan
            </a>

            <p class="mt-5 font-mono text-xs font-medium uppercase tracking-[0.14em] text-primary-600">
                Form Pesanan
            </p>
            <h1 class="mt-2 text-2xl font-semibold tracking-[-0.02em] text-ink sm:text-4xl">
                Ceritakan kebutuhan Anda.
            </h1>
            <p class="mt-2.5 max-w-2xl text-sm leading-relaxed text-ink-muted sm:text-base">
                Isi form ini dengan detail yang Anda tahu. Setelah terkirim, Anda mendapat kode referensi untuk memantau status pesanan.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Form --}}
            <div class="lg:col-span-8">
                <form
                    method="POST"
                    action="{{ route('public.orders.store') }}"
                    enctype="multipart/form-data"
                    class="overflow-hidden rounded-2xl border border-line bg-surface"
                >
                    @csrf

                    <div class="border-b border-line px-5 py-4 sm:px-6">
                        <h2 class="text-base font-semibold tracking-tight text-ink">
                            Detail Pesanan
                        </h2>
                        <p class="mt-0.5 text-xs text-ink-muted">
                            Kolom bertanda <span class="text-danger">*</span> wajib diisi.
                        </p>
                    </div>

                    <div class="space-y-5 p-5 sm:p-6">
                        @if ($errors->any())
                            <div role="alert" class="rounded-xl border border-danger/25 bg-danger-soft px-4 py-3 text-sm text-danger">
                                <p class="font-medium">Ada isian yang perlu diperiksa.</p>
                                <p class="mt-0.5 text-xs">Periksa pesan di bawah setiap kolom, lalu kirim ulang.</p>
                            </div>
                        @endif

                        {{-- Honeypot anti-spam field --}}
                        <div class="hidden" aria-hidden="true">
                            <label for="website">Website</label>
                            <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                        </div>

                        {{-- Simpan atribusi kampanye dari query string --}}
                        @foreach (['utm_source', 'utm_medium', 'utm_campaign'] as $utmKey)
                            @if (request()->query($utmKey))
                                <input type="hidden" name="{{ $utmKey }}" value="{{ request()->query($utmKey) }}">
                            @endif
                        @endforeach

                        {{-- 1. Nama --}}
                        <div>
                            <label for="name" class="{{ $labelClass }}">
                                Nama <span class="text-danger">*</span>
                            </label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                required
                                value="{{ old('name') }}"
                                placeholder="Budi Santoso"
                                autocomplete="name"
                                class="{{ $inputClass }}"
                            >
                            @error('name')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- 2. Email --}}
                        <div>
                            <label for="email" class="{{ $labelClass }}">
                                Email <span class="text-danger">*</span>
                            </label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                required
                                value="{{ old('email') }}"
                                placeholder="anda@perusahaan.com"
                                autocomplete="email"
                                class="{{ $inputClass }} font-mono"
                            >
                            <p class="mt-1 text-xs text-ink-muted">Kode referensi dan penawaran dikirim ke alamat ini.</p>
                            @error('email')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- 3. Nomor WhatsApp --}}
                        <div>
                            <label for="whatsapp" class="{{ $labelClass }}">
                                Nomor WhatsApp <span class="font-normal normal-case text-ink-muted">(opsional)</span>
                            </label>
                            <input
                                id="whatsapp"
                                name="whatsapp"
                                type="tel"
                                value="{{ old('whatsapp') }}"
                                placeholder="081234567890"
                                autocomplete="tel"
                                class="{{ $inputClass }} font-mono"
                            >
                            <p class="mt-1 text-xs text-ink-muted">Untuk konfirmasi cepat kalau ada hal yang perlu diklarifikasi.</p>
                            @error('whatsapp')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- 4. Jenis kebutuhan --}}
                        <div>
                            <label for="package" class="{{ $labelClass }}">
                                Jenis Kebutuhan <span class="text-danger">*</span>
                            </label>
                            <select id="package" name="package" required data-order-package-select class="{{ $inputClass }}">
                                @foreach ($packageOptions as $packageValue => $packageLabel)
                                    <option value="{{ $packageValue }}" @selected(old('package', $selectedPackage) === $packageValue)>
                                        {{ $packageLabel }}
                                    </option>
                                @endforeach
                            </select>
                            @error('package')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- 5. Yang ingin dicapai --}}
                        <div>
                            <label for="goal" class="{{ $labelClass }}">
                                Yang Ingin Dicapai <span class="text-danger">*</span>
                            </label>
                            <textarea
                                id="goal"
                                name="goal"
                                rows="5"
                                required
                                placeholder="Contoh: website profil perusahaan siap tayang, atau aplikasi kasir untuk dua cabang."
                                class="{{ $inputClass }} resize-y leading-relaxed"
                            >{{ old('goal') }}</textarea>
                            <p class="mt-1 text-xs text-ink-muted">Sebutkan hasil yang Anda harapkan dan konteks singkatnya.</p>
                            @error('goal')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- 6. Perkiraan anggaran --}}
                        <div>
                            <label for="budget_range" class="{{ $labelClass }}">
                                Perkiraan Anggaran <span class="text-danger">*</span>
                            </label>
                            <select id="budget_range" name="budget_range" required class="{{ $inputClass }}">
                                @foreach ($budgetRanges as $budgetValue => $budgetLabel)
                                    <option value="{{ $budgetValue }}" @selected(old('budget_range') === $budgetValue)>
                                        {{ $budgetLabel }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-xs text-ink-muted">Belum tahu? Pilih rentang paling dekat, kami bantu sesuaikan.</p>
                            @error('budget_range')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- 7. Target selesai --}}
                        <div>
                            <label for="target_date" class="{{ $labelClass }}">
                                Target Selesai <span class="font-normal normal-case text-ink-muted">(opsional)</span>
                            </label>
                            <input
                                id="target_date"
                                name="target_date"
                                type="date"
                                value="{{ old('target_date') }}"
                                min="{{ now()->toDateString() }}"
                                class="{{ $inputClass }} font-mono"
                            >
                            <p class="mt-1 text-xs text-ink-muted">Kosongkan bila belum ada tenggat pasti.</p>
                            @error('target_date')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- 8. Lampiran --}}
                        <div>
                            <label for="attachments" class="{{ $labelClass }}">
                                Lampiran <span class="font-normal normal-case text-ink-muted">(opsional)</span>
                            </label>
                            <input
                                id="attachments"
                                name="attachments[]"
                                type="file"
                                multiple
                                accept=".pdf,.jpg,.jpeg,.png,.webp"
                                class="mt-1.5 block w-full cursor-pointer rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none transition file:mr-3 file:cursor-pointer file:rounded-md file:border-0 file:bg-primary-soft file:px-2.5 file:py-1 file:font-mono file:text-xs file:font-medium file:text-primary-800 focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >
                            <p class="mt-1 text-xs text-ink-muted">Maksimal 2 file, format PDF atau gambar, 5 MB per file.</p>
                            @error('attachments')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                            @error('attachments.*')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- 9. Persetujuan data --}}
                        <div>
                            <label for="consent" class="flex cursor-pointer items-start gap-2.5 rounded-xl border border-line bg-surface-subtle px-4 py-3.5">
                                <input
                                    id="consent"
                                    name="consent"
                                    type="checkbox"
                                    value="1"
                                    required
                                    @checked(old('consent'))
                                    class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer rounded border-line text-primary focus:ring-2 focus:ring-primary/20"
                                >
                                <span class="text-sm leading-relaxed text-ink">
                                    Saya setuju data yang saya kirim dipakai Loftide untuk menindaklanjuti pesanan ini. <span class="text-danger">*</span>
                                </span>
                            </label>
                            @error('consent')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-line bg-surface-subtle/60 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                        <span class="text-center font-mono text-xs text-ink-muted sm:text-left">
                            Belum ada biaya — penawaran tertulis dikirim setelah diskusi.
                        </span>
                        <button
                            type="submit"
                            class="btn-sweep btn-sweep-primary inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-primary/30 sm:w-auto sm:py-2.5"
                        >
                            <span>Kirim Pesanan</span>
                            <span class="btn-arrow" aria-hidden="true">&rarr;</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Sidebar --}}
            <aside class="space-y-5 lg:col-span-4">
                <div
                    class="rounded-2xl border border-line bg-surface p-5"
                    data-order-package-summary
                    data-packages='@json($packageDetails)'
                >
                    <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-ink-muted">
                        Paket dipilih
                    </p>
                    <p class="mt-1.5 text-base font-semibold text-ink" data-order-package-label>
                        {{ $selectedLabel ?? 'Belum dipilih' }}
                    </p>
                    <p class="mt-1 text-sm leading-relaxed text-ink-muted" data-order-package-description>
                        {{ $activePackage['description'] ?? 'Anda bisa mengganti jenis kebutuhan di form. Tim kami membantu menentukan paket yang paling pas.' }}
                    </p>

                    <div
                        class="mt-3 rounded-lg border border-line bg-surface-subtle px-3 py-2 {{ empty($activePackage['price']) ? 'hidden' : '' }}"
                        data-order-package-price-wrap
                    >
                        <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-ink-muted">
                            Harga mulai
                        </p>
                        <p class="mt-0.5 text-sm font-semibold text-ink" data-order-package-price>
                            {{ $activePackage['price'] ?? '' }}
                        </p>
                    </div>

                    <p
                        class="mt-3 border-t border-line pt-2.5 font-mono text-xs text-ink-muted {{ empty($activePackage['timeline']) ? 'hidden' : '' }}"
                        data-order-package-timeline-wrap
                    >
                        Estimasi: <span class="font-medium text-ink" data-order-package-timeline>{{ $activePackage['timeline'] ?? '' }}</span>
                    </p>

                    <a
                        href="{{ $activePackage['detail_url'] ?? route('public.services.index') }}"
                        data-order-package-detail-link
                        class="mt-3 inline-flex items-center gap-1.5 font-mono text-xs font-semibold text-primary transition hover:text-primary-hover"
                    >
                        <span>Lihat detail paket</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="rounded-2xl border border-line bg-primary p-5 text-white">
                    <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-primary-200">
                        Setelah dikirim
                    </p>
                    <ol class="mt-3 space-y-3 text-sm text-primary-100">
                        <li class="flex items-start gap-2.5">
                            <span class="font-mono text-[11px] font-semibold text-primary-300">01</span>
                            <span>Langsung dapat kode referensi &amp; halaman status (salinannya dikirim ke email).</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-mono text-[11px] font-semibold text-primary-300">02</span>
                            <span>Bisa langsung konfirmasi cepat via WhatsApp, atau tunggu tim kami menghubungi.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-mono text-[11px] font-semibold text-primary-300">03</span>
                            <span>Lingkup dan penawaran tertulis dikirim sebelum pekerjaan dimulai.</span>
                        </li>
                    </ol>
                    <p class="mt-4 border-t border-white/15 pt-3 font-mono text-[11px] text-primary-200">
                        Respons awal maksimal 1x24 jam kerja.
                    </p>
                </div>

                <div class="rounded-2xl border border-line bg-surface p-5">
                    <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-ink-muted">
                        Mau tanya cepat dulu?
                    </p>
                    <p class="mt-1.5 text-sm leading-relaxed text-ink-muted">
                        @if ($whatsappUrl)
                            Cuma mau tanya kisaran harga, waktu pengerjaan, atau cek apakah kebutuhan Anda bisa dikerjakan segera? Langsung chat tanpa isi form.
                        @elseif ($siteSettings->live_support_enabled)
                            Untuk pertanyaan singkat, gunakan kanal support. Form ini khusus untuk pesanan.
                        @else
                            Form ini khusus untuk pesanan. Untuk pertanyaan lain, hubungi kami lewat email.
                        @endif
                    </p>
                    <div class="mt-3.5 flex flex-col gap-2.5">
                        @if ($whatsappUrl)
                            <a
                                href="{{ $whatsappUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                data-order-whatsapp-link
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-primary-200 bg-primary-soft px-4 py-2.5 text-xs font-semibold text-primary-900 transition hover:border-primary hover:bg-primary hover:text-white"
                            >
                                <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-[#25D366] text-white" aria-hidden="true">
                                    <svg class="h-2.5 w-2.5" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.49 0 .14 5.35.14 11.92c0 2.1.55 4.15 1.59 5.96L0 24l6.3-1.65a11.88 11.88 0 0 0 5.75 1.47h.01c6.57 0 11.92-5.35 11.92-11.92 0-3.18-1.24-6.17-3.46-8.42ZM12.06 21.8h-.01a9.87 9.87 0 0 1-5.04-1.38l-.36-.21-3.74.98 1-3.65-.24-.38a9.86 9.86 0 0 1-1.52-5.24c0-5.46 4.44-9.9 9.91-9.9 2.64 0 5.13 1.03 7 2.9a9.84 9.84 0 0 1 2.9 7.01c0 5.46-4.45 9.87-9.9 9.87Zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.47 1.07 2.89 1.22 3.09.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35Z" />
                                    </svg>
                                </span>
                                <span>Tanya cepat via WhatsApp &nearr;</span>
                            </a>
                        @endif
                        @if ($siteSettings->live_support_enabled)
                            <a href="{{ route('support.index') }}" class="font-mono text-xs font-medium text-primary hover:underline">
                                Buka Live Support &rarr;
                            </a>
                        @endif
                        <a href="mailto:{{ $siteSettings->contact_email }}" class="font-mono text-xs text-ink-muted hover:text-ink hover:underline">
                            {{ $siteSettings->contact_email }}
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.public>
