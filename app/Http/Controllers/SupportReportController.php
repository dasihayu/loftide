<?php

namespace App\Http\Controllers;

use App\Enums\ServicePackage;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Http\Requests\Support\StoreCsAgentRequest;
use App\Models\SupportRating;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SupportReportController extends Controller
{
    /**
     * Display CS KPI metrics, agent leaderboard, and customer ratings report.
     */
    public function index(Request $request): View
    {
        $period = $this->resolvePeriod((string) $request->query('period', '30d'));
        $report = $this->buildReportData($request->user(), $period);

        return view('support.reports', [
            'period' => $period,
            'summary' => $report['summary'],
            'agentStats' => $report['agentStats'],
            'recentRatings' => $report['recentRatings'],
            'roles' => UserRole::cases(),
        ]);
    }

    /**
     * Export the CS KPI report for the selected period as CSV.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $period = $this->resolvePeriod((string) $request->query('period', '30d'));
        $report = $this->buildReportData($request->user(), $period);
        $filename = "loftide-cs-kpi-{$period}-".now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($report): void {
            $output = fopen('php://output', 'w');
            if ($output === false) {
                return;
            }

            fputcsv($output, [
                'Agent Name',
                'Email',
                'Role',
                'Tickets Handled',
                'Resolved Tickets',
                'Active Tickets',
                'Avg First Response',
                'SLA Met (%)',
                'Avg Resolution',
                'Ratings Count',
                'Avg Rating (1-5)',
                'CSAT (%)',
                ...$this->packageColumnLabels(),
            ]);

            foreach ($report['agentStats'] as $row) {
                fputcsv($output, [
                    $row['name'],
                    $row['email'],
                    $row['role_label'],
                    $row['total_tickets'],
                    $row['resolved_tickets'],
                    $row['active_tickets'],
                    $row['avg_frt_label'],
                    $row['sla_percent'] !== null ? $row['sla_percent'].'%' : 'N/A',
                    $row['avg_resolution_label'],
                    $row['ratings_count'],
                    $row['avg_rating'] !== null ? number_format($row['avg_rating'], 2) : 'N/A',
                    $row['csat_percent'] !== null ? $row['csat_percent'].'%' : 'N/A',
                    ...$this->packageColumnCounts($row['package_counts'] ?? []),
                ]);
            }

            fclose($output);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Create a new CS or Admin team member account (Admin only).
     */
    public function storeAgent(StoreCsAgentRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $agent = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => UserRole::from($validated['role']),
            'is_available' => true,
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('dashboard.support.reports')
            ->with('status', "Akun dukungan dibuat untuk {$agent->name} ({$agent->role->label()}).");
    }

    /**
     * Count tickets per service package, keeping legacy tickets without a package.
     *
     * @param  Collection<int, SupportTicket>  $tickets
     * @return array<string, int>
     */
    private function calculatePackageCounts($tickets): array
    {
        $counts = [];

        foreach (ServicePackage::cases() as $package) {
            $counts[$package->value] = $tickets
                ->filter(static fn (SupportTicket $ticket): bool => $ticket->package === $package->value)
                ->count();
        }

        $counts['tanpa-paket'] = $tickets
            ->filter(static fn (SupportTicket $ticket): bool => blank($ticket->package))
            ->count();

        return $counts;
    }

    /**
     * CSV header labels for the per-package ticket columns.
     *
     * @return list<string>
     */
    private function packageColumnLabels(): array
    {
        $labels = ['Tanpa paket'];

        foreach (ServicePackage::cases() as $package) {
            $labels[] = $package->label();
        }

        return $labels;
    }

    /**
     * CSV row values for the per-package ticket columns.
     *
     * @param  array<string, int>  $counts
     * @return list<int>
     */
    private function packageColumnCounts(array $counts): array
    {
        $values = [(int) ($counts['tanpa-paket'] ?? 0)];

        foreach (ServicePackage::cases() as $package) {
            $values[] = (int) ($counts[$package->value] ?? 0);
        }

        return $values;
    }

    /**
     * Normalize period filter key.
     */
    private function resolvePeriod(string $raw): string
    {
        return in_array($raw, ['7d', '30d', '90d', 'all'], true) ? $raw : '30d';
    }

    /**
     * Compute aggregate KPI summary and per-CS agent metrics.
     *
     * @return array{
     *     summary: array<string, mixed>,
     *     agentStats: list<array<string, mixed>>,
     *     recentRatings: \Illuminate\Database\Eloquent\Collection<int, SupportRating>
     * }
     */
    private function buildReportData(User $viewer, string $period): array
    {
        $since = match ($period) {
            '7d' => Carbon::now()->subDays(7),
            '30d' => Carbon::now()->subDays(30),
            '90d' => Carbon::now()->subDays(90),
            default => null,
        };

        $ticketsQuery = SupportTicket::query()
            ->when($since !== null, static fn ($query) => $query->where('created_at', '>=', $since))
            ->when(! $viewer->isAdmin(), static fn ($query) => $query->where('assigned_to', $viewer->id));

        $tickets = $ticketsQuery->get();

        $ratingsQuery = SupportRating::query()
            ->with(['ticket', 'agent'])
            ->when($since !== null, static fn ($query) => $query->where('rated_at', '>=', $since))
            ->when(! $viewer->isAdmin(), static fn ($query) => $query->where('agent_id', $viewer->id));

        $ratings = $ratingsQuery->orderByDesc('rated_at')->get();

        $summary = $this->calculateMetrics($tickets, $ratings);

        $agents = $viewer->isAdmin()
            ? User::query()->orderBy('name')->get()
            : User::query()->whereKey($viewer->id)->get();

        $agentStats = [];
        foreach ($agents as $agent) {
            $agentTickets = $tickets->where('assigned_to', $agent->id);
            $agentRatings = $ratings->where('agent_id', $agent->id);
            $metrics = $this->calculateMetrics($agentTickets, $agentRatings);

            $agentStats[] = [
                'id' => $agent->id,
                'name' => $agent->name,
                'email' => $agent->email,
                'role_label' => ($agent->role ?? UserRole::Admin)->label(),
                'is_available' => (bool) $agent->is_available,
                ...$metrics,
            ];
        }

        usort($agentStats, static function (array $a, array $b): int {
            return ($b['resolved_tickets'] <=> $a['resolved_tickets'])
                ?: (($b['avg_rating'] ?? 0) <=> ($a['avg_rating'] ?? 0));
        });

        return [
            'summary' => $summary,
            'agentStats' => $agentStats,
            'recentRatings' => $ratings->take(10),
        ];
    }

    /**
     * Calculate FRT, ART, SLA compliance, and CSAT metrics for a ticket & rating slice.
     *
     * @param  Collection<int, SupportTicket>  $tickets
     * @param  Collection<int, SupportRating>  $ratings
     * @return array<string, mixed>
     */
    private function calculateMetrics($tickets, $ratings): array
    {
        $totalTickets = $tickets->count();
        $resolvedTickets = $tickets->filter(static fn (SupportTicket $ticket): bool => in_array(
            $ticket->status,
            [TicketStatus::Resolved, TicketStatus::Closed],
            true,
        ))->count();
        $activeTickets = $totalTickets - $resolvedTickets;

        $frtSamples = $tickets
            ->map(static fn (SupportTicket $ticket): ?int => $ticket->firstResponseSeconds())
            ->filter(static fn (?int $sec): bool => $sec !== null)
            ->values();

        $avgFrtSeconds = $frtSamples->isNotEmpty() ? (float) $frtSamples->avg() : null;
        $slaMetCount = $frtSamples->filter(static fn (int $sec): bool => $sec <= SupportTicket::SLA_FRT_SECONDS)->count();
        $slaPercent = $frtSamples->isNotEmpty() ? (int) round(($slaMetCount / $frtSamples->count()) * 100) : null;

        $resolutionSamples = $tickets
            ->map(static fn (SupportTicket $ticket): ?int => $ticket->resolutionSeconds())
            ->filter(static fn (?int $sec): bool => $sec !== null)
            ->values();

        $avgResolutionSeconds = $resolutionSamples->isNotEmpty() ? (float) $resolutionSamples->avg() : null;

        $ratingsCount = $ratings->count();
        $avgRating = $ratingsCount > 0 ? round((float) $ratings->avg('score'), 2) : null;
        $satisfiedCount = $ratings->filter(static fn (SupportRating $rating): bool => $rating->score >= 4)->count();
        $csatPercent = $ratingsCount > 0 ? (int) round(($satisfiedCount / $ratingsCount) * 100) : null;

        return [
            'total_tickets' => $totalTickets,
            'resolved_tickets' => $resolvedTickets,
            'active_tickets' => $activeTickets,
            'package_counts' => $this->calculatePackageCounts($tickets),
            'avg_frt_seconds' => $avgFrtSeconds,
            'avg_frt_label' => SupportTicket::formatDuration($avgFrtSeconds),
            'sla_percent' => $slaPercent,
            'avg_resolution_seconds' => $avgResolutionSeconds,
            'avg_resolution_label' => SupportTicket::formatDuration($avgResolutionSeconds),
            'ratings_count' => $ratingsCount,
            'avg_rating' => $avgRating,
            'csat_percent' => $csatPercent,
        ];
    }
}
