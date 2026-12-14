@php
    $tabs = [
        ['key' => 'brand', 'label' => 'Brand & Media'],
        ['key' => 'seo', 'label' => 'SEO & Metadata'],
        ['key' => 'landing', 'label' => 'Copy Landing Page'],
        ['key' => 'contact', 'label' => 'Kontak & Sosial Media'],
    ];

    $socialFields = [
        ['name' => 'instagram_url', 'label' => 'Instagram', 'placeholder' => 'https://instagram.com/loftidestudio'],
        ['name' => 'dribbble_url', 'label' => 'Dribbble', 'placeholder' => 'https://dribbble.com/loftide'],
        ['name' => 'behance_url', 'label' => 'Behance', 'placeholder' => 'https://behance.net/loftide'],
        ['name' => 'linkedin_url', 'label' => 'LinkedIn', 'placeholder' => 'https://linkedin.com/company/loftide-studio/'],
        ['name' => 'github_url', 'label' => 'GitHub', 'placeholder' => 'https://github.com/loftide'],
        ['name' => 'x_url', 'label' => 'X / Twitter', 'placeholder' => 'https://x.com/loftide'],
        ['name' => 'youtube_url', 'label' => 'YouTube', 'placeholder' => 'https://youtube.com/@loftide'],
        ['name' => 'tiktok_url', 'label' => 'TikTok', 'placeholder' => 'https://tiktok.com/@loftide'],
    ];

    $packagePriceInputs = old('package_prices', $settings->packagePrices());
    $packagePriceOptions = \App\Enums\ServicePackage::options();
    unset($packagePriceOptions[\App\Enums\ServicePackage::BelumYakin->value]);

    $capabilityInputs = old('capabilities');
    if (! is_array($capabilityInputs)) {
        $capabilityInputs = array_map(
            static fn (array $item): array => [
                'title' => $item['title'],
                'description' => $item['description'],
                'tags_input' => implode(', ', $item['tags']),
            ],
            $capabilities,
        );
    }
@endphp

<x-layouts.dashboard
    :title="'Pengaturan Situs - ' . $settings->site_name"
    section="Sistem"
    heading="Pengaturan Situs"
    description="Atur logo, favicon, SEO metadata, copy landing page, kontak, status Live Support, dan link sosial media."
    active="settings"
