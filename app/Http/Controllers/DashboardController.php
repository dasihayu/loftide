<?php

namespace App\Http\Controllers;

use App\Enums\InquiryStatus;
use App\Enums\OrderStatus;
use App\Enums\PostStatus;
use App\Enums\ProjectStatus;
use App\Models\Faq;
use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Post;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Services\GoogleAnalyticsService;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly GoogleAnalyticsService $analytics,
    ) {}

    /**
     * Render the admin overview dashboard or send CS agents to Live Support.
     */
    public function __invoke(Request $request): View|RedirectResponse
    {
        if ($request->user()?->isCs()) {
            return redirect()->route('dashboard.support.index');
        }

        $settings = SiteSetting::current();
        $gaReport = $this->analytics->dashboardReport();
        $today = CarbonImmutable::today();
        $thirtyDaysAgo = $today->subDays(29)->startOfDay();
        $ninetyDaysAgo = $today->subDays(89)->startOfDay();

        // 1. Real Publishing KPIs
        $publishedPostsCount = Post::query()->published()->count();
        $publishedProjectsCount = Project::query()->published()->count();
        $publishedTotal = $publishedPostsCount + $publishedProjectsCount;
        $publishedRecent30d = Post::query()->published()->where('published_at', '>=', $thirtyDaysAgo)->count()
            + Project::query()->published()->where('published_at', '>=', $thirtyDaysAgo)->count();

        // 2. Real Orders & Inquiries KPIs + Daily Lead Counts (last 90 days)
        $orders30d = Order::query()->where('created_at', '>=', $thirtyDaysAgo)->count();
        $inquiries30d = Inquiry::query()->where('created_at', '>=', $thirtyDaysAgo)->count();
        $leads30d = $orders30d + $inquiries30d;

        $newOrdersCount = Order::query()->where('status', OrderStatus::Baru->value)->count();
        $unreadInquiriesCount = Inquiry::query()->unread()->count();
        $pendingLeadsCount = $newOrdersCount + $unreadInquiriesCount;

        $dailyLeads = $this->dailyLeadsMap($ninetyDaysAgo);

        // 3. Chart Datasets (7d, 30d, 90d) combining GA4 daily views + DB daily leads
        $chartDatasets = [
            '7d' => ['points' => $this->buildChartPoints(7, $today, $gaReport['daily_views'], $dailyLeads)],
            '30d' => ['points' => $this->buildChartPoints(30, $today, $gaReport['daily_views'], $dailyLeads)],
            '90d' => ['points' => $this->buildChartPoints(90, $today, $gaReport['daily_views'], $dailyLeads)],
        ];

        $conversionRate = ($gaReport['connected'] && ($gaReport['total_30d'] ?? 0) > 0)
            ? round(($leads30d / $gaReport['total_30d']) * 100, 1)
            : null;

        // 4. Real Publishing Ledger (recent posts & projects paired with GA4 pageviews)
        $recentPosts = Post::query()->latest('updated_at')->limit(6)->get();
        $recentProjects = Project::query()->latest('updated_at')->limit(6)->get();

        $ledgerItems = $recentPosts->map(function (Post $post) use ($gaReport): array {
            $path = '/blog/'.$post->slug;
            $views = $gaReport['page_views'][$path] ?? null;

            return [
                'title' => $post->title,
                'path' => $path,
                'editUrl' => route('posts.edit', $post),
                'type' => 'blog',
                'typeLabel' => 'Blog',
                'status' => $post->status->label(),
                'statusTone' => match ($post->status) {
                    PostStatus::Published => 'live',
                    PostStatus::Scheduled => 'info',
                    default => 'muted',
                },
                'views' => $gaReport['connected'] ? number_format((int) ($views ?? 0)) : '—',
                'updated' => $post->updated_at?->format('Y-m-d') ?? '—',
                'sortTs' => $post->updated_at?->getTimestamp() ?? 0,
            ];
        })->concat($recentProjects->map(function (Project $project) use ($gaReport): array {
            $path = '/projects/'.$project->slug;
            $views = $gaReport['page_views'][$path] ?? null;

            return [
                'title' => $project->title,
                'path' => $path,
                'editUrl' => route('projects.edit', $project),
                'type' => 'project',
                'typeLabel' => 'Proyek',
                'status' => $project->status->label(),
                'statusTone' => $project->status === ProjectStatus::Published ? 'live' : 'muted',
                'views' => $gaReport['connected'] ? number_format((int) ($views ?? 0)) : '—',
                'updated' => $project->updated_at?->format('Y-m-d') ?? '—',
                'sortTs' => $project->updated_at?->getTimestamp() ?? 0,
            ];
        }))
            ->sortByDesc('sortTs')
            ->take(8)
            ->values()
            ->all();

        // 5. Real Recent Orders & Inquiries Feed
        $recentOrders = Order::query()->latest('created_at')->limit(4)->get()->map(static fn (Order $order): array => [
            'sender' => $order->name,
            'company' => $order->packageLabel(),
            'subject' => $order->reference_code.' · '.str($order->goal)->limit(60)->toString(),
            'meta' => $order->statusLabel(),
            'isUrgent' => $order->status === OrderStatus::Baru,
            'unread' => $order->status === OrderStatus::Baru,
            'time' => $order->created_at?->locale('id')->diffForHumans(short: true) ?? '',
            'href' => route('orders.show', $order),
            'sortTs' => $order->created_at?->getTimestamp() ?? 0,
        ]);

        $recentInquiries = Inquiry::query()->latest('created_at')->limit(4)->get()->map(static fn (Inquiry $inquiry): array => [
            'sender' => $inquiry->name,
            'company' => $inquiry->company ?: $inquiry->email,
            'subject' => $inquiry->subject,
            'meta' => $inquiry->status === InquiryStatus::Unread ? 'Belum dibaca' : $inquiry->status->label(),
            'isUrgent' => $inquiry->status === InquiryStatus::Unread,
            'unread' => $inquiry->status === InquiryStatus::Unread,
            'time' => $inquiry->created_at?->locale('id')->diffForHumans(short: true) ?? '',
            'href' => route('inquiries.show', $inquiry),
            'sortTs' => $inquiry->created_at?->getTimestamp() ?? 0,
        ]);

        $inboxFeed = $recentOrders->concat($recentInquiries)
            ->sortByDesc('sortTs')
            ->take(5)
            ->values()
            ->all();

        // 6. Real Actionable Alerts
        $alerts = [];

        if ($newOrdersCount > 0) {
            $oldestOrder = Order::query()->where('status', OrderStatus::Baru->value)->oldest('created_at')->first();
            $alerts[] = [
                'variant' => 'danger',
                'title' => "{$newOrdersCount} Pesanan Baru Menunggu Tindak Lanjut",
                'detail' => $oldestOrder
                    ? "Pesanan terlama {$oldestOrder->reference_code} dari {$oldestOrder->name} belum dihubungi."
                    : 'Ada pesanan baru yang perlu segera ditindaklanjuti.',
                'timestamp' => $oldestOrder?->created_at?->locale('id')->diffForHumans(short: true) ?? 'Baru',
                'actionLabel' => 'Buka pesanan',
                'actionHref' => route('orders.index'),
            ];
        }

        if ($unreadInquiriesCount > 0) {
            $oldestInquiry = Inquiry::query()->unread()->oldest('created_at')->first();
            $alerts[] = [
                'variant' => 'danger',
                'title' => "{$unreadInquiriesCount} Pesan Inbox Belum Dibaca",
                'detail' => $oldestInquiry
                    ? "Pesan dari {$oldestInquiry->name} menunggu balasan tim Anda."
                    : 'Ada pesan masuk baru di inbox.',
                'timestamp' => $oldestInquiry?->created_at?->locale('id')->diffForHumans(short: true) ?? 'Baru',
                'actionLabel' => 'Buka inbox',
                'actionHref' => route('inquiries.index'),
            ];
        }

        $postMissingMeta = Post::query()
            ->published()
            ->where(static function ($query): void {
                $query->whereNull('meta_description')->orWhere('meta_description', '');
            })
            ->latest('published_at')
            ->first();

        if ($postMissingMeta !== null) {
            $alerts[] = [
                'variant' => 'info',
                'title' => 'Artikel Tanpa Meta Description',
                'detail' => "/blog/{$postMissingMeta->slug} sudah tayang tetapi belum memiliki meta description khusus.",
                'timestamp' => 'SEO',
                'actionLabel' => 'Lengkapi SEO',
                'actionHref' => route('posts.edit', $postMissingMeta),
            ];
        }

        if (! $gaReport['connected']) {
            $alerts[] = [
                'variant' => $gaReport['status'] === 'error' ? 'danger' : 'neutral',
                'title' => $gaReport['status'] === 'error' ? 'Koneksi GA4 Data API Bermasalah' : 'Google Analytics 4 Belum Terhubung',
                'detail' => $gaReport['error'] ?: 'Isi GA_MEASUREMENT_ID, GA_PROPERTY_ID, dan file Service Account JSON di .env untuk menarik trafik harian langsung ke grafik ini.',
                'timestamp' => 'GA4',
                'actionLabel' => null,
                'actionHref' => null,
            ];
        }

        if ($alerts === []) {
            $alerts[] = [
                'variant' => 'neutral',
                'title' => 'Semua Antrean Terkendali',
                'detail' => 'Tidak ada pesanan baru, pesan belum dibaca, atau isu SEO kritis saat ini.',
                'timestamp' => 'OK',
                'actionLabel' => null,
                'actionHref' => null,
            ];
        }

        $urgentAlertsCount = collect($alerts)->where('variant', 'danger')->count();

        // 7. Real Landing Modules Status
        $activeFaqsCount = Faq::query()->where('is_active', true)->count();
        $landingSections = [
            [
                'name' => 'Karya Pilihan',
                'state' => str_pad((string) $publishedProjectsCount, 2, '0', STR_PAD_LEFT).' live',
                'updated' => $recentProjects->first()?->updated_at?->locale('id')->diffForHumans(short: true) ?? '—',
            ],
            [
                'name' => 'Blog Engineering',
                'state' => str_pad((string) $publishedPostsCount, 2, '0', STR_PAD_LEFT).' live',
                'updated' => $recentPosts->first()?->updated_at?->locale('id')->diffForHumans(short: true) ?? '—',
            ],
            [
                'name' => 'FAQ Publik',
                'state' => str_pad((string) $activeFaqsCount, 2, '0', STR_PAD_LEFT).' aktif',
                'updated' => 'Tersinkron',
            ],
            [
                'name' => 'Google Analytics 4',
                'state' => $this->analytics->measurementId() ? ($gaReport['connected'] ? 'Tracking + API' : 'Tracking saja') : 'Belum aktif',
                'updated' => $gaReport['connected'] ? 'Live' : 'Pending',
            ],
        ];

        return view('dashboard', [
            'gaReport' => $gaReport,
            'gaTrackingConfigured' => $this->analytics->measurementId() !== null,
            'chartDatasets' => $chartDatasets,
            'publishedTotal' => $publishedTotal,
            'publishedPostsCount' => $publishedPostsCount,
            'publishedProjectsCount' => $publishedProjectsCount,
            'publishedRecent30d' => $publishedRecent30d,
            'leads30d' => $leads30d,
            'orders30d' => $orders30d,
            'inquiries30d' => $inquiries30d,
            'conversionRate' => $conversionRate,
            'newOrdersCount' => $newOrdersCount,
            'unreadInquiriesCount' => $unreadInquiriesCount,
            'pendingLeadsCount' => $pendingLeadsCount,
            'ledgerItems' => $ledgerItems,
            'inboxFeed' => $inboxFeed,
            'alerts' => $alerts,
            'urgentAlertsCount' => $urgentAlertsCount,
            'landingSections' => $landingSections,
            'contactEmail' => $settings->contact_email,
        ]);
    }

    /**
     * Build a date-indexed map of combined Order + Inquiry counts for the given window.
     *
     * @return array<string, int>
     */
    private function dailyLeadsMap(CarbonImmutable $since): array
    {
        $counts = [];

        $orderDates = Order::query()
            ->where('created_at', '>=', $since)
            ->pluck('created_at');

        foreach ($orderDates as $createdAt) {
            if ($createdAt !== null) {
                $key = $createdAt->format('Y-m-d');
                $counts[$key] = ($counts[$key] ?? 0) + 1;
            }
        }

        $inquiryDates = Inquiry::query()
            ->where('created_at', '>=', $since)
            ->pluck('created_at');

        foreach ($inquiryDates as $createdAt) {
            if ($createdAt !== null) {
                $key = $createdAt->format('Y-m-d');
                $counts[$key] = ($counts[$key] ?? 0) + 1;
            }
        }

        return $counts;
    }

    /**
     * Build chronologically ordered chart data points for the requested number of days.
     *
     * @param  array<string, int>  $dailyViews
     * @param  array<string, int>  $dailyLeads
     * @return list<array{label: string, views: int, leads: int}>
     */
    private function buildChartPoints(int $days, CarbonImmutable $today, array $dailyViews, array $dailyLeads): array
    {
        if ($days <= 30) {
            $points = [];
            for ($offset = $days - 1; $offset >= 0; $offset--) {
                $date = $today->subDays($offset);
                $key = $date->format('Y-m-d');
                $points[] = [
                    'label' => $date->locale('id')->translatedFormat('d M'),
                    'views' => $dailyViews[$key] ?? 0,
                    'leads' => $dailyLeads[$key] ?? 0,
                ];
            }

            return $points;
        }

        // For 90d, group into 15 buckets of 6 days so the SVG area chart stays crisp and scannable.
        $points = [];
        $bucketSize = 6;
        for ($start = $days - 1; $start >= 0; $start -= $bucketSize) {
            $end = max(0, $start - $bucketSize + 1);
            $bucketViews = 0;
            $bucketLeads = 0;

            for ($offset = $start; $offset >= $end; $offset--) {
                $key = $today->subDays($offset)->format('Y-m-d');
                $bucketViews += $dailyViews[$key] ?? 0;
                $bucketLeads += $dailyLeads[$key] ?? 0;
            }

            $points[] = [
                'label' => $today->subDays($end)->locale('id')->translatedFormat('d M'),
                'views' => $bucketViews,
                'leads' => $bucketLeads,
            ];
        }

        return $points;
    }
}
