import './echo';
import './short-builder';

const SVG_NS = 'http://www.w3.org/2000/svg';

const CHART_DATASETS = {
    '7d': {
        points: [
            { label: 'Dec 05', views: 468, leads: 2 },
            { label: 'Dec 06', views: 512, leads: 3 },
            { label: 'Dec 07', views: 445, leads: 1 },
            { label: 'Dec 08', views: 590, leads: 4 },
            { label: 'Dec 09', views: 742, leads: 5 },
            { label: 'Dec 10', views: 684, leads: 3 },
            { label: 'Dec 11', views: 625, leads: 4 },
        ],
    },
    '30d': {
        points: [
            { label: 'Nov 13', views: 340, leads: 3 },
            { label: 'Nov 16', views: 412, leads: 4 },
            { label: 'Nov 19', views: 388, leads: 3 },
            { label: 'Nov 22', views: 495, leads: 5 },
            { label: 'Nov 25', views: 530, leads: 6 },
            { label: 'Nov 28', views: 462, leads: 4 },
            { label: 'Dec 01', views: 584, leads: 7 },
            { label: 'Dec 04', views: 618, leads: 6 },
            { label: 'Dec 07', views: 540, leads: 5 },
            { label: 'Dec 09', views: 742, leads: 8 },
            { label: 'Dec 11', views: 668, leads: 5 },
        ],
    },
    '90d': {
        points: [
            { label: 'Sep 15', views: 290, leads: 9 },
            { label: 'Sep 25', views: 348, leads: 12 },
            { label: 'Oct 05', views: 410, leads: 15 },
            { label: 'Oct 15', views: 382, leads: 13 },
            { label: 'Oct 25', views: 476, leads: 18 },
            { label: 'Nov 04', views: 520, leads: 19 },
            { label: 'Nov 14', views: 498, leads: 17 },
            { label: 'Nov 24', views: 612, leads: 24 },
            { label: 'Dec 04', views: 688, leads: 26 },
            { label: 'Dec 11', views: 742, leads: 28 },
        ],
    },
};

function createSvgElement(tag, attributes = {}) {
    const element = document.createElementNS(SVG_NS, tag);
    Object.entries(attributes).forEach(([key, value]) => {
        element.setAttribute(key, String(value));
    });
    return element;
}

function buildSmoothPath(coords) {
    if (coords.length === 0) {
        return '';
    }
    if (coords.length === 1) {
        return `M ${coords[0].x} ${coords[0].y}`;
    }

    let path = `M ${coords[0].x.toFixed(2)} ${coords[0].y.toFixed(2)}`;
    const tension = 0.22;

    for (let i = 0; i < coords.length - 1; i += 1) {
        const p0 = coords[i - 1] ?? coords[i];
        const p1 = coords[i];
        const p2 = coords[i + 1];
        const p3 = coords[i + 2] ?? p2;

        const cp1x = p1.x + (p2.x - p0.x) * tension;
        const cp1y = p1.y + (p2.y - p0.y) * tension;
        const cp2x = p2.x - (p3.x - p1.x) * tension;
        const cp2y = p2.y - (p3.y - p1.y) * tension;

        path += ` C ${cp1x.toFixed(2)} ${cp1y.toFixed(2)}, ${cp2x.toFixed(2)} ${cp2y.toFixed(2)}, ${p2.x.toFixed(2)} ${p2.y.toFixed(2)}`;
    }

    return path;
}

function initSidebar() {
    const panel = document.querySelector('[data-sidebar-panel]');
    const backdrop = document.querySelector('[data-sidebar-backdrop]');
    const openBtn = document.querySelector('[data-sidebar-open]');
    const closeBtn = document.querySelector('[data-sidebar-close]');

    if (!panel || !backdrop) {
        return;
    }

    const open = () => {
        panel.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
        document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
    };

    const close = () => {
        panel.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
        document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
    };

    openBtn?.addEventListener('click', open);
    closeBtn?.addEventListener('click', close);
    backdrop.addEventListener('click', close);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            close();
        }
    });
}

function initNoticeBanner() {
    const banner = document.querySelector('[data-notice-banner]');
    const textEl = document.querySelector('[data-notice-text]');
    const dismissBtn = document.querySelector('[data-notice-dismiss]');

    if (!banner || !textEl) {
        return { show: () => {} };
    }

    let hideTimer = null;

    const hide = () => {
        banner.classList.add('hidden');
        banner.classList.remove('flex');
    };

    const show = (message) => {
        textEl.textContent = message;
        banner.classList.remove('hidden');
        banner.classList.add('flex');

        if (hideTimer) {
            window.clearTimeout(hideTimer);
        }
        hideTimer = window.setTimeout(hide, 5000);
    };

    dismissBtn?.addEventListener('click', hide);

    document.querySelectorAll('[data-template-notice]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const message = trigger.getAttribute('data-template-notice');
            if (message) {
                show(message);
            }
        });
    });

    return { show };
}