>
    <x-slot:actions>
        <span
            data-unsaved-badge
            class="hidden items-center gap-1.5 rounded-lg border border-danger/25 bg-danger-soft px-2.5 py-1.5 font-mono text-xs font-medium text-danger"
        >
            <span class="h-1.5 w-1.5 rounded-full bg-danger"></span>
            Perubahan belum disimpan
        </span>
        <a
            href="{{ route('home') }}"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-surface px-3.5 py-2 text-sm font-medium text-ink transition hover:bg-surface-muted"
        >
            <span>Lihat Situs</span>
            <span aria-hidden="true">&nearr;</span>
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

    @if ($errors->any())
        <div
            role="alert"
            class="mb-6 rounded-xl border border-danger/25 border-l-4 border-l-danger bg-danger-soft px-4 py-3 text-sm text-danger"
        >
            Ada isian yang perlu diperiksa. Beberapa pengaturan belum benar sebelum disimpan.
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('settings.update') }}"
        enctype="multipart/form-data"
        data-unsaved-guard
        data-settings-tabs
    >
        @csrf
        @method('PUT')
        <input type="hidden" name="active_tab" value="{{ old('active_tab', $activeTab ?? 'brand') }}" data-settings-active-tab>

        {{-- Section Tabs --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div
                role="tablist"
                aria-label="Bagian pengaturan"
                class="inline-flex max-w-full overflow-x-auto rounded-xl border border-line bg-surface p-1"
            >
                @foreach ($tabs as $tab)
                    @php
                        $isSelected = old('active_tab', $activeTab ?? 'brand') === $tab['key'];
                    @endphp
                    <button
                        type="button"
                        role="tab"
                        data-settings-tab="{{ $tab['key'] }}"
                        aria-selected="{{ $isSelected ? 'true' : 'false' }}"
                        class="shrink-0 cursor-pointer rounded-lg px-3.5 py-2 font-mono text-xs transition {{ $isSelected ? 'bg-primary font-semibold text-primary-foreground' : 'font-medium text-ink-muted hover:text-ink' }}"
                    >
                        {{ $tab['label'] }}
                    </button>
                @endforeach
            </div>

            <button
                type="submit"
                class="cursor-pointer rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition hover:bg-primary-hover focus:outline-none focus:ring-2 focus:ring-primary/30"
            >
                Simpan Semua Pengaturan
            </button>
        </div>

        {{-- TAB 1: BRAND & MEDIA --}}
        <div data-settings-panel="brand" class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <x-dashboard.panel
                class="lg:col-span-7"
                title="Identitas Studio"
                subtitle="Nama, subtitle, tagline, dan layanan yang tampil di navbar, hero, footer, dan email."
            >
                <div class="space-y-5">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="site_name" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Nama Brand <span class="text-danger">*</span>
                            </label>
                            <input
                                id="site_name"
                                name="site_name"
                                type="text"
                                required
                                value="{{ old('site_name', $settings->site_name) }}"
                                class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >
                            @error('site_name')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="site_subtitle" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Subtitle Navbar <span class="text-danger">*</span>
                            </label>
                            <input
                                id="site_subtitle"
                                name="site_subtitle"
                                type="text"
                                required
                                value="{{ old('site_subtitle', $settings->site_subtitle) }}"
                                class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >
                            @error('site_subtitle')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="tagline" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Tagline Studio <span class="text-danger">*</span>
                        </label>
                        <input
                            id="tagline"
                            name="tagline"
                            type="text"
                            required
                            value="{{ old('tagline', $settings->tagline) }}"
                            placeholder="Software & Creative Studio"
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                        @error('tagline')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="services_line" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Baris Highlight Layanan <span class="text-danger">*</span>
                        </label>
                        <input
                            id="services_line"
                            name="services_line"
                            type="text"
                            required
                            value="{{ old('services_line', $settings->services_line) }}"
                            placeholder="Websites • UI/UX • Apps • Visual Design"
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 font-mono text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                        @error('services_line')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </x-dashboard.panel>

            <div class="space-y-6 lg:col-span-5">
                {{-- Logo Upload --}}
                <x-dashboard.panel
                    title="Logo &amp; Favicon"
                    subtitle="Upload aset brand. Dipakai di navbar, dashboard, halaman login, favicon, dan email."
                >
                    <div class="space-y-5">
                        {{-- Logo --}}
                        <div class="flex items-start gap-4">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-surface p-1">
                                <img
                                    data-media-preview="logo"
                                    src="{{ $settings->logoUrl() }}"
                                    alt="Logo saat ini"
                                    class="h-full w-full object-contain"
                                >
                            </div>
                            <div class="min-w-0 flex-1">
                                <label for="logo" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                    Logo Brand
                                </label>
                                <input
                                    id="logo"
                                    name="logo"
                                    type="file"
                                    accept="image/jpeg,image/png,image/webp"
                                    data-media-input="logo"
                                    class="mt-1.5 block w-full cursor-pointer rounded-lg border border-line bg-surface px-2.5 py-1.5 text-xs text-ink-muted file:mr-2.5 file:cursor-pointer file:rounded-md file:border-0 file:bg-primary-soft file:px-2 py-1 file:font-mono file:text-[11px] file:font-medium file:text-primary-800"
                                >
                                @if ($settings->logo_path)
                                    <label class="mt-2 inline-flex cursor-pointer items-center gap-1.5 text-xs text-danger">
                                        <input type="checkbox" name="remove_logo" value="1" class="h-3.5 w-3.5 accent-danger">
                                        <span>Reset logo ke default</span>
                                    </label>
                                @endif
                                @error('logo')
                                    <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Favicon --}}
                        <div class="flex items-start gap-4 border-t border-line pt-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-line bg-surface p-1">
                                <img
                                    data-media-preview="favicon"
                                    src="{{ $settings->faviconUrl() }}"
                                    alt="Favicon saat ini"
                                    class="h-full w-full object-contain"
                                >
                            </div>
                            <div class="min-w-0 flex-1">
                                <label for="favicon" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                    Favicon (PNG, JPG, WebP, ICO)
                                </label>
                                <input
                                    id="favicon"
                                    name="favicon"
                                    type="file"
                                    accept=".ico,image/png,image/jpeg,image/webp"
                                    data-media-input="favicon"
                                    class="mt-1.5 block w-full cursor-pointer rounded-lg border border-line bg-surface px-2.5 py-1.5 text-xs text-ink-muted file:mr-2.5 file:cursor-pointer file:rounded-md file:border-0 file:bg-primary-soft file:px-2 py-1 file:font-mono file:text-[11px] file:font-medium file:text-primary-800"
                                >
                                @if ($settings->favicon_path)
                                    <label class="mt-2 inline-flex cursor-pointer items-center gap-1.5 text-xs text-danger">
                                        <input type="checkbox" name="remove_favicon" value="1" class="h-3.5 w-3.5 accent-danger">
                                        <span>Reset favicon ke logo</span>
                                    </label>
                                @endif
                                @error('favicon')
                                    <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Default OG Image --}}
                        <div class="border-t border-line pt-4">
                            <label for="og_image" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Gambar Default untuk Social Share (OG)
                            </label>
                            <div class="mt-2 aspect-[16/9] w-full overflow-hidden rounded-xl border border-dashed border-line-strong bg-surface-subtle">
                                <img
                                    data-media-preview="og_image"
                                    src="{{ $settings->ogImageUrl() }}"
                                    alt="Preview OpenGraph default"
                                    class="h-full w-full object-cover"
                                >
                            </div>
                            <input
                                id="og_image"
                                name="og_image"
                                type="file"
                                accept="image/jpeg,image/png,image/webp"
                                data-media-input="og_image"
                                class="mt-2.5 block w-full cursor-pointer rounded-lg border border-line bg-surface px-2.5 py-1.5 text-xs text-ink-muted file:mr-2.5 file:cursor-pointer file:rounded-md file:border-0 file:bg-primary-soft file:px-2 py-1 file:font-mono file:text-[11px] file:font-medium file:text-primary-800"
                            >
                            @if ($settings->og_image_path)
                                <label class="mt-2 inline-flex cursor-pointer items-center gap-1.5 text-xs text-danger">
                                    <input type="checkbox" name="remove_og_image" value="1" class="h-3.5 w-3.5 accent-danger">
                                    <span>Reset gambar OG ke logo</span>
                                </label>
                            @endif
                            @error('og_image')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </x-dashboard.panel>
            </div>
        </div>

        {{-- TAB 2: SEO & METADATA --}}
        <div data-settings-panel="seo" class="hidden grid-cols-1 gap-6 lg:grid-cols-12">
            <x-dashboard.panel
                class="lg:col-span-7"
                title="SEO Metadata Default"
                subtitle="Meta title, description, dan keywords untuk halaman utama serta halaman cadangan."
            >
                <div class="space-y-5">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <label for="meta_title" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Meta Title Default <span class="text-danger">*</span>
                            </label>
                            <span data-char-count="settings_meta_title" class="font-mono text-[11px] tabular-nums text-ink-muted">
                                {{ mb_strlen((string) old('meta_title', $settings->meta_title)) }} / 160
                            </span>
                        </div>
                        <input
                            id="meta_title"
                            name="meta_title"
                            type="text"
                            required
                            maxlength="160"
                            data-char-input="settings_meta_title"
                            data-char-max="160"
                            data-seo-preview-title-input
                            value="{{ old('meta_title', $settings->meta_title) }}"
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                        @error('meta_title')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <label for="meta_description" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Meta Description Default
                            </label>
                            <span data-char-count="settings_meta_description" class="font-mono text-[11px] tabular-nums text-ink-muted">
                                {{ mb_strlen((string) old('meta_description', $settings->meta_description ?? '')) }} / 320
                            </span>
                        </div>
                        <textarea
                            id="meta_description"
                            name="meta_description"
                            rows="4"
                            maxlength="320"
                            data-char-input="settings_meta_description"
                            data-char-max="320"
                            data-seo-preview-desc-input
                            class="mt-1.5 block w-full resize-y rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm leading-relaxed text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >{{ old('meta_description', $settings->meta_description) }}</textarea>
                        @error('meta_description')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="meta_keywords" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Meta Keywords (pisahkan dengan koma)
                        </label>
                        <input
                            id="meta_keywords"
                            name="meta_keywords"
                            type="text"
                            maxlength="255"
                            value="{{ old('meta_keywords', $settings->meta_keywords) }}"
                            placeholder="software studio, ui ux design, web development, mobile apps"
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 font-mono text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                        @error('meta_keywords')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </x-dashboard.panel>

            <x-dashboard.panel
                class="lg:col-span-5"
                title="Preview di Search Engine"
                subtitle="Perkiraan tampilan di hasil pencarian Google."
            >
                <div class="rounded-xl border border-line bg-surface-subtle p-4">
                    <p class="font-mono text-xs text-ink-muted">{{ config('app.url', 'https://loftide.com') }}</p>
                    <p data-seo-preview-title class="mt-1 text-base font-semibold text-primary">
                        {{ old('meta_title', $settings->meta_title) }}
                    </p>
                    <p data-seo-preview-desc class="mt-1.5 text-xs leading-relaxed text-ink-muted">
                        {{ old('meta_description', $settings->meta_description) }}
                    </p>
                </div>
            </x-dashboard.panel>
        </div>

        {{-- TAB 3: LANDING PAGE COPY & CAPABILITIES --}}
        <div data-settings-panel="landing" class="hidden space-y-6">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <x-dashboard.panel
                    class="lg:col-span-7"
                    title="Bagian Hero"
                    subtitle="Headline, copy pembuka, dan label tombol utama."
                >
                    <div class="space-y-4">
                        <div>
                            <label for="hero_headline" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Headline Hero <span class="text-danger">*</span>
                            </label>
                            <input
                                id="hero_headline"
                                name="hero_headline"
                                type="text"
                                required
                                value="{{ old('hero_headline', $settings->hero_headline) }}"
                                class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >
                            @error('hero_headline')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="hero_description" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Deskripsi Hero
                            </label>
                            <textarea
                                id="hero_description"
                                name="hero_description"
                                rows="3"
                                class="mt-1.5 block w-full resize-y rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm leading-relaxed text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >{{ old('hero_description', $settings->hero_description) }}</textarea>
                            @error('hero_description')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="hero_primary_cta_label" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                    Label CTA Utama <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="hero_primary_cta_label"
                                    name="hero_primary_cta_label"
                                    type="text"
                                    required
                                    value="{{ old('hero_primary_cta_label', $settings->hero_primary_cta_label) }}"
                                    class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                                >
                            </div>
                            <div>
                                <label for="hero_secondary_cta_label" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                    Label CTA Sekunder <span class="text-danger">*</span>
                                </label>
                                <input
                                    id="hero_secondary_cta_label"
                                    name="hero_secondary_cta_label"
                                    type="text"
                                    required
                                    value="{{ old('hero_secondary_cta_label', $settings->hero_secondary_cta_label) }}"
                                    class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                                >
                            </div>
                        </div>
                    </div>
                </x-dashboard.panel>

                <x-dashboard.panel
                    class="lg:col-span-5"
                    title="Copy Kontak &amp; Footer"
                    subtitle="Judul dan teks singkat untuk panel kontak dan footer."
                >
                    <div class="space-y-4">
                        <div>
                            <label for="contact_heading" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Judul Kontak <span class="text-danger">*</span>
                            </label>
                            <input
                                id="contact_heading"
                                name="contact_heading"
                                type="text"
                                required
                                value="{{ old('contact_heading', $settings->contact_heading) }}"
                                class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >
                        </div>

                        <div>
                            <label for="contact_description" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Deskripsi Kontak
                            </label>
                            <textarea
                                id="contact_description"
                                name="contact_description"
                                rows="3"
                                class="mt-1.5 block w-full resize-y rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm leading-relaxed text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >{{ old('contact_description', $settings->contact_description) }}</textarea>
                        </div>

                        <div>
                            <label for="footer_description" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Motto / Teks Footer
                            </label>
                            <input
                                id="footer_description"
                                name="footer_description"
                                type="text"
                                value="{{ old('footer_description', $settings->footer_description) }}"
                                class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >
                        </div>
                    </div>
                </x-dashboard.panel>
            </div>

            {{-- Capabilities Editor --}}
            <x-dashboard.panel
                title="Bagian Capabilities"
                subtitle="Judul, ringkasan, dan baris layanan yang tampil di band Capabilities."
            >
                <div class="grid grid-cols-1 gap-4 border-b border-line pb-5 sm:grid-cols-2">
                    <div>
                        <label for="capabilities_heading" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Judul Bagian <span class="text-danger">*</span>
                        </label>
                        <input
                            id="capabilities_heading"
                            name="capabilities_heading"
                            type="text"
                            required
                            value="{{ old('capabilities_heading', $settings->capabilities_heading) }}"
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                    </div>
                    <div>
                        <label for="capabilities_description" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Ringkasan Bagian
                        </label>
                        <input
                            id="capabilities_description"
                            name="capabilities_description"
                            type="text"
                            value="{{ old('capabilities_description', $settings->capabilities_description) }}"
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                    </div>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
                    @foreach ($capabilityInputs as $index => $cap)
                        <div class="rounded-xl border border-line bg-surface-subtle p-4">
                            <p class="font-mono text-xs font-semibold text-primary-700">
                                Layanan {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                            </p>

                            <div class="mt-3 space-y-3">
                                <div>
                                    <label class="block text-[11px] font-medium uppercase tracking-wider text-ink-muted">
                                        Judul
                                    </label>
                                    <input
                                        type="text"
                                        name="capabilities[{{ $index }}][title]"
                                        value="{{ $cap['title'] ?? '' }}"
                                        class="mt-1 block w-full rounded-lg border border-line bg-surface px-3 py-1.5 text-sm text-ink outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                                    >
                                </div>
                                <div>
                                    <label class="block text-[11px] font-medium uppercase tracking-wider text-ink-muted">
                                        Deskripsi
                                    </label>
                                    <textarea
                                        name="capabilities[{{ $index }}][description]"
                                        rows="2"
                                        class="mt-1 block w-full resize-none rounded-lg border border-line bg-surface px-3 py-1.5 text-xs leading-relaxed text-ink outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                                    >{{ $cap['description'] ?? '' }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-medium uppercase tracking-wider text-ink-muted">
                                        Tags (pisahkan dengan koma)
                                    </label>
                                    <input
                                        type="text"
                                        name="capabilities[{{ $index }}][tags_input]"
                                        value="{{ $cap['tags_input'] ?? '' }}"
                                        class="mt-1 block w-full rounded-lg border border-line bg-surface px-3 py-1.5 font-mono text-xs text-ink outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                                    >
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-dashboard.panel>

            <x-dashboard.panel
                title="Harga Paket Layanan"
                subtitle="Tampil di halaman /layanan sebagai teks harga. Kosongkan bila harga masih menunggu kesepakatan lingkup."
            >
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @foreach ($packagePriceOptions as $value => $label)
                        <div>
                            <label for="package_price_{{ $value }}" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                {{ $label }}
                            </label>
                            <input
                                id="package_price_{{ $value }}"
                                name="package_prices[{{ $value }}]"
                                type="text"
                                maxlength="60"
                                value="{{ $packagePriceInputs[$value] ?? '' }}"
                                placeholder="Mulai dari Rp ..."
                                class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >
                            @error('package_prices.' . $value)
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach
                </div>

                <p class="mt-4 text-xs leading-relaxed text-ink-muted">
                    Contoh: "Mulai dari Rp 1,5 juta". Bila dikosongkan, halaman menampilkan
                    "Harga disepakati setelah lingkup jelas."
                </p>
            </x-dashboard.panel>
        </div>

        {{-- TAB 4: CONTACT, LOCATION, WHATSAPP & SOCIAL MEDIA --}}
        <div data-settings-panel="contact" class="hidden grid-cols-1 gap-6 lg:grid-cols-12">
            <x-dashboard.panel
                class="lg:col-span-6"
                title="Lokasi, Kontak &amp; Kanal Publik"
                subtitle="Kelola kanal kontak studio, tombol WhatsApp, dan status Live Support publik."
            >
                <div class="space-y-4">
                    <div>
                        <label for="contact_email" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Email Kontak Publik <span class="text-danger">*</span>
                        </label>
                        <input
                            id="contact_email"
                            name="contact_email"
                            type="email"
                            required
                            value="{{ old('contact_email', $settings->contact_email) }}"
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 font-mono text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                        @error('contact_email')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="location" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Lokasi Studio <span class="text-danger">*</span>
                            </label>
                            <input
                                id="location"
                                name="location"
                                type="text"
                                required
                                value="{{ old('location', $settings->location) }}"
                                placeholder="Semarang, Indonesia"
                                class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >
                            @error('location')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="location_detail" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Subtitle Lokasi / Timezone
                            </label>
                            <input
                                id="location_detail"
                                name="location_detail"
                                type="text"
                                value="{{ old('location_detail', $settings->location_detail) }}"
                                placeholder="Serving clients worldwide · GMT+7 (WIB)"
                                class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >
                        </div>
                    </div>

                    <div class="border-t border-line pt-4">
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-line bg-surface-subtle p-3.5">
                            <input
                                type="checkbox"
                                name="whatsapp_enabled"
                                value="1"
                                @checked(old('whatsapp_enabled', $settings->whatsapp_enabled))
                                class="mt-0.5 h-4 w-4 rounded border-line-strong accent-primary"
                            >
                            <span>
                                <span class="block text-sm font-medium text-ink">Aktifkan CTA WhatsApp</span>
                                <span class="mt-0.5 block text-xs text-ink-muted">Tampilkan tombol WhatsApp mengambang dan link kontak di halaman publik.</span>
                            </span>
                        </label>
                    </div>

                    <div class="border-t border-line pt-4">
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-line bg-surface-subtle p-3.5">
                            <input
                                type="checkbox"
                                name="live_support_enabled"
                                value="1"
                                @checked(old('live_support_enabled', $settings->live_support_enabled))
                                class="mt-0.5 h-4 w-4 rounded border-line-strong accent-primary"
                            >
                            <span>
                                <span class="block text-sm font-medium text-ink">Aktifkan Live Support publik</span>
                                <span class="mt-0.5 block text-xs text-ink-muted">Nonaktifkan sementara untuk menyembunyikan tautan Live Support dan menutup akses chat pelanggan. Dashboard support tetap bisa digunakan tim.</span>
                            </span>
                        </label>
                        @error('live_support_enabled')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="border-t border-line pt-4">
                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-line bg-surface-subtle p-3.5">
                            <input
                                type="checkbox"
                                name="contact_form_enabled"
                                value="1"
                                @checked(old('contact_form_enabled', $settings->contact_form_enabled))
                                class="mt-0.5 h-4 w-4 rounded border-line-strong accent-primary"
                            >
                            <span>
                                <span class="block text-sm font-medium text-ink">Aktifkan bagian Kontak publik</span>
                                <span class="mt-0.5 block text-xs text-ink-muted">Nonaktifkan sementara untuk menyembunyikan menu Kontak dan form inquiry di beranda, lalu mengarahkan tombol utama ke form pesanan. Inbox dashboard tetap dapat diakses tim.</span>
                            </span>
                        </label>
                        @error('contact_form_enabled')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="whatsapp_number" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Nomor WhatsApp (format internasional tanpa +)
                        </label>
                        <input
                            id="whatsapp_number"
                            name="whatsapp_number"
                            type="text"
                            value="{{ old('whatsapp_number', $settings->whatsapp_number) }}"
                            placeholder="6285117116361"
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 font-mono text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                        @error('whatsapp_number')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="whatsapp_message" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Pesan WhatsApp Otomatis
                        </label>
                        <input
                            id="whatsapp_message"
                            name="whatsapp_message"
                            type="text"
                            value="{{ old('whatsapp_message', $settings->whatsapp_message) }}"
                            placeholder="Halo tim Loftide, saya ingin berdiskusi tentang sebuah proyek."
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                    </div>
                </div>
            </x-dashboard.panel>

            <x-dashboard.panel
                class="lg:col-span-6"
                title="Profil Sosial Media"
                subtitle="Biarkan URL kosong untuk menyembunyikan platform itu dari footer dan bagian kontak."
            >
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @foreach ($socialFields as $social)
                        <div>
                            <label for="{{ $social['name'] }}" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                {{ $social['label'] }}
                            </label>
                            <input
                                id="{{ $social['name'] }}"
                                name="{{ $social['name'] }}"
                                type="url"
                                value="{{ old($social['name'], $settings->{$social['name']}) }}"
                                placeholder="{{ $social['placeholder'] }}"
                                class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3 py-2 font-mono text-xs text-ink outline-none transition placeholder:text-ink-muted/55 focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >
                            @error($social['name'])
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </x-dashboard.panel>
        </div>
    </form>
</x-layouts.dashboard>
