<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class GoogleAnalyticsService
{
    private const OAUTH_TOKEN_URL = 'https://oauth2.googleapis.com/token';

    private const ANALYTICS_SCOPE = 'https://www.googleapis.com/auth/analytics.readonly';

    private const DATA_API_BASE = 'https://analyticsdata.googleapis.com/v1beta';

    /**
     * Determine whether GA4 client-side tracking (gtag.js) should render.
     */
    public function shouldRenderTrackingScript(): bool
    {
        $measurementId = $this->measurementId();
        if ($measurementId === null) {
            return false;
        }

        return app()->isProduction() || (bool) config('services.google_analytics.track_in_local', false);
    }

    /**
     * Return the configured GA4 Measurement ID (G-XXXXXXXXXX), if any.
     */
    public function measurementId(): ?string
    {
        $value = trim((string) config('services.google_analytics.measurement_id', ''));

        return $value !== '' ? $value : null;
    }

    /**
     * Return the configured GA4 numeric Property ID, if any.
     */
    public function propertyId(): ?string
    {
        $value = preg_replace('/[^0-9]/', '', (string) config('services.google_analytics.property_id', ''));

        return is_string($value) && $value !== '' ? $value : null;
    }

    /**
     * Check whether the GA4 Data API has both a property ID and readable Service Account credentials.
     */
    public function isDataApiConfigured(): bool
    {
        return $this->propertyId() !== null && $this->loadCredentials() !== null;
    }

    /**
     * Fetch cached GA4 traffic summary and per-path pageviews for the admin dashboard.
     *
     * @return array{
     *     connected: bool,
     *     status: 'connected'|'not_configured'|'error',
     *     error: ?string,
     *     daily_views: array<string, int>,
     *     page_views: array<string, int>,
     *     total_30d: ?int,
     *     previous_30d: ?int,
     *     delta_30d: ?float
     * }
     */
    public function dashboardReport(): array
    {
        $propertyId = $this->propertyId();
        $credentials = $this->loadCredentials();

        if ($propertyId === null || $credentials === null) {
            return [
                'connected' => false,
                'status' => 'not_configured',
                'error' => null,
                'daily_views' => [],
                'page_views' => [],
                'total_30d' => null,
                'previous_30d' => null,
                'delta_30d' => null,
            ];
        }

        $ttl = max(60, (int) config('services.google_analytics.cache_ttl', 900));
        $cacheKey = 'ga4.dashboard_report.'.$propertyId;

        return Cache::remember($cacheKey, $ttl, function () use ($propertyId, $credentials): array {
            try {
                $token = $this->fetchAccessToken($credentials);
                $dailyViews = $this->fetchDailyViews($propertyId, $token);
                $pageViews = $this->fetchPageViews($propertyId, $token);

                $today = CarbonImmutable::today();
                $total30d = 0;
                $previous30d = 0;

                for ($offset = 0; $offset < 30; $offset++) {
                    $key = $today->subDays($offset)->format('Y-m-d');
                    $total30d += $dailyViews[$key] ?? 0;
                }

                for ($offset = 30; $offset < 60; $offset++) {
                    $key = $today->subDays($offset)->format('Y-m-d');
                    $previous30d += $dailyViews[$key] ?? 0;
                }

                $delta30d = $previous30d > 0
                    ? round((($total30d - $previous30d) / $previous30d) * 100, 1)
                    : null;

                return [
                    'connected' => true,
                    'status' => 'connected',
                    'error' => null,
                    'daily_views' => $dailyViews,
                    'page_views' => $pageViews,
                    'total_30d' => $total30d,
                    'previous_30d' => $previous30d,
                    'delta_30d' => $delta30d,
                ];
            } catch (Throwable $exception) {
                Log::warning('Failed to fetch GA4 dashboard report.', [
                    'property_id' => $propertyId,
                    'message' => $exception->getMessage(),
                ]);

                return [
                    'connected' => false,
                    'status' => 'error',
                    'error' => 'Gagal terhubung ke Google Analytics Data API. Periksa Property ID dan izin Service Account.',
                    'daily_views' => [],
                    'page_views' => [],
                    'total_30d' => null,
                    'previous_30d' => null,
                    'delta_30d' => null,
                ];
            }
        });
    }

    /**
     * Load Service Account credentials from JSON env or file path.
     *
     * @return array{client_email: string, private_key: string, token_uri: string}|null
     */
    private function loadCredentials(): ?array
    {
        $raw = trim((string) config('services.google_analytics.credentials_json', ''));

        if ($raw === '') {
            $path = trim((string) config('services.google_analytics.credentials_path', ''));
            if ($path === '') {
                return null;
            }

            $resolvedPath = str_starts_with($path, '/') ? $path : base_path($path);
            if (! is_file($resolvedPath) || ! is_readable($resolvedPath)) {
                return null;
            }

            $contents = file_get_contents($resolvedPath);
            if ($contents === false) {
                return null;
            }

            $raw = trim($contents);
        } elseif (! str_starts_with($raw, '{')) {
            $decodedBase64 = base64_decode($raw, true);
            if (is_string($decodedBase64) && str_starts_with(trim($decodedBase64), '{')) {
                $raw = trim($decodedBase64);
            }
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded)) {
            return null;
        }

        $clientEmail = trim((string) ($decoded['client_email'] ?? ''));
        $privateKey = (string) ($decoded['private_key'] ?? '');
        $tokenUri = trim((string) ($decoded['token_uri'] ?? self::OAUTH_TOKEN_URL));

        if ($clientEmail === '' || $privateKey === '') {
            return null;
        }

        return [
            'client_email' => $clientEmail,
            'private_key' => $privateKey,
            'token_uri' => $tokenUri !== '' ? $tokenUri : self::OAUTH_TOKEN_URL,
        ];
    }

    /**
     * Exchange a signed Service Account JWT for a cached Google OAuth2 access token.
     *
     * @param  array{client_email: string, private_key: string, token_uri: string}  $credentials
     */
    private function fetchAccessToken(array $credentials): string
    {
        $cacheKey = 'ga4.oauth_token.'.sha1($credentials['client_email']);

        return Cache::remember($cacheKey, 3000, function () use ($credentials): string {
            $now = time();

            $header = $this->base64UrlEncode((string) json_encode([
                'alg' => 'RS256',
                'typ' => 'JWT',
            ]));

            $claims = $this->base64UrlEncode((string) json_encode([
                'iss' => $credentials['client_email'],
                'scope' => self::ANALYTICS_SCOPE,
                'aud' => $credentials['token_uri'],
                'exp' => $now + 3600,
                'iat' => $now,
            ]));

            $signingInput = $header.'.'.$claims;
            $signature = '';

            $signed = openssl_sign($signingInput, $signature, $credentials['private_key'], OPENSSL_ALGO_SHA256);
            if (! $signed) {
                throw new \RuntimeException('Unable to sign Google OAuth2 JWT with the configured private key.');
            }

            $assertion = $signingInput.'.'.$this->base64UrlEncode($signature);

            $response = Http::asForm()
                ->timeout(8)
                ->post($credentials['token_uri'], [
                    'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                    'assertion' => $assertion,
                ])
                ->throw();

            $token = (string) $response->json('access_token', '');
            if ($token === '') {
                throw new \RuntimeException('Google OAuth2 response did not contain an access token.');
            }

            return $token;
        });
    }

    /**
     * Query daily pageviews for the past 90 days from the GA4 Data API.
     *
     * @return array<string, int>
     */
    private function fetchDailyViews(string $propertyId, string $token): array
    {
        $response = Http::withToken($token)
            ->timeout(10)
            ->post(self::DATA_API_BASE.'/properties/'.$propertyId.':runReport', [
                'dateRanges' => [
                    ['startDate' => '89daysAgo', 'endDate' => 'today'],
                ],
                'dimensions' => [
                    ['name' => 'date'],
                ],
                'metrics' => [
                    ['name' => 'screenPageViews'],
                ],
                'orderBys' => [
                    ['dimension' => ['dimensionName' => 'date']],
                ],
                'limit' => 100,
            ])
            ->throw();

        $daily = [];
        foreach ((array) $response->json('rows', []) as $row) {
            $rawDate = (string) ($row['dimensionValues'][0]['value'] ?? '');
            $views = (int) ($row['metricValues'][0]['value'] ?? 0);

            if (preg_match('/^(\d{4})(\d{2})(\d{2})$/', $rawDate, $matches) === 1) {
                $daily["{$matches[1]}-{$matches[2]}-{$matches[3]}"] = $views;
            }
        }

        return $daily;
    }

    /**
     * Query top pageviews grouped by pagePath for the past 90 days.
     *
     * @return array<string, int>
     */
    private function fetchPageViews(string $propertyId, string $token): array
    {
        $response = Http::withToken($token)
            ->timeout(10)
            ->post(self::DATA_API_BASE.'/properties/'.$propertyId.':runReport', [
                'dateRanges' => [
                    ['startDate' => '89daysAgo', 'endDate' => 'today'],
                ],
                'dimensions' => [
                    ['name' => 'pagePath'],
                ],
                'metrics' => [
                    ['name' => 'screenPageViews'],
                ],
                'orderBys' => [
                    ['metric' => ['metricName' => 'screenPageViews'], 'desc' => true],
                ],
                'limit' => 100,
            ])
            ->throw();

        $pages = [];
        foreach ((array) $response->json('rows', []) as $row) {
            $path = '/'.ltrim((string) ($row['dimensionValues'][0]['value'] ?? ''), '/');
            $normalizedPath = $path === '/' ? '/' : rtrim($path, '/');
            $views = (int) ($row['metricValues'][0]['value'] ?? 0);
            $pages[$normalizedPath] = ($pages[$normalizedPath] ?? 0) + $views;
        }

        return $pages;
    }

    /**
     * Encode binary or string data using RFC 4648 base64url without padding.
     */
    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
