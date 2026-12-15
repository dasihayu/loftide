<?php

namespace App\Http\Controllers;

use App\Enums\ServicePackage;
use App\Models\Post;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Render a dynamic XML sitemap for all indexable public pages.
     */
    public function index(): Response
    {
        $settings = SiteSetting::current();

        $posts = Post::query()
            ->published()
            ->latestFirst()
            ->get(['slug', 'published_at', 'updated_at', 'created_at']);

        $projects = Project::query()
            ->published()
            ->ordered()
            ->get(['slug', 'published_at', 'updated_at', 'created_at']);

        $latestDates = collect([
            $settings->updated_at,
            $posts->max('updated_at'),
            $projects->max('updated_at'),
        ])->filter();

        $homeLastmod = $latestDates->isNotEmpty()
            ? $latestDates->max()->toAtomString()
            : now()->toAtomString();

        $urls = [
            [
                'loc' => route('home'),
                'lastmod' => $homeLastmod,
                'changefreq' => 'weekly',
                'priority' => '1.0',
            ],
            [
                'loc' => route('public.services.index'),
                'lastmod' => $settings->updated_at?->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ],
        ];

        foreach (ServicePackage::cases() as $package) {
            if ($package === ServicePackage::BelumYakin) {
                continue;
            }

            $urls[] = [
                'loc' => route('public.services.show', ['package' => $package->value]),
                'lastmod' => $settings->updated_at?->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.85',
            ];
        }

        $urls[] = [
            'loc' => route('public.projects.index'),
            'lastmod' => $projects->max('updated_at')?->toAtomString(),
            'changefreq' => 'weekly',
            'priority' => '0.8',
        ];

        $urls[] = [
            'loc' => route('public.blog.index'),
            'lastmod' => $posts->max('updated_at')?->toAtomString(),
            'changefreq' => 'weekly',
            'priority' => '0.8',
        ];

        $urls[] = [
            'loc' => route('public.orders.create'),
            'lastmod' => $settings->updated_at?->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.7',
        ];

        if ($settings->live_support_enabled) {
            $urls[] = [
                'loc' => route('support.index'),
                'lastmod' => $settings->updated_at?->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ];
        }

        foreach ($projects as $project) {
            $urls[] = [
                'loc' => route('public.projects.show', $project),
                'lastmod' => ($project->updated_at ?? $project->published_at ?? $project->created_at)?->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.75',
            ];
        }

        foreach ($posts as $post) {
            $urls[] = [
                'loc' => route('public.blog.show', $post),
                'lastmod' => ($post->updated_at ?? $post->published_at ?? $post->created_at)?->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.75',
            ];
        }

        $xml = $this->renderXml($urls);

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    /**
     * Render dynamic robots.txt with disallow rules for private routes and live Sitemap URL.
     */
    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /dashboard',
            'Disallow: /login',
            'Disallow: /pesanan/',
            'Disallow: /support/chat/',
            '',
            'Sitemap: '.route('sitemap'),
            '',
        ];

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    /**
     * Serialize URL entries into standards-compliant XML sitemap markup.
     *
     * @param  list<array{loc: string, lastmod: ?string, changefreq: string, priority: string}>  $urls
     */
    private function renderXml(array $urls): string
    {
        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($urls as $entry) {
            $lines[] = '    <url>';
            $lines[] = '        <loc>'.e($entry['loc']).'</loc>';
            if (! empty($entry['lastmod'])) {
                $lines[] = '        <lastmod>'.e($entry['lastmod']).'</lastmod>';
            }
            $lines[] = '        <changefreq>'.e($entry['changefreq']).'</changefreq>';
            $lines[] = '        <priority>'.e($entry['priority']).'</priority>';
            $lines[] = '    </url>';
        }

        $lines[] = '</urlset>';

        return implode("\n", $lines)."\n";
    }
}
