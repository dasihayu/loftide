{{-- Animated Edge-Faded Maritime Contour Ribbons & Water Light Sheen for CTA Cards --}}
<div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    {{-- Soft breathing marine aurora behind the CTA buttons --}}
    <div
        class="cta-aurora absolute -top-24 right-[-6%] h-80 w-96 rounded-full blur-3xl"
        style="background: radial-gradient(circle, rgba(132, 186, 198, 0.38) 0%, rgba(32, 80, 96, 0) 70%);"
    ></div>

    {{-- Subtle diagonal water-light sheen sweeping slowly across the card --}}
    <div
        class="cta-sheen absolute -inset-y-12 left-0 w-1/3 blur-2xl"
        style="background: linear-gradient(90deg, rgba(189, 208, 213, 0) 0%, rgba(189, 208, 213, 0.22) 50%, rgba(189, 208, 213, 0) 100%);"
    ></div>

    {{-- Subtle engineering dot pattern faded cleanly into the right side --}}
    <div
        class="absolute inset-0 opacity-[0.16]"
        style="background-image: radial-gradient(rgba(189, 208, 213, 0.85) 1px, transparent 1px); background-size: 22px 22px; -webkit-mask-image: radial-gradient(ellipse 68% 85% at 82% 48%, #000 10%, transparent 78%); mask-image: radial-gradient(ellipse 68% 85% at 82% 48%, #000 10%, transparent 78%);"
    ></div>

    {{-- Flowing ocean contour lines (stroke-only, masked so edges fade seamlessly with zero cutoff) --}}
    <div
        class="absolute inset-0"
        style="-webkit-mask-image: linear-gradient(90deg, transparent 0%, rgba(0,0,0,0.45) 28%, #000 68%, transparent 100%); mask-image: linear-gradient(90deg, transparent 0%, rgba(0,0,0,0.45) 28%, #000 68%, transparent 100%);"
    >
        <svg
            class="cta-ribbon-slow absolute -inset-x-[6%] inset-y-0 h-full w-[112%]"
            viewBox="0 0 1200 280"
            preserveAspectRatio="none"
        >
            <path
                fill="none"
                stroke="#bdd0d5"
                stroke-opacity="0.18"
                stroke-width="1.25"
                d="M-40,210 C180,140 380,255 620,175 C840,100 1020,165 1240,92"
            />
            <path
                fill="none"
                stroke="#8bb0bc"
                stroke-opacity="0.22"
                stroke-width="1.25"
                d="M-40,235 C200,170 400,275 650,200 C870,132 1040,192 1240,124"
            />
            <path
                fill="none"
                stroke="#eff3f2"
                stroke-opacity="0.5"
                stroke-width="1.6"
                stroke-linecap="round"
                class="cta-pulse-line"
                d="M-40,210 C180,140 380,255 620,175 C840,100 1020,165 1240,92"
            />
        </svg>

        <svg
            class="cta-ribbon-reverse absolute -inset-x-[6%] inset-y-0 h-full w-[112%]"
            viewBox="0 0 1200 280"
            preserveAspectRatio="none"
        >
            <path
                fill="none"
                stroke="#6b96a6"
                stroke-opacity="0.2"
                stroke-width="1.15"
                d="M-40,165 C190,230 420,90 660,150 C880,205 1040,105 1240,158"
            />
            <path
                fill="none"
                stroke="#bdd0d5"
                stroke-opacity="0.14"
                stroke-width="1"
                d="M-40,115 C220,175 460,45 710,110 C920,165 1060,72 1240,118"
            />
            <path
                fill="none"
                stroke="#bdd0d5"
                stroke-opacity="0.45"
                stroke-width="1.4"
                stroke-linecap="round"
                class="cta-pulse-line"
                style="animation-delay: -4s; animation-duration: 10s;"
                d="M-40,165 C190,230 420,90 660,150 C880,205 1040,105 1240,158"
            />
        </svg>
    </div>
</div>