function initTrafficChart() {
    const svg = document.querySelector('[data-traffic-chart]');
    if (!svg) {
        return;
    }

    const gridGroup = svg.querySelector('[data-chart-grid]');
    const axesGroup = svg.querySelector('[data-chart-axes]');
    const hitboxGroup = svg.querySelector('[data-chart-hitboxes]');
    const areaPath = svg.querySelector('[data-chart-area]');
    const linePath = svg.querySelector('[data-chart-line]');
    const secondaryPath = svg.querySelector('[data-chart-secondary]');
    const crosshair = svg.querySelector('[data-chart-crosshair]');
    const dot = svg.querySelector('[data-chart-dot]');
    const readout = document.querySelector('[data-chart-readout]');
    const peakEl = document.querySelector('[data-stat-peak]');
    const avgEl = document.querySelector('[data-stat-avg]');
    const leadsEl = document.querySelector('[data-stat-leads]');
    const rangeButtons = document.querySelectorAll('[data-chart-range]');

    const bounds = {
        left: 44,
        right: 744,
        top: 16,
        bottom: 214,
    };
    const plotWidth = bounds.right - bounds.left;
    const plotHeight = bounds.bottom - bounds.top;

    const renderRange = (rangeKey) => {
        const dataset = CHART_DATASETS[rangeKey] ?? CHART_DATASETS['30d'];
        const points = dataset.points;
        const maxViews = Math.ceil(Math.max(...points.map((p) => p.views)) / 100) * 100;
        const maxLeads = Math.max(...points.map((p) => p.leads), 1);

        const coords = points.map((point, index) => {
            const x = bounds.left + (plotWidth / Math.max(points.length - 1, 1)) * index;
            const y = bounds.bottom - (point.views / maxViews) * plotHeight;
            return { ...point, x, y };
        });

        const leadCoords = points.map((point, index) => {
            const x = bounds.left + (plotWidth / Math.max(points.length - 1, 1)) * index;
            const normalizedLead = (point.leads / maxLeads) * 0.55;
            const y = bounds.bottom - normalizedLead * plotHeight;
            return { x, y };
        });

        gridGroup.innerHTML = '';
        axesGroup.innerHTML = '';
        hitboxGroup.innerHTML = '';

        const gridSteps = 4;
        for (let step = 0; step <= gridSteps; step += 1) {
            const ratio = step / gridSteps;
            const y = bounds.bottom - ratio * plotHeight;
            const tickValue = Math.round(maxViews * ratio);

            gridGroup.appendChild(
                createSvgElement('line', {
                    x1: bounds.left,
                    y1: y.toFixed(2),
                    x2: bounds.right,
                    y2: y.toFixed(2),
                    stroke: '#d3dfe0',
                    'stroke-width': step === 0 ? '1.25' : '1',
                })
            );

            const yLabel = createSvgElement('text', {
                x: bounds.left - 10,
                y: (y + 3.5).toFixed(2),
                'text-anchor': 'end',
                fill: '#507080',
                'font-size': '10.5',
                'font-family': 'JetBrains Mono, ui-monospace, monospace',
            });
            yLabel.textContent = String(tickValue);
            axesGroup.appendChild(yLabel);
        }

        const labelStep = points.length > 8 ? 2 : 1;
        coords.forEach((point, index) => {
            if (index % labelStep === 0 || index === coords.length - 1) {
                const xLabel = createSvgElement('text', {
                    x: point.x.toFixed(2),
                    y: bounds.bottom + 22,
                    'text-anchor': index === 0 ? 'start' : index === coords.length - 1 ? 'end' : 'middle',
                    fill: '#507080',
                    'font-size': '10.5',
                    'font-family': 'JetBrains Mono, ui-monospace, monospace',
                });
                xLabel.textContent = point.label;
                axesGroup.appendChild(xLabel);
            }
        });

        const smoothLine = buildSmoothPath(coords);
        const firstPoint = coords[0];
        const lastPoint = coords[coords.length - 1];
        const smoothArea = `${smoothLine} L ${lastPoint.x.toFixed(2)} ${bounds.bottom} L ${firstPoint.x.toFixed(2)} ${bounds.bottom} Z`;

        linePath.setAttribute('d', smoothLine);
        areaPath.setAttribute('d', smoothArea);
        secondaryPath.setAttribute('d', buildSmoothPath(leadCoords));

        const sliceWidth = plotWidth / Math.max(coords.length - 1, 1);
        coords.forEach((point) => {
            const rect = createSvgElement('rect', {
                x: Math.max(bounds.left, point.x - sliceWidth / 2).toFixed(2),
                y: bounds.top,
                width: sliceWidth.toFixed(2),
                height: plotHeight,
                fill: 'transparent',
                class: 'cursor-crosshair',
            });

            rect.addEventListener('mouseenter', () => {
                crosshair.setAttribute('x1', point.x.toFixed(2));
                crosshair.setAttribute('x2', point.x.toFixed(2));
                crosshair.setAttribute('opacity', '1');
                dot.setAttribute('cx', point.x.toFixed(2));
                dot.setAttribute('cy', point.y.toFixed(2));
                dot.setAttribute('opacity', '1');

                if (readout) {
                    readout.textContent = `${point.label} · ${point.views.toLocaleString()} visits · ${point.leads} inquiries`;
                    readout.classList.remove('text-ink-muted');
                    readout.classList.add('text-primary-800', 'font-medium');
                }
            });

            hitboxGroup.appendChild(rect);
        });

        svg.onmouseleave = () => {
            crosshair.setAttribute('opacity', '0');
            dot.setAttribute('opacity', '0');
            if (readout) {
                readout.textContent = 'Hover chart to inspect daily metrics';
                readout.classList.add('text-ink-muted');
                readout.classList.remove('text-primary-800', 'font-medium');
            }
        };

        const peak = Math.max(...points.map((p) => p.views));
        const avg = Math.round(points.reduce((sum, p) => sum + p.views, 0) / points.length);
        const totalLeads = points.reduce((sum, p) => sum + p.leads, 0);

        if (peakEl) {
            peakEl.textContent = `${peak.toLocaleString()} visits`;
        }
        if (avgEl) {
            avgEl.textContent = `${avg.toLocaleString()} visits`;
        }
        if (leadsEl) {
            leadsEl.textContent = `${totalLeads} leads`;
        }
    };

    rangeButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const selected = button.getAttribute('data-chart-range');
            rangeButtons.forEach((btn) => {
                const isActive = btn === button;
                btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                btn.classList.toggle('bg-surface', isActive);
                btn.classList.toggle('font-semibold', isActive);
                btn.classList.toggle('text-primary-800', isActive);
                btn.classList.toggle('shadow-2xs', isActive);
                btn.classList.toggle('ring-1', isActive);
                btn.classList.toggle('ring-line', isActive);
                btn.classList.toggle('font-medium', !isActive);
                btn.classList.toggle('text-ink-muted', !isActive);
            });

            if (selected) {
                renderRange(selected);
            }
        });
    });

    renderRange('30d');
}

