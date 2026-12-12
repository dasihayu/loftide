<?php

namespace App\Http\Controllers;

use App\Enums\PostStatus;
use App\Http\Requests\Posts\StorePostRequest;
use App\Http\Requests\Posts\UpdatePostRequest;
use App\Models\Post;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Display a listing of blog posts.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $filter = trim((string) $request->query('status', 'all'));
        $validStatus = PostStatus::tryFrom($filter);
        $filterMissingSeo = $filter === 'missing_seo';

        $posts = Post::query()
            ->with('author')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%");
                });
            })
            ->when($validStatus !== null, function ($query) use ($validStatus): void {
                $query->where('status', $validStatus);
            })
            ->when($filterMissingSeo, function ($query): void {
                $query->missingSeo();
            })
            ->latestFirst()
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all' => Post::query()->count(),
            'published' => Post::query()->where('status', PostStatus::Published)->count(),
            'draft' => Post::query()->where('status', PostStatus::Draft)->count(),
            'scheduled' => Post::query()->where('status', PostStatus::Scheduled)->count(),
            'missing_seo' => Post::query()->missingSeo()->count(),
        ];

        $activeFilter = $filterMissingSeo ? 'missing_seo' : ($validStatus?->value ?? 'all');

        return view('posts.index', [
            'posts' => $posts,
            'counts' => $counts,
            'search' => $search,
            'activeFilter' => $activeFilter,
        ]);
    }

    /**
     * Show the form for creating a new blog post.
     */
    public function create(): View
    {
        return view('posts.create', [
            'post' => new Post([
                'status' => PostStatus::Draft,
            ]),
            'statuses' => PostStatus::cases(),
        ]);
    }

    /**
     * Store a newly created blog post in storage.
     */
    public function store(StorePostRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['cover_image']);
        $status = PostStatus::from($data['status']);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('posts', 'public');
        }

        $data['content'] = HtmlSanitizer::clean($data['content'] ?? null);
        $data['author_id'] = $request->user()?->id;
        $data['reading_time_minutes'] = Post::estimateReadingTime($data['content']);
        $data['published_at'] = $this->resolvePublishedAt($status, $data['published_at'] ?? null);

        $post = Post::query()->create($data);

        return redirect()
            ->route('posts.index')
            ->with('status', "Artikel \"{$post->title}\" berhasil dibuat.");
    }

    /**
     * Show the form for editing the specified blog post.
     */
    public function edit(Post $post): View
    {
        $post->load('author');

        return view('posts.edit', [
            'post' => $post,
            'statuses' => PostStatus::cases(),
        ]);
    }

    /**
     * Update the specified blog post in storage.
     */
    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->safe()->except(['cover_image', 'remove_cover_image']);
        $status = PostStatus::from($data['status']);

        if ($request->hasFile('cover_image')) {
            if ($post->cover_image) {
                Storage::disk('public')->delete($post->cover_image);
            }

            $data['cover_image'] = $request->file('cover_image')->store('posts', 'public');
        } elseif ($request->boolean('remove_cover_image') && $post->cover_image) {
            Storage::disk('public')->delete($post->cover_image);
            $data['cover_image'] = null;
        }

        $data['content'] = HtmlSanitizer::clean($data['content'] ?? null);
        $data['reading_time_minutes'] = Post::estimateReadingTime($data['content']);
        $data['published_at'] = $this->resolvePublishedAt($status, $data['published_at'] ?? null, $post->published_at);

        $post->update($data);

        return redirect()
            ->route('posts.index')
            ->with('status', "Artikel \"{$post->title}\" berhasil diperbarui.");
    }

    /**
     * Immediately publish a draft or scheduled blog post.
     */
    public function publish(Post $post): RedirectResponse
    {
        $post->update([
            'status' => PostStatus::Published,
            'published_at' => $post->published_at !== null && $post->published_at->isPast()
                ? $post->published_at
                : now(),
        ]);

        return back()->with('status', "Artikel \"{$post->title}\" sekarang sudah dipublikasikan.");
    }

    /**
     * Remove the specified blog post from storage.
     */
    public function destroy(Post $post): RedirectResponse
    {
        $title = $post->title;

        if ($post->cover_image) {
            Storage::disk('public')->delete($post->cover_image);
        }

        $post->delete();

        return redirect()
            ->route('posts.index')
            ->with('status', "Artikel \"{$title}\" dihapus.");
    }

    /**
     * Resolve the appropriate publication timestamp based on target status.
     */
    private function resolvePublishedAt(
        PostStatus $status,
        mixed $submittedDate,
        mixed $existingDate = null,
    ): mixed {
        if ($status === PostStatus::Draft) {
            return null;
        }

        if ($submittedDate !== null && $submittedDate !== '') {
            return $submittedDate;
        }

        if ($status === PostStatus::Published) {
            return $existingDate ?? now();
        }

        return $existingDate;
    }
}
