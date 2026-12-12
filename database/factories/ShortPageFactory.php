<?php

namespace Database\Factories;

use App\Models\ShortPage;
use App\Support\ShortPageDefaults;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ShortPage>
 */
class ShortPageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->words(3, true);
        $presets = ShortPageDefaults::themePresets();

        return [
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(10, 999),
            'title' => Str::title($title),
            'is_home' => false,
            'is_published' => true,
            'show_branding' => true,
            'profile' => ShortPageDefaults::baseProfile(),
            'theme' => $presets['storefront-emerald'],
            'blocks' => [],
            'seo' => [
                'title' => Str::title($title).' — Loftide',
                'description' => fake()->sentence(),
            ],
        ];
    }
}