function initLedgerFilters() {
    const buttons = document.querySelectorAll('[data-ledger-filter]');
    const rows = document.querySelectorAll('[data-ledger-row]');

    if (!buttons.length || !rows.length) {
        return;
    }

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const filter = button.getAttribute('data-ledger-filter');

            buttons.forEach((btn) => {
                const isActive = btn === button;
                btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
                btn.classList.toggle('bg-surface', isActive);
                btn.classList.toggle('font-semibold', isActive);
                btn.classList.toggle('text-primary-800', isActive);
                btn.classList.toggle('shadow-2xs', isActive);
                btn.classList.toggle('ring-1', isActive);
                btn.classList.toggle('ring-line', isActive);
                btn.classList.toggle('font-medium', !isActive);
                btn.classList.toggle('text-ink-muted', !isActive);
            });

            rows.forEach((row) => {
                const type = row.getAttribute('data-ledger-type');
                const visible = filter === 'all' || type === filter;
                row.classList.toggle('hidden', !visible);
            });
        });
    });
}

function initEmailComposer(notice) {
    const modal = document.querySelector('[data-composer-modal]');
    const backdrop = document.querySelector('[data-composer-backdrop]');
    const form = document.querySelector('[data-composer-form]');
    const openTriggers = document.querySelectorAll('[data-open-composer]');
    const closeTriggers = document.querySelectorAll('[data-close-composer]');

    if (!modal) {
        return;
    }

    const open = () => {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        modal.querySelector('#composer-to')?.focus();
    };

    const close = () => {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    };

    openTriggers.forEach((btn) => btn.addEventListener('click', open));
    closeTriggers.forEach((btn) => btn.addEventListener('click', close));
    backdrop?.addEventListener('click', close);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            close();
        }
    });

    form?.addEventListener('submit', (event) => {
        event.preventDefault();
        close();
        form.reset();
        notice.show('Template preview — email dispatch backend will be wired in the next step.');
    });
}

function initSlugSync() {
    const source = document.querySelector('[data-slug-source]');
    const target = document.querySelector('[data-slug-target]');

    if (!source || !target) {
        return;
    }

    let isLocked = target.getAttribute('data-slug-locked') === 'true' || target.value.trim() !== '';

    target.addEventListener('input', () => {
        isLocked = target.value.trim() !== '';
    });

    source.addEventListener('input', () => {
        if (isLocked) {
            return;
        }

        target.value = source.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
    });
}

function initCoverPreview() {
    const input = document.querySelector('[data-cover-input]');
    const preview = document.querySelector('[data-cover-preview]');
    const placeholder = document.querySelector('[data-cover-placeholder]');

    if (!input || !preview) {
        return;
    }

    input.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file) {
            return;
        }

        const reader = new FileReader();
        reader.onload = (event) => {
            if (typeof event.target?.result === 'string') {
                preview.src = event.target.result;
                preview.classList.remove('hidden');
                placeholder?.classList.add('hidden');
            }
        };
        reader.readAsDataURL(file);
    });
}

