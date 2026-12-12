<?php

namespace Database\Factories;

use App\Enums\MessageSenderType;
use App\Models\SupportMessage;
use App\Models\SupportTicket;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SupportMessage>
 */
class SupportMessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ticket_id' => SupportTicket::factory(),
            'sender_type' => MessageSenderType::Customer,
            'sender_id' => null,
            'body' => fake()->sentence(12),
            'read_at' => null,
        ];
    }
}
