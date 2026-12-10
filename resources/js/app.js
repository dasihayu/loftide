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
                    stroke: '#d4e1e8',
                    'stroke-width': step === 0 ? '1.25' : '1',
                })
            );

            const yLabel = createSvgElement('text', {
                x: bounds.left - 10,
                y: (y + 3.5).toFixed(2),
                'text-anchor': 'end',
                fill: '#506975',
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
                    fill: '#506975',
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

document.addEventListener('DOMContentLoaded', () => {
    initSidebar();
    const notice = initNoticeBanner();
    initTrafficChart();
    initLedgerFilters();
    initEmailComposer(notice);
    initSlugSync();
    initCoverPreview();
});
