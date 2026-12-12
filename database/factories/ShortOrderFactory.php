<?php

namespace Database\Factories;

use App\Models\ShortOrder;
use App\Models\ShortProduct;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ShortOrder>
 */
class ShortOrderFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_code' => 'LFT-'.fake()->unique()->numberBetween(100000, 999999),
            'short_product_id' => ShortProduct::factory(),
            'product_slug' => 'loftide-pro-suite',
            'product_title' => 'Loftide Workspace & Brand Kit Pro',
            'customer_name' => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'customer_whatsapp' => '0812'.fake()->numerify('########'),
            'notes' => null,
            'subtotal' => 199000,
            'voucher_code' => null,
            'discount_amount' => 0,
            'total_amount' => 199000,
            'payment_method' => 'qris',
            'payment_channel' => 'QRIS',
            'payment_reference' => null,
            'status' => 'pending',
            'paid_at' => null,
            'expires_at' => now()->addMinutes(15),
        ];
    }
}