function escapeHtml(text) {
    return text
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function normalizeInitialEditorHtml(raw) {
    const trimmed = (raw ?? '').trim();
    if (trimmed === '') {
        return '';
    }

    if (/<[a-z][\s\S]*>/i.test(trimmed)) {
        return trimmed;
    }

    return trimmed
        .split(/\n{2,}/)
        .map((paragraph) => `<p>${escapeHtml(paragraph).replace(/\n/g, '<br>')}</p>`)
        .join('');
}

function initRichEditors() {
    document.querySelectorAll('[data-rich-editor]').forEach((root) => {
        const surface = root.querySelector('[data-rich-surface]');
        const source = root.querySelector('[data-rich-source]');
        const input = root.querySelector('[data-rich-input]');
        const stats = root.querySelector('[data-rich-stats]');
        const sourceToggle = root.querySelector('[data-rich-source-toggle]');
        const linkToggle = root.querySelector('[data-rich-link-toggle]');
        const linkBar = root.querySelector('[data-rich-link-bar]');
        const linkInput = root.querySelector('[data-rich-link-input]');
        const linkApply = root.querySelector('[data-rich-link-apply]');
        const linkRemove = root.querySelector('[data-rich-link-remove]');
        const linkCancel = root.querySelector('[data-rich-link-cancel]');
        const cmdButtons = root.querySelectorAll('[data-rich-cmd]');

        if (!surface || !source || !input) {
            return;
        }

        let isSourceMode = false;
        let savedRange = null;

        const initialHtml = normalizeInitialEditorHtml(input.value);
        surface.innerHTML = initialHtml;
        source.value = initialHtml;
        input.value = initialHtml;

        const updateStats = () => {
            if (!stats) {
                return;
            }

            const plainText = (isSourceMode ? source.value.replace(/<[^>]+>/g, ' ') : surface.textContent) ?? '';
            const words = plainText.trim().split(/\s+/).filter(Boolean).length;
            const minutes = Math.max(1, Math.ceil(words / 200));
            stats.textContent = `${words.toLocaleString('id-ID')} kata · ${minutes} mnt baca`;
        };

        const syncFromSurface = () => {
            const cleaned = surface.innerHTML === '<br>' || surface.innerHTML === '<p><br></p>' ? '' : surface.innerHTML;
            if (cleaned === '') {
                surface.innerHTML = '';
            }
            input.value = cleaned;
            source.value = cleaned;
            input.dispatchEvent(new Event('input', { bubbles: true }));
            updateStats();
        };

        const syncFromSource = () => {
            input.value = source.value;
            surface.innerHTML = source.value;
            input.dispatchEvent(new Event('input', { bubbles: true }));
            updateStats();
        };

        const updateToolbarState = () => {
            if (isSourceMode) {
                return;
            }

            const selection = window.getSelection();
            const isInside = selection && selection.anchorNode && surface.contains(selection.anchorNode);

            let activeBlock = 'p';
            if (isInside) {
                let node = selection.anchorNode;
                while (node && node !== surface) {
                    if (node.nodeType === Node.ELEMENT_NODE) {
                        const tag = node.nodeName.toLowerCase();
                        if (['p', 'h2', 'h3', 'blockquote', 'pre'].includes(tag)) {
                            activeBlock = tag;
                            break;
                        }
                    }
                    node = node.parentNode;
                }
            }

            cmdButtons.forEach((button) => {
                const cmd = button.getAttribute('data-rich-cmd');
                const val = button.getAttribute('data-rich-val');
                let active = false;

                if (isInside) {
                    if (cmd === 'formatBlock' && val) {
                        active = activeBlock === val.toLowerCase();
                    } else if (cmd === 'codeBlock') {
                        active = activeBlock === 'pre';
                    } else if (['bold', 'italic', 'underline', 'insertUnorderedList', 'insertOrderedList'].includes(cmd)) {
                        try {
                            active = document.queryCommandState(cmd);
                        } catch {
                            active = false;
                        }
                    }
                }

                button.setAttribute('data-active', active ? 'true' : 'false');
            });
        };

        const saveSelection = () => {
            const selection = window.getSelection();
            if (selection && selection.rangeCount > 0 && surface.contains(selection.anchorNode)) {
                savedRange = selection.getRangeAt(0).cloneRange();
            }
        };

        const restoreSelection = () => {
            if (!savedRange) {
                surface.focus();
                return;
            }
            surface.focus();
            const selection = window.getSelection();
            selection?.removeAllRanges();
            selection?.addRange(savedRange);
        };

        const wrapInlineCode = () => {
            const selection = window.getSelection();
            if (!selection || selection.rangeCount === 0 || !surface.contains(selection.anchorNode)) {
                return;
            }
            const selectedText = selection.toString();
            const safeText = escapeHtml(selectedText || 'code');
            document.execCommand('insertHTML', false, `<code>${safeText}</code>`);
        };

        const insertCodeBlock = () => {
            const selection = window.getSelection();
            const selectedText = selection && surface.contains(selection.anchorNode) ? selection.toString() : '';
            const safeText = escapeHtml(selectedText || '// code block');
            document.execCommand('insertHTML', false, `<pre><code>${safeText}</code></pre><p><br></p>`);
        };

        cmdButtons.forEach((button) => {
            button.addEventListener('mousedown', (event) => {
                event.preventDefault();
            });

            button.addEventListener('click', () => {
                if (isSourceMode) {
                    return;
                }

                surface.focus();
                try {
                    document.execCommand('defaultParagraphSeparator', false, 'p');
                } catch {
                    // Ignore unsupported command in older engines.
                }

                const cmd = button.getAttribute('data-rich-cmd');
                const val = button.getAttribute('data-rich-val');

                if (cmd === 'inlineCode') {
                    wrapInlineCode();
                } else if (cmd === 'codeBlock') {
                    insertCodeBlock();
                } else if (cmd === 'formatBlock' && val) {
                    document.execCommand('formatBlock', false, `<${val}>`);
                } else if (cmd) {
                    document.execCommand(cmd, false, val ?? undefined);
                }

                syncFromSurface();
                updateToolbarState();
            });
        });

        const closeLinkBar = () => {
            linkBar?.classList.add('hidden');
            linkBar?.classList.remove('flex');
            linkToggle?.setAttribute('data-active', 'false');
        };

        linkToggle?.addEventListener('mousedown', (event) => {
            event.preventDefault();
            saveSelection();
        });

        linkToggle?.addEventListener('click', () => {
            if (isSourceMode || !linkBar || !linkInput) {
                return;
            }

            const isHidden = linkBar.classList.contains('hidden');
            if (!isHidden) {
                closeLinkBar();
                return;
            }

            let existingHref = '';
            if (savedRange) {
                let node = savedRange.commonAncestorContainer;
                while (node && node !== surface) {
                    if (node.nodeType === Node.ELEMENT_NODE && node.nodeName.toLowerCase() === 'a') {
                        existingHref = node.getAttribute('href') ?? '';
                        break;
                    }
                    node = node.parentNode;
                }
            }

            linkInput.value = existingHref;
            linkBar.classList.remove('hidden');
            linkBar.classList.add('flex');
            linkToggle.setAttribute('data-active', 'true');
            linkInput.focus();
            linkInput.select();
        });

        const applyLink = () => {
            const rawUrl = linkInput?.value.trim() ?? '';
            if (rawUrl === '') {
                closeLinkBar();
                return;
            }

            const url = /^(https?:\/\/|mailto:|\/|#)/i.test(rawUrl) ? rawUrl : `https://${rawUrl}`;
            restoreSelection();
            const selection = window.getSelection();

            if (selection && selection.toString().trim() === '') {
                document.execCommand(
                    'insertHTML',
                    false,
                    `<a href="${escapeHtml(url)}" target="_blank" rel="noopener noreferrer">${escapeHtml(url)}</a>`
                );
            } else {
                document.execCommand('createLink', false, url);
                surface.querySelectorAll('a').forEach((anchor) => {
                    if (anchor.getAttribute('href') === url) {
                        anchor.setAttribute('target', '_blank');
                        anchor.setAttribute('rel', 'noopener noreferrer');
                    }
                });
            }

            closeLinkBar();
            syncFromSurface();
            updateToolbarState();
        };

        linkApply?.addEventListener('click', applyLink);
        linkInput?.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                applyLink();
            } else if (event.key === 'Escape') {
                event.preventDefault();
                closeLinkBar();
                restoreSelection();
            }
        });

        linkRemove?.addEventListener('click', () => {
            restoreSelection();
            document.execCommand('unlink', false);
            closeLinkBar();
            syncFromSurface();
            updateToolbarState();
        });

        linkCancel?.addEventListener('click', () => {
            closeLinkBar();
            restoreSelection();
        });

        sourceToggle?.addEventListener('click', () => {
            isSourceMode = !isSourceMode;
            sourceToggle.setAttribute('aria-pressed', isSourceMode ? 'true' : 'false');
            sourceToggle.classList.toggle('bg-primary', isSourceMode);
            sourceToggle.classList.toggle('border-primary', isSourceMode);
            sourceToggle.classList.toggle('text-primary-foreground', isSourceMode);
            sourceToggle.classList.toggle('bg-surface', !isSourceMode);
            sourceToggle.classList.toggle('text-ink-muted', !isSourceMode);

            if (isSourceMode) {
                closeLinkBar();
                source.value = input.value;
                surface.classList.add('hidden');
                source.classList.remove('hidden');
                source.focus();
            } else {
                syncFromSource();
                source.classList.add('hidden');
                surface.classList.remove('hidden');
                surface.focus();
            }

            cmdButtons.forEach((btn) => {
                btn.disabled = isSourceMode;
                btn.classList.toggle('opacity-40', isSourceMode);
            });
            if (linkToggle) {
                linkToggle.disabled = isSourceMode;
                linkToggle.classList.toggle('opacity-40', isSourceMode);
            }
            updateStats();
        });

        surface.addEventListener('paste', (event) => {
            event.preventDefault();
            const plain = event.clipboardData?.getData('text/plain') ?? '';
            if (plain === '') {
                return;
            }

            const html = plain
                .split(/\r?\n{2,}/)
                .map((block) => `<p>${escapeHtml(block).replace(/\r?\n/g, '<br>')}</p>`)
                .join('');

            document.execCommand('insertHTML', false, html);
            syncFromSurface();
        });

        surface.addEventListener('input', () => {
            syncFromSurface();
            updateToolbarState();
        });
        surface.addEventListener('keyup', updateToolbarState);
        surface.addEventListener('mouseup', updateToolbarState);
        source.addEventListener('input', syncFromSource);

        root.closest('form')?.addEventListener('submit', () => {
            if (isSourceMode) {
                syncFromSource();
            } else {
                syncFromSurface();
            }
        });

        updateStats();
    });
}

