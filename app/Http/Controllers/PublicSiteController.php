<?php

namespace App\Http\Controllers;

use App\Enums\InquiryStatus;
use App\Enums\PostStatus;
use App\Enums\ProjectStatus;
use App\Enums\ServicePackage;
use App\Http\Requests\Inquiries\StorePublicInquiryRequest;
use App\Models\Faq;
use App\Models\Inquiry;
use App\Models\Post;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use XMLWriter;

class PublicSiteController extends Controller
{
    public function sitemap(): Response
    {
        $urls = [
            route('home'),
            route('public.services.index'),
            route('public.projects.index'),
            route('public.blog.index'),
            route('public.orders.create'),
        ];

        if (SiteSetting::current()->live_support_enabled) {
            $urls[] = route('support.index');
        }

        foreach (array_keys(ServicePackage::options(includeUndecided: false)) as $package) {
            $urls[] = route('public.services.show', ['package' => $package]);
        }

        $xml = new XMLWriter;
        $xml->openMemory();
        $xml->startDocument('1.0', 'UTF-8');
        $xml->startElement('urlset');
        $xml->writeAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');

        foreach ($urls as $url) {
            $xml->startElement('url');
            $xml->writeElement('loc', $url);
            $xml->endElement();
        }

        foreach ([
            'public.projects.show' => Project::query()->published()->select('id', 'slug')->lazyById(),
            'public.blog.show' => Post::query()->published()->select('id', 'slug')->lazyById(),
        ] as $routeName => $entries) {
            foreach ($entries as $entry) {
                $xml->startElement('url');
                $xml->writeElement('loc', route($routeName, $entry->slug));
                $xml->endElement();
            }
        }

        $xml->endDocument();

        return response($xml->outputMemory(), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /**
     * Display the Loftide public landing page.
     */
    public function home(): View
    {
        $featuredProjects = Project::query()
            ->published()
            ->featured()
            ->ordered()
            ->get();

        if ($featuredProjects->isEmpty()) {
            $featuredProjects = Project::query()
                ->published()
                ->ordered()
                ->get();
        }

        $latestPosts = Post::query()
            ->published()
            ->with('author')
            ->latestFirst()
            ->limit(3)
            ->get();

        $prices = SiteSetting::current()->packagePrices();
        $packageTeasers = [];

        foreach (ServicePackage::cases() as $package) {
            if ($package === ServicePackage::BelumYakin) {
                continue;
            }

            $packageTeasers[] = [
                'value' => $package->value,
                'label' => $package->label(),
                'description' => $package->description(),
                'price' => trim((string) ($prices[$package->value] ?? '')),
            ];
        }

        return view('public.home', [
            'featuredProjects' => $featuredProjects,
            'latestPosts' => $latestPosts,
            'packageTeasers' => $packageTeasers,
            'faqs' => Faq::publicList(),
        ]);
    }

    /**
     * Display the service packages page.
     */
    public function services(): View
    {
        $prices = SiteSetting::current()->packagePrices();
        $packages = [];

        foreach (ServicePackage::cases() as $package) {
            if ($package === ServicePackage::BelumYakin) {
                continue;
            }

            $packages[] = [
                'value' => $package->value,
                'label' => $package->label(),
                'description' => $package->description(),
                'basis' => $package->basis(),
                'timeline' => $package->timeline(),
                'cta' => $package->cta(),
                'includes' => $package->includes(),
                'excludes' => $package->excludes(),
                'price' => trim((string) ($prices[$package->value] ?? '')),
            ];
        }

        return view('public.services.index', [
            'packages' => $packages,
            'faqs' => Faq::publicList(),
            'seo' => (array) config('packages.seo', []),
        ]);
    }

    /**
     * Display the details for one service package.
     */
    public function showServicePackage(string $packageValue): View
    {
        $servicePackage = ServicePackage::tryFrom($packageValue);

        if ($servicePackage === null || $servicePackage === ServicePackage::BelumYakin) {
            abort(404);
        }

        $prices = SiteSetting::current()->packagePrices();

        return view('public.services.show', [
            'package' => [
                'value' => $servicePackage->value,
                'label' => $servicePackage->label(),
                'description' => $servicePackage->description(),
                'basis' => $servicePackage->basis(),
                'timeline' => $servicePackage->timeline(),
                'cta' => $servicePackage->cta(),
                'includes' => $servicePackage->includes(),
                'excludes' => $servicePackage->excludes(),
                'price' => trim((string) ($prices[$servicePackage->value] ?? '')),
            ],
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
