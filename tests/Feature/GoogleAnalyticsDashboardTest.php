<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Post;
use App\Models\Project;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleAnalyticsDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_ga4_gtag_script_only_when_configured(): void
    {
        config([
            'services.google_analytics.measurement_id' => null,
            'services.google_analytics.track_in_local' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('googletagmanager.com/gtag/js', false);

        config([
            'services.google_analytics.measurement_id' => 'G-LOFTIDE123',
            'services.google_analytics.track_in_local' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('https://www.googletagmanager.com/gtag/js?id=G-LOFTIDE123', false)
            ->assertSee("gtag('config', \"G-LOFTIDE123\")", false);
    }

    public function test_admin_dashboard_shows_real_database_metrics_and_graceful_ga4_offline_state(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $post = Post::factory()->published()->create([
            'title' => 'Artikel Produksi Asli',
            'slug' => 'artikel-produksi-asli',
        ]);
        $project = Project::factory()->published()->create([
            'title' => 'Proyek Asli Klien',
            'slug' => 'proyek-asli-klien',
        ]);
        $order = Order::factory()->create(['name' => 'Siti Rahma']);
        $inquiry = Inquiry::factory()->create(['name' => 'Agus Wijaya', 'subject' => 'Diskusi Proyek Baru']);

        config([
            'services.google_analytics.property_id' => null,
            'services.google_analytics.credentials_json' => null,
            'services.google_analytics.credentials_path' => storage_path('app/private/analytics/non-existent.json'),
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('data-ga-status="not_configured"', false)
            ->assertSee('GA4 Offline')
            ->assertSee($post->title)
            ->assertSee($project->title)
            ->assertSee($order->name)
            ->assertSee($inquiry->name)
            ->assertDontSee('KargoPlus')
            ->assertDontSee('Nusantara FinTech');
    }

    public function test_admin_dashboard_fetches_and_renders_live_ga4_data_api_metrics(): void
    {
        Cache::flush();

        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $post = Post::factory()->published()->create([
            'title' => 'Panduan Optimasi Laravel',
            'slug' => 'panduan-optimasi-laravel',
        ]);

        $credentialsJson = $this->generateTestServiceAccountJson();
        $todayKey = CarbonImmutable::today()->format('Ymd');
        $yesterdayKey = CarbonImmutable::yesterday()->format('Ymd');

        config([
            'services.google_analytics.measurement_id' => 'G-LOFTIDE123',
            'services.google_analytics.property_id' => '412345678',
            'services.google_analytics.credentials_json' => $credentialsJson,
            'services.google_analytics.cache_ttl' => 300,
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'fake-google-access-token',
                'expires_in' => 3600,
                'token_type' => 'Bearer',
            ], 200),
            'https://analyticsdata.googleapis.com/v1beta/properties/412345678:runReport' => Http::sequence()
                ->push([
                    'rows' => [
                        [
                            'dimensionValues' => [['value' => $yesterdayKey]],
                            'metricValues' => [['value' => '420']],
                        ],
                        [
                            'dimensionValues' => [['value' => $todayKey]],
                            'metricValues' => [['value' => '580']],
                        ],
                    ],
                ], 200)
                ->push([
                    'rows' => [
                        [
                            'dimensionValues' => [['value' => '/blog/'.$post->slug]],
                            'metricValues' => [['value' => '765']],
                        ],
                    ],
                ], 200),
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('data-ga-status="connected"', false)
            ->assertSee('GA4 Live')
            ->assertSee('1,000')
            ->assertSee('765')
            ->assertSee($post->title);

        Http::assertSentCount(3);
    }

    public function test_admin_dashboard_handles_ga4_api_errors_gracefully(): void
    {
        Cache::flush();

        $admin = User::factory()->create(['role' => UserRole::Admin]);

        config([
            'services.google_analytics.property_id' => '412345678',
            'services.google_analytics.credentials_json' => $this->generateTestServiceAccountJson(),
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['error' => 'invalid_grant'], 401),
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('data-ga-status="error"', false)
            ->assertSee('GA4 Error');
    }

    private function generateTestServiceAccountJson(): string
    {
        $resource = openssl_pkey_new([
            'private_key_bits' => 2048,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ]);

        $privateKey = '';
        openssl_pkey_export($resource, $privateKey);

        return (string) json_encode([
            'client_email' => 'analytics-reader@loftide-test.iam.gserviceaccount.com',
            'private_key' => $privateKey,
            'token_uri' => 'https://oauth2.googleapis.com/token',
        ]);
    }
}
