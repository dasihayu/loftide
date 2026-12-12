@php
    $periods = [
        '7d' => '7D',
        '30d' => '30D',
        '90d' => '90D',
        'all' => 'All',
    ];
    $viewer = auth()->user();
@endphp

<x-layouts.dashboard
    :title="'CS KPI Reports - ' . $siteSettings->site_name"
    section="Communication"
    heading="CS KPI & Reports"
    description="First Response Time (FRT), resolution speed, SLA compliance (< 5m), and CSAT ratings per support agent."
    active="support_reports"
>
    <x-slot:actions>
        <div class="inline-flex rounded-lg border border-line bg-surface p-0.5">
            @foreach ($periods as $key => $label)
                <a
                    href="{{ route('dashboard.support.reports', ['period' => $key]) }}"
                    class="rounded-md px-2.5 py-1 font-mono text-xs transition {{ $period === $key ? 'bg-primary font-semibold text-white' : 'font-medium text-ink-muted hover:text-ink' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <a
            href="{{ route('dashboard.support.reports.export', ['period' => $period]) }}"
            class="inline-flex items-center gap-1.5 rounded-lg border border-line bg-surface px-3.5 py-2 font-mono text-xs font-medium text-ink transition hover:bg-surface-muted"
        >
            <span>Export CSV</span>
            <span aria-hidden="true">&darr;</span>
        </a>

        <a
            href="{{ route('dashboard.support.index') }}"
            class="inline-flex items-center gap-1.5 rounded-lg bg-primary px-3.5 py-2 text-sm font-medium text-white transition hover:bg-primary-hover"
        >
            <span>Live Desk</span>
        </a>
    </x-slot:actions>

    @if (session('status'))
        <div role="status" class="mb-6 flex items-center gap-2.5 rounded-xl border border-primary-200 bg-primary-soft px-4 py-3 text-sm text-primary-900">
            <span class="h-2 w-2 shrink-0 rounded-full bg-success"></span>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- Top 4-Column KPI Strip --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:gap-6">
        <x-dashboard.kpi-card
            label="Tickets Handled"
            :value="str_pad((string) $summary['total_tickets'], 2, '0', STR_PAD_LEFT)"
            unit="total"
            :subvalue="$summary['resolved_tickets'] . ' resolved · ' . $summary['active_tickets'] . ' active'"
            :delta="strtoupper($period)"
            deltaTone="neutral"
        />

        <x-dashboard.kpi-card
            label="Avg First Response"
            :value="$summary['avg_frt_label']"
            subvalue="Target SLA ≤ 5m"
            :delta="$summary['sla_percent'] !== null ? $summary['sla_percent'] . '% SLA met' : 'No data'"
            :deltaTone="($summary['sla_percent'] ?? 100) >= 80 ? 'positive' : 'danger'"
        />

        <x-dashboard.kpi-card
            label="Avg Resolution"
            :value="$summary['avg_resolution_label']"
            subvalue="Ticket open to resolved"
            delta="ART"
            deltaTone="neutral"
        />

        <x-dashboard.kpi-card
            label="CSAT & Avg Rating"
            :value="$summary['avg_rating'] !== null ? number_format($summary['avg_rating'], 2) : '—'"
            unit="/ 5.0"
            :subvalue="$summary['ratings_count'] . ' customer rating' . ($summary['ratings_count'] === 1 ? '' : 's')"
            :delta="$summary['csat_percent'] !== null ? $summary['csat_percent'] . '% CSAT' : 'No ratings'"
            :deltaTone="($summary['csat_percent'] ?? 100) >= 85 ? 'positive' : 'danger'"
        />
    </div>

    {{-- CS Performance Leaderboard --}}
    <x-dashboard.panel
        class="mt-6"
        title="CS Agent KPI Leaderboard"
        subtitle="Individual performance breakdown across tickets handled, FRT, SLA adherence, and customer satisfaction."
        :flush="true"
    >
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-sm">
                <thead>
                    <tr class="border-b border-line bg-surface-subtle/70 font-mono text-[11px] font-semibold uppercase tracking-[0.08em] text-ink-muted">
                        <th class="px-5 py-3">Agent</th>
                        <th class="px-4 py-3 text-right">Handled</th>
                        <th class="px-4 py-3 text-right">Resolved</th>
                        <th class="px-4 py-3 text-right">Avg FRT</th>
                        <th class="px-4 py-3 text-right">SLA (&le;5m)</th>
                        <th class="px-4 py-3 text-right">Avg Resolution</th>
                        <th class="px-4 py-3 text-right">Avg Rating</th>
                        <th class="px-5 py-3 text-right">CSAT</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($agentStats as $agent)
                        <tr class="border-b border-line transition last:border-b-0 hover:bg-surface-muted/55">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <span class="h-2 w-2 shrink-0 rounded-full {{ $agent['is_available'] ? 'bg-success' : 'bg-line-strong' }}"></span>
                                    <div>
                                        <p class="font-semibold text-ink">{{ $agent['name'] }}</p>
                                        <p class="font-mono text-[11px] text-ink-muted">
                                            {{ $agent['role_label'] }} &middot; {{ $agent['email'] }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-right font-mono text-xs font-semibold tabular-nums text-ink">
                                {{ $agent['total_tickets'] }}
                            </td>
                            <td class="px-4 py-3.5 text-right font-mono text-xs tabular-nums text-ink">
                                {{ $agent['resolved_tickets'] }}
                            </td>
                            <td class="px-4 py-3.5 text-right font-mono text-xs tabular-nums text-ink">
                                {{ $agent['avg_frt_label'] }}
                            </td>
                            <td class="px-4 py-3.5 text-right font-mono text-xs font-medium tabular-nums {{ ($agent['sla_percent'] ?? 100) >= 80 ? 'text-primary' : 'text-danger' }}">
                                {{ $agent['sla_percent'] !== null ? $agent['sla_percent'] . '%' : '—' }}
                            </td>
                            <td class="px-4 py-3.5 text-right font-mono text-xs tabular-nums text-ink-muted">
                                {{ $agent['avg_resolution_label'] }}
                            </td>
                            <td class="px-4 py-3.5 text-right font-mono text-xs font-semibold tabular-nums text-ink">
                                {{ $agent['avg_rating'] !== null ? number_format($agent['avg_rating'], 2) . ' ★' : '—' }}
                            </td>
                            <td class="px-5 py-3.5 text-right font-mono text-xs font-semibold tabular-nums {{ ($agent['csat_percent'] ?? 100) >= 85 ? 'text-primary' : 'text-danger' }}">
                                {{ $agent['csat_percent'] !== null ? $agent['csat_percent'] . '%' : '—' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-dashboard.panel>

    {{-- Bottom Row: Customer Ratings Feed + Add CS Agent (Admin) --}}
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <x-dashboard.panel
            class="{{ $viewer?->isAdmin() ? 'lg:col-span-7' : 'lg:col-span-12' }}"
            title="Recent Customer Ratings &amp; Feedback"
            subtitle="Verified ratings submitted by customers at ticket resolution."
            :flush="true"
        >
            @if ($recentRatings->isEmpty())
                <div class="p-8 text-center text-sm text-ink-muted">
                    No customer ratings recorded for this period yet.
                </div>
            @else
                <ul class="divide-y divide-line">
                    @foreach ($recentRatings as $rating)
                        <li class="px-5 py-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2 font-mono text-xs">
                                    <span class="rounded bg-primary-soft px-2 py-0.5 font-semibold text-primary">
                                        {{ $rating->score }}/5 &#9733;
                                    </span>
                                    @if ($rating->ticket)
                                        <a href="{{ route('dashboard.support.show', $rating->ticket) }}" class="font-medium text-ink hover:text-primary hover:underline">
                                            {{ $rating->ticket->ticket_code }}
                                        </a>
                                    @endif
                                    <span class="text-ink-muted">&middot; CS: {{ $rating->agent?->name ?? 'Unassigned' }}</span>
                                </div>
                                <span class="font-mono text-[11px] tabular-nums text-ink-muted">
                                    {{ $rating->rated_at?->format('Y-m-d H:i') }}
                                </span>
                            </div>

                            @if (is_array($rating->tags) && count($rating->tags) > 0)
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    @foreach ($rating->tags as $tag)
                                        <span class="rounded border border-line bg-surface-subtle px-2 py-0.5 font-mono text-[10px] text-ink-muted">
                                            {{ $tag }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            @if ($rating->feedback)
                                <p class="mt-2 text-sm text-ink">
                                    &ldquo;{{ $rating->feedback }}&rdquo;
                                </p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-dashboard.panel>

        @if ($viewer?->isAdmin())
            <x-dashboard.panel
                class="lg:col-span-5"
                title="Add Support Agent"
                subtitle="Create a new CS or Admin login account for live chat."
            >
                <form method="POST" action="{{ route('dashboard.support.agents.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="agent-name" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Full Name <span class="text-danger">*</span>
                        </label>
                        <input
                            id="agent-name"
                            name="name"
                            type="text"
                            required
                            value="{{ old('name') }}"
                            placeholder="Nadia Putri"
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                        @error('name')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="agent-email" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                            Email <span class="text-danger">*</span>
                        </label>
                        <input
                            id="agent-email"
                            name="email"
                            type="email"
                            required
                            value="{{ old('email') }}"
                            placeholder="nadia.cs@loftide.com"
                            class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 font-mono text-sm text-ink outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                        >
                        @error('email')
                            <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="agent-password" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Password <span class="text-danger">*</span>
                            </label>
                            <input
                                id="agent-password"
                                name="password"
                                type="password"
                                required
                                minlength="8"
                                placeholder="Min 8 chars"
                                class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >
                            @error('password')
                                <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="agent-role" class="block text-xs font-medium uppercase tracking-wider text-ink-muted">
                                Role <span class="text-danger">*</span>
                            </label>
                            <select
                                id="agent-role"
                                name="role"
                                class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                            >
                                @foreach ($roles as $role)
                                    <option value="{{ $role->value }}" @selected(old('role', 'cs') === $role->value)>
                                        {{ $role->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full cursor-pointer rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-white transition hover:bg-primary-hover"
                    >
                        Create Support Account
                    </button>
                </form>
            </x-dashboard.panel>
        @endif
    </div>
</x-layouts.dashboard>
