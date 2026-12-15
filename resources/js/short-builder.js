import {
    escapeHtml,
    formatIDR,
    getArrowIconSvg,
    renderCheckoutPreview,
    renderShortPagePreview,
} from './short-preview';

const BLOCK_TYPE_META = [
    { type: 'link', label: 'Tombol Link', desc: 'Tombol tautan utama dengan ikon & badge' },
    { type: 'featured_link', label: 'Featured Card', desc: 'Kartu tautan besar dengan gambar cover' },
    { type: 'announcement', label: 'Banner Promo', desc: 'Pengumuman atau flash sale dengan aksen' },
    { type: 'product_list', label: 'Product List', desc: 'Daftar produk horizontal + harga coret' },
    { type: 'product_grid', label: 'Product Grid', desc: 'Katalog produk 2 kolom ala storefront' },
    { type: 'section_header', label: 'Section Header', desc: 'Judul & subjudul pemisah bagian' },
    { type: 'video_embed', label: 'Video Card', desc: 'Kartu preview video dengan tombol play' },
    { type: 'newsletter', label: 'Newsletter', desc: 'Form langganan email audiens' },
    { type: 'faq', label: 'FAQ Akordeon', desc: 'Daftar pertanyaan & jawaban lipat' },
    { type: 'divider', label: 'Pembatas', desc: 'Garis pemisah dengan label opsional' },
];

const LINK_ICONS = [
    { value: 'sparkles', label: 'Sparkles' },
    { value: 'shopping-bag', label: 'Shopping Bag' },
    { value: 'code', label: 'Code' },
    { value: 'briefcase', label: 'Briefcase' },
    { value: 'users', label: 'Community' },
    { value: 'calendar', label: 'Calendar' },
    { value: 'map-pin', label: 'Location' },
    { value: 'book-open', label: 'Book / Docs' },
    { value: 'link', label: 'Link' },
];

const SOCIAL_PLATFORMS = [
    'website',
    'instagram',
    'tiktok',
    'youtube',
    'whatsapp',
    'x',
    'linkedin',
    'github',
    'threads',
    'spotify',
    'email',
];

const PRODUCT_CATEGORIES = [
    'Digital Product',
    'Template',
    'Course',
    '1:1 Session',
    'Merch',
    'Event',
];

function deepClone(obj) {
    return JSON.parse(JSON.stringify(obj));
}

function createDefaultBlock(type, products) {
    const id = `blk-${Date.now()}-${Math.floor(Math.random() * 1000)}`;
    const firstSlug = products[0]?.slug ? [products[0].slug] : [];

    switch (type) {
        case 'link':
            return {
                id,
                type: 'link',
                title: 'Tautan Baru Loftide',
                subtitle: 'Deskripsi singkat tautan',
                url: 'https://loftide.com',
                icon: 'sparkles',
                badge: '',
                highlight: false,
            };
        case 'featured_link':
            return {
                id,
                type: 'featured_link',
                title: 'Highlight Utama Loftide',
                subtitle: 'Kunjungi halaman unggulan terbaru kami',
                url: 'https://loftide.com',
                image: '/images/short-demo/featured-loftide.svg',
                badge: 'Featured',
                ctaLabel: 'Lihat Detail',
            };
        case 'announcement':
            return {
                id,
                type: 'announcement',
                eyebrow: 'PROMO LOFTIDE',
                title: 'Penawaran Spesial Minggu Ini',
                description: 'Dapatkan diskon khusus untuk produk digital pilihan.',
                tag: 'Terbatas',
                ctaLabel: 'Lihat Promo',
                url: '/promo',
            };
        case 'product_list':
            return { id, type: 'product_list', productSlugs: firstSlug };
        case 'product_grid':
            return {
                id,
                type: 'product_grid',
                productSlugs: products.slice(0, 2).map((p) => p.slug),
            };
        case 'section_header':
            return {
                id,
                type: 'section_header',
                title: 'Judul Bagian Baru',
                subtitle: 'Keterangan singkat bagian ini',
                align: 'left',
            };
        case 'video_embed':
            return {
                id,
                type: 'video_embed',
                title: 'Video Preview Loftide',
                caption: 'Tonton demo singkat produk kami',
                thumbnail: '/images/short-demo/prod-class.svg',
                duration: '03:00',
                url: 'https://youtube.com',
            };
        case 'newsletter':
            return {
                id,
                type: 'newsletter',
                title: 'Dapatkan Update & Promo Loftide',
                description: 'Daftar email untuk info rilis produk & voucher spesial.',
                placeholder: 'nama@email.com',
                buttonLabel: 'Daftar',
                successMessage: 'Terima kasih! Kamu sudah terdaftar.',
            };
        case 'faq':
            return {
                id,
                type: 'faq',
                title: 'Pertanyaan Umum',
                items: [
                    {
                        question: 'Bagaimana cara mengakses produk setelah membeli?',
                        answer: 'Akses langsung dikirim otomatis ke email dan WhatsApp kamu.',
                    },
                ],
            };
        case 'divider':
        default:
            return { id, type: 'divider', label: 'Lainnya' };
    }
}

function normalizeColorForPicker(value, fallback = '#0E9F6E') {
    if (typeof value === 'string' && /^#[0-9a-fA-F]{6}$/.test(value.trim())) {
        return value.trim();
    }
    return fallback;
}

function slugify(str) {
    return String(str || '')
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
}

