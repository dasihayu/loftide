<?php

namespace App\Models;

use Database\Factories\ShortOrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShortOrder extends Model
{
    /** @use HasFactory<ShortOrderFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'order_code',
        'short_product_id',
        'product_slug',
        'product_title',
        'customer_name',
        'customer_email',
        'customer_whatsapp',
        'notes',
        'subtotal',
        'voucher_code',
        'discount_amount',
        'total_amount',
        'payment_method',
        'payment_channel',
        'payment_reference',
        'status',
        'paid_at',
        'expires_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'subtotal' => 'integer',
            'discount_amount' => 'integer',
            'total_amount' => 'integer',
            'paid_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<ShortProduct, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(ShortProduct::class, 'short_product_id');
    }
}
