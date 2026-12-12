<?php

namespace Database\Factories;

use App\Enums\InquiryStatus;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Inquiry>
 */
class InquiryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'company' => fake()->company(),
            'subject' => fake()->sentence(6),
            'message' => fake()->paragraphs(2, true),
            'status' => InquiryStatus::Unread,
            'replied_by' => null,
            'reply_subject' => null,
            'reply_body' => null,
            'read_at' => null,
            'replied_at' => null,
        ];
    }

    public function unread(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => InquiryStatus::Unread,
            'read_at' => null,
            'replied_at' => null,
        ]);
    }

    public function read(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => InquiryStatus::Read,
            'read_at' => now()->subHours(2),
        ]);
    }

    public function replied(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => InquiryStatus::Replied,
            'replied_by' => User::factory(),
            'reply_subject' => 'Re: '.($attributes['subject'] ?? 'Project Inquiry'),
            'reply_body' => '<p>Thank you for reaching out to Loftide. We have prepared an initial technical scope for review.</p>',
            'read_at' => now()->subHours(5),
            'replied_at' => now()->subHours(3),
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => InquiryStatus::Archived,
            'read_at' => now()->subDays(2),
        ]);
    }
}
