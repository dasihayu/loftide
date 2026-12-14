<?php

namespace Database\Factories;

use App\Models\ShortProduct;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ShortProduct>
 */
class ShortProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = 'Loftide '.Str::title(fake()->words(3, true));

        return [
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(10, 999),
            'title' => $title,
            'subtitle' => fake()->sentence(8),
            'category' => fake()->randomElement(['Digital Product', 'Template', 'Course', '1:1 Session']),
            'price' => fake()->randomElement([99000, 149000, 199000, 299000]),
            'original_price' => 399000,
            'is_free' => false,
            'thumbnail' => '/images/short-demo/prod-uikit.svg',
            'badge' => 'Best Seller',
            'stock_left' => 10,
            'sold_count' => fake()->numberBetween(15, 500),
            'rating' => 4.9,
            'description' => fake()->paragraph(),
            'highlights' => [
                'Akses instan setelah pembayaran',
                'Update berkala gratis',
            ],
            'delivery_url' => 'https://loftide.com',
            'whatsapp_url' => 'https://wa.me/6281234567890',
            'is_active' => true,
        ];
    }
}
