<?php

namespace Database\Factories;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(6);
        $content = fake()->paragraphs(5, true);

        return [
            'author_id' => User::factory(),
            'title' => rtrim($title, '.'),
            'slug' => Str::slug($title),
            'excerpt' => fake()->sentence(18),
            'content' => $content,
            'category' => fake()->randomElement(['Engineering', 'Architecture', 'Product', 'DevOps', 'Case Study']),
            'tags' => fake()->randomElements(['Laravel', 'PHP', 'PostgreSQL', 'Queues', 'API Design', 'Frontend', 'Performance'], 3),
            'cover_image' => null,
            'meta_title' => null,
            'meta_description' => fake()->sentence(16),
            'reading_time_minutes' => Post::estimateReadingTime($content),
            'status' => PostStatus::Draft,
            'published_at' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => PostStatus::Published,
            'published_at' => now()->subDays(fake()->numberBetween(1, 45)),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => PostStatus::Draft,
            'published_at' => null,
        ]);
    }

    public function scheduled(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => PostStatus::Scheduled,
            'published_at' => now()->addDays(fake()->numberBetween(1, 14)),
        ]);
    }

    public function withSeoMeta(): static
    {
        return $this->state(fn (array $attributes): array => [
            'cover_image' => 'posts/sample-og.jpg',
            'meta_title' => fake()->sentence(5),
            'meta_description' => fake()->sentence(16),
        ]);
    }
}