function initCharCounters() {
    document.querySelectorAll('[data-char-input]').forEach((input) => {
        const key = input.getAttribute('data-char-input');
        const max = input.getAttribute('data-char-max');
        const counter = document.querySelector(`[data-char-count="${key}"]`);

        if (!counter || !max) {
            return;
        }

        const update = () => {
            counter.textContent = `${input.value.length} / ${max}`;
        };

        input.addEventListener('input', update);
        update();
    });
}

function serializeFormState(form) {
    const entries = [];
    const fields = form.querySelectorAll('input[name], textarea[name], select[name]');

    fields.forEach((field) => {
        if (field.disabled || field.name === '_token' || field.name === '_method' || field.name === 'active_tab') {
            return;
        }

        if (field.type === 'checkbox' || field.type === 'radio') {
            entries.push(`${field.name}:${field.checked ? '1' : '0'}`);
        } else if (field.type === 'file') {
            const files = Array.from(field.files ?? [])
                .map((file) => `${file.name}:${file.size}`)
                .join(',');
            entries.push(`${field.name}:${files}`);
        } else {
            entries.push(`${field.name}:${field.value}`);
        }
    });

    return entries.join('|');
}

function initUnsavedFormGuard() {
    const form = document.querySelector('form[data-unsaved-guard]');
    if (!form) {
        return;
    }

    const modal = document.querySelector('[data-unsaved-modal]');
    const backdrop = document.querySelector('[data-unsaved-backdrop]');
    const stayBtn = document.querySelector('[data-unsaved-stay]');
    const leaveBtn = document.querySelector('[data-unsaved-leave]');
    const badge = document.querySelector('[data-unsaved-badge]');

    const initialSnapshot = serializeFormState(form);
    let isDirty = false;
    let isSubmitting = false;
    let pendingHref = null;

    const updateDirtyState = () => {
        if (isSubmitting) {
            return;
        }

        isDirty = serializeFormState(form) !== initialSnapshot;
        if (badge) {
            badge.classList.toggle('hidden', !isDirty);
            badge.classList.toggle('inline-flex', isDirty);
        }
    };

    const closeModal = () => {
        pendingHref = null;
        modal?.classList.add('hidden');
        modal?.classList.remove('flex');
    };

    const openModal = (href) => {
        pendingHref = href;
        if (!modal) {
            if (window.confirm('Perubahan yang belum disimpan akan hilang. Tinggalkan halaman ini?')) {
                isSubmitting = true;
                window.location.href = href;
            }
            return;
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        stayBtn?.focus();
    };

    form.addEventListener('input', updateDirtyState);
    form.addEventListener('change', updateDirtyState);

    form.addEventListener('submit', () => {
        isSubmitting = true;
        isDirty = false;
    });

    window.addEventListener('beforeunload', (event) => {
        if (!isDirty || isSubmitting) {
            return;
        }

        event.preventDefault();
        event.returnValue = '';
    });

    document.addEventListener('click', (event) => {
        if (!isDirty || isSubmitting) {
            return;
        }

        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
            return;
        }

        const anchor = event.target instanceof Element ? event.target.closest('a[href]') : null;
        if (!anchor) {
            return;
        }

        const href = anchor.getAttribute('href') ?? '';
        if (
            href === '' ||
            href.startsWith('#') ||
            href.startsWith('javascript:') ||
            anchor.hasAttribute('download') ||
            anchor.getAttribute('target') === '_blank'
        ) {
            return;
        }

        event.preventDefault();
        openModal(anchor.href);
    });

    stayBtn?.addEventListener('click', closeModal);
    backdrop?.addEventListener('click', closeModal);

    leaveBtn?.addEventListener('click', () => {
        const destination = pendingHref;
        isSubmitting = true;
        isDirty = false;
        closeModal();
        if (destination) {
            window.location.href = destination;
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
}

function initPublicNav() {
    const toggle = document.querySelector('[data-public-nav-toggle]');
    const menu = document.querySelector('[data-public-nav-menu]');

    if (!toggle || !menu) {
        return;
    }

    toggle.addEventListener('click', () => {
        const isHidden = menu.classList.contains('hidden');
        menu.classList.toggle('hidden', !isHidden);
        toggle.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
    });

    menu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            menu.classList.add('hidden');
            toggle.setAttribute('aria-expanded', 'false');
        });
    });
}

function initSmartPublicHeader() {
    const header = document.querySelector('[data-public-header]');
    const mobileMenu = document.querySelector('[data-public-nav-menu]');

    if (!header) {
        return;
    }

    let lastScrollY = window.scrollY;
    let ticking = false;

    const update = () => {
        const currentY = window.scrollY;
        const isMenuOpen = mobileMenu && !mobileMenu.classList.contains('hidden');

        if (isMenuOpen || currentY <= 48) {
            header.classList.remove('is-hidden');
        } else if (currentY > lastScrollY + 4 && currentY > 88) {
            header.classList.add('is-hidden');
        } else if (currentY < lastScrollY - 4) {
            header.classList.remove('is-hidden');
        }

        lastScrollY = currentY;
        ticking = false;
    };

    window.addEventListener(
        'scroll',
        () => {
            if (!ticking) {
                window.requestAnimationFrame(update);
                ticking = true;
            }
        },
        { passive: true }
    );
}

