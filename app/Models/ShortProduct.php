<?php

namespace App\Models;

use Database\Factories\ShortProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShortProduct extends Model
{
    /** @use HasFactory<ShortProductFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'title',
        'subtitle',
        'category',
        'price',
        'original_price',
        'is_free',
        'thumbnail',
        'badge',
        'stock_left',
        'sold_count',
        'rating',
        'description',
        'highlights',
        'delivery_url',
        'whatsapp_url',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'original_price' => 'integer',
            'is_free' => 'boolean',
            'stock_left' => 'integer',
            'sold_count' => 'integer',
            'rating' => 'float',
            'highlights' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Convert this product to the exact ProductItem payload consumed by short-loftide.
     *
     * @return array<string, mixed>
     */
    public function toProductItemPayload(): array
    {
        return [
            'id' => (string) $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'subtitle' => $this->subtitle ?? '',
            'category' => $this->category,
            'price' => $this->is_free ? 0 : (int) $this->price,
            'originalPrice' => $this->original_price ? (int) $this->original_price : null,
            'isFree' => $this->is_free,
            'thumbnail' => $this->thumbnail ?: '/images/short-demo/prod-uikit.svg',
            'badge' => $this->badge,
            'stockLeft' => $this->stock_left,
            'soldCount' => (int) $this->sold_count,
            'rating' => $this->rating !== null ? (float) $this->rating : null,
            'description' => $this->description,
            'highlights' => is_array($this->highlights) ? array_values($this->highlights) : [],
            'checkoutUrl' => '/buy/'.$this->slug,
            'deliveryUrl' => $this->delivery_url ?? '',
            'whatsappUrl' => $this->whatsapp_url ?? '',
            'isActive' => $this->is_active,
        ];
    }
}
