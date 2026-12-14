<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\ServicePackage;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'reference_code',
    'public_token',
    'name',
    'email',
    'email_verified_at',
    'whatsapp',
    'package',
    'goal',
    'budget_range',
    'target_date',
    'consent_at',
    'status',
    'source',
    'utm_source',
    'utm_medium',
    'utm_campaign',
    'internal_note',
])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    /**
     * Boot model defaults for the reference code and secure public token.
     */
    protected static function booted(): void
    {
        static::creating(static function (self $order): void {
            if (blank($order->public_token)) {
                $order->public_token = Str::random(64);
            }

            if (blank($order->reference_code)) {
                $order->reference_code = self::generateReferenceCode();
            }
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'email_verified_at' => 'datetime',
            'target_date' => 'date',
            'consent_at' => 'datetime',
        ];
    }

    /**
     * Files uploaded together with the order brief.
     *
     * @return HasMany<OrderAttachment, $this>
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(OrderAttachment::class);
    }

    /**
     * Support tickets converted from this order.
     *
     * @return HasMany<SupportTicket, $this>
     */
    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }

    /**
     * Scope orders ordered with the newest first.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('created_at');
    }

    /**
     * Generate a unique human-readable order reference code.
     */
    public static function generateReferenceCode(): string
    {
        do {
            $code = 'ORD-'.strtoupper(Str::random(6));
        } while (self::query()->where('reference_code', $code)->exists());

        return $code;
    }

    /**
     * Display label for the selected service package.
     */
    public function packageLabel(): string
    {
        return ServicePackage::tryFrom((string) $this->package)?->label() ?? (string) $this->package;
    }

    /**
     * Display label for the order pipeline status.
     */
    public function statusLabel(): string
    {
        return $this->status?->label() ?? OrderStatus::Baru->label();
    }

    /**
     * Customer-facing explanation for the current order status.
     */
    public function statusDescription(): string
    {
        return $this->status?->description() ?? OrderStatus::Baru->description();
    }
}
