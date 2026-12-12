@php
    $categories = [
        'Project Inquiry',
        'Technical Support',
        'UI/UX & Design',
        'Billing',
        'General',
    ];
@endphp

<x-layouts.public
    :title="'Live Support — ' . $siteSettings->site_name"
    :metaDescription="'Open a live support ticket with ' . $siteSettings->site_name . ' using just your email and phone number. No account required.'"
>
    <section class="border-b border-line bg-surface">
        <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
            <div class="inline-flex items-center gap-2 rounded-full border border-line bg-surface-subtle px-3 py-1 font-mono text-[11px] font-medium text-primary">
                <span class="h-1.5 w-1.5 rounded-full {{ $availableAgentsCount > 0 ? 'bg-success' : 'bg-line-strong' }}"></span>
                <span>
                    {{ $availableAgentsCount > 0 ? "{$availableAgentsCount} Support Specialist" . ($availableAgentsCount > 1 ? 's' : '') . ' Online' : 'Support Team Offline · Tickets Queued' }}
                </span>
            </div>

            <h1 class="mt-4 text-2xl font-semibold tracking-tight text-ink sm:text-4xl">
                Live Support Desk
            </h1>
            <p class="mt-2.5 max-w-2xl text-sm leading-relaxed text-ink-muted sm:text-base">
                Start a realtime conversation with our team — no registration or password required. Just enter your email and phone number to open a private ticket.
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
                        Your recent support session is still saved on this browser.
                    </p>
                </div>

                <a
                    href="{{ route('support.show', $activeTicket) }}"
                    class="btn-sweep btn-sweep-primary inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-medium sm:w-auto"
                >
                    <span>Resume Live Chat</span>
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
                            How It Works
                        </p>
                        <h2 class="mt-3 text-xl font-semibold leading-snug tracking-tight text-white sm:text-2xl">
                            Direct access to real specialists.
                        </h2>

                        <ol class="mt-6 space-y-4 border-t border-white/15 pt-6 text-sm text-primary-100">
                            <li class="flex items-start gap-3">
                                <span class="font-mono text-xs font-semibold text-primary-300">01</span>
                                <span>Enter your email, phone number, and topic — zero account setup needed.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="font-mono text-xs font-semibold text-primary-300">02</span>
                                <span>Chat in real time inside your private ticket room powered by WebSockets.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="font-mono text-xs font-semibold text-primary-300">03</span>
                                <span>Once resolved, rate your specialist so we keep our quality bar high.</span>
                            </li>
                        </ol>
                    </div>

                    <div class="mt-8 border-t border-white/15 pt-5 font-mono text-xs text-primary-200">
                        Target first response: <strong class="text-white">&lt; 5 minutes</strong> during studio hours.
                    </div>
                </div>

                {{-- Right New Ticket Form --}}
                <div class="p-6 sm:p-8 lg:col-span-7">
                    <h2 class="text-lg font-semibold tracking-tight text-ink">
                        Open a New Support Ticket
                    </h2>
                    <p class="mt-1 text-xs text-ink-muted">
                        Your chat link is secured with a private token unique to this ticket.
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
                                    placeholder="you@company.com"
                                    class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 font-mono text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                                >
                                @error('customer_email')
                                    <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="customer_phone" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                    Phone / WhatsApp <span class="text-danger">*</span>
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
                                    Your Name (Optional)
                                </label>
                                <input
                                    id="customer_name"
                                    name="customer_name"
                                    type="text"
                                    value="{{ old('customer_name') }}"
                                    placeholder="Alex Morgan"
                                    class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                                >
                                @error('customer_name')
                                    <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="category" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                    Topic <span class="text-danger">*</span>
                                </label>
                                <select
                                    id="category"
                                    name="category"
                                    class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/20"
                                >
                                    @foreach ($categories as $category)
                                        <option value="{{ $category }}" @selected(old('category', 'General') === $category)>
                                            {{ $category }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category')
                                    <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Subject <span class="text-danger">*</span>
                            </label>
                            <input
                                id="subject"
                                name="subject"
                                type="text"
                                required
                                value="{{ old('subject') }}"
                                placeholder="e.g. Question about UI/UX & website sprint"
                                class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 text-sm text-ink outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >
                            @error('subject')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="message" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Message <span class="text-danger">*</span>
                            </label>
                            <textarea
                                id="message"
                                name="message"
                                rows="4"
                                required
                                placeholder="Describe how our team can help you..."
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
                                <span>Start Live Chat</span>
                                <span class="btn-arrow" aria-hidden="true">&rarr;</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
