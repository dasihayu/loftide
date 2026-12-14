<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        self::seedUser('admin', [
            'name' => 'Dasi Hayu Permana',
            'email' => 'dasihayu@loftide.com',
            'password' => 'password',
        ]);

        $this->call([
            SiteSettingSeeder::class,
            FaqSeeder::class,
            ProjectSeeder::class,
            PostSeeder::class,
            InquirySeeder::class,
            SupportSeeder::class,
        ]);
    }

    /**
     * Seed a user from environment-backed config, falling back to dummy seeder credentials.
     *
     * @param  array{name: string, email: string, password: string}  $fallback
     * @param  array<string, mixed>  $attributes
     */
    public static function seedUser(string $key, array $fallback, array $attributes = []): User
    {
        $configured = config("loftide.seed_users.{$key}", []);

        $name = self::resolveCredentialValue($configured['name'] ?? null, $fallback['name']);
        $email = self::resolveCredentialValue($configured['email'] ?? null, $fallback['email']);
        $password = self::resolveCredentialValue($configured['password'] ?? null, $fallback['password']);

        return User::query()->firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
                'email_verified_at' => now(),
                ...$attributes,
            ],
        );
    }

    private static function resolveCredentialValue(mixed $value, string $fallback): string
    {
        if (! is_string($value)) {
            return $fallback;
        }

        $trimmed = trim($value);

        return $trimmed !== '' ? $trimmed : $fallback;
    }
}
