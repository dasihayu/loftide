@props([
    'faqs' => [],
    'id' => 'faq',
])

@php
    $faqWhatsappUrl = $siteSettings->whatsappUrl('Halo tim Loftide, saya masih ada pertanyaan sebelum memesan layanan.');
@endphp

@if (! empty($faqs))
    <section
        id="{{ $id }}"
        {{ $attributes->merge(['class' => 'mx-auto max-w-6xl px-4 sm:px-6 lg:px-8']) }}
    >
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-10">
            <div data-reveal="left" data-faq-accordion class="order-2 space-y-3 lg:order-1 lg:col-span-8">
                @foreach ($faqs as $faq)
                    <details name="faq-accordion-{{ $id }}" class="group rounded-xl border border-line bg-surface transition hover:border-primary-300">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 text-left [&::-webkit-details-marker]:hidden">
                            <h3 class="text-sm font-semibold leading-snug text-ink">
                                {{ $faq['question'] }}
                            </h3>
                            <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md border border-line text-ink-muted transition group-open:rotate-45" aria-hidden="true">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                                </svg>
                            </span>
                        </summary>
                        <div class="border-t border-line px-5 pb-4 pt-3">
                            <p class="text-sm leading-relaxed text-ink-muted">
                                {{ $faq['answer'] }}
                            </p>
                        </div>
                    </details>
                @endforeach
            </div>

            <div data-reveal="right" class="order-1 lg:order-2 lg:col-span-4 lg:text-right">
                <p class="font-mono text-xs font-medium uppercase tracking-[0.14em] text-primary-600">
                    FAQ
                </p>
                <h2 class="mt-2 text-2xl font-semibold tracking-tight text-ink sm:text-3xl">
                    Pertanyaan yang sering diajukan
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-ink-muted">
                    Hal yang paling sering ditanyakan sebelum mulai bekerja sama.
                </p>

                @if ($faqWhatsappUrl)
                    <a
                        href="{{ $faqWhatsappUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-5 inline-flex items-center gap-1.5 font-mono text-xs font-semibold text-primary transition hover:text-primary-hover"
                    >
                        <span>Masih ada pertanyaan? Tanya via WhatsApp</span>
                        <span aria-hidden="true">&nearr;</span>
                    </a>
                @endif
            </div>
        </div>
    </section>
@endif
