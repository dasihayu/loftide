<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\ServicePackage;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reference_code' => 'ORD-'.strtoupper(Str::random(6)),
            'public_token' => Str::random(64),
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'email_verified_at' => null,
            'whatsapp' => '62'.fake()->numerify('8##########'),
            'package' => fake()->randomElement([
                ServicePackage::BantuanTugas,
                ServicePackage::DesainBrand,
                ServicePackage::AplikasiProfesional,
                ServicePackage::Vendor,
            ])->value,
            'goal' => fake()->sentence(10),
            'budget_range' => fake()->randomElement(array_keys((array) config('packages.budget_ranges'))),
            'target_date' => now()->addWeeks(4)->toDateString(),
            'consent_at' => now(),
            'status' => OrderStatus::Baru,
            'source' => 'website',
            'utm_source' => null,
            'utm_medium' => null,
            'utm_campaign' => null,
            'internal_note' => null,
        ];
    }

    public function package(ServicePackage $package): static
    {
        return $this->state(fn (array $attributes): array => [
            'package' => $package->value,
        ]);
    }

    public function status(OrderStatus $status): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => $status,
        ]);
    }
}
