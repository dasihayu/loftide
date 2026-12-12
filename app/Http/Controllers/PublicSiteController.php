<?php

namespace App\Http\Controllers;

use App\Enums\InquiryStatus;
use App\Enums\PostStatus;
use App\Enums\ProjectStatus;
use App\Http\Requests\Inquiries\StorePublicInquiryRequest;
use App\Models\Inquiry;
use App\Models\Post;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicSiteController extends Controller
{
    /**
     * Display the Loftide public landing page.
     */
    public function home(): View
    {
        $featuredProjects = Project::query()
            ->published()
            ->featured()
            ->ordered()
            ->limit(6)
            ->get();

        if ($featuredProjects->isEmpty()) {
            $featuredProjects = Project::query()
                ->published()
                ->ordered()
                ->limit(6)
                ->get();
        }

        $latestPosts = Post::query()
            ->published()
            ->with('author')
            ->latestFirst()
            ->limit(3)
            ->get();

        return view('public.home', [
            'featuredProjects' => $featuredProjects,
            'latestPosts' => $latestPosts,
        ]);
    }

    /**
     * Display all published portfolio projects.
     */
    public function projects(Request $request): View
    {
        $selectedCategory = trim((string) $request->query('category', ''));

        $categories = Project::query()
            ->published()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $projects = Project::query()
            ->published()
            ->when($selectedCategory !== '', function ($query) use ($selectedCategory): void {
                $query->where('category', $selectedCategory);
            })
            ->ordered()
            ->paginate(9)
            ->withQueryString();

        return view('public.projects.index', [
            'projects' => $projects,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
        ]);
    }

    /**
     * Display a single published project case study.
     */
    public function showProject(Project $project): View
    {
        abort_if($project->status !== ProjectStatus::Published, 404);

        $relatedProjects = Project::query()
            ->published()
            ->whereKeyNot($project->id)
            ->ordered()
            ->limit(2)
            ->get();

        return view('public.projects.show', [
            'project' => $project,
            'relatedProjects' => $relatedProjects,
        ]);
    }

    /**
     * Display all published engineering blog articles.
     */
    public function blog(Request $request): View
    {
        $selectedCategory = trim((string) $request->query('category', ''));

        $categories = Post::query()
            ->published()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $posts = Post::query()
            ->published()
            ->with('author')
            ->when($selectedCategory !== '', function ($query) use ($selectedCategory): void {
                $query->where('category', $selectedCategory);
            })
            ->latestFirst()
            ->paginate(9)
            ->withQueryString();

        return view('public.blog.index', [
            'posts' => $posts,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
        ]);
    }

    /**
     * Display a single published blog article.
     */
    public function showPost(Post $post): View
    {
        abort_if($post->status !== PostStatus::Published, 404);

        $post->load('author');

        $relatedPosts = Post::query()
            ->published()
            ->whereKeyNot($post->id)
            ->latestFirst()
            ->limit(2)
            ->get();

        return view('public.blog.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }

    /**
     * Store a public client inquiry submitted from the landing page.
     */
    public function storeInquiry(StorePublicInquiryRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['website']);
        $data['status'] = InquiryStatus::Unread;

        Inquiry::query()->create($data);

        return redirect()
            ->to(route('home').'#contact')
            ->with('inquiry_sent', 'Terima kasih sudah menghubungi kami. Tim kami sudah menerima pertanyaan Anda dan akan membalas dalam 1 hari kerja.');
    }
}
