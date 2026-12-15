const FONT_MAP = {
    jakarta: "'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif",
    space: "'Space Grotesk', ui-sans-serif, system-ui, sans-serif",
    playfair: "'Playfair Display', Georgia, serif",
    mono: "'JetBrains Mono', ui-monospace, monospace",
};

const RADIUS_CARD_MAP = {
    none: '4px',
    md: '12px',
    xl: '18px',
    full: '28px',
};

const RADIUS_BUTTON_MAP = {
    none: '4px',
    md: '12px',
    xl: '16px',
    full: '9999px',
};

const SHADOW_MAP = {
    none: 'none',
    soft: '0 2px 10px -2px rgba(0, 0, 0, 0.06), 0 1px 3px rgba(0, 0, 0, 0.04)',
    elevated: '0 12px 30px -10px rgba(0, 0, 0, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.08)',
    brutal: '4px 4px 0px #1C1917',
};

const ARROW_ICON_PATHS = {
    right: 'M4.5 12h15m0 0-5.5-5.5M19.5 12l-5.5 5.5',
    left: 'M19.5 12h-15m0 0 5.5 5.5M4.5 12l5.5-5.5',
    up: 'M12 19.5v-15m0 0-5.5 5.5M12 4.5l5.5 5.5',
    down: 'M12 4.5v15m0 0 5.5-5.5M12 19.5l-5.5-5.5',
    'up-right': 'M6.5 17.5 17.5 6.5m0 0H9m8.5 0V15',
};

export function getArrowIconSvg(direction = 'right', className = 'h-[1.1em] w-[1.1em]') {
    const path = ARROW_ICON_PATHS[direction] || ARROW_ICON_PATHS.right;
    return `<svg class="inline-block shrink-0 ${className}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="${path}" /></svg>`;
}

export function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

export function formatIDR(amount) {
    const num = Number(amount || 0);
    if (num <= 0) {
        return 'Gratis';
    }
    return `Rp ${Math.round(num)
        .toString()
        .replace(/\B(?=(\d{3})+(?!\d))/g, '.')}`;
}

export function getDiscountPercent(price, originalPrice) {
    const p = Number(price || 0);
    const orig = Number(originalPrice || 0);
    if (!orig || orig <= p || p <= 0) {
        return null;
    }
    return Math.round(((orig - p) / orig) * 100);
}

export function buildThemeStyleString(theme) {
    const colors = theme?.colors || {};
    const font = FONT_MAP[theme?.fontFamily] || FONT_MAP.jakarta;
    const radiusCard = RADIUS_CARD_MAP[theme?.radius] || '18px';
    const radiusBtn = RADIUS_BUTTON_MAP[theme?.radius] || '16px';
    const shadow = SHADOW_MAP[theme?.shadow] || SHADOW_MAP.soft;
    const borderWidth = theme?.buttonStyle === 'brutalist' ? '2px' : '1px';

    return [
        `--bio-font:${font}`,
        `--bio-text:${colors.text || '#0F241B'}`,
        `--bio-muted:${colors.mutedText || '#4B6358'}`,
        `--bio-accent:${colors.accent || '#0E9F6E'}`,
        `--bio-accent-text:${colors.accentText || '#FFFFFF'}`,
        `--bio-card-bg:${colors.cardBg || '#FFFFFF'}`,
        `--bio-card-hover:${colors.cardHoverBg || '#F5FBF8'}`,
        `--bio-card-border:${colors.cardBorder || 'rgba(14,159,110,0.16)'}`,
        `--bio-card-text:${colors.cardText || '#0F241B'}`,
        `--bio-card-muted:${colors.cardMutedText || '#567064'}`,
        `--bio-badge-bg:${colors.badgeBg || '#E3F8EE'}`,
        `--bio-badge-text:${colors.badgeText || '#0A734F'}`,
        `--bio-header-bg:${colors.headerBg || 'rgba(15,36,27,0.94)'}`,
        `--bio-header-text:${colors.headerText || '#FFFFFF'}`,
        `--bio-avatar-ring:${colors.avatarRing || '#FFFFFF'}`,
        `--bio-radius-card:${radiusCard}`,
        `--bio-radius-btn:${radiusBtn}`,
        `--bio-shadow:${shadow}`,
        `--bio-border-width:${borderWidth}`,
    ].join(';');
}

export function buildPatternStyleString(theme) {
    const bg = theme?.background || {};
    if (!bg.pattern || bg.pattern === 'none' || !bg.patternColor) {
        return '';
    }
    if (bg.pattern === 'dots') {
        return `background-image:radial-gradient(${bg.patternColor} 1.25px, transparent 1.25px);background-size:20px 20px;`;
    }
    if (bg.pattern === 'grid') {
        return `background-image:linear-gradient(${bg.patternColor} 1px, transparent 1px),linear-gradient(90deg, ${bg.patternColor} 1px, transparent 1px);background-size:28px 28px;`;
    }
    return '';
}

