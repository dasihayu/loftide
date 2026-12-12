<?php

namespace Tests\Feature;

use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_project_management_routes(): void
    {
        $project = Project::factory()->create();

        $this->get(route('projects.index'))->assertRedirect(route('login'));
        $this->get(route('projects.create'))->assertRedirect(route('login'));
        $this->post(route('projects.store'), [])->assertRedirect(route('login'));
        $this->get(route('projects.edit', $project))->assertRedirect(route('login'));
        $this->put(route('projects.update', $project), [])->assertRedirect(route('login'));
        $this->patch(route('projects.toggle-featured', $project))->assertRedirect(route('login'));
        $this->delete(route('projects.destroy', $project))->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_list_search_and_filter_projects(): void
    {
        $user = User::factory()->create();
        $published = Project::factory()->published()->create([
            'title' => 'KaryaPay Core API',
            'client_name' => 'PT KaryaPay',
        ]);
        $draft = Project::factory()->draft()->create([
            'title' => 'Internal Billing Tool',
            'client_name' => 'Loftide Labs',
        ]);

        $this->actingAs($user)
            ->get(route('projects.index'))
            ->assertOk()
            ->assertSee($published->title)
            ->assertSee($draft->title);

        $this->actingAs($user)
            ->get(route('projects.index', ['status' => ProjectStatus::Published->value]))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title);

        $this->actingAs($user)
            ->get(route('projects.index', ['search' => 'KaryaPay']))
            ->assertOk()
            ->assertSee($published->title)
            ->assertDontSee($draft->title);
    }

    public function test_authenticated_users_can_create_a_project_with_cover_image_and_auto_slug(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $cover = UploadedFile::fake()->image('cover.jpg', 1200, 750);

        $this->actingAs($user)
            ->get(route('projects.create'))
            ->assertOk()
            ->assertSee('Proyek Baru');

        $response = $this->actingAs($user)->post(route('projects.store'), [
            'title' => 'ArgoFleet Dispatch Console',
            'slug' => '',
            'client_name' => 'KargoPlus Logistics',
            'category' => 'Logistics',
            'summary' => 'Real-time dispatch and fleet telemetry console.',
            'description' => 'Full engineering case study notes.',
            'tech_stack_input' => 'Laravel, PostgreSQL, Redis, Laravel',
            'live_url' => 'https://argofleet.example.com',
            'repository_url' => 'https://github.com/loftide/argofleet',
            'cover_image' => $cover,
            'status' => ProjectStatus::Published->value,
            'is_featured' => '1',
            'sort_order' => 2,
        ]);

        $response
            ->assertRedirect(route('projects.index'))
            ->assertSessionHas('status');

        $project = Project::query()->where('slug', 'argofleet-dispatch-console')->first();

        $this->assertNotNull($project);
        $this->assertSame(['Laravel', 'PostgreSQL', 'Redis'], $project->tech_stack);
        $this->assertTrue($project->is_featured);
        $this->assertSame(ProjectStatus::Published, $project->status);
        $this->assertNotNull($project->published_at);
        $this->assertNotNull($project->cover_image);
        Storage::disk('public')->assertExists($project->cover_image);
    }

    public function test_project_creation_validates_required_and_unique_fields(): void
    {
        $user = User::factory()->create();
        Project::factory()->create(['slug' => 'existing-project']);

        $response = $this->actingAs($user)
            ->from(route('projects.create'))
            ->post(route('projects.store'), [
                'title' => '',
                'slug' => 'existing-project',
                'live_url' => 'not-a-valid-url',
                'status' => 'unknown-status',
            ]);

        $response
            ->assertRedirect(route('projects.create'))
            ->assertSessionHasErrors(['title', 'slug', 'live_url', 'status']);
    }

    public function test_authenticated_users_can_update_a_project_and_replace_or_remove_cover_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $oldPath = UploadedFile::fake()->image('old.jpg')->store('projects', 'public');
        $project = Project::factory()->draft()->create([
            'title' => 'Legacy Portal',
            'slug' => 'legacy-portal',
            'cover_image' => $oldPath,
        ]);

        $this->actingAs($user)
            ->get(route('projects.edit', $project))
            ->assertOk()
            ->assertSee($project->title);

        $newCover = UploadedFile::fake()->image('new.png', 1000, 600);

        $this->actingAs($user)
            ->put(route('projects.update', $project), [
                'title' => 'Modernized Portal',
                'slug' => 'legacy-portal',
                'client_name' => 'Updated Client',
                'category' => 'SaaS',
                'summary' => 'Updated summary.',
                'description' => 'Updated description.',
                'tech_stack_input' => 'Laravel, Tailwind CSS',
                'live_url' => 'https://portal.example.com',
                'cover_image' => $newCover,
                'status' => ProjectStatus::Published->value,
                'is_featured' => '1',
                'sort_order' => 1,
            ])
            ->assertRedirect(route('projects.index'));

        $project->refresh();

        $this->assertSame('Modernized Portal', $project->title);
        $this->assertSame(['Laravel', 'Tailwind CSS'], $project->tech_stack);
        $this->assertSame(ProjectStatus::Published, $project->status);
        $this->assertNotNull($project->published_at);
        $this->assertTrue($project->is_featured);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($project->cover_image);

        $replacedPath = $project->cover_image;

        $this->actingAs($user)
            ->put(route('projects.update', $project), [
                'title' => 'Modernized Portal',
                'slug' => 'legacy-portal',
                'status' => ProjectStatus::Draft->value,
                'remove_cover_image' => '1',
            ])
            ->assertRedirect(route('projects.index'));

        $project->refresh();

        $this->assertNull($project->cover_image);
        $this->assertNull($project->published_at);
        Storage::disk('public')->assertMissing($replacedPath);
    }

    public function test_authenticated_users_can_toggle_featured_status(): void
    {
        $user = User::factory()->create();
        $project = Project::factory()->published()->create(['is_featured' => false]);

        $this->actingAs($user)
            ->from(route('projects.index'))
            ->patch(route('projects.toggle-featured', $project))
            ->assertRedirect(route('projects.index'));

        $this->assertTrue($project->fresh()->is_featured);

        $this->actingAs($user)
            ->from(route('projects.index'))
            ->patch(route('projects.toggle-featured', $project))
            ->assertRedirect(route('projects.index'));

        $this->assertFalse($project->fresh()->is_featured);
    }

    public function test_authenticated_users_can_delete_a_project_and_cleanup_cover_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $coverPath = UploadedFile::fake()->image('delete-me.jpg')->store('projects', 'public');
        $project = Project::factory()->create(['cover_image' => $coverPath]);

        $this->actingAs($user)
            ->delete(route('projects.destroy', $project))
            ->assertRedirect(route('projects.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
        Storage::disk('public')->assertMissing($coverPath);
    }
}
