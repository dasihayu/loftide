<?php

namespace Tests\Feature;

use App\Enums\InquiryStatus;
use App\Models\Inquiry;
use App\Models\Post;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_lists_indexable_public_pages_and_published_content(): void
    {
        SiteSetting::currentOrCreate()->update(['live_support_enabled' => false]);
        $project = Project::factory()->published()->create();
        $draftProject = Project::factory()->draft()->create();
        $post = Post::factory()->published()->create();
        $scheduledPost = Post::factory()->scheduled()->create();

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>'.route('home').'</loc>', false)
            ->assertSee('<loc>'.route('public.services.show', ['package' => 'desain-brand']).'</loc>', false)
            ->assertSee('<loc>'.route('public.projects.show', $project).'</loc>', false)
            ->assertSee('<loc>'.route('public.blog.show', $post).'</loc>', false)
            ->assertDontSee(route('public.projects.show', $draftProject), false)
            ->assertDontSee(route('public.blog.show', $scheduledPost), false)
            ->assertDontSee(route('support.index'), false);
    }

    public function test_canonical_keeps_content_filters_and_page_number_without_tracking_parameters(): void
    {
        $url = route('public.blog.index', ['category' => 'Architecture', 'page' => 2]);

        $this->get($url.'&utm_source=newsletter')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.e($url).'">', false);

        $this->get(route('home', ['utm_source' => 'newsletter']))
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('home').'">', false);
    }

    public function test_landing_page_displays_only_published_projects_and_posts(): void
    {
        $publishedProject = Project::factory()->published()->featured()->create([
            'title' => 'OceanPay Settlement Engine',
        ]);
        $draftProject = Project::factory()->draft()->featured()->create([
            'title' => 'Secret Draft Project',
        ]);
        $publishedPost = Post::factory()->published()->create([
            'title' => 'Scaling Laravel Queues Safely',
        ]);
        $draftPost = Post::factory()->draft()->create([
            'title' => 'Unpublished Internal Draft',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee($publishedProject->title)
            ->assertDontSee($draftProject->title)
            ->assertSee($publishedPost->title)
            ->assertDontSee($draftPost->title);
    }

    public function test_landing_page_carousel_includes_all_featured_projects(): void
    {
        $projects = collect();

        foreach (range(1, 8) as $number) {
            $projects->push(Project::factory()->published()->featured()->create([
                'title' => "Carousel Project {$number}",
            ]));
        }

        $response = $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-project-carousel', false)
            ->assertSee('data-project-carousel-next', false)
            ->assertSee('data-project-carousel-previous', false);

        foreach ($projects as $project) {
            $response->assertSee($project->title);
        }
    }

    public function test_public_project_pages_serve_published_and_hide_drafts(): void
    {
        $published = Project::factory()->published()->create([
            'title' => 'KaryaPay Core',
            'slug' => 'karyapay-core',
            'category' => 'FinTech',
        ]);
        $draft = Project::factory()->draft()->create([
            'title' => 'Hidden Build',
            'slug' => 'hidden-build',
        ]);

        $this->get(route('public.projects.index'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title);

        $this->get(route('public.projects.index', ['category' => 'FinTech']))
            ->assertOk()
            ->assertSee($published->title);

        $this->get(route('public.projects.show', $published))
            ->assertOk()
            ->assertSee($published->title);

        $this->get(route('public.projects.show', $draft))
            ->assertNotFound();
    }

    public function test_public_blog_pages_serve_published_articles_with_seo_meta_and_hide_drafts(): void
    {
        $published = Post::factory()->published()->create([
            'title' => 'Zero-Downtime Migrations',
            'slug' => 'zero-downtime-migrations',
            'category' => 'Architecture',
            'meta_title' => 'Zero-Downtime DB Migrations Guide',
            'meta_description' => 'How Loftide ships schema changes without locking production tables.',
        ]);
        $scheduled = Post::factory()->scheduled()->create([
            'title' => 'Future Release Post',
            'slug' => 'future-release-post',
        ]);

        $this->get(route('public.blog.index'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($scheduled->title);

        $this->get(route('public.blog.show', $published))
            ->assertOk()
            ->assertSee($published->title)
            ->assertSee('Zero-Downtime DB Migrations Guide')
            ->assertSee('How Loftide ships schema changes without locking production tables.');

        $this->get(route('public.blog.show', $scheduled))
            ->assertNotFound();
    }

    public function test_contact_and_live_support_are_hidden_by_default_and_primary_ctas_point_to_orders(): void
    {
        $project = Project::factory()->published()->create([
            'title' => 'Portal Operasional',
            'slug' => 'portal-operasional',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('id="contact"', false)
            ->assertDontSee(route('public.inquiries.store'), false)
            ->assertDontSee(route('support.index'), false)
            ->assertDontSee('data-support-widget-toggle', false)
            ->assertSee(route('public.orders.create'), false);

        $this->get(route('public.projects.show', $project))
            ->assertOk()
            ->assertDontSee(route('home').'#contact', false)
            ->assertSee(route('public.orders.create'), false);

        $this->post(route('public.inquiries.store'), [])->assertNotFound();
        $this->get(route('support.index'))->assertNotFound();
    }

    public function test_visitors_can_submit_an_inquiry_that_arrives_in_the_dashboard_inbox(): void
    {
        SiteSetting::query()->create([
            ...SiteSetting::defaults(),
            'contact_form_enabled' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Detail Proyek')
            ->assertDontSee('Project Details')
            ->assertDontSee('Langsung ke Inbox Loftide');

        $response = $this->post(route('public.inquiries.store'), [
            'website' => '',
            'name' => 'Elena Vance',
            'email' => 'elena@pacificlabs.example.com',
            'company' => 'Pacific Labs',
            'subject' => 'Custom B2B SaaS platform build',
            'message' => 'We need an engineering partner to architect our multi-tenant SaaS platform in Q2.',
        ]);

        $response
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHas('inquiry_sent');

        $inquiry = Inquiry::query()->where('email', 'elena@pacificlabs.example.com')->first();

        $this->assertNotNull($inquiry);
        $this->assertSame(InquiryStatus::Unread, $inquiry->status);
        $this->assertSame('Pacific Labs', $inquiry->company);
    }

    public function test_inquiry_form_blocks_honeypot_and_invalid_submissions(): void
    {
        SiteSetting::query()->create([
            ...SiteSetting::defaults(),
            'contact_form_enabled' => true,
        ]);

        $this->from(route('home'))
            ->post(route('public.inquiries.store'), [
                'website' => 'https://spam-bot.test',
                'name' => 'Bot',
                'email' => 'not-an-email',
                'subject' => '',
                'message' => 'short',
            ])
            ->assertRedirect(route('home'))
            ->assertSessionHasErrors(['website', 'email', 'subject', 'message']);

        $this->assertDatabaseCount('inquiries', 0);
    }
}
