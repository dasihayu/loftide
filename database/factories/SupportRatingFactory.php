<?php

namespace Database\Factories;

use App\Models\SupportRating;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SupportRating>
 */
class SupportRatingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ticket_id' => SupportTicket::factory()->closed(),
            'agent_id' => User::factory(),
            'score' => fake()->numberBetween(4, 5),
            'tags' => fake()->randomElements(SupportRating::AVAILABLE_TAGS, 2),
            'feedback' => fake()->sentence(10),
            'rated_at' => now(),
        ];
    }
}