function initScrollReveals() {
    const elements = document.querySelectorAll('[data-reveal]');
    if (!elements.length) {
        return;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion || !('IntersectionObserver' in window)) {
        elements.forEach((el) => el.classList.add('is-in'));
        return;
    }

    document.querySelectorAll('[data-reveal-group]').forEach((group) => {
        const children = group.querySelectorAll('[data-reveal]');
        children.forEach((child, index) => {
            child.style.setProperty('--reveal-i', String(Math.min(index, 6)));
        });
    });

    document.documentElement.classList.add('has-reveal-ready');

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-in');
                    observer.unobserve(entry.target);
                }
            });
        },
        {
            rootMargin: '0px 0px -48px 0px',
            threshold: 0.05,
        }
    );

    elements.forEach((el) => observer.observe(el));
}

function initProjectCarousels() {
    document.querySelectorAll('[data-project-carousel]').forEach((carousel) => {
        const track = carousel.querySelector('[data-project-carousel-track]');
        const controls = carousel.querySelector('[data-project-carousel-controls]');
        const previousButton = carousel.querySelector('[data-project-carousel-previous]');
        const nextButton = carousel.querySelector('[data-project-carousel-next]');
        const slides = Array.from(carousel.querySelectorAll('[data-project-carousel-slide]'));

        if (!track || !controls || !previousButton || !nextButton || slides.length < 2) {
            return;
        }

        const getStep = () => {
            const gap = Number.parseFloat(window.getComputedStyle(track).columnGap) || 0;

            return slides[0].getBoundingClientRect().width + gap;
        };

        const getMaxIndex = () => {
            const step = getStep();

            if (step === 0) {
                return 0;
            }

            return Math.max(0, Math.round((track.scrollWidth - track.clientWidth) / step));
        };

        const getCurrentIndex = () => {
            const step = getStep();

            if (step === 0) {
                return 0;
            }

            return Math.min(getMaxIndex(), Math.max(0, Math.round(track.scrollLeft / step)));
        };

        const updateControls = () => {
            controls.hidden = track.scrollWidth <= track.clientWidth + 1;
        };

        const scrollToIndex = (index) => {
            const lastIndex = getMaxIndex();
            const totalPositions = lastIndex + 1;
            const targetIndex = (index + totalPositions) % totalPositions;
            const behavior = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';

            track.scrollTo({
                left: targetIndex * getStep(),
                behavior,
            });
        };

        previousButton.addEventListener('click', () => {
            scrollToIndex(getCurrentIndex() - 1);
        });

        nextButton.addEventListener('click', () => {
            scrollToIndex(getCurrentIndex() + 1);
        });

        track.addEventListener('scroll', updateControls, { passive: true });
        window.addEventListener('resize', updateControls);
        updateControls();
    });
}

function initSettingsWorkspace() {
    const container = document.querySelector('[data-settings-tabs]');
    if (!container) {
        return;
    }

    const tabs = Array.from(container.querySelectorAll('[data-settings-tab]'));
    const panels = Array.from(container.querySelectorAll('[data-settings-panel]'));
    const activeTabInput = container.querySelector('[data-settings-active-tab]');
    const validKeys = tabs.map((tab) => tab.getAttribute('data-settings-tab')).filter(Boolean);

    const activate = (key, updateHash = true) => {
        if (!validKeys.includes(key)) {
            return;
        }

        if (activeTabInput) {
            activeTabInput.value = key;
        }

        if (updateHash && window.history?.replaceState) {
            window.history.replaceState(null, '', `#${key}`);
        }

        tabs.forEach((tab) => {
            const isActive = tab.getAttribute('data-settings-tab') === key;
            tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
            tab.classList.toggle('bg-primary', isActive);
            tab.classList.toggle('font-semibold', isActive);
            tab.classList.toggle('text-primary-foreground', isActive);
            tab.classList.toggle('font-medium', !isActive);
            tab.classList.toggle('text-ink-muted', !isActive);
        });

        panels.forEach((panel) => {
            const isMatch = panel.getAttribute('data-settings-panel') === key;
            panel.classList.toggle('hidden', !isMatch);
            if (panel.classList.contains('grid-cols-1')) {
                panel.classList.toggle('grid', isMatch);
            }
        });
    };

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const key = tab.getAttribute('data-settings-tab');
            if (key) {
                activate(key);
            }
        });
    });

    // Prioritize: validation error panel -> server-restored tab -> URL hash -> first tab.
    const errorPanel = panels.find((panel) => panel.querySelector('.text-danger'));
    const hashKey = window.location.hash.replace('#', '');
    const serverKey = activeTabInput?.value ?? '';
    const initialKey =
        errorPanel?.getAttribute('data-settings-panel') ??
        (validKeys.includes(serverKey) && serverKey !== 'brand' ? serverKey : null) ??
        (validKeys.includes(hashKey) ? hashKey : null) ??
        (validKeys.includes(serverKey) ? serverKey : null) ??
        validKeys[0];

    if (initialKey) {
        activate(initialKey, false);
    }

    // Live previews for Logo, Favicon, and OG Image uploads.
    container.querySelectorAll('[data-media-input]').forEach((input) => {
        const key = input.getAttribute('data-media-input');
        const preview = container.querySelector(`[data-media-preview="${key}"]`);
        if (!preview) {
            return;
        }

        input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (!file) {
                return;
            }
            const reader = new FileReader();
            reader.onload = (event) => {
                if (typeof event.target?.result === 'string') {
                    preview.src = event.target.result;
                }
            };
            reader.readAsDataURL(file);
        });
    });

    // Live Google SEO snippet preview.
    const titleInput = container.querySelector('[data-seo-preview-title-input]');
    const descInput = container.querySelector('[data-seo-preview-desc-input]');
    const titlePreview = container.querySelector('[data-seo-preview-title]');
    const descPreview = container.querySelector('[data-seo-preview-desc]');

    titleInput?.addEventListener('input', () => {
        if (titlePreview) {
            titlePreview.textContent = titleInput.value;
        }
    });

    descInput?.addEventListener('input', () => {
        if (descPreview) {
            descPreview.textContent = descInput.value;
        }
    });
}

