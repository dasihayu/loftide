<?php

namespace App\Http\Resources;

use App\Models\ShortPage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ShortPage
 */
class ShortPageResource extends JsonResource
{
    /**
     * @param  array<string, array<string, mixed>>  $productsBySlug
     * @param  list<array{slug: string, label: string, isHome: bool}>  $navPages
     */
    public function __construct(
        ShortPage $resource,
        private readonly array $productsBySlug = [],
        private readonly array $navPages = [],
    ) {
        parent::__construct($resource);
    }

    /**
     * Transform the resource into the exact BioPageData payload consumed by short-loftide.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $payload = $this->resource->toBioPagePayload($this->productsBySlug);

        $profile = is_array($payload['profile'] ?? null) ? $payload['profile'] : [];
        if (isset($profile['avatar'])) {
            $profile['avatar'] = ShortProductResource::resolveAssetUrl((string) $profile['avatar'], $request) ?? '';
        }
        if (isset($profile['banner']) && $profile['banner'] !== '') {
            $profile['banner'] = ShortProductResource::resolveAssetUrl((string) $profile['banner'], $request);
        }
        if (isset($profile['whatsappFab']) && is_array($profile['whatsappFab'])) {
            $waEnabled = $profile['whatsappFab']['enabled'] ?? true;
            $waUrl = trim((string) ($profile['whatsappFab']['url'] ?? ''));
            if (! $waEnabled || $waUrl === '') {
                unset($profile['whatsappFab']);
            }
        }
        $payload['profile'] = $profile;

        $payload['blocks'] = array_map(
            static function (array $block) use ($request): array {
                if (isset($block['image']) && is_string($block['image'])) {
                    $block['image'] = ShortProductResource::resolveAssetUrl($block['image'], $request) ?? $block['image'];
                }
                if (isset($block['thumbnail']) && is_string($block['thumbnail'])) {
                    $block['thumbnail'] = ShortProductResource::resolveAssetUrl($block['thumbnail'], $request) ?? $block['thumbnail'];
                }

                return $block;
            },
            is_array($payload['blocks'] ?? null) ? $payload['blocks'] : [],
        );

        $payload['navPages'] = $this->navPages;

        return $payload;
    }
}