function getSocialIconSvg(platform) {
    const cls = 'h-[18px] w-[18px]';
    switch (platform) {
        case 'instagram':
            return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="${cls}"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>`;
        case 'tiktok':
            return `<svg viewBox="0 0 24 24" fill="currentColor" class="${cls}"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.27 6.27 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.76a4.85 4.85 0 0 1-1.01-.07Z"/></svg>`;
        case 'youtube':
            return `<svg viewBox="0 0 24 24" fill="currentColor" class="${cls}"><path d="M23.5 6.19a3.02 3.02 0 0 0-2.12-2.14C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.38.55A3.02 3.02 0 0 0 .5 6.19 31.6 31.6 0 0 0 0 12a31.6 31.6 0 0 0 .5 5.81 3.02 3.02 0 0 0 2.12 2.14c1.88.55 9.38.55 9.38.55s7.5 0 9.38-.55a3.02 3.02 0 0 0 2.12-2.14A31.6 31.6 0 0 0 24 12a31.6 31.6 0 0 0-.5-5.81ZM9.55 15.57V8.43L15.82 12l-6.27 3.57Z"/></svg>`;
        case 'x':
            return `<svg viewBox="0 0 24 24" fill="currentColor" class="${cls}"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>`;
        case 'linkedin':
            return `<svg viewBox="0 0 24 24" fill="currentColor" class="${cls}"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77Z"/></svg>`;
        case 'github':
            return `<svg viewBox="0 0 24 24" fill="currentColor" class="${cls}"><path d="M12 2A10 10 0 0 0 2 12c0 4.42 2.87 8.17 6.84 9.5.5.08.66-.23.66-.5v-1.69c-2.77.6-3.36-1.34-3.36-1.34-.46-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.6.07-.6 1 .07 1.53 1.03 1.53 1.03.87 1.52 2.34 1.07 2.91.83.09-.65.35-1.09.63-1.34-2.22-.25-4.55-1.11-4.55-4.92 0-1.11.38-2 1.03-2.71-.1-.25-.45-1.29.1-2.64 0 0 .84-.27 2.75 1.02.79-.22 1.65-.33 2.5-.33.85 0 1.71.11 2.5.33 1.91-1.29 2.75-1.02 2.75-1.02.55 1.35.2 2.39.1 2.64.65.71 1.03 1.6 1.03 2.71 0 3.82-2.34 4.66-4.57 4.91.36.31.69.92.69 1.85V21c0 .27.16.59.67.5C19.14 20.16 22 16.42 22 12A10 10 0 0 0 12 2Z"/></svg>`;
        case 'whatsapp':
            return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="${cls}"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>`;
        case 'email':
            return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="${cls}"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>`;
        default:
            return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="${cls}"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>`;
    }
}

function getLinkIconSvg(name) {
    const cls = 'h-[18px] w-[18px]';
    switch (name) {
        case 'sparkles':
            return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="${cls}"><path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/></svg>`;
        case 'shopping-bag':
            return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="${cls}"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>`;
        case 'code':
            return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="${cls}"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>`;
        case 'briefcase':
            return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="${cls}"><rect width="20" height="14" x="2" y="7" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>`;
        case 'users':
            return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="${cls}"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>`;
        case 'calendar':
            return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="${cls}"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg>`;
        case 'map-pin':
            return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="${cls}"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>`;
        case 'book-open':
            return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="${cls}"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>`;
        default:
            return `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="${cls}"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>`;
    }
}

function resolveBlockProducts(block, productsBySlug) {
    if (Array.isArray(block.productSlugs)) {
        return block.productSlugs
            .map((slug) => productsBySlug[slug])
            .filter(Boolean);
    }
    return Array.isArray(block.items) ? block.items : [];
}

function renderBlockHtml(block, theme, productsBySlug, openFaqKey) {
    const isGlass = theme?.buttonStyle === 'glass';
    const glassClass = isGlass ? 'backdrop-blur-md' : '';

    switch (block.type) {
        case 'section_header':
            return `
                <div class="pt-3 ${block.align === 'center' ? 'text-center' : 'px-1 text-left'}">
                    <h2 class="text-[15px] font-bold tracking-tight" style="color:var(--bio-text)">${escapeHtml(block.title || 'Judul Bagian')}</h2>
                    ${block.subtitle ? `<p class="mt-0.5 text-xs" style="color:var(--bio-muted)">${escapeHtml(block.subtitle)}</p>` : ''}
                </div>
            `;

        case 'divider':
            return `
                <div class="flex items-center gap-3 py-2">
                    <div class="h-px flex-1" style="background-color:var(--bio-card-border)"></div>
                    ${block.label ? `<span class="text-[11px] font-semibold uppercase tracking-wider" style="color:var(--bio-muted)">${escapeHtml(block.label)}</span>` : ''}
                    <div class="h-px flex-1" style="background-color:var(--bio-card-border)"></div>
                </div>
            `;

        case 'announcement':
            return `
                <div class="relative overflow-hidden p-4 ${glassClass}" style="background-color:var(--bio-card-bg);color:var(--bio-card-text);border:var(--bio-border-width) solid var(--bio-card-border);border-radius:var(--bio-radius-card);box-shadow:var(--bio-shadow);">
                    <div class="pointer-events-none absolute inset-y-0 left-0 w-1.5" style="background-color:var(--bio-accent)"></div>
                    <div class="pl-2">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            ${block.eyebrow ? `<span class="text-[10px] font-extrabold uppercase tracking-widest" style="color:var(--bio-accent)">${escapeHtml(block.eyebrow)}</span>` : '<span></span>'}
                            ${block.tag ? `<span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold" style="background-color:var(--bio-badge-bg);color:var(--bio-badge-text)">${escapeHtml(block.tag)}</span>` : ''}
                        </div>
                        <h3 class="mt-1.5 text-sm font-bold leading-snug">${escapeHtml(block.title || '')}</h3>
                        ${block.description ? `<p class="mt-1 text-xs leading-relaxed" style="color:var(--bio-card-muted)">${escapeHtml(block.description)}</p>` : ''}
                        ${block.ctaLabel ? `<span class="mt-3 inline-flex items-center gap-1 text-xs font-bold" style="color:var(--bio-accent)"><span>${escapeHtml(block.ctaLabel)}</span>${getArrowIconSvg('up-right')}</span>` : ''}
                    </div>
                </div>
            `;

        case 'featured_link':
            return `
                <div class="group overflow-hidden ${glassClass}" style="background-color:var(--bio-card-bg);color:var(--bio-card-text);border:var(--bio-border-width) solid var(--bio-card-border);border-radius:var(--bio-radius-card);box-shadow:var(--bio-shadow);">
                    <div class="relative aspect-[16/9] w-full overflow-hidden bg-zinc-200">
                        <img src="${escapeHtml(block.image || '/images/short-demo/featured-loftide.svg')}" alt="${escapeHtml(block.title)}" class="h-full w-full object-cover" />
                        ${block.badge ? `<span class="absolute left-3 top-3 rounded-full px-3 py-1 text-[11px] font-bold shadow-xs" style="background-color:var(--bio-accent);color:var(--bio-accent-text)">${escapeHtml(block.badge)}</span>` : ''}
                    </div>
                    <div class="flex items-center justify-between gap-3 p-4">
                        <div class="min-w-0">
                            <h3 class="text-[15px] font-bold leading-snug">${escapeHtml(block.title || '')}</h3>
                            ${block.subtitle ? `<p class="mt-1 text-xs leading-relaxed" style="color:var(--bio-card-muted)">${escapeHtml(block.subtitle)}</p>` : ''}
                        </div>
                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full" style="background-color:var(--bio-badge-bg);color:var(--bio-badge-text)">${getArrowIconSvg('up-right', 'h-4 w-4')}</span>
                    </div>
                </div>
            `;

        case 'link': {
            const hl = Boolean(block.highlight);
            const borderCol = hl && theme?.buttonStyle !== 'brutalist' ? 'transparent' : 'var(--bio-card-border)';
            return `
                <div class="flex items-center gap-3.5 px-4 py-3.5 ${glassClass}" style="background-color:${hl ? 'var(--bio-accent)' : 'var(--bio-card-bg)'};color:${hl ? 'var(--bio-accent-text)' : 'var(--bio-card-text)'};border:var(--bio-border-width) solid ${borderCol};border-radius:var(--bio-radius-btn);box-shadow:var(--bio-shadow);">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl" style="background-color:${hl ? 'rgba(255,255,255,0.18)' : 'var(--bio-badge-bg)'};color:${hl ? 'var(--bio-accent-text)' : 'var(--bio-badge-text)'}">
                        ${getLinkIconSvg(block.icon)}
                    </div>
                    <div class="min-w-0 flex-1 text-left">
                        <div class="flex items-center gap-2">
                            <span class="truncate text-[14px] font-semibold leading-snug">${escapeHtml(block.title || 'Judul Tautan')}</span>
                            ${block.badge ? `<span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide" style="background-color:${hl ? 'rgba(255,255,255,0.22)' : 'var(--bio-badge-bg)'};color:${hl ? 'var(--bio-accent-text)' : 'var(--bio-badge-text)'}">${escapeHtml(block.badge)}</span>` : ''}
                        </div>
                        ${block.subtitle ? `<p class="mt-0.5 truncate text-xs" style="color:${hl ? 'var(--bio-accent-text)' : 'var(--bio-card-muted)'};opacity:${hl ? '0.85' : '1'}">${escapeHtml(block.subtitle)}</p>` : ''}
                    </div>
                    <span class="inline-flex shrink-0 items-center opacity-75">${getArrowIconSvg('up-right', 'h-4 w-4')}</span>
                </div>
            `;
        }

        case 'product_list': {
            const items = resolveBlockProducts(block, productsBySlug);
            if (items.length === 0) {
                return `<div class="rounded-2xl border border-dashed p-4 text-center text-xs" style="border-color:var(--bio-card-border);color:var(--bio-muted)">Belum ada produk dipilih di blok Product List ini.</div>`;
            }
            return `<div class="space-y-3">${items
                .map((product) => {
                    const discount = getDiscountPercent(product.price, product.originalPrice);
                    return `
                        <button type="button" data-preview-product="${escapeHtml(product.slug)}" class="group flex w-full cursor-pointer items-center gap-3.5 p-3 text-left transition hover:-translate-y-0.5 ${glassClass}" style="background-color:var(--bio-card-bg);color:var(--bio-card-text);border:var(--bio-border-width) solid var(--bio-card-border);border-radius:var(--bio-radius-card);box-shadow:var(--bio-shadow);">
                            <div class="relative h-20 w-24 shrink-0 overflow-hidden rounded-xl bg-zinc-100">
                                <img src="${escapeHtml(product.thumbnail || '/images/short-demo/prod-uikit.svg')}" alt="${escapeHtml(product.title)}" class="h-full w-full object-cover" />
                                ${product.stockLeft ? `<span class="absolute bottom-1 left-1 rounded-md bg-rose-600 px-1.5 py-0.5 text-[9px] font-bold text-white">Sisa ${product.stockLeft}</span>` : ''}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5">
                                    <span class="rounded-md px-1.5 py-0.5 text-[10px] font-semibold" style="background-color:var(--bio-badge-bg);color:var(--bio-badge-text)">${escapeHtml(product.badge || product.category)}</span>
                                    ${product.rating ? `<span class="text-[11px] font-medium" style="color:var(--bio-card-muted)">&#9733; ${Number(product.rating).toFixed(1)}</span>` : ''}
                                </div>
                                <h3 class="mt-1 line-clamp-2 text-sm font-bold leading-snug">${escapeHtml(product.title)}</h3>
                                <div class="mt-1.5 flex flex-wrap items-baseline gap-1.5">
                                    <span class="text-sm font-extrabold" style="color:var(--bio-accent)">${product.isFree ? 'Gratis' : formatIDR(product.price)}</span>
                                    ${product.originalPrice && product.originalPrice > product.price ? `<span class="text-[11px] line-through opacity-65" style="color:var(--bio-card-muted)">${formatIDR(product.originalPrice)}</span>` : ''}
                                    ${discount ? `<span class="rounded bg-rose-500/15 px-1.5 py-0.5 text-[10px] font-bold text-rose-500">-${discount}%</span>` : ''}
                                </div>
                            </div>
                        </button>
                    `;
                })
                .join('')}</div>`;
        }

        case 'product_grid': {
            const items = resolveBlockProducts(block, productsBySlug);
            if (items.length === 0) {
                return `<div class="rounded-2xl border border-dashed p-4 text-center text-xs" style="border-color:var(--bio-card-border);color:var(--bio-muted)">Belum ada produk dipilih di blok Product Grid ini.</div>`;
            }
            return `<div class="grid grid-cols-2 gap-3">${items
                .map((product) => `
                    <button type="button" data-preview-product="${escapeHtml(product.slug)}" class="group flex cursor-pointer flex-col overflow-hidden text-left transition hover:-translate-y-0.5 ${glassClass}" style="background-color:var(--bio-card-bg);color:var(--bio-card-text);border:var(--bio-border-width) solid var(--bio-card-border);border-radius:var(--bio-radius-card);box-shadow:var(--bio-shadow);">
                        <div class="relative aspect-[4/3] w-full overflow-hidden bg-zinc-100">
                            <img src="${escapeHtml(product.thumbnail || '/images/short-demo/prod-uikit.svg')}" alt="${escapeHtml(product.title)}" class="h-full w-full object-cover" />
                            ${product.stockLeft ? `<span class="absolute left-2 top-2 rounded-full bg-rose-600 px-2 py-0.5 text-[10px] font-bold text-white">Sisa ${product.stockLeft}</span>` : product.badge ? `<span class="absolute left-2 top-2 rounded-full bg-zinc-950/80 px-2 py-0.5 text-[10px] font-semibold text-white">${escapeHtml(product.badge)}</span>` : ''}
                        </div>
                        <div class="flex flex-1 flex-col justify-between p-3">
                            <div>
                                <p class="text-[10px] font-semibold uppercase tracking-wide" style="color:var(--bio-card-muted)">${escapeHtml(product.category)}</p>
                                <h3 class="mt-1 line-clamp-2 text-[13px] font-bold leading-snug">${escapeHtml(product.title)}</h3>
                            </div>
                            <div class="mt-2.5">
                                <div class="flex flex-wrap items-baseline gap-1.5">
                                    <span class="text-sm font-extrabold" style="color:var(--bio-accent)">${product.isFree ? 'Gratis' : formatIDR(product.price)}</span>
                                    ${product.originalPrice && product.originalPrice > product.price ? `<span class="text-[11px] line-through opacity-65" style="color:var(--bio-card-muted)">${formatIDR(product.originalPrice)}</span>` : ''}
                                </div>
                                ${product.soldCount ? `<p class="mt-1 text-[11px]" style="color:var(--bio-card-muted)">${Number(product.soldCount).toLocaleString('id-ID')} terjual</p>` : ''}
                            </div>
                        </div>
                    </button>
                `)
                .join('')}</div>`;
        }

        case 'video_embed':
            return `
                <div class="overflow-hidden ${glassClass}" style="background-color:var(--bio-card-bg);color:var(--bio-card-text);border:var(--bio-border-width) solid var(--bio-card-border);border-radius:var(--bio-radius-card);box-shadow:var(--bio-shadow);">
                    <div class="relative aspect-video w-full overflow-hidden bg-zinc-900">
                        <img src="${escapeHtml(block.thumbnail || '/images/short-demo/prod-class.svg')}" alt="${escapeHtml(block.title)}" class="h-full w-full object-cover" />
                        <div class="absolute inset-0 flex items-center justify-center bg-black/25">
                            <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-white/95 text-zinc-950 shadow-lg">&#9654;</span>
                        </div>
                        ${block.duration ? `<span class="absolute bottom-2.5 right-2.5 rounded-md bg-black/80 px-2 py-0.5 font-mono text-[11px] font-semibold text-white">${escapeHtml(block.duration)}</span>` : ''}
                    </div>
                    <div class="p-4">
                        <h3 class="text-sm font-bold leading-snug">${escapeHtml(block.title || '')}</h3>
                        ${block.caption ? `<p class="mt-1 text-xs" style="color:var(--bio-card-muted)">${escapeHtml(block.caption)}</p>` : ''}
                    </div>
                </div>
            `;

        case 'newsletter':
            return `
                <div class="p-5 ${glassClass}" style="background-color:var(--bio-card-bg);color:var(--bio-card-text);border:var(--bio-border-width) solid var(--bio-card-border);border-radius:var(--bio-radius-card);box-shadow:var(--bio-shadow);">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl" style="background-color:var(--bio-badge-bg);color:var(--bio-badge-text)">
                            ${getSocialIconSvg('email')}
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-[15px] font-bold leading-snug">${escapeHtml(block.title || '')}</h3>
                            <p class="mt-1 text-xs leading-relaxed" style="color:var(--bio-card-muted)">${escapeHtml(block.description || '')}</p>
                        </div>
                    </div>
                    <div class="mt-4 flex flex-col gap-2.5">
                        <input type="email" disabled placeholder="${escapeHtml(block.placeholder || 'nama@email.com')}" class="h-12 w-full rounded-xl border px-4 text-sm" style="background-color:${theme?.mode === 'dark' ? 'rgba(0,0,0,0.28)' : 'rgba(0,0,0,0.03)'};border-color:var(--bio-card-border);color:var(--bio-card-text);" />
                        <button type="button" class="h-12 w-full rounded-xl px-6 text-sm font-bold" style="background-color:var(--bio-accent);color:var(--bio-accent-text)">${escapeHtml(block.buttonLabel || 'Daftar')}</button>
                    </div>
                </div>
            `;

        case 'faq': {
            const items = Array.isArray(block.items) ? block.items : [];
            return `
                <div class="space-y-2">
                    ${block.title ? `<h2 class="px-1 text-xs font-bold uppercase tracking-wider" style="color:var(--bio-muted)">${escapeHtml(block.title)}</h2>` : ''}
                    <div class="space-y-2">
                        ${items
                            .map((item, idx) => {
                                const key = `${block.id}-${idx}`;
                                const isOpen = openFaqKey === key || (openFaqKey === null && idx === 0);
                                return `
                                    <div class="overflow-hidden ${glassClass}" style="background-color:var(--bio-card-bg);color:var(--bio-card-text);border:var(--bio-border-width) solid var(--bio-card-border);border-radius:var(--bio-radius-card);box-shadow:var(--bio-shadow);">
                                        <button type="button" data-preview-faq="${escapeHtml(key)}" class="flex w-full cursor-pointer items-center justify-between gap-3 px-4 py-3.5 text-left text-sm font-semibold">
                                            <span>${escapeHtml(item.question)}</span>
                                            <span class="text-xs transition-transform ${isOpen ? 'rotate-180' : ''}">&#9662;</span>
                                        </button>
                                        ${isOpen ? `<div class="border-t px-4 pb-4 pt-2.5 text-xs leading-relaxed" style="border-color:var(--bio-card-border);color:var(--bio-card-muted)">${escapeHtml(item.answer)}</div>` : ''}
                                    </div>
                                `;
                            })
                            .join('')}
                    </div>
                </div>
            `;
        }

        default:
            return '';
    }
}

export function renderShortPagePreview(page, productsBySlug, allPages, uiState = {}) {
    const theme = page.theme || {};
    const profile = page.profile || {};
    const blocks = Array.isArray(page.blocks) ? page.blocks : [];
    const cssVars = buildThemeStyleString(theme);
    const patternStyle = buildPatternStyleString(theme);
    const isBrutalist = theme.buttonStyle === 'brutalist';
    const hasBanner = Boolean(profile.banner);
    const shortPath = page.isHome ? '' : `/${page.rawSlug || page.slug}`;
    const shortDisplayUrl = `short.loftide.com${shortPath}`;

    const stats = Array.isArray(profile.stats) ? profile.stats.filter((s) => s.label || s.value) : [];
    const socials = Array.isArray(profile.socials) ? profile.socials.filter((s) => s.url) : [];
    const waFab = profile.whatsappFab;
    const showWaFab = Boolean(waFab && waFab.enabled !== false && waFab.url);

    const footerPages = (allPages || []).slice(0, 5);
    const modalProduct = uiState.modalProductSlug ? productsBySlug[uiState.modalProductSlug] : null;

    return `
        <div class="relative min-h-[680px] w-full overflow-hidden transition-colors duration-200" style="${cssVars};font-family:var(--bio-font);background:${theme.background?.value || '#FFFFFF'};color:var(--bio-text);">
            <div class="pointer-events-none absolute inset-0" style="${patternStyle}"></div>

            <!-- Subtle Top Overlay (exact match to short-loftide: no dark bar, no theme switcher) -->
            <div class="pointer-events-none absolute inset-x-0 top-0 z-20 flex items-center justify-between p-4">
                ${
                    !page.isHome
                        ? `<span class="inline-flex h-9 items-center gap-1.5 rounded-full bg-black/35 px-3 text-xs font-semibold text-white backdrop-blur-md">${getArrowIconSvg('left')}<span>Loftide</span></span>`
                        : `<span></span>`
                }
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-black/35 text-white backdrop-blur-md">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/></svg>
                </span>
            </div>

            <div class="relative z-10 px-4 pb-16 pt-4">
                <!-- Header -->
                <header class="relative">
                    ${
                        hasBanner
                            ? `
                                <div class="relative h-36 w-full overflow-hidden" style="border-radius:var(--bio-radius-card);border:${isBrutalist ? '2px' : '1px'} solid var(--bio-card-border);">
                                    <img src="${escapeHtml(profile.banner)}" alt="Banner" class="h-full w-full object-cover" />
                                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-black/10"></div>
                                </div>
                            `
                            : ''
                    }
                    <div class="flex flex-col items-center text-center ${hasBanner ? '-mt-12 px-2' : 'pt-8 px-2'}">
                        <div class="relative h-24 w-24 overflow-hidden rounded-full" style="box-shadow:${isBrutalist ? '3px 3px 0px var(--bio-card-border)' : '0 8px 24px -6px rgba(0,0,0,0.22)'};border:4px solid var(--bio-avatar-ring);background-color:var(--bio-card-bg);">
                            <img src="${escapeHtml(profile.avatar || '/images/short-demo/avatar-loftide.svg')}" alt="${escapeHtml(profile.name)}" class="h-full w-full object-cover" />
                        </div>

                        <div class="mt-3.5 flex items-center justify-center gap-1.5">
                            <h1 class="text-xl font-bold tracking-tight" style="color:var(--bio-text)">${escapeHtml(profile.name || 'Loftide')}</h1>
                            ${
                                profile.verified
                                    ? `<svg class="h-5 w-5 shrink-0" style="color:var(--bio-accent)" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="m9 12 2 2 4-4"/></svg>`
                                    : ''
                            }
                        </div>

                        <div class="mt-1 flex flex-wrap items-center justify-center gap-2 text-xs">
                            ${profile.handle ? `<span class="font-mono font-medium" style="color:var(--bio-muted)">${escapeHtml(profile.handle)}</span>` : ''}
                            ${profile.roleTag ? `<span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold" style="background-color:var(--bio-badge-bg);color:var(--bio-badge-text)">${escapeHtml(profile.roleTag)}</span>` : ''}
                        </div>

                        ${profile.location ? `<p class="mt-1.5 text-xs" style="color:var(--bio-muted)">&#128205; ${escapeHtml(profile.location)}</p>` : ''}

                        ${profile.bio ? `<p class="mt-3 max-w-[42ch] whitespace-pre-line text-sm leading-relaxed" style="color:var(--bio-muted)">${escapeHtml(profile.bio)}</p>` : ''}

                        ${
                            stats.length > 0
                                ? `
                                    <div class="mt-4 grid w-full max-w-xs divide-x rounded-2xl px-2 py-2.5" style="grid-template-columns:repeat(${stats.length},minmax(0,1fr));background-color:var(--bio-card-bg);border:var(--bio-border-width) solid var(--bio-card-border);box-shadow:var(--bio-shadow);">
                                        ${stats
                                            .map(
                                                (st) => `
                                                    <div class="flex flex-col items-center px-2" style="border-color:var(--bio-card-border)">
                                                        <span class="text-sm font-bold tracking-tight" style="color:var(--bio-card-text)">${escapeHtml(st.value)}</span>
                                                        <span class="text-[11px]" style="color:var(--bio-card-muted)">${escapeHtml(st.label)}</span>
                                                    </div>
                                                `,
                                            )
                                            .join('')}
                                    </div>
                                `
                                : ''
                        }

                        ${
                            socials.length > 0
                                ? `
                                    <div class="mt-4 flex flex-wrap items-center justify-center gap-2">
                                        ${socials
                                            .map(
                                                (social) => `
                                                    <span title="${escapeHtml(social.label)}" class="inline-flex h-10 w-10 items-center justify-center rounded-full" style="background-color:var(--bio-card-bg);color:var(--bio-card-text);border:var(--bio-border-width) solid var(--bio-card-border);box-shadow:${isBrutalist ? '2px 2px 0px var(--bio-card-border)' : '0 2px 6px rgba(0,0,0,0.06)'};">
                                                        ${getSocialIconSvg(social.platform)}
                                                    </span>
                                                `,
                                            )
                                            .join('')}
                                    </div>
                                `
                                : ''
                        }
                    </div>
                </header>

                <!-- Dynamic Blocks -->
                <section class="mt-6 space-y-3.5">
                    ${blocks.map((block) => renderBlockHtml(block, theme, productsBySlug, uiState.openFaqKey ?? null)).join('')}
                </section>

                <!-- Official Footer -->
                ${
                    page.showBranding !== false
                        ? `
                            <footer class="mt-10 flex flex-col items-center gap-2 pb-4 text-center">
                                <div class="flex flex-wrap items-center justify-center gap-1.5">
                                    ${footerPages
                                        .map((p) => {
                                            const active = p.id === page.id;
                                            return `<span class="rounded-full px-3 py-1 text-[11px] font-semibold" style="background-color:${active ? 'var(--bio-accent)' : 'var(--bio-card-bg)'};color:${active ? 'var(--bio-accent-text)' : 'var(--bio-card-muted)'};border:1px solid ${active ? 'transparent' : 'var(--bio-card-border)'};">${escapeHtml(p.isHome ? 'Utama' : p.rawSlug || p.slug)}</span>`;
                                        })
                                        .join('')}
                                </div>
                                <p class="mt-2 text-xs font-semibold" style="color:var(--bio-text)">&#10024; Loftide Official</p>
                                <p class="font-mono text-[11px]" style="color:var(--bio-muted)">${escapeHtml(shortDisplayUrl)}</p>
                            </footer>
                        `
                        : ''
                }
            </div>

            <!-- Floating WA FAB inside preview frame -->
            ${
                showWaFab
                    ? `
                        <div class="sticky bottom-3 z-20 flex justify-end px-4 pb-2 pointer-events-none">
                            <span class="pointer-events-auto inline-flex items-center gap-2 rounded-full bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white shadow-lg">
                                ${getSocialIconSvg('whatsapp')}
                                <span>${escapeHtml(waFab.label || 'Chat Loftide')}</span>
                            </span>
                        </div>
                    `
                    : ''
            }

            <!-- Interactive Product Detail Sheet Overlay inside Preview -->
            ${
                modalProduct
                    ? `
                        <div class="absolute inset-0 z-30 flex items-end bg-black/55 backdrop-blur-[1px]" data-preview-close-modal>
                            <div class="max-h-[85%] w-full overflow-y-auto rounded-t-3xl bg-white text-zinc-900 shadow-2xl" onclick="event.stopPropagation()">
                                <div class="flex items-center justify-between border-b border-zinc-100 px-5 py-3">
                                    <span class="rounded-full bg-zinc-100 px-3 py-1 text-xs font-semibold text-zinc-700">${escapeHtml(modalProduct.category)}</span>
                                    <button type="button" data-preview-close-modal class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-zinc-100 text-zinc-600 hover:bg-zinc-200">&times;</button>
                                </div>
                                <div class="p-5">
                                    <div class="aspect-[16/10] w-full overflow-hidden rounded-2xl bg-zinc-100">
                                        <img src="${escapeHtml(modalProduct.thumbnail)}" alt="${escapeHtml(modalProduct.title)}" class="h-full w-full object-cover" />
                                    </div>
                                    <h3 class="mt-3 text-base font-bold text-zinc-950">${escapeHtml(modalProduct.title)}</h3>
                                    <div class="mt-2 flex items-baseline gap-2">
                                        <span class="text-xl font-extrabold text-emerald-700">${modalProduct.isFree ? 'Gratis' : formatIDR(modalProduct.price)}</span>
                                        ${modalProduct.originalPrice && modalProduct.originalPrice > modalProduct.price ? `<span class="text-xs text-zinc-400 line-through">${formatIDR(modalProduct.originalPrice)}</span>` : ''}
                                    </div>
                                    <p class="mt-2.5 text-xs leading-relaxed text-zinc-600">${escapeHtml(modalProduct.description)}</p>
                                    <div class="mt-4 flex gap-2">
                                        <button type="button" data-preview-go-checkout="${escapeHtml(modalProduct.slug)}" class="inline-flex h-11 flex-1 cursor-pointer items-center justify-center gap-1.5 rounded-2xl bg-emerald-600 px-4 text-xs font-bold text-white hover:bg-emerald-700">
                                            <span>${modalProduct.isFree ? 'Akses Gratis Sekarang' : 'Beli Sekarang'}</span>
                                            ${getArrowIconSvg('right')}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `
                    : ''
            }
        </div>
    `;
}

export function renderCheckoutPreview(product) {
    if (!product) {
        return `<div class="flex min-h-[600px] items-center justify-center bg-white p-8 text-center text-sm text-zinc-500">Pilih atau buat produk terlebih dahulu untuk melihat preview halaman pembelian.</div>`;
    }

    const isFree = Boolean(product.isFree || Number(product.price) <= 0);
    const discount = getDiscountPercent(product.price, product.originalPrice);

    return `
        <div class="min-h-[680px] bg-white text-zinc-950" style="font-family:'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;">
            <header class="sticky top-0 z-10 flex items-center justify-between border-b border-zinc-100 bg-white/95 px-4 py-3 backdrop-blur-md">
                <span class="inline-flex items-center gap-1 rounded-full bg-zinc-100 px-3 py-1 text-xs font-bold text-zinc-800">${getArrowIconSvg('left')}<span>Kembali</span></span>
                <span class="text-xs font-bold text-zinc-900">&#10024; Checkout Loftide</span>
                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">Aman</span>
            </header>

            <div class="space-y-5 p-4 pb-8">
                <!-- Product Summary -->
                <div class="flex gap-3 rounded-2xl border border-zinc-200 bg-zinc-50/70 p-3.5">
                    <img src="${escapeHtml(product.thumbnail)}" alt="${escapeHtml(product.title)}" class="h-18 w-22 shrink-0 rounded-xl object-cover bg-zinc-200" />
                    <div class="min-w-0 flex-1">
                        <span class="rounded-md bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-800">${escapeHtml(product.category)}</span>
                        <h3 class="mt-1 text-sm font-bold leading-snug text-zinc-950">${escapeHtml(product.title)}</h3>
                        <div class="mt-1 flex flex-wrap items-baseline gap-1.5">
                            <span class="text-sm font-extrabold text-emerald-700">${isFree ? 'Gratis' : formatIDR(product.price)}</span>
                            ${product.originalPrice && product.originalPrice > product.price ? `<span class="text-xs text-zinc-400 line-through">${formatIDR(product.originalPrice)}</span>` : ''}
                            ${discount ? `<span class="rounded bg-rose-50 px-1.5 py-0.5 text-[10px] font-bold text-rose-600">Hemat ${discount}%</span>` : ''}
                        </div>
                    </div>
                </div>

                <!-- Buyer Form Preview -->
                <div class="space-y-3">
                    <h4 class="text-sm font-bold text-zinc-950">Data Pembeli</h4>
                    <input type="text" disabled placeholder="Nama Lengkap *" class="h-12 w-full rounded-xl border border-zinc-300 bg-white px-4 text-sm" />
                    <input type="email" disabled placeholder="Alamat Email *" class="h-12 w-full rounded-xl border border-zinc-300 bg-white px-4 text-sm" />
                    <input type="tel" disabled placeholder="Nomor WhatsApp *" class="h-12 w-full rounded-xl border border-zinc-300 bg-white px-4 text-sm" />
                </div>

                ${
                    !isFree
                        ? `
                            <div class="space-y-2.5">
                                <h4 class="text-sm font-bold text-zinc-950">Kode Voucher</h4>
                                <div class="flex gap-2">
                                    <input type="text" disabled placeholder="Masukkan kode promo" class="h-12 flex-1 rounded-xl border border-zinc-300 bg-white px-4 text-sm" />
                                    <button type="button" class="h-12 rounded-xl bg-zinc-900 px-4 text-xs font-bold text-white">Terapkan</button>
                                </div>
                            </div>

                            <div class="space-y-2.5">
                                <h4 class="text-sm font-bold text-zinc-950">Metode Pembayaran</h4>
                                <div class="rounded-2xl border border-emerald-600 bg-emerald-50/50 p-3 text-xs">
                                    <span class="font-bold text-zinc-950">QRIS</span>
                                    <span class="ml-1.5 rounded-full bg-emerald-600 px-2 py-0.5 text-[10px] font-bold text-white">Instan</span>
                                    <p class="mt-0.5 text-zinc-500">GoPay, OVO, DANA, ShopeePay &amp; Mobile Banking</p>
                                </div>
                                <div class="rounded-2xl border border-zinc-200 bg-white p-3 text-xs">
                                    <span class="font-bold text-zinc-950">Virtual Account Bank</span>
                                    <p class="mt-0.5 text-zinc-500">BCA, Mandiri, BNI, BRI</p>
                                </div>
                            </div>
                        `
                        : ''
                }

                <div class="rounded-2xl border border-zinc-200 bg-zinc-50 p-4 text-sm">
                    <div class="flex justify-between text-zinc-600">
                        <span>Harga Produk</span>
                        <span class="font-semibold text-zinc-900">${isFree ? 'Gratis' : formatIDR(product.price)}</span>
                    </div>
                    <div class="mt-2 flex justify-between border-t border-zinc-200 pt-2 text-base font-extrabold">
                        <span>Total Bayar</span>
                        <span class="text-emerald-700">${isFree ? 'Gratis' : formatIDR(product.price)}</span>
                    </div>
                </div>
            </div>

            <div class="sticky bottom-0 border-t border-zinc-200 bg-white/95 px-4 py-3 backdrop-blur-md">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-[10px] text-zinc-500">Total Bayar</p>
                        <p class="text-base font-extrabold text-zinc-950">${isFree ? 'Gratis' : formatIDR(product.price)}</p>
                    </div>
                    <button type="button" class="h-12 flex-1 max-w-[210px] rounded-2xl bg-emerald-600 px-4 text-xs font-bold text-white">
                        ${isFree ? 'Klaim Akses Gratis' : 'Bayar Sekarang'}
                    </button>
                </div>
            </div>
        </div>
    `;
}
