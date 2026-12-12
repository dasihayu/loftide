<?php

namespace App\Models;

use Database\Factories\ShortPageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShortPage extends Model
{
    /** @use HasFactory<ShortPageFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'title',
        'is_home',
        'is_published',
        'show_branding',
        'profile',
        'theme',
        'blocks',
        'seo',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_home' => 'boolean',
            'is_published' => 'boolean',
            'show_branding' => 'boolean',
            'profile' => 'array',
            'theme' => 'array',
            'blocks' => 'array',
            'seo' => 'array',
        ];
    }

    /**
     * Build the exact BioPageData payload shared between Dashboard Preview and short-loftide API.
     *
     * @param  array<string, array<string, mixed>>  $productsBySlug
     * @return array<string, mixed>
     */
    public function toBioPagePayload(array $productsBySlug = []): array
    {
        $resolvedBlocks = array_map(
            static function (array $block) use ($productsBySlug): array {
                $type = $block['type'] ?? '';
                if (! in_array($type, ['product_list', 'product_grid'], true)) {
                    return $block;
                }

                $productSlugs = $block['productSlugs'] ?? null;
                if (is_array($productSlugs)) {
                    $items = [];
                    foreach ($productSlugs as $productSlug) {
                        if (isset($productsBySlug[$productSlug])) {
                            $items[] = $productsBySlug[$productSlug];
                        }
                    }

                    $block['items'] = $items;
                }

                return $block;
            },
            is_array($this->blocks) ? $this->blocks : [],
        );

        return [
            'id' => $this->id,
            'slug' => $this->is_home ? '' : $this->slug,
            'rawSlug' => $this->slug,
            'title' => $this->title,
            'isHome' => $this->is_home,
            'isPublished' => $this->is_published,
            'showBranding' => $this->show_branding,
            'profile' => $this->profile ?? [],
            'theme' => $this->theme ?? [],
            'blocks' => $resolvedBlocks,
            'seo' => $this->seo ?? [
                'title' => $this->title,
                'description' => '',
            ],
        ];
    }
}
