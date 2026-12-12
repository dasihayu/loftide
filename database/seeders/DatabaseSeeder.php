<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'dasihayu@loftide.com'],
            [
                'name' => 'Dasi Hayu Permana',
                'password' => 'password',
                'email_verified_at' => now(),
            ],
        );

        $this->call([
            SiteSettingSeeder::class,
            ProjectSeeder::class,
            PostSeeder::class,
            InquirySeeder::class,
            SupportSeeder::class,
        ]);
    }
}
