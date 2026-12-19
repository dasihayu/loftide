<?php

namespace Tests\Feature;

use App\Enums\ServicePackage;
use App\Models\Faq;
use App\Models\Order;
use App\Models\Post;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\SupportTicket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_dynamically_lists_only_indexable_published_public_urls(): void
    {
        $publishedProject = Project::factory()->published()->create(['slug' => 'portal-klien']);
        $draftProject = Project::factory()->draft()->create(['slug' => 'rahasia-draft']);
        $publishedPost = Post::factory()->published()->create(['slug' => 'panduan-laravel-seo']);
        $draftPost = Post::factory()->draft()->create(['slug' => 'draft-artikel']);
        $scheduledPost = Post::factory()->scheduled()->create(['slug' => 'jadwal-artikel']);

        $response = $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $response
            ->assertSee('<loc>'.route('home').'</loc>', false)
            ->assertSee('<loc>'.route('public.services.index').'</loc>', false)
            ->assertSee('<loc>'.route('public.services.show', ['package' => ServicePackage::AplikasiProfesional->value]).'</loc>', false)
            ->assertSee('<loc>'.route('public.projects.index').'</loc>', false)
            ->assertSee('<loc>'.route('public.blog.index').'</loc>', false)
            ->assertSee('<loc>'.route('public.orders.create').'</loc>', false)
            ->assertSee('<loc>'.route('public.projects.show', $publishedProject).'</loc>', false)
            ->assertSee('<loc>'.route('public.blog.show', $publishedPost).'</loc>', false)
            ->assertDontSee($draftProject->slug)
            ->assertDontSee($draftPost->slug)
            ->assertDontSee($scheduledPost->slug)
            ->assertDontSee(route('support.index'))
            ->assertDontSee('/login')
            ->assertDontSee('/dashboard');

        SiteSetting::query()->create([
            ...SiteSetting::defaults(),
            'live_support_enabled' => true,
        ]);

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertSee('<loc>'.route('support.index').'</loc>', false);
    }

    public function test_robots_txt_blocks_private_routes_and_declares_live_sitemap(): void
    {
        $this->get(route('robots'))
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('User-agent: *', false)
            ->assertSee('Disallow: /dashboard', false)
            ->assertSee('Disallow: /login', false)
            ->assertDontSee('Disallow: /pesanan/', false)
            ->assertDontSee('Disallow: /support/chat/', false)
            ->assertSee('Sitemap: '.route('sitemap'), false);
    }

    public function test_public_home_renders_dynamic_json_ld_open_graph_twitter_cards_and_canonical(): void
    {
        SiteSetting::query()->create([
            ...SiteSetting::defaults(),
            'site_name' => 'Loftide Studio',
            'location' => 'Semarang, Indonesia',
            'instagram_url' => 'https://instagram.com/loftide',
        ]);

        Faq::factory()->create([
            'question' => 'Apakah tersedia garansi bug?',
            'answer' => 'Ya, tersedia garansi perbaikan bug selama 30 hari.',
            'is_active' => true,
        ]);

        $response = $this->get(route('home'))
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('home').'">', false)
            ->assertSee('<meta name="robots" content="index, follow, max-image-preview:large">', false)
            ->assertSee('<meta property="og:site_name" content="Loftide Studio">', false)
            ->assertSee('<meta property="og:locale" content="id_ID">', false)
            ->assertSee('<meta property="og:url" content="'.route('home').'">', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
            ->assertSee('og-default.png', false)
            ->assertSee('"@type":"ProfessionalService"', false)
            ->assertSee('"@type":"WebSite"', false)
            ->assertSee('"@type":"FAQPage"', false)
            ->assertSee('Apakah tersedia garansi bug?', false)
            ->assertSee('https://instagram.com/loftide', false);

        $this->assertGreaterThan(0, filesize(public_path('favicon.ico')));
    }

    public function test_blog_and_service_detail_pages_render_dynamic_schemas_semantic_time_and_clean_canonicals(): void
    {
        $post = Post::factory()->published()->create([
            'title' => 'Arsitektur Antrean Laravel',
            'slug' => 'arsitektur-antrean-laravel',
            'category' => 'Backend',
        ]);

        $this->get(route('public.blog.show', $post))
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('public.blog.show', $post).'">', false)
            ->assertSee('"@type":"BlogPosting"', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('<meta property="article:published_time"', false)
            ->assertSee('<meta property="article:modified_time"', false)
            ->assertSee('<time datetime="', false);

        $serviceUrl = route('public.services.show', ['package' => ServicePackage::AplikasiProfesional->value]);

        $this->get($serviceUrl)
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.$serviceUrl.'">', false)
            ->assertSee('"@type":"Service"', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee(route('public.services.show', ['package' => ServicePackage::DesainBrand->value]), false);

        // Query parameters must still resolve to clean canonical URLs without duplicate parameters.
        $this->get(route('public.orders.create', ['paket' => ServicePackage::DesainBrand->value]))
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('public.orders.create').'">', false);

        $canonical = route('public.projects.index', ['category' => 'FinTech', 'page' => 2]);

        $this->get($canonical.'&utm_source=newsletter')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.e($canonical).'">', false);
    }

    public function test_private_token_pages_and_login_are_marked_noindex(): void
    {
        SiteSetting::query()->create([
            ...SiteSetting::defaults(),
            'live_support_enabled' => true,
        ]);

        $order = Order::factory()->create();
        $ticket = SupportTicket::factory()->create();

        $this->get(route('public.orders.show', $order))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertDontSee('<link rel="canonical"', false);

        $this->get(route('support.show', $ticket))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertDontSee('<link rel="canonical"', false);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }
}
