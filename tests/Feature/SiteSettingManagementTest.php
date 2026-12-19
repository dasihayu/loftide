<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteSettingManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_site_normalizes_the_legacy_default_title_from_cached_settings(): void
    {
        $settings = SiteSetting::currentOrCreate();
        $legacyTitle = 'Loftide — Software & Creative Studio';
        $settings->update(['meta_title' => $legacyTitle]);
        Cache::forever(SiteSetting::CACHE_KEY, [
            ...$settings->toArray(),
            'meta_title' => $legacyTitle,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('<title>Loftide - Software and Creative Studio</title>', false);
    }

    public function test_guests_cannot_access_settings_routes(): void
    {
        $this->get(route('settings.edit'))->assertRedirect(route('login'));
        $this->put(route('settings.update'), [])->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_customize_all_site_settings_and_see_updates_on_public_site(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('settings.edit'))
            ->assertOk()
            ->assertSee('Pengaturan Situs')
            ->assertSee('Brand & Media')
            ->assertSee('SEO & Metadata')
            ->assertSee('Copy Landing Page')
            ->assertSee('Harga Paket Layanan')
            ->assertSee('name="package_prices[desain-brand]"', false)
            ->assertSee('name="live_support_enabled"', false)
            ->assertSee('name="contact_form_enabled"', false);

        $response = $this->actingAs($user)->put(route('settings.update'), [
            'active_tab' => 'contact',
            'site_name' => 'Loftide Digital',
            'site_subtitle' => 'Creative & Code',
            'tagline' => 'Product & Visual Studio',
            'services_line' => 'Websites • Branding • Apps • Motion',
            'meta_title' => 'Loftide Digital  Custom SEO Title',
            'meta_description' => 'Custom SEO meta description for Loftide Digital studio.',
            'meta_keywords' => 'loftide, ui ux, apps',
            'hero_headline' => 'Crafting bold digital products.',
            'hero_description' => 'We design and engineer digital platforms.',
            'hero_primary_cta_label' => 'Book Discovery',
            'hero_secondary_cta_label' => 'See Portfolio',
            'capabilities_heading' => 'What we craft every day.',
            'capabilities_description' => 'Full-stack product and creative studio.',
            'capabilities' => [
                [
                    'title' => 'Brand & UI/UX',
                    'description' => 'Design systems and visual craft.',
                    'tags_input' => 'Figma, Brand, UI/UX',
                ],
                [
                    'title' => 'Web & Mobile Engineering',
                    'description' => 'Production Laravel & Flutter apps.',
                    'tags_input' => 'Laravel, Flutter',
                ],
            ],
            'contact_heading' => 'Let us build together.',
            'contact_description' => 'Drop us a line anytime.',
            'footer_description' => 'Crafted with ocean precision.',
            'contact_email' => 'studio@loftide.com',
            'location' => 'Jakarta, Indonesia',
            'location_detail' => 'Remote Worldwide · GMT+7',
            'whatsapp_enabled' => '1',
            'live_support_enabled' => '0',
            'contact_form_enabled' => '0',
            'whatsapp_number' => '6289912345678',
            'whatsapp_message' => 'Hello Loftide Digital!',
            'instagram_url' => 'https://instagram.com/loftidestudio',
            'behance_url' => 'https://behance.net/loftide',
            'dribbble_url' => '',
            'linkedin_url' => 'https://linkedin.com/company/loftide-studio/',
            'github_url' => '',
            'x_url' => 'https://x.com/loftide',
            'package_prices' => [
                'desain-brand' => ' Mulai Rp 3.500.000 ',
                'vendor' => '',
            ],
        ]);

        $response
            ->assertRedirect(route('settings.edit'))
            ->assertSessionHas('status')
            ->assertSessionHas('active_tab', 'contact');

        $prices = SiteSetting::query()->firstOrFail()->packagePrices();
        $this->assertSame('Mulai Rp 3.500.000', $prices['desain-brand']);
        $this->assertSame('', $prices['vendor']);
        $this->assertSame('', $prices['bantuan-tugas']);
        $this->assertFalse(SiteSetting::current()->live_support_enabled);
        $this->assertFalse(SiteSetting::current()->contact_form_enabled);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Loftide Digital')
            ->assertSee('Loftide Digital  Custom SEO Title')
            ->assertSee('Custom SEO meta description for Loftide Digital studio.')
            ->assertSee('Crafting bold digital products.')
            ->assertSee('Book Discovery')
            ->assertSee('Brand & UI/UX')
            ->assertSee('Jakarta, Indonesia')
            ->assertSee('studio@loftide.com')
            ->assertSee('https://wa.me/6289912345678')
            ->assertSee('https://instagram.com/loftidestudio')
            ->assertSee('https://behance.net/loftide')
            ->assertSee('https://x.com/loftide')
            ->assertDontSee('dribbble.com')
            ->assertDontSee(route('support.index'), false)
            ->assertDontSee('id="contact"', false)
            ->assertDontSee(route('public.inquiries.store'), false);

        $this->get(route('support.index'))->assertNotFound();
        $this->post(route('support.store'), [])->assertNotFound();
        $this->post(route('public.inquiries.store'), [])->assertNotFound();
    }

    public function test_authenticated_users_can_upload_and_reset_logo_favicon_and_og_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $basePayload = SiteSetting::defaults();
        unset($basePayload['logo_path'], $basePayload['favicon_path'], $basePayload['og_image_path'], $basePayload['capabilities']);

        $this->actingAs($user)
            ->put(route('settings.update'), [
                ...$basePayload,
                'whatsapp_enabled' => '1',
                'logo' => UploadedFile::fake()->image('brand-logo.png', 400, 400),
                'favicon' => UploadedFile::fake()->image('site-favicon.png', 64, 64),
                'og_image' => UploadedFile::fake()->image('social-og.jpg', 1200, 630),
            ])
            ->assertRedirect(route('settings.edit'));

        $settings = SiteSetting::current();

        $this->assertNotNull($settings->logo_path);
        $this->assertNotNull($settings->favicon_path);
        $this->assertNotNull($settings->og_image_path);
        Storage::disk('public')->assertExists($settings->logo_path);
        Storage::disk('public')->assertExists($settings->favicon_path);
        Storage::disk('public')->assertExists($settings->og_image_path);

        $oldLogo = $settings->logo_path;
        $oldFavicon = $settings->favicon_path;
        $oldOg = $settings->og_image_path;

        $this->actingAs($user)
            ->put(route('settings.update'), [
                ...$basePayload,
                'whatsapp_enabled' => '0',
                'remove_logo' => '1',
                'remove_favicon' => '1',
                'remove_og_image' => '1',
            ])
            ->assertRedirect(route('settings.edit'));

        $reset = SiteSetting::current();

        $this->assertNull($reset->logo_path);
        $this->assertNull($reset->favicon_path);
        $this->assertNull($reset->og_image_path);
        $this->assertNull($reset->whatsappUrl());
        Storage::disk('public')->assertMissing($oldLogo);
        Storage::disk('public')->assertMissing($oldFavicon);
        Storage::disk('public')->assertMissing($oldOg);
    }

    public function test_settings_validation_rejects_invalid_email_and_social_urls(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('settings.edit'))
            ->put(route('settings.update'), [
                'site_name' => '',
                'contact_email' => 'not-an-email',
                'instagram_url' => 'not-a-url',
            ])
            ->assertRedirect(route('settings.edit'))
            ->assertSessionHasErrors(['site_name', 'contact_email', 'instagram_url']);
    }
}
