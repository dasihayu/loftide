<?php

namespace App\Http\Resources;

use App\Models\ShortProduct;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ShortProduct
 */
class ShortProductResource extends JsonResource
{
    /**
     * Resolve relative asset paths against Loftide's public origin.
     */
    public static function resolveAssetUrl(?string $url, Request $request): ?string
    {
        if ($url === null || trim($url) === '') {
            return null;
        }

        $trimmed = trim($url);
        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://') || str_starts_with($trimmed, 'data:')) {
            return $trimmed;
        }

        $baseUrl = rtrim((string) (config('services.short_api.asset_url') ?: $request->getSchemeAndHttpHost()), '/');

        return $baseUrl.'/'.ltrim($trimmed, '/');
    }

    /**
     * Transform the resource into the exact ProductItem payload consumed by short-loftide.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $payload = $this->resource->toProductItemPayload();
        $payload['thumbnail'] = self::resolveAssetUrl($payload['thumbnail'] ?? null, $request)
            ?? self::resolveAssetUrl('/images/short-demo/prod-uikit.svg', $request);

        return $payload;
    }
}