function initShortBuilder() {
    const root = document.querySelector('[data-short-builder]');
    const bootstrapEl = document.getElementById('short-builder-bootstrap');
    if (!root || !bootstrapEl) {
        return;
    }

    const bootstrap = JSON.parse(bootstrapEl.textContent || '{}');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const state = {
        pages: deepClone(bootstrap.pages || []),
        products: deepClone(bootstrap.products || []),
        themePresets: deepClone(bootstrap.themePresets || []),
        routes: bootstrap.routes || {},
        activePageId: bootstrap.activePageId || bootstrap.pages?.[0]?.id || null,
        activeTab: 'profile', // profile | blocks | products | theme | seo
        expandedBlockId: null,
        addBlockOpen: false,
        editingProductId: bootstrap.products?.[0]?.id || 'new',
        productDraft: null,
        previewMode: 'short', // short | checkout
        previewViewport: 'mobile', // mobile | desktop
        previewCheckoutSlug: bootstrap.products?.[0]?.slug || '',
        previewUi: {
            openFaqKey: null,
            modalProductSlug: null,
        },
        dirty: false,
        saving: false,
        savingProduct: false,
        newPageModalOpen: false,
        toast: null,
    };

    const getActivePage = () => state.pages.find((p) => p.id === state.activePageId) || state.pages[0];

    const getProductsBySlug = () => {
        const map = {};
        state.products.forEach((p) => {
            map[p.slug] = p;
        });
        return map;
    };

    const initProductDraft = (productId) => {
        state.editingProductId = productId;
        if (productId === 'new') {
            state.productDraft = {
                id: 'new',
                title: '',
                slug: '',
                subtitle: '',
                category: 'Digital Product',
                price: 149000,
                originalPrice: 249000,
                isFree: false,
                thumbnail: '/images/short-demo/prod-uikit.svg',
                badge: 'Baru',
                stockLeft: '',
                soldCount: 0,
                rating: 4.9,
                description: '',
                highlightsText: 'Akses instan setelah pembayaran\nUpdate gratis seumur hidup',
                deliveryUrl: 'https://loftide.com',
                whatsappUrl: 'https://wa.me/6281234567890',
                isActive: true,
            };
            return;
        }
        const found = state.products.find((p) => String(p.id) === String(productId));
        if (found) {
            state.productDraft = {
                ...deepClone(found),
                originalPrice: found.originalPrice ?? '',
                stockLeft: found.stockLeft ?? '',
                highlightsText: (found.highlights || []).join('\n'),
            };
        }
    };

    initProductDraft(state.editingProductId);

    const showToast = (message, tone = 'success') => {
        state.toast = { message, tone };
        renderTopNotice();
        window.clearTimeout(state._toastTimer);
        state._toastTimer = window.setTimeout(() => {
            state.toast = null;
            renderTopNotice();
        }, 3500);
    };

    const markDirty = () => {
        state.dirty = true;
        const badge = root.querySelector('[data-builder-dirty]');
        if (badge) {
            badge.classList.remove('hidden');
            badge.classList.add('inline-flex');
        }
    };

    const clearDirty = () => {
        state.dirty = false;
        const badge = root.querySelector('[data-builder-dirty]');
        if (badge) {
            badge.classList.add('hidden');
            badge.classList.remove('inline-flex');
        }
    };

    const renderTopNotice = () => {
        const container = root.querySelector('[data-builder-toast]');
        if (!container) {
            return;
        }
        if (!state.toast) {
            container.innerHTML = '';
            return;
        }
        const isErr = state.toast.tone === 'error';
        container.innerHTML = `
            <div class="mb-4 flex items-center justify-between rounded-xl border px-4 py-3 text-sm ${
                isErr
                    ? 'border-danger/30 bg-danger-soft text-danger'
                    : 'border-primary-200 bg-primary-soft text-primary-900'
            }">
                <div class="flex items-center gap-2.5">
                    <span class="h-2 w-2 rounded-full ${isErr ? 'bg-danger' : 'bg-success'}"></span>
                    <span>${escapeHtml(state.toast.message)}</span>
                </div>
            </div>
        `;
    };

    const renderPreviewOnly = () => {
        const previewHost = root.querySelector('[data-preview-canvas]');
        const previewUrlBar = root.querySelector('[data-preview-url]');
        if (!previewHost) {
            return;
        }
        const page = getActivePage();
        const productsBySlug = getProductsBySlug();

        if (state.previewMode === 'checkout') {
            let previewProduct = productsBySlug[state.previewCheckoutSlug] || state.products[0];
            if (state.activeTab === 'products' && state.productDraft && state.productDraft.title) {
                previewProduct = {
                    ...state.productDraft,
                    price: state.productDraft.isFree ? 0 : Number(state.productDraft.price || 0),
                    originalPrice: state.productDraft.originalPrice ? Number(state.productDraft.originalPrice) : null,
                    highlights: String(state.productDraft.highlightsText || '')
                        .split('\n')
                        .map((s) => s.trim())
                        .filter(Boolean),
                };
            }
            if (previewUrlBar) {
                previewUrlBar.textContent = `short.loftide.com/buy/${previewProduct?.slug || 'produk'}`;
            }
            previewHost.innerHTML = renderCheckoutPreview(previewProduct);
        } else {
            const path = page.isHome ? '' : `/${page.rawSlug || page.slug}`;
            if (previewUrlBar) {
                previewUrlBar.textContent = `short.loftide.com${path}`;
            }
            previewHost.innerHTML = renderShortPagePreview(page, productsBySlug, state.pages, state.previewUi);
        }
    };

    const uploadFile = async (file) => {
        const formData = new FormData();
        formData.append('file', file);
        const res = await fetch(state.routes.upload, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                Accept: 'application/json',
            },
            body: formData,
        });
        const data = await res.json();
        if (!res.ok) {
            throw new Error(data.message || 'Gagal mengunggah gambar.');
        }
        return data.url;
    };

    const saveCurrentPage = async () => {
        const page = getActivePage();
        if (!page || state.saving) {
            return;
        }
        state.saving = true;
        renderToolbar();

        try {
            const url = state.routes.updatePage.replace('__ID__', page.id);
            const payload = {
                title: page.title,
                slug: page.rawSlug || page.slug || 'home',
                is_home: Boolean(page.isHome),
                is_published: Boolean(page.isPublished),
                show_branding: page.showBranding !== false,
                profile: page.profile,
                theme: page.theme,
                blocks: page.blocks,
                seo: page.seo,
            };
            const res = await fetch(url, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    Accept: 'application/json',
                },
                body: JSON.stringify(payload),
            });
            const data = await res.json();
            if (!res.ok) {
                const firstErr = data.errors ? Object.values(data.errors).flat()[0] : data.message;
                throw new Error(firstErr || 'Gagal menyimpan halaman.');
            }
            if (payload.is_home) {
                state.pages.forEach((p) => {
                    p.isHome = p.id === page.id;
                });
            }
            Object.assign(page, data.page);
            clearDirty();
            showToast(data.message || 'Perubahan halaman berhasil disimpan.');
            renderToolbar();
            renderPreviewOnly();
        } catch (err) {
            showToast(err.message || 'Gagal menyimpan perubahan.', 'error');
        } finally {
            state.saving = false;
            renderToolbar();
        }
    };

    const createNewPage = async (title, slug, presetId) => {
        const preset =
            state.themePresets.find((t) => t.id === presetId) || state.themePresets[0];
        const baseProfile = deepClone(getActivePage()?.profile || {});
        baseProfile.name = title;
        baseProfile.handle = `@loftide / ${slugify(slug)}`;

        try {
            const res = await fetch(state.routes.storePage, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    Accept: 'application/json',
                },
                body: JSON.stringify({
                    title,
                    slug: slugify(slug),
                    is_home: false,
                    is_published: true,
                    show_branding: true,
                    profile: baseProfile,
                    theme: deepClone(preset),
                    blocks: [createDefaultBlock('link', state.products)],
                    seo: { title: `${title} — Loftide`, description: '' },
                }),
            });
            const data = await res.json();
            if (!res.ok) {
                const firstErr = data.errors ? Object.values(data.errors).flat()[0] : data.message;
                throw new Error(firstErr || 'Gagal membuat halaman.');
            }
            state.pages.push(data.page);
            state.activePageId = data.page.id;
            state.newPageModalOpen = false;
            clearDirty();
            showToast(data.message || 'Halaman baru berhasil dibuat.');
            renderAll();
        } catch (err) {
            showToast(err.message, 'error');
        }
    };

    const deleteCurrentPage = async () => {
        const page = getActivePage();
        if (!page || page.isHome) {
            showToast('Halaman utama tidak dapat dihapus.', 'error');
            return;
        }
        if (!window.confirm(`Hapus halaman "/${page.rawSlug}"?`)) {
            return;
        }
        try {
            const url = state.routes.destroyPage.replace('__ID__', page.id);
            const res = await fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    Accept: 'application/json',
                },
            });
            const data = await res.json();
            if (!res.ok) {
                throw new Error(data.message || 'Gagal menghapus halaman.');
            }
            state.pages = state.pages.filter((p) => p.id !== page.id);
            state.activePageId = state.pages[0]?.id || null;
            clearDirty();
            showToast(data.message || 'Halaman dihapus.');
            renderAll();
        } catch (err) {
            showToast(err.message, 'error');
        }
    };

    const saveProductDraft = async () => {
        const draft = state.productDraft;
        if (!draft || state.savingProduct) {
            return;
        }
        state.savingProduct = true;
        renderEditorPanel();

        const isNew = draft.id === 'new';
        const url = isNew
            ? state.routes.storeProduct
            : state.routes.updateProduct.replace('__ID__', draft.id);

        const payload = {
            title: draft.title,
            slug: draft.slug || slugify(draft.title),
            subtitle: draft.subtitle || '',
            category: draft.category,
            price: draft.isFree ? 0 : Number(draft.price || 0),
            original_price: draft.isFree || !draft.originalPrice ? null : Number(draft.originalPrice),
            is_free: Boolean(draft.isFree),
            thumbnail: draft.thumbnail || '/images/short-demo/prod-uikit.svg',
            badge: draft.badge || null,
            stock_left: draft.stockLeft === '' || draft.stockLeft === null ? null : Number(draft.stockLeft),
            sold_count: Number(draft.soldCount || 0),
            rating: draft.rating === '' || draft.rating === null ? null : Number(draft.rating),
            description: draft.description,
            highlights: String(draft.highlightsText || '')
                .split('\n')
                .map((s) => s.trim())
                .filter(Boolean),
            delivery_url: draft.deliveryUrl || null,
            whatsapp_url: draft.whatsappUrl || null,
            is_active: draft.isActive !== false,
        };

        try {
            const res = await fetch(url, {
                method: isNew ? 'POST' : 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    Accept: 'application/json',
                },
                body: JSON.stringify(payload),
            });
            const data = await res.json();
            if (!res.ok) {
                const firstErr = data.errors ? Object.values(data.errors).flat()[0] : data.message;
                throw new Error(firstErr || 'Gagal menyimpan produk.');
            }
            if (isNew) {
                state.products.push(data.product);
            } else {
                const idx = state.products.findIndex((p) => String(p.id) === String(data.product.id));
                if (idx >= 0) {
                    state.products[idx] = data.product;
                }
            }
            state.previewCheckoutSlug = data.product.slug;
            initProductDraft(data.product.id);
            showToast(data.message || 'Produk berhasil disimpan.');
            renderEditorPanel();
            renderPreviewOnly();
        } catch (err) {
            showToast(err.message, 'error');
        } finally {
            state.savingProduct = false;
            renderEditorPanel();
        }
    };

    const deleteProduct = async (productId) => {
        if (!window.confirm('Hapus produk ini dari katalog Loftide?')) {
            return;
        }
        try {
            const url = state.routes.destroyProduct.replace('__ID__', productId);
            const res = await fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    Accept: 'application/json',
                },
            });
            const data = await res.json();
            if (!res.ok) {
                throw new Error(data.message || 'Gagal menghapus produk.');
            }
            state.products = state.products.filter((p) => String(p.id) !== String(productId));
            initProductDraft(state.products[0]?.id || 'new');
            showToast(data.message || 'Produk berhasil dihapus.');
            renderEditorPanel();
            renderPreviewOnly();
        } catch (err) {
            showToast(err.message, 'error');
        }
    };

    const renderToolbar = () => {
        const toolbar = root.querySelector('[data-builder-toolbar]');
        if (!toolbar) {
            return;
        }
        const page = getActivePage();

        toolbar.innerHTML = `
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-line bg-surface p-3 shadow-2xs">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-1 font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-muted">Halaman:</span>
                    <div class="flex flex-wrap items-center gap-1.5">
                        ${state.pages
                            .map((p) => {
                                const active = p.id === state.activePageId;
                                return `
                                    <button type="button" data-select-page="${p.id}" class="cursor-pointer rounded-xl px-3 py-1.5 text-xs font-semibold transition ${
                                        active
                                            ? 'bg-primary text-primary-foreground shadow-2xs'
                                            : 'border border-line bg-surface-subtle text-ink-muted hover:text-ink'
                                    }">
                                        ${p.isHome ? '&#9733; ' : ''}${escapeHtml(p.isHome ? 'Utama (/)' : `/${p.rawSlug}`)}
                                    </button>
                                `;
                            })
                            .join('')}
                        <button type="button" data-open-new-page class="cursor-pointer rounded-xl border border-dashed border-line-strong px-3 py-1.5 text-xs font-semibold text-ink-muted transition hover:border-primary hover:text-primary">
                            + Halaman Baru
                        </button>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span data-builder-dirty class="${state.dirty ? 'inline-flex' : 'hidden'} items-center gap-1.5 rounded-lg border border-danger/25 bg-danger-soft px-2.5 py-1.5 font-mono text-[11px] font-semibold text-danger">
                        <span class="h-1.5 w-1.5 rounded-full bg-danger"></span>
                        Belum disimpan
                    </span>
                    ${
                        page && !page.isHome
                            ? `<button type="button" data-delete-page class="cursor-pointer rounded-xl border border-danger/25 bg-danger-soft px-3 py-2 text-xs font-semibold text-danger transition hover:bg-danger hover:text-white">Hapus</button>`
                            : ''
                    }
                    <button type="button" data-save-page ${state.saving ? 'disabled' : ''} class="cursor-pointer rounded-xl bg-primary px-4 py-2 text-xs font-bold text-primary-foreground shadow-2xs transition hover:bg-primary-hover disabled:opacity-60">
                        ${state.saving ? 'Menyimpan...' : 'Simpan Halaman'}
                    </button>
                </div>
            </div>
        `;
    };

    const fieldInputCls =
        'h-11 w-full rounded-xl border border-line bg-surface px-3.5 text-sm text-ink placeholder:text-ink-muted/60 outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/15';
    const fieldLabelCls = 'mb-1 block text-xs font-semibold text-ink';

    const renderProfileTab = (page) => {
        const profile = page.profile || {};
        const stats = Array.isArray(profile.stats) ? profile.stats : [];
        const socials = Array.isArray(profile.socials) ? profile.socials : [];
        const waFab = profile.whatsappFab || { enabled: false, label: 'Chat Loftide', url: '' };

        return `
            <div class="space-y-5">
                <!-- Identitas Halaman -->
                <div class="rounded-2xl border border-line bg-surface p-5">
                    <h3 class="text-sm font-bold text-ink">Identitas &amp; URL Short Link</h3>
                    <div class="mt-4 grid gap-3.5 sm:grid-cols-2">
                        <div>
                            <label class="${fieldLabelCls}">Judul Internal Halaman</label>
                            <input type="text" data-page-field="title" value="${escapeHtml(page.title)}" class="${fieldInputCls}" />
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Slug URL</label>
                            <div class="flex h-11 items-center rounded-xl border border-line bg-surface-subtle px-3">
                                <span class="font-mono text-xs text-ink-muted">short.loftide.com/</span>
                                <input type="text" data-page-field="rawSlug" value="${escapeHtml(page.rawSlug || '')}" class="w-full bg-transparent font-mono text-xs font-bold text-ink outline-none" />
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-5 border-t border-line pt-4 text-xs font-medium text-ink">
                        <label class="inline-flex cursor-pointer items-center gap-2">
                            <input type="checkbox" data-page-bool="isHome" ${page.isHome ? 'checked' : ''} class="h-4 w-4 accent-primary" />
                            <span>Jadikan Halaman Utama (/)</span>
                        </label>
                        <label class="inline-flex cursor-pointer items-center gap-2">
                            <input type="checkbox" data-page-bool="isPublished" ${page.isPublished ? 'checked' : ''} class="h-4 w-4 accent-primary" />
                            <span>Publikasikan Halaman</span>
                        </label>
                        <label class="inline-flex cursor-pointer items-center gap-2">
                            <input type="checkbox" data-page-bool="showBranding" ${page.showBranding !== false ? 'checked' : ''} class="h-4 w-4 accent-primary" />
                            <span>Tampilkan Footer Loftide</span>
                        </label>
                    </div>
                </div>

                <!-- Media Banner & Avatar -->
                <div class="rounded-2xl border border-line bg-surface p-5">
                    <h3 class="text-sm font-bold text-ink">Banner &amp; Avatar</h3>
                    <div class="mt-4 space-y-4">
                        <div>
                            <label class="${fieldLabelCls}">URL Banner (opsional)</label>
                            <div class="flex gap-2">
                                <input type="text" data-profile-field="banner" value="${escapeHtml(profile.banner || '')}" placeholder="/images/short-demo/banner-loftide-main.svg" class="${fieldInputCls}" />
                                <label class="inline-flex h-11 shrink-0 cursor-pointer items-center rounded-xl border border-line bg-surface-subtle px-3.5 text-xs font-semibold text-ink transition hover:bg-surface-muted">
                                    Upload
                                    <input type="file" accept="image/*" data-upload-target="profile.banner" class="hidden" />
                                </label>
                            </div>
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">URL Avatar / Logo</label>
                            <div class="flex gap-2">
                                <input type="text" data-profile-field="avatar" value="${escapeHtml(profile.avatar || '')}" class="${fieldInputCls}" />
                                <label class="inline-flex h-11 shrink-0 cursor-pointer items-center rounded-xl border border-line bg-surface-subtle px-3.5 text-xs font-semibold text-ink transition hover:bg-surface-muted">
                                    Upload
                                    <input type="file" accept="image/*" data-upload-target="profile.avatar" class="hidden" />
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profil Brand -->
                <div class="rounded-2xl border border-line bg-surface p-5">
                    <h3 class="text-sm font-bold text-ink">Profil &amp; Bio</h3>
                    <div class="mt-4 grid gap-3.5 sm:grid-cols-2">
                        <div>
                            <label class="${fieldLabelCls}">Nama Tampilan</label>
                            <input type="text" data-profile-field="name" value="${escapeHtml(profile.name || '')}" class="${fieldInputCls}" />
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Handle</label>
                            <input type="text" data-profile-field="handle" value="${escapeHtml(profile.handle || '')}" class="${fieldInputCls}" />
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Badge / Role Tag</label>
                            <input type="text" data-profile-field="roleTag" value="${escapeHtml(profile.roleTag || '')}" placeholder="Official Hub" class="${fieldInputCls}" />
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Lokasi</label>
                            <input type="text" data-profile-field="location" value="${escapeHtml(profile.location || '')}" placeholder="Indonesia" class="${fieldInputCls}" />
                        </div>
                    </div>
                    <div class="mt-3.5">
                        <label class="${fieldLabelCls}">Bio Singkat</label>
                        <textarea rows="3" data-profile-field="bio" class="w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none focus:border-primary focus:ring-2 focus:ring-primary/15">${escapeHtml(profile.bio || '')}</textarea>
                    </div>
                    <label class="mt-3 inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-ink">
                        <input type="checkbox" data-profile-bool="verified" ${profile.verified ? 'checked' : ''} class="h-4 w-4 accent-primary" />
                        <span>Tampilkan Verified Badge</span>
                    </label>
                </div>

                <!-- Statistik -->
                <div class="rounded-2xl border border-line bg-surface p-5">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-ink">Kartu Statistik</h3>
                        <button type="button" data-add-stat class="cursor-pointer rounded-lg border border-line bg-surface-subtle px-2.5 py-1 text-xs font-semibold text-ink hover:bg-surface-muted">+ Tambah Stat</button>
                    </div>
                    <div class="mt-3 space-y-2.5">
                        ${
                            stats.length === 0
                                ? '<p class="text-xs text-ink-muted">Tidak ada statistik ditampilkan.</p>'
                                : stats
                                      .map(
                                          (st, idx) => `
                                            <div class="flex items-center gap-2">
                                                <input type="text" data-stat-field="value" data-stat-idx="${idx}" value="${escapeHtml(st.value)}" placeholder="12K+" class="${fieldInputCls}" />
                                                <input type="text" data-stat-field="label" data-stat-idx="${idx}" value="${escapeHtml(st.label)}" placeholder="Pengguna" class="${fieldInputCls}" />
                                                <button type="button" data-remove-stat="${idx}" class="h-11 shrink-0 cursor-pointer rounded-xl border border-line px-3 text-xs font-bold text-danger hover:bg-danger-soft">&times;</button>
                                            </div>
                                        `,
                                      )
                                      .join('')
                        }
                    </div>
                </div>

                <!-- Sosial Media -->
                <div class="rounded-2xl border border-line bg-surface p-5">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-ink">Ikon Sosial Media</h3>
                        <button type="button" data-add-social class="cursor-pointer rounded-lg border border-line bg-surface-subtle px-2.5 py-1 text-xs font-semibold text-ink hover:bg-surface-muted">+ Tambah Sosial</button>
                    </div>
                    <div class="mt-3 space-y-2.5">
                        ${socials
                            .map(
                                (sc, idx) => `
                                    <div class="grid grid-cols-12 gap-2">
                                        <select data-social-field="platform" data-social-idx="${idx}" class="col-span-4 h-11 rounded-xl border border-line bg-surface px-2.5 text-xs font-semibold text-ink outline-none">
                                            ${SOCIAL_PLATFORMS.map((pl) => `<option value="${pl}" ${sc.platform === pl ? 'selected' : ''}>${pl}</option>`).join('')}
                                        </select>
                                        <input type="text" data-social-field="url" data-social-idx="${idx}" value="${escapeHtml(sc.url)}" placeholder="https://..." class="col-span-7 ${fieldInputCls}" />
                                        <button type="button" data-remove-social="${idx}" class="col-span-1 h-11 cursor-pointer rounded-xl border border-line text-xs font-bold text-danger hover:bg-danger-soft">&times;</button>
                                    </div>
                                `,
                            )
                            .join('')}
                    </div>
                </div>

                <!-- Floating WA FAB -->
                <div class="rounded-2xl border border-line bg-surface p-5">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-bold text-ink">Tombol WhatsApp Melayang (FAB)</h3>
                        <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-ink">
                            <input type="checkbox" data-wa-bool="enabled" ${waFab.enabled !== false && waFab.url ? 'checked' : ''} class="h-4 w-4 accent-primary" />
                            <span>Aktif</span>
                        </label>
                    </div>
                    <div class="mt-3.5 grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="${fieldLabelCls}">Label Tombol</label>
                            <input type="text" data-wa-field="label" value="${escapeHtml(waFab.label || 'Chat Loftide')}" class="${fieldInputCls}" />
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">URL WhatsApp</label>
                            <input type="text" data-wa-field="url" value="${escapeHtml(waFab.url || '')}" placeholder="https://wa.me/628..." class="${fieldInputCls}" />
                        </div>
                    </div>
                </div>
            </div>
        `;
    };

    const renderBlockEditorFields = (block, idx) => {
        switch (block.type) {
            case 'link':
                return `
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="${fieldLabelCls}">Judul Tombol</label>
                            <input type="text" data-block-field="title" data-block-idx="${idx}" value="${escapeHtml(block.title || '')}" class="${fieldInputCls}" />
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">URL Tujuan</label>
                            <input type="text" data-block-field="url" data-block-idx="${idx}" value="${escapeHtml(block.url || '')}" class="${fieldInputCls}" />
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Subtitle (opsional)</label>
                            <input type="text" data-block-field="subtitle" data-block-idx="${idx}" value="${escapeHtml(block.subtitle || '')}" class="${fieldInputCls}" />
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="${fieldLabelCls}">Ikon</label>
                                <select data-block-field="icon" data-block-idx="${idx}" class="${fieldInputCls}">
                                    ${LINK_ICONS.map((ic) => `<option value="${ic.value}" ${block.icon === ic.value ? 'selected' : ''}>${ic.label}</option>`).join('')}
                                </select>
                            </div>
                            <div>
                                <label class="${fieldLabelCls}">Badge</label>
                                <input type="text" data-block-field="badge" data-block-idx="${idx}" value="${escapeHtml(block.badge || '')}" placeholder="Promo" class="${fieldInputCls}" />
                            </div>
                        </div>
                    </div>
                    <label class="mt-3 inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-ink">
                        <input type="checkbox" data-block-bool="highlight" data-block-idx="${idx}" ${block.highlight ? 'checked' : ''} class="h-4 w-4 accent-primary" />
                        <span>Highlight dengan warna aksen tema</span>
                    </label>
                `;

            case 'featured_link':
                return `
                    <div class="space-y-3">
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="${fieldLabelCls}">Judul Kartu</label>
                                <input type="text" data-block-field="title" data-block-idx="${idx}" value="${escapeHtml(block.title || '')}" class="${fieldInputCls}" />
                            </div>
                            <div>
                                <label class="${fieldLabelCls}">Badge</label>
                                <input type="text" data-block-field="badge" data-block-idx="${idx}" value="${escapeHtml(block.badge || '')}" class="${fieldInputCls}" />
                            </div>
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Subtitle</label>
                            <input type="text" data-block-field="subtitle" data-block-idx="${idx}" value="${escapeHtml(block.subtitle || '')}" class="${fieldInputCls}" />
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">URL Tujuan</label>
                            <input type="text" data-block-field="url" data-block-idx="${idx}" value="${escapeHtml(block.url || '')}" class="${fieldInputCls}" />
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Gambar Cover</label>
                            <div class="flex gap-2">
                                <input type="text" data-block-field="image" data-block-idx="${idx}" value="${escapeHtml(block.image || '')}" class="${fieldInputCls}" />
                                <label class="inline-flex h-11 shrink-0 cursor-pointer items-center rounded-xl border border-line bg-surface-subtle px-3.5 text-xs font-semibold text-ink hover:bg-surface-muted">
                                    Upload
                                    <input type="file" accept="image/*" data-upload-block="${idx}" data-upload-field="image" class="hidden" />
                                </label>
                            </div>
                        </div>
                    </div>
                `;

            case 'announcement':
                return `
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="${fieldLabelCls}">Eyebrow (Teks Kecil Atas)</label>
                            <input type="text" data-block-field="eyebrow" data-block-idx="${idx}" value="${escapeHtml(block.eyebrow || '')}" class="${fieldInputCls}" />
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Tag / Label Kanan</label>
                            <input type="text" data-block-field="tag" data-block-idx="${idx}" value="${escapeHtml(block.tag || '')}" class="${fieldInputCls}" />
                        </div>
                        <div class="sm:col-span-2">
                            <label class="${fieldLabelCls}">Judul Promo / Pengumuman</label>
                            <input type="text" data-block-field="title" data-block-idx="${idx}" value="${escapeHtml(block.title || '')}" class="${fieldInputCls}" />
                        </div>
                        <div class="sm:col-span-2">
                            <label class="${fieldLabelCls}">Deskripsi</label>
                            <textarea rows="2" data-block-field="description" data-block-idx="${idx}" class="w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none">${escapeHtml(block.description || '')}</textarea>
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Teks CTA (opsional)</label>
                            <input type="text" data-block-field="ctaLabel" data-block-idx="${idx}" value="${escapeHtml(block.ctaLabel || '')}" class="${fieldInputCls}" />
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">URL CTA</label>
                            <input type="text" data-block-field="url" data-block-idx="${idx}" value="${escapeHtml(block.url || '')}" class="${fieldInputCls}" />
                        </div>
                    </div>
                `;

            case 'product_list':
            case 'product_grid': {
                const selectedSlugs = Array.isArray(block.productSlugs) ? block.productSlugs : [];
                return `
                    <div>
                        <p class="mb-2 text-xs text-ink-muted">Pilih produk Loftide yang ditampilkan di blok <strong>${block.type === 'product_grid' ? 'Grid 2 Kolom' : 'List Horizontal'}</strong> ini:</p>
                        <div class="space-y-2">
                            ${state.products
                                .map((prod) => {
                                    const checked = selectedSlugs.includes(prod.slug);
                                    return `
                                        <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border p-2.5 transition ${
                                            checked ? 'border-primary bg-primary-soft/60' : 'border-line bg-surface-subtle/50 hover:bg-surface-subtle'
                                        }">
                                            <div class="flex min-w-0 items-center gap-2.5">
                                                <input type="checkbox" data-block-product-toggle="${escapeHtml(prod.slug)}" data-block-idx="${idx}" ${checked ? 'checked' : ''} class="h-4 w-4 accent-primary" />
                                                <img src="${escapeHtml(prod.thumbnail)}" alt="" class="h-9 w-11 rounded-lg object-cover" />
                                                <div class="min-w-0">
                                                    <p class="truncate text-xs font-bold text-ink">${escapeHtml(prod.title)}</p>
                                                    <p class="text-[11px] text-ink-muted">${escapeHtml(prod.category)} &bull; ${prod.isFree ? 'Gratis' : formatIDR(prod.price)}</p>
                                                </div>
                                            </div>
                                        </label>
                                    `;
                                })
                                .join('')}
                        </div>
                        <button type="button" data-switch-tab="products" class="mt-3 inline-flex cursor-pointer items-center gap-1 text-xs font-semibold text-primary hover:underline"><span>+ Kelola / Tambah Produk di Tab Produk</span>${getArrowIconSvg('right')}</button>
                    </div>
                `;
            }

            case 'section_header':
                return `
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label class="${fieldLabelCls}">Judul Bagian</label>
                            <input type="text" data-block-field="title" data-block-idx="${idx}" value="${escapeHtml(block.title || '')}" class="${fieldInputCls}" />
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Perataan</label>
                            <select data-block-field="align" data-block-idx="${idx}" class="${fieldInputCls}">
                                <option value="left" ${block.align !== 'center' ? 'selected' : ''}>Rata Kiri</option>
                                <option value="center" ${block.align === 'center' ? 'selected' : ''}>Rata Tengah</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="${fieldLabelCls}">Subtitle (opsional)</label>
                            <input type="text" data-block-field="subtitle" data-block-idx="${idx}" value="${escapeHtml(block.subtitle || '')}" class="${fieldInputCls}" />
                        </div>
                    </div>
                `;

            case 'video_embed':
                return `
                    <div class="space-y-3">
                        <div class="grid gap-3 sm:grid-cols-3">
                            <div class="sm:col-span-2">
                                <label class="${fieldLabelCls}">Judul Video</label>
                                <input type="text" data-block-field="title" data-block-idx="${idx}" value="${escapeHtml(block.title || '')}" class="${fieldInputCls}" />
                            </div>
                            <div>
                                <label class="${fieldLabelCls}">Durasi</label>
                                <input type="text" data-block-field="duration" data-block-idx="${idx}" value="${escapeHtml(block.duration || '')}" placeholder="03:15" class="${fieldInputCls}" />
                            </div>
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Caption</label>
                            <input type="text" data-block-field="caption" data-block-idx="${idx}" value="${escapeHtml(block.caption || '')}" class="${fieldInputCls}" />
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">URL Video (YouTube / Vimeo)</label>
                            <input type="text" data-block-field="url" data-block-idx="${idx}" value="${escapeHtml(block.url || '')}" class="${fieldInputCls}" />
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Thumbnail Video</label>
                            <div class="flex gap-2">
                                <input type="text" data-block-field="thumbnail" data-block-idx="${idx}" value="${escapeHtml(block.thumbnail || '')}" class="${fieldInputCls}" />
                                <label class="inline-flex h-11 shrink-0 cursor-pointer items-center rounded-xl border border-line bg-surface-subtle px-3.5 text-xs font-semibold text-ink hover:bg-surface-muted">
                                    Upload
                                    <input type="file" accept="image/*" data-upload-block="${idx}" data-upload-field="thumbnail" class="hidden" />
                                </label>
                            </div>
                        </div>
                    </div>
                `;

            case 'newsletter':
                return `
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label class="${fieldLabelCls}">Judul Newsletter</label>
                            <input type="text" data-block-field="title" data-block-idx="${idx}" value="${escapeHtml(block.title || '')}" class="${fieldInputCls}" />
                        </div>
                        <div class="sm:col-span-2">
                            <label class="${fieldLabelCls}">Deskripsi</label>
                            <textarea rows="2" data-block-field="description" data-block-idx="${idx}" class="w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none">${escapeHtml(block.description || '')}</textarea>
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Placeholder Input</label>
                            <input type="text" data-block-field="placeholder" data-block-idx="${idx}" value="${escapeHtml(block.placeholder || '')}" class="${fieldInputCls}" />
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Label Tombol</label>
                            <input type="text" data-block-field="buttonLabel" data-block-idx="${idx}" value="${escapeHtml(block.buttonLabel || '')}" class="${fieldInputCls}" />
                        </div>
                    </div>
                `;

            case 'faq': {
                const items = Array.isArray(block.items) ? block.items : [];
                return `
                    <div class="space-y-3">
                        <div>
                            <label class="${fieldLabelCls}">Judul Bagian FAQ</label>
                            <input type="text" data-block-field="title" data-block-idx="${idx}" value="${escapeHtml(block.title || '')}" class="${fieldInputCls}" />
                        </div>
                        <div class="space-y-2.5">
                            ${items
                                .map(
                                    (item, faqIdx) => `
                                        <div class="rounded-xl border border-line bg-surface-subtle/60 p-3 space-y-2">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="font-mono text-[10px] font-bold uppercase text-ink-muted">FAQ #${faqIdx + 1}</span>
                                                <button type="button" data-remove-faq="${faqIdx}" data-block-idx="${idx}" class="cursor-pointer text-xs font-semibold text-danger hover:underline">Hapus</button>
                                            </div>
                                            <input type="text" data-faq-field="question" data-block-idx="${idx}" data-faq-idx="${faqIdx}" value="${escapeHtml(item.question)}" placeholder="Pertanyaan..." class="${fieldInputCls}" />
                                            <textarea rows="2" data-faq-field="answer" data-block-idx="${idx}" data-faq-idx="${faqIdx}" placeholder="Jawaban..." class="w-full rounded-xl border border-line bg-surface px-3.5 py-2 text-xs text-ink outline-none">${escapeHtml(item.answer)}</textarea>
                                        </div>
                                    `,
                                )
                                .join('')}
                        </div>
                        <button type="button" data-add-faq="${idx}" class="cursor-pointer rounded-lg border border-line bg-surface-subtle px-3 py-1.5 text-xs font-semibold text-ink hover:bg-surface-muted">+ Tambah Pertanyaan</button>
                    </div>
                `;
            }

            case 'divider':
                return `
                    <div>
                        <label class="${fieldLabelCls}">Label Pembatas (opsional)</label>
                        <input type="text" data-block-field="label" data-block-idx="${idx}" value="${escapeHtml(block.label || '')}" placeholder="Update & Bantuan" class="${fieldInputCls}" />
                    </div>
                `;

            default:
                return '';
        }
    };

    const renderBlocksTab = (page) => {
        const blocks = Array.isArray(page.blocks) ? page.blocks : [];

        return `
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-ink">Susunan Blok Konten (${blocks.length})</h3>
                        <p class="text-xs text-ink-muted">Tambah, urutkan, atau ubah semua blok di halaman short.</p>
                    </div>
                    <button type="button" data-toggle-add-block class="cursor-pointer rounded-xl bg-primary px-3.5 py-2 text-xs font-bold text-primary-foreground transition hover:bg-primary-hover">
                        ${state.addBlockOpen ? 'Tutup Pilihan' : '+ Tambah Blok'}
                    </button>
                </div>

                ${
                    state.addBlockOpen
                        ? `
                            <div class="grid gap-2 rounded-2xl border border-primary-200 bg-primary-soft/50 p-3.5 sm:grid-cols-2">
                                ${BLOCK_TYPE_META.map(
                                    (meta) => `
                                        <button type="button" data-add-block-type="${meta.type}" class="flex cursor-pointer flex-col rounded-xl border border-line bg-surface p-3 text-left transition hover:border-primary hover:shadow-xs">
                                            <span class="text-xs font-bold text-ink">${meta.label}</span>
                                            <span class="mt-0.5 text-[11px] text-ink-muted">${meta.desc}</span>
                                        </button>
                                    `,
                                ).join('')}
                            </div>
                        `
                        : ''
                }

                <div class="space-y-2.5">
                    ${blocks
                        .map((block, idx) => {
                            const expanded = state.expandedBlockId === block.id;
                            const meta = BLOCK_TYPE_META.find((m) => m.type === block.type);
                            const summary =
                                block.title ||
                                block.label ||
                                (Array.isArray(block.productSlugs) ? `${block.productSlugs.length} produk terpilih` : meta?.label || block.type);
                            return `
                                <div class="overflow-hidden rounded-2xl border border-line bg-surface transition ${expanded ? 'ring-1 ring-primary/30' : ''}">
                                    <div class="flex items-center justify-between gap-2 px-4 py-3">
                                        <button type="button" data-toggle-block="${escapeHtml(block.id)}" class="flex min-w-0 flex-1 cursor-pointer items-center gap-2.5 text-left">
                                            <span class="rounded-lg bg-surface-subtle px-2 py-1 font-mono text-[10px] font-bold uppercase text-primary">${escapeHtml(meta?.label || block.type)}</span>
                                            <span class="truncate text-sm font-semibold text-ink">${escapeHtml(summary)}</span>
                                        </button>
                                        <div class="flex shrink-0 items-center gap-1">
                                            <button type="button" data-move-block="up" data-block-idx="${idx}" ${idx === 0 ? 'disabled' : ''} title="Naik" aria-label="Pindah ke atas" class="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg border border-line text-ink-muted hover:bg-surface-subtle disabled:opacity-35">${getArrowIconSvg('up', 'h-3.5 w-3.5')}</button>
                                            <button type="button" data-move-block="down" data-block-idx="${idx}" ${idx === blocks.length - 1 ? 'disabled' : ''} title="Turun" aria-label="Pindah ke bawah" class="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-lg border border-line text-ink-muted hover:bg-surface-subtle disabled:opacity-35">${getArrowIconSvg('down', 'h-3.5 w-3.5')}</button>
                                            <button type="button" data-duplicate-block="${idx}" title="Duplikasi" class="h-7 px-2 cursor-pointer rounded-lg border border-line text-[11px] font-semibold text-ink-muted hover:bg-surface-subtle">Copy</button>
                                            <button type="button" data-delete-block="${idx}" title="Hapus" class="h-7 w-7 cursor-pointer rounded-lg border border-line text-xs font-bold text-danger hover:bg-danger-soft">&times;</button>
                                        </div>
                                    </div>
                                    ${
                                        expanded
                                            ? `<div class="border-t border-line bg-surface-subtle/35 p-4">${renderBlockEditorFields(block, idx)}</div>`
                                            : ''
                                    }
                                </div>
                            `;
                        })
                        .join('')}
                </div>
            </div>
        `;
    };

    const renderProductsTab = () => {
        const draft = state.productDraft;

        return `
            <div class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h3 class="text-sm font-bold text-ink">Katalog Produk Loftide (${state.products.length})</h3>
                        <p class="text-xs text-ink-muted">Semua produk di sini bisa dimasukkan ke blok short &amp; langsung punya halaman checkout.</p>
                    </div>
                    <button type="button" data-select-product="new" class="cursor-pointer rounded-xl bg-primary px-3.5 py-2 text-xs font-bold text-primary-foreground hover:bg-primary-hover">
                        + Produk Baru
                    </button>
                </div>

                <!-- Product Pills -->
                <div class="flex flex-wrap gap-2">
                    ${state.products
                        .map((prod) => {
                            const selected = String(state.editingProductId) === String(prod.id);
                            return `
                                <button type="button" data-select-product="${prod.id}" class="flex cursor-pointer items-center gap-2 rounded-xl border px-3 py-2 text-left text-xs font-semibold transition ${
                                    selected
                                        ? 'border-primary bg-primary text-primary-foreground'
                                        : 'border-line bg-surface text-ink hover:bg-surface-subtle'
                                }">
                                    <span class="max-w-[170px] truncate">${escapeHtml(prod.title)}</span>
                                    <span class="font-mono text-[10px] opacity-80">${prod.isFree ? 'Gratis' : formatIDR(prod.price)}</span>
                                </button>
                            `;
                        })
                        .join('')}
                </div>

                ${
                    draft
                        ? `
                            <div class="rounded-2xl border border-line bg-surface p-5 space-y-4">
                                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line pb-3">
                                    <h4 class="text-sm font-bold text-ink">${draft.id === 'new' ? 'Tambah Produk Baru' : 'Edit Produk Loftide'}</h4>
                                    <div class="flex items-center gap-2">
                                        ${
                                            draft.id !== 'new'
                                                ? `<button type="button" data-preview-checkout-of="${escapeHtml(draft.slug)}" class="cursor-pointer rounded-lg border border-line bg-surface-subtle px-2.5 py-1.5 text-xs font-semibold text-ink hover:bg-surface-muted">Preview Checkout</button>
                                                   <button type="button" data-delete-product="${draft.id}" class="cursor-pointer rounded-lg border border-danger/25 bg-danger-soft px-2.5 py-1.5 text-xs font-semibold text-danger hover:bg-danger hover:text-white">Hapus</button>`
                                                : ''
                                        }
                                    </div>
                                </div>

                                <div class="grid gap-3.5 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <label class="${fieldLabelCls}">Judul Produk</label>
                                        <input type="text" data-prod-field="title" value="${escapeHtml(draft.title || '')}" placeholder="Loftide Brand Kit Pro" class="${fieldInputCls}" />
                                    </div>
                                    <div>
                                        <label class="${fieldLabelCls}">Slug Checkout (/buy/...)</label>
                                        <input type="text" data-prod-field="slug" value="${escapeHtml(draft.slug || '')}" placeholder="loftide-brand-kit" class="${fieldInputCls} font-mono text-xs" />
                                    </div>
                                    <div>
                                        <label class="${fieldLabelCls}">Kategori</label>
                                        <select data-prod-field="category" class="${fieldInputCls}">
                                            ${PRODUCT_CATEGORIES.map((c) => `<option value="${c}" ${draft.category === c ? 'selected' : ''}>${c}</option>`).join('')}
                                        </select>
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="${fieldLabelCls}">Subtitle Singkat</label>
                                        <input type="text" data-prod-field="subtitle" value="${escapeHtml(draft.subtitle || '')}" class="${fieldInputCls}" />
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="${fieldLabelCls}">Thumbnail Produk</label>
                                        <div class="flex gap-2">
                                            <input type="text" data-prod-field="thumbnail" value="${escapeHtml(draft.thumbnail || '')}" class="${fieldInputCls}" />
                                            <label class="inline-flex h-11 shrink-0 cursor-pointer items-center rounded-xl border border-line bg-surface-subtle px-3.5 text-xs font-semibold text-ink hover:bg-surface-muted">
                                                Upload
                                                <input type="file" accept="image/*" data-upload-product-thumb class="hidden" />
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <label class="inline-flex cursor-pointer items-center gap-2 text-xs font-semibold text-ink">
                                    <input type="checkbox" data-prod-bool="isFree" ${draft.isFree ? 'checked' : ''} class="h-4 w-4 accent-primary" />
                                    <span>Produk Gratis (Rp 0)</span>
                                </label>

                                ${
                                    !draft.isFree
                                        ? `
                                            <div class="grid gap-3.5 sm:grid-cols-2">
                                                <div>
                                                    <label class="${fieldLabelCls}">Harga Jual (IDR)</label>
                                                    <input type="number" min="0" data-prod-field="price" value="${escapeHtml(draft.price ?? 0)}" class="${fieldInputCls}" />
                                                </div>
                                                <div>
                                                    <label class="${fieldLabelCls}">Harga Coret / Asli (opsional)</label>
                                                    <input type="number" min="0" data-prod-field="originalPrice" value="${escapeHtml(draft.originalPrice ?? '')}" class="${fieldInputCls}" />
                                                </div>
                                            </div>
                                        `
                                        : ''
                                }

                                <div class="grid gap-3.5 sm:grid-cols-4">
                                    <div>
                                        <label class="${fieldLabelCls}">Badge</label>
                                        <input type="text" data-prod-field="badge" value="${escapeHtml(draft.badge || '')}" placeholder="Best Seller" class="${fieldInputCls}" />
                                    </div>
                                    <div>
                                        <label class="${fieldLabelCls}">Sisa Stok</label>
                                        <input type="number" min="0" data-prod-field="stockLeft" value="${escapeHtml(draft.stockLeft ?? '')}" placeholder="Kosong = tak terbatas" class="${fieldInputCls}" />
                                    </div>
                                    <div>
                                        <label class="${fieldLabelCls}">Terjual</label>
                                        <input type="number" min="0" data-prod-field="soldCount" value="${escapeHtml(draft.soldCount ?? 0)}" class="${fieldInputCls}" />
                                    </div>
                                    <div>
                                        <label class="${fieldLabelCls}">Rating</label>
                                        <input type="number" step="0.1" min="0" max="5" data-prod-field="rating" value="${escapeHtml(draft.rating ?? 4.9)}" class="${fieldInputCls}" />
                                    </div>
                                </div>

                                <div>
                                    <label class="${fieldLabelCls}">Deskripsi Lengkap</label>
                                    <textarea rows="3" data-prod-field="description" class="w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none">${escapeHtml(draft.description || '')}</textarea>
                                </div>

                                <div>
                                    <label class="${fieldLabelCls}">Benefit / Highlights (1 baris = 1 poin)</label>
                                    <textarea rows="3" data-prod-field="highlightsText" class="w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none">${escapeHtml(draft.highlightsText || '')}</textarea>
                                </div>

                                <div class="grid gap-3.5 sm:grid-cols-2">
                                    <div>
                                        <label class="${fieldLabelCls}">Link Akses Produk (Setelah Bayar)</label>
                                        <input type="text" data-prod-field="deliveryUrl" value="${escapeHtml(draft.deliveryUrl || '')}" placeholder="https://loftide.com/downloads/..." class="${fieldInputCls}" />
                                    </div>
                                    <div>
                                        <label class="${fieldLabelCls}">URL WhatsApp CS</label>
                                        <input type="text" data-prod-field="whatsappUrl" value="${escapeHtml(draft.whatsappUrl || '')}" placeholder="https://wa.me/628..." class="${fieldInputCls}" />
                                    </div>
                                </div>

                                <div class="flex justify-end pt-2">
                                    <button type="button" data-save-product ${state.savingProduct ? 'disabled' : ''} class="cursor-pointer rounded-xl bg-primary px-5 py-2.5 text-xs font-bold text-primary-foreground transition hover:bg-primary-hover disabled:opacity-60">
                                        ${state.savingProduct ? 'Menyimpan...' : draft.id === 'new' ? 'Simpan Produk Baru' : 'Simpan Perubahan Produk'}
                                    </button>
                                </div>
                            </div>
                        `
                        : ''
                }
            </div>
        `;
    };

    const renderThemeTab = (page) => {
        const theme = page.theme || {};
        const colors = theme.colors || {};
        const bg = theme.background || {};

        const colorTokens = [
            { key: 'accent', label: 'Warna Aksen' },
            { key: 'accentText', label: 'Teks di Aksen' },
            { key: 'text', label: 'Teks Utama' },
            { key: 'mutedText', label: 'Teks Sekunder' },
            { key: 'cardBg', label: 'Background Kartu' },
            { key: 'cardBorder', label: 'Border Kartu' },
            { key: 'cardText', label: 'Teks Kartu' },
            { key: 'cardMutedText', label: 'Subteks Kartu' },
            { key: 'badgeBg', label: 'Background Badge' },
            { key: 'badgeText', label: 'Teks Badge' },
            { key: 'avatarRing', label: 'Ring Avatar' },
        ];

        return `
            <div class="space-y-5">
                <!-- 6 Preset Tema -->
                <div class="rounded-2xl border border-line bg-surface p-5">
                    <h3 class="text-sm font-bold text-ink">Preset Tema Cepat</h3>
                    <p class="mt-0.5 text-xs text-ink-muted">Pilih preset lalu sesuaikan warna, font, dan gaya sesuka hati.</p>
                    <div class="mt-3.5 grid gap-2.5 sm:grid-cols-2">
                        ${state.themePresets
                            .map((preset) => {
                                const selected = preset.id === theme.id;
                                return `
                                    <button type="button" data-apply-preset="${preset.id}" class="flex cursor-pointer items-center gap-3 rounded-xl border p-3 text-left transition ${
                                        selected
                                            ? 'border-primary bg-primary-soft/70 ring-1 ring-primary'
                                            : 'border-line bg-surface hover:bg-surface-subtle'
                                    }">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-black/10" style="background:${preset.background.value}">
                                            <span class="h-4 w-4 rounded-full" style="background:${preset.colors.accent}"></span>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-ink">${escapeHtml(preset.name)}</p>
                                            <p class="truncate text-[11px] text-ink-muted">${escapeHtml(preset.tagline)}</p>
                                        </div>
                                    </button>
                                `;
                            })
                            .join('')}
                    </div>
                </div>

                <!-- Gaya Tipografi, Tombol, Radius, Shadow -->
                <div class="rounded-2xl border border-line bg-surface p-5">
                    <h3 class="text-sm font-bold text-ink">Tipografi &amp; Gaya Kartu</h3>
                    <div class="mt-4 grid gap-3.5 sm:grid-cols-2">
                        <div>
                            <label class="${fieldLabelCls}">Mode Warna</label>
                            <select data-theme-field="mode" class="${fieldInputCls}">
                                <option value="light" ${theme.mode === 'light' ? 'selected' : ''}>Light Mode</option>
                                <option value="dark" ${theme.mode === 'dark' ? 'selected' : ''}>Dark Mode</option>
                            </select>
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Font Family</label>
                            <select data-theme-field="fontFamily" class="${fieldInputCls}">
                                <option value="jakarta" ${theme.fontFamily === 'jakarta' ? 'selected' : ''}>Plus Jakarta Sans</option>
                                <option value="space" ${theme.fontFamily === 'space' ? 'selected' : ''}>Space Grotesk</option>
                                <option value="playfair" ${theme.fontFamily === 'playfair' ? 'selected' : ''}>Playfair Display (Serif)</option>
                                <option value="mono" ${theme.fontFamily === 'mono' ? 'selected' : ''}>JetBrains Mono</option>
                            </select>
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Gaya Kartu / Tombol</label>
                            <select data-theme-field="buttonStyle" class="${fieldInputCls}">
                                <option value="filled" ${theme.buttonStyle === 'filled' ? 'selected' : ''}>Filled</option>
                                <option value="outline" ${theme.buttonStyle === 'outline' ? 'selected' : ''}>Outline</option>
                                <option value="soft" ${theme.buttonStyle === 'soft' ? 'selected' : ''}>Soft</option>
                                <option value="glass" ${theme.buttonStyle === 'glass' ? 'selected' : ''}>Glassmorphism</option>
                                <option value="brutalist" ${theme.buttonStyle === 'brutalist' ? 'selected' : ''}>Brutalist (Border Tebal)</option>
                            </select>
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Kelengkungan Sudut (Radius)</label>
                            <select data-theme-field="radius" class="${fieldInputCls}">
                                <option value="none" ${theme.radius === 'none' ? 'selected' : ''}>Tajam (4px)</option>
                                <option value="md" ${theme.radius === 'md' ? 'selected' : ''}>Sedang (12px)</option>
                                <option value="xl" ${theme.radius === 'xl' ? 'selected' : ''}>Besar (18px)</option>
                                <option value="full" ${theme.radius === 'full' ? 'selected' : ''}>Pill (Full)</option>
                            </select>
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Bayangan (Shadow)</label>
                            <select data-theme-field="shadow" class="${fieldInputCls}">
                                <option value="none" ${theme.shadow === 'none' ? 'selected' : ''}>Tanpa Shadow</option>
                                <option value="soft" ${theme.shadow === 'soft' ? 'selected' : ''}>Soft</option>
                                <option value="elevated" ${theme.shadow === 'elevated' ? 'selected' : ''}>Elevated</option>
                                <option value="brutal" ${theme.shadow === 'brutal' ? 'selected' : ''}>Brutal Offset</option>
                            </select>
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Pola Background</label>
                            <select data-bg-field="pattern" class="${fieldInputCls}">
                                <option value="none" ${bg.pattern === 'none' ? 'selected' : ''}>Polos</option>
                                <option value="dots" ${bg.pattern === 'dots' ? 'selected' : ''}>Dots (Titik)</option>
                                <option value="grid" ${bg.pattern === 'grid' ? 'selected' : ''}>Grid (Kotak)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Background & Palet Warna Detail -->
                <div class="rounded-2xl border border-line bg-surface p-5">
                    <h3 class="text-sm font-bold text-ink">Background &amp; Warna Kustom</h3>
                    <div class="mt-4 space-y-3.5">
                        <div>
                            <label class="${fieldLabelCls}">Background Halaman (Hex atau CSS Gradient)</label>
                            <div class="flex gap-2">
                                <input type="color" data-bg-color-picker value="${normalizeColorForPicker(bg.value, '#F6F6F3')}" class="h-11 w-12 shrink-0 cursor-pointer rounded-xl border border-line bg-surface p-1" />
                                <input type="text" data-bg-field="value" value="${escapeHtml(bg.value || '')}" class="${fieldInputCls} font-mono text-xs" />
                            </div>
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            ${colorTokens
                                .map(
                                    (token) => `
                                        <div>
                                            <label class="${fieldLabelCls}">${token.label}</label>
                                            <div class="flex gap-2">
                                                <input type="color" data-color-picker="${token.key}" value="${normalizeColorForPicker(colors[token.key])}" class="h-10 w-11 shrink-0 cursor-pointer rounded-xl border border-line bg-surface p-1" />
                                                <input type="text" data-color-field="${token.key}" value="${escapeHtml(colors[token.key] || '')}" class="h-10 w-full rounded-xl border border-line bg-surface px-3 font-mono text-xs text-ink outline-none focus:border-primary" />
                                            </div>
                                        </div>
                                    `,
                                )
                                .join('')}
                        </div>
                    </div>
                </div>
            </div>
        `;
    };

    const renderSeoTab = (page) => {
        const seo = page.seo || {};
        const path = page.isHome ? '' : `/${page.rawSlug || page.slug}`;

        return `
            <div class="space-y-4">
                <div class="rounded-2xl border border-line bg-surface p-5 space-y-4">
                    <h3 class="text-sm font-bold text-ink">SEO &amp; Open Graph Metadata</h3>
                    <div>
                        <label class="${fieldLabelCls}">Meta Title</label>
                        <input type="text" data-seo-field="title" value="${escapeHtml(seo.title || '')}" class="${fieldInputCls}" />
                    </div>
                    <div>
                        <label class="${fieldLabelCls}">Meta Description</label>
                        <textarea rows="3" data-seo-field="description" class="w-full rounded-xl border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none">${escapeHtml(seo.description || '')}</textarea>
                    </div>
                </div>

                <div class="rounded-2xl border border-line bg-surface p-5">
                    <p class="font-mono text-[10px] font-bold uppercase tracking-wider text-ink-muted">Preview Tampilan Google</p>
                    <div class="mt-3 rounded-xl border border-line bg-surface-subtle/50 p-4">
                        <p class="font-mono text-xs text-emerald-700">https://short.loftide.com${escapeHtml(path)}</p>
                        <p class="mt-1 text-base font-semibold text-blue-700" data-seo-preview-title>${escapeHtml(seo.title || page.title)}</p>
                        <p class="mt-1 text-xs leading-relaxed text-ink-muted" data-seo-preview-desc>${escapeHtml(seo.description || page.profile?.bio || '')}</p>
                    </div>
                </div>
            </div>
        `;
    };

    const renderEditorPanel = () => {
        const host = root.querySelector('[data-builder-editor]');
        if (!host) {
            return;
        }
        const page = getActivePage();
        if (!page) {
            host.innerHTML = '<div class="rounded-2xl border border-line bg-surface p-8 text-center text-sm text-ink-muted">Belum ada halaman.</div>';
            return;
        }

        const tabs = [
            { key: 'profile', label: 'Profil' },
            { key: 'blocks', label: `Blok (${(page.blocks || []).length})` },
            { key: 'products', label: `Produk (${state.products.length})` },
            { key: 'theme', label: 'Tema' },
            { key: 'seo', label: 'SEO' },
        ];

        let tabBody = '';
        if (state.activeTab === 'profile') {
            tabBody = renderProfileTab(page);
        } else if (state.activeTab === 'blocks') {
            tabBody = renderBlocksTab(page);
        } else if (state.activeTab === 'products') {
            tabBody = renderProductsTab();
        } else if (state.activeTab === 'theme') {
            tabBody = renderThemeTab(page);
        } else {
            tabBody = renderSeoTab(page);
        }

        host.innerHTML = `
            <div class="mb-4 flex overflow-x-auto rounded-2xl border border-line bg-surface p-1.5 shadow-2xs">
                ${tabs
                    .map((t) => {
                        const active = state.activeTab === t.key;
                        return `
                            <button type="button" data-switch-tab="${t.key}" class="flex-1 shrink-0 cursor-pointer rounded-xl px-3 py-2 text-xs font-semibold transition ${
                                active
                                    ? 'bg-primary text-primary-foreground shadow-2xs'
                                    : 'text-ink-muted hover:text-ink'
                            }">
                                ${escapeHtml(t.label)}
                            </button>
                        `;
                    })
                    .join('')}
            </div>
            ${tabBody}
        `;
    };

    const renderPreviewFrame = () => {
        const host = root.querySelector('[data-builder-preview-shell]');
        if (!host) {
            return;
        }
        const isDesktop = state.previewViewport === 'desktop';

        host.innerHTML = `
            <div class="rounded-2xl border border-line bg-surface p-4 shadow-2xs">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3">
                    <div class="inline-flex rounded-xl border border-line bg-surface-subtle p-1 text-xs font-semibold">
                        <button type="button" data-preview-mode="short" class="cursor-pointer rounded-lg px-2.5 py-1 transition ${
                            state.previewMode === 'short' ? 'bg-surface text-ink shadow-2xs' : 'text-ink-muted'
                        }">Halaman Short</button>
                        <button type="button" data-preview-mode="checkout" class="cursor-pointer rounded-lg px-2.5 py-1 transition ${
                            state.previewMode === 'checkout' ? 'bg-surface text-ink shadow-2xs' : 'text-ink-muted'
                        }">Preview Checkout</button>
                    </div>

                    <div class="inline-flex rounded-xl border border-line bg-surface-subtle p-1 text-[11px] font-semibold">
                        <button type="button" data-preview-viewport="mobile" class="cursor-pointer rounded-lg px-2.5 py-1 transition ${
                            !isDesktop ? 'bg-surface text-ink shadow-2xs' : 'text-ink-muted'
                        }">Mobile</button>
                        <button type="button" data-preview-viewport="desktop" class="cursor-pointer rounded-lg px-2.5 py-1 transition ${
                            isDesktop ? 'bg-surface text-ink shadow-2xs' : 'text-ink-muted'
                        }">Wide</button>
                    </div>
                </div>

                ${
                    state.previewMode === 'checkout'
                        ? `
                            <div class="mb-3">
                                <select data-preview-checkout-select class="h-9 w-full rounded-xl border border-line bg-surface-subtle px-3 text-xs font-semibold text-ink outline-none">
                                    ${state.products
                                        .map(
                                            (p) =>
                                                `<option value="${escapeHtml(p.slug)}" ${p.slug === state.previewCheckoutSlug ? 'selected' : ''}>Checkout: ${escapeHtml(p.title)}</option>`,
                                        )
                                        .join('')}
                                </select>
                            </div>
                        `
                        : ''
                }

                <div class="flex justify-center rounded-2xl bg-surface-subtle/80 p-3">
                    <div class="w-full overflow-hidden rounded-[34px] border-[7px] border-zinc-900 bg-zinc-900 shadow-2xl transition-all duration-200" style="max-width:${isDesktop ? '500px' : '375px'}">
                        <div class="flex items-center justify-between bg-zinc-900 px-4 py-2 text-[11px] text-zinc-300">
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                            <span data-preview-url class="truncate font-mono text-[10px] text-zinc-300">short.loftide.com</span>
                            <span class="font-mono text-[9px] uppercase text-zinc-500">Live</span>
                        </div>
                        <div data-preview-canvas class="h-[670px] overflow-y-auto bg-white"></div>
                    </div>
                </div>
            </div>
        `;
        renderPreviewOnly();
    };

    const renderNewPageModal = () => {
        const modalHost = root.querySelector('[data-builder-modal]');
        if (!modalHost) {
            return;
        }
        if (!state.newPageModalOpen) {
            modalHost.innerHTML = '';
            return;
        }
        modalHost.innerHTML = `
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs" data-close-new-page>
                <div class="w-full max-w-md rounded-2xl border border-line bg-surface p-6 shadow-2xl" onclick="event.stopPropagation()">
                    <h3 class="text-base font-bold text-ink">Buat Halaman Short Baru</h3>
                    <p class="mt-1 text-xs text-ink-muted">Contoh: halaman promo campaign, katalog khusus, atau peluncuran produk Loftide.</p>
                    <form data-new-page-form class="mt-4 space-y-3.5">
                        <div>
                            <label class="${fieldLabelCls}">Judul Halaman</label>
                            <input type="text" name="title" required placeholder="Contoh: Promo Ramadhan Loftide" class="${fieldInputCls}" />
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Slug URL</label>
                            <div class="flex h-11 items-center rounded-xl border border-line bg-surface-subtle px-3">
                                <span class="font-mono text-xs text-ink-muted">short.loftide.com/</span>
                                <input type="text" name="slug" required placeholder="promo-ramadhan" class="w-full bg-transparent font-mono text-xs font-bold text-ink outline-none" />
                            </div>
                        </div>
                        <div>
                            <label class="${fieldLabelCls}">Tema Awal</label>
                            <select name="preset" class="${fieldInputCls}">
                                ${state.themePresets.map((p) => `<option value="${p.id}">${escapeHtml(p.name)}</option>`).join('')}
                            </select>
                        </div>
                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" data-close-new-page class="cursor-pointer rounded-xl border border-line px-4 py-2 text-xs font-semibold text-ink-muted hover:bg-surface-subtle">Batal</button>
                            <button type="submit" class="cursor-pointer rounded-xl bg-primary px-4 py-2 text-xs font-bold text-primary-foreground hover:bg-primary-hover">Buat Halaman</button>
                        </div>
                    </form>
                </div>
            </div>
        `;
    };

    const renderAll = () => {
        renderTopNotice();
        renderToolbar();
        renderEditorPanel();
        renderPreviewFrame();
        renderNewPageModal();
    };

    // Event delegation for clicks
    root.addEventListener('click', (e) => {
        const target = e.target.closest('button, [data-preview-close-modal], [data-close-new-page]');
        if (!target) {
            return;
        }
        const page = getActivePage();

        if (target.hasAttribute('data-select-page')) {
            state.activePageId = Number(target.getAttribute('data-select-page'));
            state.expandedBlockId = null;
            state.previewUi.modalProductSlug = null;
            clearDirty();
            renderAll();
            return;
        }
        if (target.hasAttribute('data-open-new-page')) {
            state.newPageModalOpen = true;
            renderNewPageModal();
            return;
        }
        if (target.hasAttribute('data-close-new-page')) {
            state.newPageModalOpen = false;
            renderNewPageModal();
            return;
        }
        if (target.hasAttribute('data-save-page')) {
            saveCurrentPage();
            return;
        }
        if (target.hasAttribute('data-delete-page')) {
            deleteCurrentPage();
            return;
        }
        if (target.hasAttribute('data-switch-tab')) {
            state.activeTab = target.getAttribute('data-switch-tab');
            renderEditorPanel();
            return;
        }
        if (target.hasAttribute('data-preview-mode')) {
            state.previewMode = target.getAttribute('data-preview-mode');
            state.previewUi.modalProductSlug = null;
            renderPreviewFrame();
            return;
        }
        if (target.hasAttribute('data-preview-viewport')) {
            state.previewViewport = target.getAttribute('data-preview-viewport');
            renderPreviewFrame();
            return;
        }
        if (target.hasAttribute('data-preview-product')) {
            state.previewUi.modalProductSlug = target.getAttribute('data-preview-product');
            renderPreviewOnly();
            return;
        }
        if (target.hasAttribute('data-preview-close-modal')) {
            state.previewUi.modalProductSlug = null;
            renderPreviewOnly();
            return;
        }
        if (target.hasAttribute('data-preview-go-checkout')) {
            state.previewCheckoutSlug = target.getAttribute('data-preview-go-checkout');
            state.previewUi.modalProductSlug = null;
            state.previewMode = 'checkout';
            renderPreviewFrame();
            return;
        }
        if (target.hasAttribute('data-preview-faq')) {
            const key = target.getAttribute('data-preview-faq');
            state.previewUi.openFaqKey = state.previewUi.openFaqKey === key ? '__none__' : key;
            renderPreviewOnly();
            return;
        }

        // Profile stats & socials
        if (target.hasAttribute('data-add-stat')) {
            page.profile.stats = Array.isArray(page.profile.stats) ? page.profile.stats : [];
            page.profile.stats.push({ value: '100+', label: 'Label' });
            markDirty();
            renderEditorPanel();
            renderPreviewOnly();
            return;
        }
        if (target.hasAttribute('data-remove-stat')) {
            page.profile.stats.splice(Number(target.getAttribute('data-remove-stat')), 1);
            markDirty();
            renderEditorPanel();
            renderPreviewOnly();
            return;
        }
        if (target.hasAttribute('data-add-social')) {
            page.profile.socials = Array.isArray(page.profile.socials) ? page.profile.socials : [];
            page.profile.socials.push({ platform: 'instagram', label: 'Instagram', url: 'https://instagram.com/loftide' });
            markDirty();
            renderEditorPanel();
            renderPreviewOnly();
            return;
        }
        if (target.hasAttribute('data-remove-social')) {
            page.profile.socials.splice(Number(target.getAttribute('data-remove-social')), 1);
            markDirty();
            renderEditorPanel();
            renderPreviewOnly();
            return;
        }

        // Block actions
        if (target.hasAttribute('data-toggle-add-block')) {
            state.addBlockOpen = !state.addBlockOpen;
            renderEditorPanel();
            return;
        }
        if (target.hasAttribute('data-add-block-type')) {
            const newBlk = createDefaultBlock(target.getAttribute('data-add-block-type'), state.products);
            page.blocks.push(newBlk);
            state.expandedBlockId = newBlk.id;
            state.addBlockOpen = false;
            markDirty();
            renderEditorPanel();
            renderPreviewOnly();
            return;
        }
        if (target.hasAttribute('data-toggle-block')) {
            const id = target.getAttribute('data-toggle-block');
            state.expandedBlockId = state.expandedBlockId === id ? null : id;
            renderEditorPanel();
            return;
        }
        if (target.hasAttribute('data-move-block')) {
            const dir = target.getAttribute('data-move-block');
            const idx = Number(target.getAttribute('data-block-idx'));
            const swap = dir === 'up' ? idx - 1 : idx + 1;
            if (swap >= 0 && swap < page.blocks.length) {
                [page.blocks[idx], page.blocks[swap]] = [page.blocks[swap], page.blocks[idx]];
                markDirty();
                renderEditorPanel();
                renderPreviewOnly();
            }
            return;
        }
        if (target.hasAttribute('data-duplicate-block')) {
            const idx = Number(target.getAttribute('data-duplicate-block'));
            const clone = deepClone(page.blocks[idx]);
            clone.id = `blk-${Date.now()}-${Math.floor(Math.random() * 1000)}`;
            page.blocks.splice(idx + 1, 0, clone);
            state.expandedBlockId = clone.id;
            markDirty();
            renderEditorPanel();
            renderPreviewOnly();
            return;
        }
        if (target.hasAttribute('data-delete-block')) {
            const idx = Number(target.getAttribute('data-delete-block'));
            page.blocks.splice(idx, 1);
            markDirty();
            renderEditorPanel();
            renderPreviewOnly();
            return;
        }
        if (target.hasAttribute('data-add-faq')) {
            const idx = Number(target.getAttribute('data-add-faq'));
            page.blocks[idx].items = Array.isArray(page.blocks[idx].items) ? page.blocks[idx].items : [];
            page.blocks[idx].items.push({ question: 'Pertanyaan baru?', answer: 'Jawaban singkat.' });
            markDirty();
            renderEditorPanel();
            renderPreviewOnly();
            return;
        }
        if (target.hasAttribute('data-remove-faq')) {
            const idx = Number(target.getAttribute('data-block-idx'));
            const faqIdx = Number(target.getAttribute('data-remove-faq'));
            page.blocks[idx].items.splice(faqIdx, 1);
            markDirty();
            renderEditorPanel();
            renderPreviewOnly();
            return;
        }

        // Theme preset apply
        if (target.hasAttribute('data-apply-preset')) {
            const presetId = target.getAttribute('data-apply-preset');
            const preset = state.themePresets.find((t) => t.id === presetId);
            if (preset) {
                page.theme = deepClone(preset);
                markDirty();
                renderEditorPanel();
                renderPreviewOnly();
            }
            return;
        }

        // Product CRUD
        if (target.hasAttribute('data-select-product')) {
            const id = target.getAttribute('data-select-product');
            initProductDraft(id);
            renderEditorPanel();
            if (state.previewMode === 'checkout') {
                renderPreviewOnly();
            }
            return;
        }
        if (target.hasAttribute('data-save-product')) {
            saveProductDraft();
            return;
        }
        if (target.hasAttribute('data-delete-product')) {
            deleteProduct(target.getAttribute('data-delete-product'));
            return;
        }
        if (target.hasAttribute('data-preview-checkout-of')) {
            state.previewCheckoutSlug = target.getAttribute('data-preview-checkout-of');
            state.previewMode = 'checkout';
            renderPreviewFrame();
            return;
        }
    });

    // Live input sync (updates preview immediately without re-rendering editor DOM!)
    root.addEventListener('input', (e) => {
        const el = e.target;
        const page = getActivePage();
        if (!page) {
            return;
        }

        if (el.hasAttribute('data-page-field')) {
            const field = el.getAttribute('data-page-field');
            page[field] = el.value;
            if (field === 'rawSlug') {
                page.slug = page.isHome ? '' : slugify(el.value);
            }
            markDirty();
            renderPreviewOnly();
            return;
        }

        if (el.hasAttribute('data-profile-field')) {
            page.profile[el.getAttribute('data-profile-field')] = el.value;
            markDirty();
            renderPreviewOnly();
            return;
        }

        if (el.hasAttribute('data-stat-field')) {
            const idx = Number(el.getAttribute('data-stat-idx'));
            page.profile.stats[idx][el.getAttribute('data-stat-field')] = el.value;
            markDirty();
            renderPreviewOnly();
            return;
        }

        if (el.hasAttribute('data-social-field')) {
            const idx = Number(el.getAttribute('data-social-idx'));
            const field = el.getAttribute('data-social-field');
            page.profile.socials[idx][field] = el.value;
            if (field === 'platform') {
                page.profile.socials[idx].label = el.value;
            }
            markDirty();
            renderPreviewOnly();
            return;
        }

        if (el.hasAttribute('data-wa-field')) {
            page.profile.whatsappFab = page.profile.whatsappFab || { enabled: true, label: 'Chat Loftide', url: '' };
            page.profile.whatsappFab[el.getAttribute('data-wa-field')] = el.value;
            markDirty();
            renderPreviewOnly();
            return;
        }

        if (el.hasAttribute('data-block-field')) {
            const idx = Number(el.getAttribute('data-block-idx'));
            page.blocks[idx][el.getAttribute('data-block-field')] = el.value;
            markDirty();
            renderPreviewOnly();
            return;
        }

        if (el.hasAttribute('data-faq-field')) {
            const idx = Number(el.getAttribute('data-block-idx'));
            const faqIdx = Number(el.getAttribute('data-faq-idx'));
            page.blocks[idx].items[faqIdx][el.getAttribute('data-faq-field')] = el.value;
            markDirty();
            renderPreviewOnly();
            return;
        }

        if (el.hasAttribute('data-bg-field')) {
            page.theme.background[el.getAttribute('data-bg-field')] = el.value;
            markDirty();
            renderPreviewOnly();
            return;
        }

        if (el.hasAttribute('data-bg-color-picker')) {
            page.theme.background.value = el.value;
            const textInput = root.querySelector('[data-bg-field="value"]');
            if (textInput) {
                textInput.value = el.value;
            }
            markDirty();
            renderPreviewOnly();
            return;
        }

        if (el.hasAttribute('data-color-picker')) {
            const key = el.getAttribute('data-color-picker');
            page.theme.colors[key] = el.value;
            const textInput = root.querySelector(`[data-color-field="${key}"]`);
            if (textInput) {
                textInput.value = el.value;
            }
            markDirty();
            renderPreviewOnly();
            return;
        }

        if (el.hasAttribute('data-color-field')) {
            const key = el.getAttribute('data-color-field');
            page.theme.colors[key] = el.value;
            markDirty();
            renderPreviewOnly();
            return;
        }

        if (el.hasAttribute('data-seo-field')) {
            const field = el.getAttribute('data-seo-field');
            page.seo = page.seo || {};
            page.seo[field] = el.value;
            if (field === 'title') {
                const prev = root.querySelector('[data-seo-preview-title]');
                if (prev) prev.textContent = el.value || page.title;
            }
            if (field === 'description') {
                const prev = root.querySelector('[data-seo-preview-desc]');
                if (prev) prev.textContent = el.value;
            }
            markDirty();
            return;
        }

        if (el.hasAttribute('data-prod-field') && state.productDraft) {
            const field = el.getAttribute('data-prod-field');
            state.productDraft[field] = el.value;
            if (field === 'title' && state.productDraft.id === 'new') {
                const slugEl = root.querySelector('[data-prod-field="slug"]');
                if (slugEl && !slugEl.dataset.touched) {
                    state.productDraft.slug = slugify(el.value);
                    slugEl.value = state.productDraft.slug;
                }
            }
            if (field === 'slug') {
                el.dataset.touched = '1';
            }
            if (state.previewMode === 'checkout') {
                renderPreviewOnly();
            }
        }
    });

    // Change events (checkboxes, selects, file uploads)
    root.addEventListener('change', async (e) => {
        const el = e.target;
        const page = getActivePage();
        if (!page) {
            return;
        }

        if (el.hasAttribute('data-page-bool')) {
            const field = el.getAttribute('data-page-bool');
            page[field] = el.checked;
            markDirty();
            renderPreviewOnly();
            return;
        }
        if (el.hasAttribute('data-profile-bool')) {
            page.profile[el.getAttribute('data-profile-bool')] = el.checked;
            markDirty();
            renderPreviewOnly();
            return;
        }
        if (el.hasAttribute('data-wa-bool')) {
            page.profile.whatsappFab = page.profile.whatsappFab || { enabled: true, label: 'Chat Loftide', url: '' };
            page.profile.whatsappFab.enabled = el.checked;
            markDirty();
            renderPreviewOnly();
            return;
        }
        if (el.hasAttribute('data-block-bool')) {
            const idx = Number(el.getAttribute('data-block-idx'));
            page.blocks[idx][el.getAttribute('data-block-bool')] = el.checked;
            markDirty();
            renderPreviewOnly();
            return;
        }
        if (el.hasAttribute('data-block-product-toggle')) {
            const slug = el.getAttribute('data-block-product-toggle');
            const idx = Number(el.getAttribute('data-block-idx'));
            const current = Array.isArray(page.blocks[idx].productSlugs) ? [...page.blocks[idx].productSlugs] : [];
            if (el.checked && !current.includes(slug)) {
                current.push(slug);
            } else if (!el.checked) {
                const pos = current.indexOf(slug);
                if (pos >= 0) current.splice(pos, 1);
            }
            page.blocks[idx].productSlugs = current;
            markDirty();
            renderEditorPanel();
            renderPreviewOnly();
            return;
        }
        if (el.hasAttribute('data-theme-field')) {
            page.theme[el.getAttribute('data-theme-field')] = el.value;
            markDirty();
            renderPreviewOnly();
            return;
        }
        if (el.hasAttribute('data-prod-bool') && state.productDraft) {
            state.productDraft[el.getAttribute('data-prod-bool')] = el.checked;
            renderEditorPanel();
            if (state.previewMode === 'checkout') {
                renderPreviewOnly();
            }
            return;
        }
        if (el.hasAttribute('data-preview-checkout-select')) {
            state.previewCheckoutSlug = el.value;
            renderPreviewOnly();
            return;
        }

        // File uploads
        if (el.hasAttribute('data-upload-target') && el.files?.[0]) {
            try {
                const uploadedUrl = await uploadFile(el.files[0]);
                const targetPath = el.getAttribute('data-upload-target');
                if (targetPath === 'profile.banner') page.profile.banner = uploadedUrl;
                if (targetPath === 'profile.avatar') page.profile.avatar = uploadedUrl;
                markDirty();
                renderEditorPanel();
                renderPreviewOnly();
                showToast('Gambar berhasil diunggah.');
            } catch (err) {
                showToast(err.message, 'error');
            }
            return;
        }
        if (el.hasAttribute('data-upload-block') && el.files?.[0]) {
            try {
                const uploadedUrl = await uploadFile(el.files[0]);
                const idx = Number(el.getAttribute('data-upload-block'));
                const field = el.getAttribute('data-upload-field');
                page.blocks[idx][field] = uploadedUrl;
                markDirty();
                renderEditorPanel();
                renderPreviewOnly();
                showToast('Gambar blok berhasil diunggah.');
            } catch (err) {
                showToast(err.message, 'error');
            }
            return;
        }
        if (el.hasAttribute('data-upload-product-thumb') && el.files?.[0] && state.productDraft) {
            try {
                const uploadedUrl = await uploadFile(el.files[0]);
                state.productDraft.thumbnail = uploadedUrl;
                renderEditorPanel();
                if (state.previewMode === 'checkout') {
                    renderPreviewOnly();
                }
                showToast('Thumbnail produk berhasil diunggah.');
            } catch (err) {
                showToast(err.message, 'error');
            }
        }
    });

    // Submit for New Page modal
    root.addEventListener('submit', (e) => {
        const form = e.target.closest('[data-new-page-form]');
        if (!form) {
            return;
        }
        e.preventDefault();
        const fd = new FormData(form);
        createNewPage(
            String(fd.get('title') || ''),
            String(fd.get('slug') || ''),
            String(fd.get('preset') || 'storefront-emerald'),
        );
    });

    renderAll();
}

document.addEventListener('DOMContentLoaded', initShortBuilder);
