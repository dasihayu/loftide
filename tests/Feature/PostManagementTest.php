<?php

namespace Tests\Feature;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_blog_management_routes(): void
    {
        $post = Post::factory()->create();

        $this->get(route('posts.index'))->assertRedirect(route('login'));
        $this->get(route('posts.create'))->assertRedirect(route('login'));
        $this->post(route('posts.store'), [])->assertRedirect(route('login'));
        $this->get(route('posts.edit', $post))->assertRedirect(route('login'));
        $this->put(route('posts.update', $post), [])->assertRedirect(route('login'));
        $this->patch(route('posts.publish', $post))->assertRedirect(route('login'));
        $this->delete(route('posts.destroy', $post))->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_list_search_and_filter_posts(): void
    {
        $user = User::factory()->create();
        $publishedWithSeo = Post::factory()->published()->withSeoMeta()->create([
            'title' => 'Zero-Downtime Payment Pipelines',
            'category' => 'Architecture',
        ]);
        $draftMissingSeo = Post::factory()->draft()->create([
            'title' => 'Queue Partitioning Notes',
            'category' => 'DevOps',
            'cover_image' => null,
            'meta_description' => null,
        ]);

        $this->actingAs($user)
            ->get(route('posts.index'))
            ->assertOk()
            ->assertSee($publishedWithSeo->title)
            ->assertSee($draftMissingSeo->title);

        $this->actingAs($user)
            ->get(route('posts.index', ['status' => PostStatus::Published->value]))
            ->assertOk()
            ->assertSee($publishedWithSeo->title)
            ->assertDontSee($draftMissingSeo->title);

        $this->actingAs($user)
            ->get(route('posts.index', ['status' => 'missing_seo']))
            ->assertOk()
            ->assertSee($draftMissingSeo->title)
            ->assertDontSee($publishedWithSeo->title);

        $this->actingAs($user)
            ->get(route('posts.index', ['search' => 'Payment']))
            ->assertOk()
            ->assertSee($publishedWithSeo->title)
            ->assertDontSee($draftMissingSeo->title);
    }

    public function test_authenticated_users_can_create_a_post_with_auto_slug_reading_time_and_cover_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $cover = UploadedFile::fake()->image('og-cover.png', 1200, 630);
        $body = implode(' ', array_fill(0, 420, 'laravel'));

        $this->actingAs($user)
            ->get(route('posts.create'))
            ->assertOk()
            ->assertSee('New Blog Post');

        $response = $this->actingAs($user)->post(route('posts.store'), [
            'title' => 'Modular Monoliths in Laravel 13',
            'slug' => '',
            'category' => 'Architecture',
            'tags_input' => 'Laravel, Architecture, PHP, Laravel',
            'excerpt' => 'How to structure domain modules cleanly.',
            'content' => $body,
            'meta_title' => 'Modular Monoliths | Loftide',
            'meta_description' => 'Practical guide to structuring modular monoliths in Laravel 13.',
            'cover_image' => $cover,
            'status' => PostStatus::Published->value,
        ]);

        $response
            ->assertRedirect(route('posts.index'))
            ->assertSessionHas('status');

        $post = Post::query()->where('slug', 'modular-monoliths-in-laravel-13')->first();

        $this->assertNotNull($post);
        $this->assertSame($user->id, $post->author_id);
        $this->assertSame(['Laravel', 'Architecture', 'PHP'], $post->tags);
        $this->assertSame(3, $post->reading_time_minutes);
        $this->assertSame(PostStatus::Published, $post->status);
        $this->assertNotNull($post->published_at);
        $this->assertFalse($post->hasMissingSeoMeta());
        $this->assertNotNull($post->cover_image);
        Storage::disk('public')->assertExists($post->cover_image);
    }

    public function test_post_validation_enforces_required_unique_and_scheduled_date_rules(): void
    {
        $user = User::factory()->create();
        Post::factory()->create(['slug' => 'duplicate-article']);

        $response = $this->actingAs($user)
            ->from(route('posts.create'))
            ->post(route('posts.store'), [
                'title' => '',
                'slug' => 'duplicate-article',
                'status' => PostStatus::Scheduled->value,
                'published_at' => '',
            ]);

        $response
            ->assertRedirect(route('posts.create'))
            ->assertSessionHasErrors(['title', 'slug', 'published_at']);
    }

    public function test_authenticated_users_can_update_a_post_and_replace_or_remove_cover_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $oldCover = UploadedFile::fake()->image('old-og.jpg')->store('posts', 'public');
        $post = Post::factory()->draft()->create([
            'title' => 'Draft Article',
            'slug' => 'draft-article',
            'cover_image' => $oldCover,
        ]);

        $this->actingAs($user)
            ->get(route('posts.edit', $post))
            ->assertOk()
            ->assertSee($post->title);

        $newCover = UploadedFile::fake()->image('new-og.webp', 1200, 630);

        $this->actingAs($user)
            ->put(route('posts.update', $post), [
                'title' => 'Published Article',
                'slug' => 'draft-article',
                'category' => 'Engineering',
                'tags_input' => 'Queues, Redis',
                'excerpt' => 'Updated excerpt.',
                'content' => 'Updated body content.',
                'meta_title' => 'Published Article | Loftide',
                'meta_description' => 'Updated SEO description.',
                'cover_image' => $newCover,
                'status' => PostStatus::Published->value,
            ])
            ->assertRedirect(route('posts.index'));

        $post->refresh();

        $this->assertSame('Published Article', $post->title);
        $this->assertSame(['Queues', 'Redis'], $post->tags);
        $this->assertSame(PostStatus::Published, $post->status);
        $this->assertNotNull($post->published_at);
        Storage::disk('public')->assertMissing($oldCover);
        Storage::disk('public')->assertExists($post->cover_image);

        $currentCover = $post->cover_image;

        $this->actingAs($user)
            ->put(route('posts.update', $post), [
                'title' => 'Published Article',
                'slug' => 'draft-article',
                'status' => PostStatus::Draft->value,
                'remove_cover_image' => '1',
            ])
            ->assertRedirect(route('posts.index'));

        $post->refresh();

        $this->assertNull($post->cover_image);
        $this->assertNull($post->published_at);
        Storage::disk('public')->assertMissing($currentCover);
    }

    public function test_authenticated_users_can_publish_a_draft_post_directly(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->draft()->create();

        $this->actingAs($user)
            ->from(route('posts.index'))
            ->patch(route('posts.publish', $post))
            ->assertRedirect(route('posts.index'))
            ->assertSessionHas('status');

        $post->refresh();

        $this->assertSame(PostStatus::Published, $post->status);
        $this->assertNotNull($post->published_at);
    }

    public function test_wysiwyg_content_preserves_formatting_and_strips_unsafe_scripts(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('posts.store'), [
                'title' => 'Sanitized Rich Article',
                'content' => '<h2>Overview</h2><p>Clean <strong>HTML</strong></p><script>alert(1)</script>',
                'status' => PostStatus::Draft->value,
            ])
            ->assertRedirect(route('posts.index'));

        $post = Post::query()->where('slug', 'sanitized-rich-article')->firstOrFail();

        $this->assertStringContainsString('<h2>Overview</h2>', (string) $post->content);
        $this->assertStringContainsString('<strong>HTML</strong>', (string) $post->content);
        $this->assertStringNotContainsString('<script>', (string) $post->content);
    }

    public function test_authenticated_users_can_delete_a_post_and_cleanup_cover_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $coverPath = UploadedFile::fake()->image('remove-post.jpg')->store('posts', 'public');
        $post = Post::factory()->create(['cover_image' => $coverPath]);

        $this->actingAs($user)
            ->delete(route('posts.destroy', $post))
            ->assertRedirect(route('posts.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk('public')->assertMissing($coverPath);
    }
}
