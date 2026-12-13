<?php

namespace Tests\Feature;

use App\Models\ShortPage;
use App\Models\ShortProduct;
use App\Models\User;
use App\Support\ShortPageDefaults;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ShortBuilderManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_short_builder(): void
    {
        $this->get(route('short.index'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_short_builder_and_seeds_defaults(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('short.index'))
            ->assertOk()
            ->assertSee('Short Links Studio')
            ->assertSee('short-builder-bootstrap');

        $this->assertGreaterThanOrEqual(3, ShortPage::query()->count());
        $this->assertGreaterThanOrEqual(5, ShortProduct::query()->count());
        $this->assertDatabaseHas('short_pages', ['slug' => 'home', 'is_home' => true]);
    }

    public function test_user_can_create_update_and_delete_short_pages(): void
    {
        $user = User::factory()->create();
        $presets = ShortPageDefaults::themePresets();

        $createResponse = $this->actingAs($user)->postJson(route('short.pages.store'), [
            'title' => 'Promo Ramadhan',
            'slug' => 'promo-ramadhan',
            'is_home' => false,
            'is_published' => true,
            'show_branding' => true,
            'profile' => ShortPageDefaults::baseProfile(),
            'theme' => $presets['warm-brutalist'],
            'blocks' => [
                [
                    'id' => 'blk-1',
                    'type' => 'link',
                    'title' => 'Klaim Promo',
                    'url' => 'https://loftide.com',
                ],
            ],
            'seo' => [
                'title' => 'Promo Ramadhan — Loftide',
                'description' => 'Diskon spesial Ramadhan.',
            ],
        ]);

        $createResponse->assertCreated()
            ->assertJsonPath('page.rawSlug', 'promo-ramadhan');

        $page = ShortPage::query()->where('slug', 'promo-ramadhan')->firstOrFail();

        $updateResponse = $this->actingAs($user)->putJson(route('short.pages.update', $page), [
            'title' => 'Promo Ramadhan Updated',
            'slug' => 'promo-ramadhan',
            'is_home' => false,
            'is_published' => true,
            'show_branding' => true,
            'profile' => array_merge(ShortPageDefaults::baseProfile(), ['name' => 'Loftide Ramadhan']),
            'theme' => $presets['midnight-glass'],
            'blocks' => [],
            'seo' => [
                'title' => 'Updated SEO',
                'description' => 'Updated description',
            ],
        ]);

        $updateResponse->assertOk()
            ->assertJsonPath('page.title', 'Promo Ramadhan Updated')
            ->assertJsonPath('page.theme.id', 'midnight-glass');

        $this->actingAs($user)
            ->deleteJson(route('short.pages.destroy', $page))
            ->assertOk();

        $this->assertDatabaseMissing('short_pages', ['id' => $page->id]);
    }

    public function test_home_short_page_cannot_be_deleted(): void
    {
        $user = User::factory()->create();
        $homePage = ShortPage::factory()->create(['slug' => 'home', 'is_home' => true]);

        $this->actingAs($user)
            ->deleteJson(route('short.pages.destroy', $homePage))
            ->assertUnprocessable();

        $this->assertDatabaseHas('short_pages', ['id' => $homePage->id]);
    }

    public function test_user_can_create_update_and_delete_short_products(): void
    {
        $user = User::factory()->create();

        $createResponse = $this->actingAs($user)->postJson(route('short.products.store'), [
            'title' => 'Loftide UI Pack',
            'slug' => 'loftide-ui-pack',
            'subtitle' => 'Komponen siap pakai',
            'category' => 'Digital Product',
            'price' => 149000,
            'original_price' => 299000,
            'is_free' => false,
            'thumbnail' => '/images/short-demo/prod-uikit.svg',
            'badge' => 'Baru',
            'stock_left' => 10,
            'sold_count' => 12,
            'rating' => 4.9,
            'description' => 'Deskripsi lengkap produk Loftide UI Pack.',
            'highlights' => ['Akses instan', 'Update gratis'],
            'delivery_url' => 'https://loftide.com/ui-pack',
            'whatsapp_url' => 'https://wa.me/6281234567890',
            'is_active' => true,
        ]);

        $createResponse->assertCreated()
            ->assertJsonPath('product.slug', 'loftide-ui-pack')
            ->assertJsonPath('product.price', 149000);

        $product = ShortProduct::query()->where('slug', 'loftide-ui-pack')->firstOrFail();

        $this->actingAs($user)->putJson(route('short.products.update', $product), [
            'title' => 'Loftide UI Pack v2',
            'slug' => 'loftide-ui-pack',
            'subtitle' => 'Komponen terbaru',
            'category' => 'Template',
            'price' => 0,
            'original_price' => null,
            'is_free' => true,
            'thumbnail' => '/images/short-demo/prod-uikit.svg',
            'badge' => 'Gratis',
            'stock_left' => null,
            'sold_count' => 20,
            'rating' => 5.0,
            'description' => 'Versi gratis produk Loftide.',
            'highlights' => ['Gratis selamanya'],
            'delivery_url' => 'https://loftide.com/ui-pack',
            'whatsapp_url' => 'https://wa.me/6281234567890',
            'is_active' => true,
        ])->assertOk()
            ->assertJsonPath('product.isFree', true)
            ->assertJsonPath('product.price', 0);

        $this->actingAs($user)
            ->deleteJson(route('short.products.destroy', $product))
            ->assertOk();

        $this->assertDatabaseMissing('short_products', ['id' => $product->id]);
    }

    public function test_user_can_upload_short_media_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $file = UploadedFile::fake()->image('banner.png', 600, 300);

        $response = $this->actingAs($user)->postJson(route('short.upload'), [
            'file' => $file,
        ]);

        $response->assertCreated()
            ->assertJsonStructure(['url', 'path']);

        Storage::disk('public')->assertExists($response->json('path'));
    }
}
