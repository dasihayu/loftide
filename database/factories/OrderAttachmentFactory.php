<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderAttachment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderAttachment>
 */
class OrderAttachmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->word().'.pdf';

        return [
            'order_id' => Order::factory(),
            'path' => 'orders/'.fake()->numerify('###').'/'.$name,
            'original_name' => $name,
            'mime_type' => 'application/pdf',
            'size' => fake()->numberBetween(1024, 512000),
        ];
    }
}
