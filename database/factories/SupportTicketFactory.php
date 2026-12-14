<?php

namespace Database\Factories;

use App\Enums\TicketStatus;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<SupportTicket>
 */
class SupportTicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ticket_code' => 'LFT-'.strtoupper(Str::random(6)),
            'public_token' => Str::random(64),
            'customer_name' => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'customer_phone' => '08'.fake()->numerify('##########'),
            'subject' => fake()->sentence(5),
            'category' => fake()->randomElement(['Project Inquiry', 'Technical Support', 'UI/UX & Design', 'Billing', 'General']),
            'status' => TicketStatus::Open,
            'assigned_to' => null,
            'first_response_at' => null,
            'resolved_at' => null,
            'last_message_at' => now(),
        ];
    }

    public function assignedTo(User $agent): static
    {
        return $this->state(fn (array $attributes): array => [
            'assigned_to' => $agent->id,
            'status' => TicketStatus::InProgress,
            'first_response_at' => now()->subMinutes(2),
        ]);
    }

    public function resolved(?User $agent = null): static
    {
        return $this->state(fn (array $attributes): array => [
            'assigned_to' => $agent?->id ?? User::factory(),
            'status' => TicketStatus::Resolved,
            'first_response_at' => now()->subMinutes(25),
            'resolved_at' => now()->subMinutes(5),
            'created_at' => now()->subMinutes(28),
        ]);
    }

    public function closed(?User $agent = null): static
    {
        return $this->state(fn (array $attributes): array => [
            'assigned_to' => $agent?->id ?? User::factory(),
            'status' => TicketStatus::Closed,
            'first_response_at' => now()->subHours(2),
            'resolved_at' => now()->subHour(),
            'created_at' => now()->subHours(2)->subMinutes(3),
        ]);
    }
}