function initCapabilityAccordion() {
    const list = document.querySelector('[data-capability-list]');
    if (!list) {
        return;
    }

    const items = Array.from(list.querySelectorAll('[data-capability-item]'));

    items.forEach((item) => {
        item.addEventListener('click', () => {
            const wasExpanded = item.getAttribute('aria-expanded') === 'true';

            items.forEach((other) => {
                other.setAttribute('aria-expanded', 'false');
            });

            item.setAttribute('aria-expanded', wasExpanded ? 'false' : 'true');
        });
    });
}

function initSupportChat() {
    const root = document.querySelector('[data-support-chat]');
    if (!root) {
        return;
    }

    const role = root.getAttribute('data-chat-role') ?? 'customer';
    const token = root.getAttribute('data-ticket-token') ?? '';
    const messagesUrl = root.getAttribute('data-messages-url') ?? '';
    const sendUrl = root.getAttribute('data-send-url') ?? '';
    const messagesWrap = root.querySelector('[data-chat-messages]');
    const form = root.querySelector('[data-chat-form]');
    const input = root.querySelector('[data-chat-input]');
    const submitBtn = root.querySelector('[data-chat-submit]');
    const errorEl = root.querySelector('[data-chat-error]');
    const statusLabel = root.querySelector('[data-chat-status-label]');
    const statusDot = root.querySelector('[data-chat-status-dot]');
    const agentEl = root.querySelector('[data-chat-agent]');
    const connectionEl = root.querySelector('[data-chat-connection]');
    const ratingPanel = root.querySelector('[data-rating-panel]');
    const composerWrap = root.querySelector('[data-chat-composer-wrap]');
    const closedWrap = root.querySelector('[data-chat-closed-wrap]');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

    if (!messagesWrap) {
        return;
    }

    let lastMessageId = Number(root.getAttribute('data-last-message-id') ?? 0);
    let isSocketConnected = false;

    const scrollToBottom = () => {
        messagesWrap.scrollTop = messagesWrap.scrollHeight;
    };

    const setConnectionBadge = (text, connected) => {
        if (!connectionEl) {
            return;
        }
        const dotClass = connected ? 'bg-success' : 'bg-primary-300';
        connectionEl.innerHTML = `<span class="h-1.5 w-1.5 rounded-full ${dotClass}"></span><span>${escapeHtml(text)}</span>`;
    };

    const appendMessage = (msg) => {
        if (!msg || !msg.id) {
            return;
        }

        if (messagesWrap.querySelector(`[data-message-id="${msg.id}"]`)) {
            return;
        }

        lastMessageId = Math.max(lastMessageId, Number(msg.id));

        const wrapper = document.createElement('div');
        wrapper.setAttribute('data-message-id', String(msg.id));

        if (msg.sender_type === 'system') {
            wrapper.className = 'flex justify-center';
            wrapper.innerHTML = `<span class="rounded-full border border-line bg-surface px-3.5 py-1 text-center font-mono text-[11px] text-ink-muted">${escapeHtml(msg.body)}</span>`;
        } else {
            const isOwn = (role === 'customer' && msg.sender_type === 'customer') || (role === 'agent' && msg.sender_type === 'agent');
            if (isOwn) {
                wrapper.className = 'flex justify-end';
                const ownLabel = role === 'customer' ? 'You' : msg.sender_name || 'Support';
                wrapper.innerHTML = `<div class="max-w-[82%] rounded-2xl rounded-br-sm bg-primary px-4 py-2.5 text-sm text-white sm:max-w-[72%]"><p class="whitespace-pre-line leading-relaxed">${escapeHtml(msg.body)}</p><p class="mt-1 text-right font-mono text-[10px] text-primary-200">${escapeHtml(ownLabel)} &middot; ${escapeHtml(msg.time_label ?? '')}</p></div>`;
            } else {
                wrapper.className = 'flex justify-start';
                wrapper.innerHTML = `<div class="max-w-[82%] rounded-2xl rounded-bl-sm border border-line bg-surface px-4 py-2.5 text-sm text-ink sm:max-w-[72%]"><p class="font-mono text-[11px] font-semibold text-primary">${escapeHtml(msg.sender_name ?? 'Support')}</p><p class="mt-1 whitespace-pre-line leading-relaxed text-ink">${escapeHtml(msg.body)}</p><p class="mt-1 font-mono text-[10px] text-ink-muted">${escapeHtml(msg.time_label ?? '')}</p></div>`;
            }
        }

        messagesWrap.appendChild(wrapper);
        scrollToBottom();
    };

    const syncTicketState = (ticket) => {
        if (!ticket) {
            return;
        }

        if (statusLabel && ticket.status_label) {
            statusLabel.textContent = ticket.status_label;
        }
        if (statusDot && ticket.status_dot_class) {
            statusDot.className = `h-1.5 w-1.5 rounded-full ${ticket.status_dot_class}`;
        }
        if (agentEl) {
            if (role === 'customer') {
                agentEl.textContent = ticket.assignee_name ? `Specialist: ${ticket.assignee_name}` : 'Waiting for specialist...';
            } else {
                agentEl.innerHTML = `Assigned: <strong class="text-ink">${escapeHtml(ticket.assignee_name ?? 'Unassigned')}</strong>`;
            }
        }
        if (ratingPanel) {
            ratingPanel.classList.toggle('hidden', !ticket.can_be_rated);
        }
        if (composerWrap && closedWrap) {
            composerWrap.classList.toggle('hidden', !ticket.is_chat_open);
            closedWrap.classList.toggle('hidden', ticket.is_chat_open);
        }
    };

    const syncViaHttp = async () => {
        if (!messagesUrl || document.visibilityState === 'hidden') {
            return;
        }

        try {
            const response = await fetch(`${messagesUrl}?after_id=${lastMessageId}`, {
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) {
                return;
            }
            const data = await response.json();
            if (Array.isArray(data.messages)) {
                data.messages.forEach(appendMessage);
            }
            if (data.ticket) {
                syncTicketState(data.ticket);
            }
        } catch {
            // Silent retry on next cycle.
        }
    };

    if (window.Echo && token) {
        try {
            const channel = window.Echo.channel(`support.ticket.${token}`);
            channel
                .listen('.message.sent', (payload) => {
                    appendMessage(payload?.message);
                    syncTicketState(payload?.ticket);
                })
                .listen('.ticket.updated', (payload) => {
                    syncTicketState(payload?.ticket);
                });

            const connection = window.Echo.connector?.pusher?.connection;
            if (connection) {
                const handleState = (state) => {
                    isSocketConnected = state === 'connected';
                    if (isSocketConnected) {
                        setConnectionBadge('Realtime connected', true);
                    } else if (state === 'connecting' || state === 'initialized') {
                        setConnectionBadge('Connecting realtime...', false);
                    } else {
                        setConnectionBadge('Live sync active', false);
                    }
                };
                handleState(connection.state);
                connection.bind('state_change', ({ current }) => handleState(current));
            }
        } catch {
            setConnectionBadge('Live sync active', false);
        }
    } else {
        setConnectionBadge('Live sync active', false);
    }

    // Gentle fallback sync only while WebSocket is not actively connected.
    window.setInterval(() => {
        if (!isSocketConnected) {
            syncViaHttp();
        }
    }, 4000);

    const submitMessage = async () => {
        if (!input || !sendUrl) {
            return;
        }
        const body = input.value.trim();
        if (body === '') {
            return;
        }

        if (submitBtn) {
            submitBtn.disabled = true;
        }
        if (errorEl) {
            errorEl.classList.add('hidden');
        }

        try {
            const response = await fetch(sendUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ body }),
            });

            const data = await response.json().catch(() => ({}));
            if (!response.ok) {
                throw new Error(data.message ?? 'Unable to send message.');
            }

            input.value = '';
            appendMessage(data.message);
            syncTicketState(data.ticket);
        } catch (error) {
            if (errorEl) {
                errorEl.textContent = error instanceof Error ? error.message : 'Unable to send message.';
                errorEl.classList.remove('hidden');
            }
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
            }
            input.focus();
        }
    };

    form?.addEventListener('submit', (event) => {
        event.preventDefault();
        submitMessage();
    });

    input?.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            submitMessage();
        }
    });

    scrollToBottom();
}

