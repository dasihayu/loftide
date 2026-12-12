<?php

namespace Tests\Feature;

use App\Models\ShortPage;
use App\Models\ShortProduct;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShortApiTest extends TestCase
{
    use RefreshDatabase;

    private string $apiKey = 'loft_sk_test_secret_key_1234567890';

    protected function setUp(): void
    {
        parent::setUp();
        config()->set('services.short_api.key', $this->apiKey);
    }

    public function test_api_rejects_requests_without_or_with_invalid_api_key(): void
    {
        $this->getJson('/api/v1/short/home')->assertUnauthorized();

        $this->withHeader('X-Loftide-Api-Key', 'wrong-key')
            ->getJson('/api/v1/short/home')
            ->assertUnauthorized();

        config()->set('services.short_api.key', '');
        $this->withHeader('X-Loftide-Api-Key', $this->apiKey)
            ->getJson('/api/v1/short/home')
            ->assertServiceUnavailable();
    }

    public function test_api_accepts_x_loftide_api_key_and_bearer_token(): void
    {
        $this->withHeader('X-Loftide-Api-Key', $this->apiKey)
            ->getJson('/api/v1/short/home')
            ->assertOk()
            ->assertJsonPath('data.isHome', true)
            ->assertJsonPath('data.profile.name', 'Loftide')
            ->assertJsonStructure([
                'data' => ['slug', 'profile', 'theme', 'blocks', 'seo', 'navPages'],
            ]);

        $this->withToken($this->apiKey)
            ->getJson('/api/v1/short/pages/promo')
            ->assertOk()
            ->assertJsonPath('data.rawSlug', 'promo');
    }

    public function test_api_hides_unpublished_pages_and_inactive_products(): void
    {
        ShortPage::factory()->create([
            'slug' => 'draft-secret',
            'is_published' => false,
        ]);

        ShortProduct::factory()->create([
            'slug' => 'hidden-product',
            'is_active' => false,
        ]);

        $this->withHeader('X-Loftide-Api-Key', $this->apiKey)
            ->getJson('/api/v1/short/pages/draft-secret')
            ->assertNotFound();

        $this->withHeader('X-Loftide-Api-Key', $this->apiKey)
            ->getJson('/api/v1/short/products/hidden-product')
            ->assertNotFound();
    }

    public function test_api_creates_and_confirms_paid_order_with_voucher(): void
    {
        $product = ShortProduct::factory()->create([
            'slug' => 'loftide-pro-pack',
            'price' => 200000,
            'is_free' => false,
            'stock_left' => 5,
            'sold_count' => 10,
            'delivery_url' => 'https://loftide.com/access/pro-pack',
        ]);

        $createResponse = $this->withHeader('X-Loftide-Api-Key', $this->apiKey)
            ->postJson('/api/v1/short/orders', [
                'product_slug' => 'loftide-pro-pack',
                'customer_name' => 'Dasi Hayu Permana',
                'customer_email' => 'dasi@loftide.com',
                'customer_whatsapp' => '081234567890',
                'voucher_code' => 'LOFTIDE10',
                'payment_method' => 'va',
                'payment_channel' => 'BCA',
            ]);

        $createResponse->assertCreated()
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.subtotal', 200000)
            ->assertJsonPath('data.discountAmount', 20000)
            ->assertJsonPath('data.totalAmount', 180000)
            ->assertJsonPath('data.paymentChannel', 'BCA');

        $orderCode = (string) $createResponse->json('data.orderCode');
        $this->assertNotEmpty($orderCode);

        $confirmResponse = $this->withHeader('X-Loftide-Api-Key', $this->apiKey)
            ->postJson("/api/v1/short/orders/{$orderCode}/confirm");

        $confirmResponse->assertOk()
            ->assertJsonPath('data.status', 'paid')
            ->assertJsonPath('data.deliveryUrl', 'https://loftide.com/access/pro-pack');

        $product->refresh();
        $this->assertSame(4, $product->stock_left);
        $this->assertSame(11, $product->sold_count);
    }

    public function test_api_activates_free_product_order_instantly_and_saves_newsletter(): void
    {
        ShortProduct::factory()->create([
            'slug' => 'loftide-free-kit',
            'price' => 0,
            'is_free' => true,
            'delivery_url' => 'https://loftide.com/free-kit',
        ]);

        $this->withHeader('X-Loftide-Api-Key', $this->apiKey)
            ->postJson('/api/v1/short/orders', [
                'product_slug' => 'loftide-free-kit',
                'customer_name' => 'Buyer Free',
                'customer_email' => 'free@loftide.com',
                'customer_whatsapp' => '081299990000',
                'payment_method' => 'free',
            ])
            ->assertCreated()
            ->assertJsonPath('data.status', 'paid')
            ->assertJsonPath('data.totalAmount', 0)
            ->assertJsonPath('data.deliveryUrl', 'https://loftide.com/free-kit');

        $this->withHeader('X-Loftide-Api-Key', $this->apiKey)
            ->postJson('/api/v1/short/newsletter', [
                'email' => 'subscriber@loftide.com',
                'source_slug' => 'home',
            ])
            ->assertCreated()
            ->assertJsonPath('data.email', 'subscriber@loftide.com');

        $this->assertDatabaseHas('short_subscribers', [
            'email' => 'subscriber@loftide.com',
        ]);
    }
}
