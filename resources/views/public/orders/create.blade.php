@php
    $selectedLabel = $packageOptions[$selectedPackage] ?? null;
    $inputClass = 'mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20';
    $labelClass = 'block text-xs font-medium uppercase tracking-wider text-ink-muted';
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
                            <select id="package" name="package" required class="{{ $inputClass }}">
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
                            Data dikirim ke dashboard Loftide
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
                <div class="rounded-2xl border border-line bg-surface p-5">
                    <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-ink-muted">
                        Paket dipilih
                    </p>
                    <p class="mt-1.5 text-base font-semibold text-ink">
                        {{ $selectedLabel ?? 'Belum dipilih' }}
                    </p>
                    <p class="mt-1 text-sm leading-relaxed text-ink-muted">
                        Anda bisa mengganti jenis kebutuhan di form. Tim kami membantu menentukan paket yang paling pas.
                    </p>
                    <a
                        href="{{ route('public.services.index') }}"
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
                            <span>Anda mendapat kode referensi di halaman status.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-mono text-[11px] font-semibold text-primary-300">02</span>
                            <span>Tim menghubungi Anda lewat email atau WhatsApp.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-mono text-[11px] font-semibold text-primary-300">03</span>
                            <span>Lingkup dan penawaran tertulis dikirim sebelum mulai.</span>
                        </li>
                    </ol>
                    <p class="mt-4 border-t border-white/15 pt-3 font-mono text-[11px] text-primary-200">
                        Respons awal maksimal 1x24 jam kerja.
                    </p>
                </div>

                @php
                    $whatsappUrl = $siteSettings->whatsappUrl();
                @endphp

                <div class="rounded-2xl border border-line bg-surface p-5">
                    <p class="font-mono text-[10px] font-semibold uppercase tracking-[0.12em] text-ink-muted">
                        Butuh bertanya dulu?
                    </p>
                    <p class="mt-1.5 text-sm leading-relaxed text-ink-muted">
                        @if ($siteSettings->live_support_enabled)
                            Untuk pertanyaan singkat, gunakan kanal support. Form ini khusus untuk pesanan.
                        @elseif ($whatsappUrl)
                            Form ini khusus untuk pesanan. Untuk tanya cepat sebelum memesan, hubungi kami lewat WhatsApp atau email.
                        @else
                            Form ini khusus untuk pesanan. Untuk pertanyaan lain, hubungi kami lewat email.
                        @endif
                    </p>
                    <div class="mt-3 flex flex-col gap-2 font-mono text-xs">
                        @if ($siteSettings->live_support_enabled)
                            <a href="{{ route('support.index') }}" class="font-medium text-primary hover:underline">
                                Buka Live Support &rarr;
                            </a>
                        @endif
                        @if ($whatsappUrl)
                            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="font-medium text-primary hover:underline">
                                Chat lewat WhatsApp &nearr;
                            </a>
                        @endif
                        <a href="mailto:{{ $siteSettings->contact_email }}" class="text-ink-muted hover:text-ink hover:underline">
                            {{ $siteSettings->contact_email }}
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.public>
