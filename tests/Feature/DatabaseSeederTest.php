<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_uses_env_configured_user_credentials_when_provided(): void
    {
        config()->set('loftide.seed_users', [
            'admin' => [
                'name' => 'Admin Production',
                'email' => 'admin@example.com',
                'password' => 'super-secret-admin',
            ],
            'cs_one' => [
                'name' => 'CS Satu',
                'email' => 'cs1@example.com',
                'password' => 'super-secret-cs1',
            ],
            'cs_two' => [
                'name' => 'CS Dua',
                'email' => 'cs2@example.com',
                'password' => 'super-secret-cs2',
            ],
        ]);

        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'admin@example.com')->first();
        $csOne = User::query()->where('email', 'cs1@example.com')->first();
        $csTwo = User::query()->where('email', 'cs2@example.com')->first();

        $this->assertNotNull($admin);
        $this->assertSame('Admin Production', $admin->name);
        $this->assertTrue(Hash::check('super-secret-admin', $admin->password));

        $this->assertNotNull($csOne);
        $this->assertSame('CS Satu', $csOne->name);
        $this->assertTrue(Hash::check('super-secret-cs1', $csOne->password));

        $this->assertNotNull($csTwo);
        $this->assertSame('CS Dua', $csTwo->name);
        $this->assertTrue(Hash::check('super-secret-cs2', $csTwo->password));
    }

    public function test_database_seeder_falls_back_to_dummy_credentials_when_env_is_empty(): void
    {
        config()->set('loftide.seed_users', [
            'admin' => [
                'name' => '',
                'email' => null,
                'password' => '   ',
            ],
            'cs_one' => [
                'name' => null,
                'email' => '',
                'password' => null,
            ],
            'cs_two' => [
                'name' => null,
                'email' => null,
                'password' => '',
            ],
        ]);

        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'dasihayu@loftide.com')->first();
        $csOne = User::query()->where('email', 'alya.cs@loftide.com')->first();
        $csTwo = User::query()->where('email', 'farhan.cs@loftide.com')->first();

        $this->assertNotNull($admin);
        $this->assertSame('Dasi Hayu Permana', $admin->name);
        $this->assertTrue(Hash::check('password', $admin->password));

        $this->assertNotNull($csOne);
        $this->assertSame('Alya Pratiwi', $csOne->name);
        $this->assertTrue(Hash::check('password', $csOne->password));

        $this->assertNotNull($csTwo);
        $this->assertSame('Farhan Nugraha', $csTwo->name);
        $this->assertTrue(Hash::check('password', $csTwo->password));
    }
}
