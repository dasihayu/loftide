@php
    // Daftar topik dan paket dikirim oleh PublicSupportController.
    $selectedPackage = old('package', 'belum-yakin');
@endphp

<x-layouts.public
    :title="'Live Support — ' . $siteSettings->site_name"
    :metaDescription="'Buka tiket support langsung dengan ' . $siteSettings->site_name . ' hanya dengan email dan nomor telepon. Tanpa perlu akun.'"
>
    <section class="border-b border-line bg-surface">
        <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
            <div class="inline-flex items-center gap-2 rounded-full border border-line bg-surface-subtle px-3 py-1 font-mono text-[11px] font-medium text-primary">
                <span class="h-1.5 w-1.5 rounded-full {{ $availableAgentsCount > 0 ? 'bg-success' : 'bg-line-strong' }}"></span>
                <span>
                    {{ $availableAgentsCount > 0 ? $availableAgentsCount . ' Support Specialist Online' : 'Tim Dukungan Sedang Offline — Tiket Akan Diantrikan' }}
                </span>
            </div>

            <h1 class="mt-4 text-2xl font-semibold tracking-tight text-ink sm:text-4xl">
                Live Support Desk
            </h1>
            <p class="mt-2.5 max-w-2xl text-sm leading-relaxed text-ink-muted sm:text-base">
                Mulai percakapan real-time dengan tim kami — tanpa daftar atau kata sandi. Cukup masukkan email dan nomor telepon untuk membuka tiket privat.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-5xl px-4 pt-8 sm:px-6 sm:pt-12 lg:px-8">
        @if ($activeTicket)
            <div class="mb-8 flex flex-col items-start justify-between gap-4 rounded-2xl border border-primary-200 bg-surface p-5 sm:flex-row sm:items-center sm:p-6">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 font-mono text-xs">
                        <span class="rounded-md bg-primary-soft px-2 py-0.5 font-semibold text-primary">
                            {{ $activeTicket->ticket_code }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 font-medium {{ $activeTicket->status->textClass() }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $activeTicket->status->dotClass() }}"></span>
                            {{ $activeTicket->status->label() }}
                        </span>
                    </div>
                    <p class="mt-2 text-base font-semibold text-ink">
                        {{ $activeTicket->subject }}
                    </p>
                    <p class="mt-0.5 font-mono text-xs text-ink-muted">
                        Sesi support terbaru Anda masih tersimpan di browser ini.
                    </p>
                </div>

                <a
                    href="{{ route('support.show', $activeTicket) }}"
                    class="btn-sweep btn-sweep-primary inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-medium sm:w-auto"
                >
                    <span>Lanjutkan Live Chat</span>
                    <span class="btn-arrow" aria-hidden="true">&rarr;</span>
                </a>
            </div>
        @endif

        <div class="overflow-hidden rounded-2xl border border-line bg-surface">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                {{-- Left Info Column --}}
                <div class="flex flex-col justify-between border-b border-line bg-primary p-6 text-white sm:p-8 lg:col-span-5 lg:border-r lg:border-b-0">
                    <div>
                        <p class="font-mono text-xs font-medium uppercase tracking-[0.14em] text-primary-200">
                            Cara Kerjanya
                        </p>
                        <h2 class="mt-3 text-xl font-semibold leading-snug tracking-tight text-white sm:text-2xl">
                            Akses langsung ke specialist sungguhan.
                        </h2>

                        <ol class="mt-6 space-y-4 border-t border-white/15 pt-6 text-sm text-primary-100">
                            <li class="flex items-start gap-3">
                                <span class="font-mono text-xs font-semibold text-primary-300">01</span>
                                <span>Masukkan email, nomor telepon, dan topik — tanpa perlu buat akun.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="font-mono text-xs font-semibold text-primary-300">02</span>
                                <span>Chat secara real-time di ruang tiket privat Anda.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="font-mono text-xs font-semibold text-primary-300">03</span>
                                <span>Setelah selesai, beri penilaian agar kualitas layanan kami tetap terjaga.</span>
                            </li>
                        </ol>
                    </div>

                    <div class="mt-8 border-t border-white/15 pt-5 font-mono text-xs text-primary-200">
                        Target respons pertama: <strong class="text-white">&lt; 5 menit</strong> selama jam kerja studio.
                    </div>
                </div>

                {{-- Right New Ticket Form --}}
                <div class="p-6 sm:p-8 lg:col-span-7">
                    <h2 class="text-lg font-semibold tracking-tight text-ink">
                        Buka Tiket Support Baru
                    </h2>
                    <p class="mt-1 text-xs text-ink-muted">
                        Link chat Anda diamankan dengan token privat yang unik untuk tiket ini.
                    </p>

                    <form method="POST" action="{{ route('support.store') }}" class="mt-6 space-y-4">
                        @csrf

                        <div class="hidden" aria-hidden="true">
                            <label for="support-website">Website</label>
                            <input id="support-website" name="website" type="text" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="customer_email" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                    Email <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="customer_email"
                                    name="customer_email"
                                    type="email"
                                    required
                                    value="{{ old('customer_email') }}"
                                    placeholder="anda@perusahaan.com"
                                    class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 font-mono text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                                >
                                @error('customer_email')
                                    <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="customer_phone" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                    Telepon / WhatsApp <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="customer_phone"
                                    name="customer_phone"
                                    type="tel"
                                    required
                                    value="{{ old('customer_phone') }}"
                                    placeholder="081234567890"
                                    class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 font-mono text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                                >
                                @error('customer_phone')
                                    <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="customer_name" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                    Nama Anda (Opsional)
                                </label>
                                <input
                                    id="customer_name"
                                    name="customer_name"
                                    type="text"
                                    value="{{ old('customer_name') }}"
                                    placeholder="Budi Santoso"
                                    class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                                >
                                @error('customer_name')
                                    <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="package" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                    Jenis Kebutuhan <span class="text-danger">*</span>
                                </label>
                                <select
                                    id="package"
                                    name="package"
                                    class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                                >
                                    @foreach ($packageOptions as $packageValue => $packageLabel)
                                        <option value="{{ $packageValue }}" @selected($selectedPackage === $packageValue)>
                                            {{ $packageLabel }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('package')
                                    <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="category" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Topik <span class="text-danger">*</span>
                            </label>
                            <select
                                id="category"
                                name="category"
                                class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >
                                @foreach ($categories as $category)
                                    <option value="{{ $category }}" @selected(old('category', 'General') === $category)>
                                        {{ \App\Http\Requests\Support\CreateSupportTicketRequest::categoryLabel($category) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="subject" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Subjek <span class="text-danger">*</span>
                            </label>
                            <input
                                id="subject"
                                name="subject"
                                type="text"
                                required
                                value="{{ old('subject') }}"
                                placeholder="Contoh: Konsultasi desain UI/UX & pengembangan website"
                                class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >
                            @error('subject')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="message" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Pesan <span class="text-danger">*</span>
                            </label>
                            <textarea
                                id="message"
                                name="message"
                                rows="4"
                                required
                                placeholder="Jelaskan bagaimana tim kami bisa membantu Anda..."
                                class="mt-1.5 block w-full resize-y rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm leading-relaxed text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-2">
                            <button
                                type="submit"
                                class="btn-sweep btn-sweep-primary inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-medium sm:w-auto"
                            >
                                <span>Mulai Live Chat</span>
                                <span class="btn-arrow" aria-hidden="true">&rarr;</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
