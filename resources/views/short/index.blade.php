<x-layouts.dashboard
    :title="'Short Links Studio - ' . $siteSettings->site_name"
    section="Publishing"
    heading="Short Links Studio"
    description="Kustomisasi halaman short link, blok konten, produk, dan tema Loftide dengan live preview identik."
    active="short"
>
    {{-- Fonts matching short-loftide so preview typography is 1:1 --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    @php
        $bootstrapPayload = [
            'pages' => $pagesPayload,
            'products' => $productsPayload,
            'themePresets' => $themePresets,
            'activePageId' => $activePageId,
            'routes' => [
                'storePage' => route('short.pages.store'),
                'updatePage' => route('short.pages.update', ['shortPage' => '__ID__']),
                'destroyPage' => route('short.pages.destroy', ['shortPage' => '__ID__']),
                'upload' => route('short.upload'),
                'storeProduct' => route('short.products.store'),
                'updateProduct' => route('short.products.update', ['shortProduct' => '__ID__']),
                'destroyProduct' => route('short.products.destroy', ['shortProduct' => '__ID__']),
            ],
        ];
    @endphp

    <script type="application/json" id="short-builder-bootstrap">@json($bootstrapPayload)</script>

    <div data-short-builder class="space-y-4">
        <div data-builder-toast></div>

        {{-- Top Page Switcher & Save Toolbar --}}
        <div data-builder-toolbar></div>

        {{-- Split-Screen Builder: Left Customizer | Right Sticky 1:1 Live Preview --}}
        <div class="grid items-start gap-6 xl:grid-cols-12">
            <div data-builder-editor class="min-w-0 xl:col-span-7"></div>
            <div data-builder-preview-shell class="min-w-0 xl:sticky xl:top-20 xl:col-span-5"></div>
        </div>

        {{-- Modal Host --}}
        <div data-builder-modal></div>
    </div>
</x-layouts.dashboard>
