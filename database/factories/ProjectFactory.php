<?php

namespace Database\Factories;

use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->catchPhrase();

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'client_name' => fake()->company(),
            'category' => fake()->randomElement(['FinTech', 'HealthTech', 'Logistics', 'SaaS', 'Enterprise Web', 'Mobile App']),
            'summary' => fake()->sentence(16),
            'description' => fake()->paragraphs(3, true),
            'tech_stack' => fake()->randomElements(['Laravel', 'TypeScript', 'PostgreSQL', 'Redis', 'Tailwind CSS', 'Flutter', 'Go'], 4),
            'live_url' => fake()->url(),
            'repository_url' => null,
            'cover_image' => null,
            'status' => ProjectStatus::Draft,
            'is_featured' => false,
            'sort_order' => fake()->numberBetween(0, 20),
            'published_at' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ProjectStatus::Published,
            'published_at' => now()->subDays(fake()->numberBetween(1, 60)),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ProjectStatus::Draft,
            'published_at' => null,
        ]);
    }

    public function archived(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => ProjectStatus::Archived,
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_featured' => true,
        ]);
    }
}