function initSupportAgentDeskListener() {
    const desk = document.querySelector('[data-support-agent-desk]');
    const alertBanner = document.querySelector('[data-agent-queue-alert]');
    const alertText = document.querySelector('[data-agent-queue-alert-text]');

    if (!desk || !alertBanner || !window.Echo) {
        return;
    }

    const activeToken = desk.querySelector('[data-support-chat]')?.getAttribute('data-ticket-token') ?? '';

    try {
        window.Echo.private('support.agents')
            .listen('.ticket.updated', (payload) => {
                const ticket = payload?.ticket;
                if (!ticket) {
                    return;
                }
                if (payload.reason === 'created' || ticket.public_token !== activeToken) {
                    if (alertText) {
                        alertText.textContent = `Ticket ${ticket.ticket_code} (${ticket.customer_name}): ${payload.reason}.`;
                    }
                    alertBanner.classList.remove('hidden');
                    alertBanner.classList.add('flex');
                }
            })
            .listen('.message.sent', (payload) => {
                const ticket = payload?.ticket;
                const msg = payload?.message;
                if (!ticket || !msg || msg.sender_type !== 'customer') {
                    return;
                }
                if (ticket.public_token !== activeToken) {
                    if (alertText) {
                        alertText.textContent = `New message on ${ticket.ticket_code} from ${ticket.customer_name}.`;
                    }
                    alertBanner.classList.remove('hidden');
                    alertBanner.classList.add('flex');
                }
            });
    } catch {
        // Ignore if private broadcast auth unavailable.
    }
}

function initSupportRatingWidget() {
    const form = document.querySelector('[data-rating-form]');
    if (!form) {
        return;
    }

    const scoreInput = form.querySelector('[data-rating-score-input]');
    const stars = Array.from(form.querySelectorAll('[data-rating-star]'));
    const labelEl = form.querySelector('[data-rating-label]');
    const labels = {
        1: '1 / 5 — Poor',
        2: '2 / 5 — Fair',
        3: '3 / 5 — Good',
        4: '4 / 5 — Great',
        5: '5 / 5 — Excellent',
    };

    const renderStars = (score) => {
        stars.forEach((btn) => {
            const val = Number(btn.getAttribute('data-rating-star'));
            const active = val <= score;
            btn.classList.toggle('bg-primary', active);
            btn.classList.toggle('border-primary', active);
            btn.classList.toggle('text-white', active);
            btn.classList.toggle('bg-surface', !active);
            btn.classList.toggle('border-line', !active);
            btn.classList.toggle('text-ink-muted', !active);
        });

        if (labelEl) {
            labelEl.textContent = labels[score] ?? `${score} / 5`;
        }
    };

    stars.forEach((btn) => {
        btn.addEventListener('click', () => {
            const score = Number(btn.getAttribute('data-rating-star') ?? 5);
            if (scoreInput) {
                scoreInput.value = String(score);
            }
            renderStars(score);
        });
    });

    renderStars(Number(scoreInput?.value ?? 5));
}

document.addEventListener('DOMContentLoaded', () => {
    initSidebar();
    const notice = initNoticeBanner();
    initTrafficChart();
    initLedgerFilters();
    initEmailComposer(notice);
    initSlugSync();
    initCoverPreview();
    initRichEditors();
    initCharCounters();
    initUnsavedFormGuard();
    initPublicNav();
    initSmartPublicHeader();
    initScrollReveals();
    initProjectCarousels();
    initCapabilityAccordion();
    initSettingsWorkspace();
    initSupportChat();
    initSupportAgentDeskListener();
    initSupportRatingWidget();
});

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */

import './echo';
