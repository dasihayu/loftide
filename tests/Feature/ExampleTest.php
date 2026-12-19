<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_view_the_public_landing_page(): void
    {
        $response = $this->get(route('home'));

        $response
            ->assertOk()
            ->assertSee('Loftide')
            ->assertSee('Software and Creative Studio')
            ->assertSee('Mengubah ide menjadi pengalaman digital.')
            ->assertSee('Mulai Proyek')
            ->assertSee(config('loftide.location'))
            ->assertSee('wa.me/')
            ->assertSee('instagram.com/loftidestudio')
            ->assertDontSee('Tide Telemetry');
    }

    public function test_authenticated_users_do_not_see_console_or_dashboard_links_on_public_site(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('home'));

        $response
            ->assertOk()
            ->assertDontSee('>Console<', false)
            ->assertDontSee('>Dashboard<', false);
    }
}
