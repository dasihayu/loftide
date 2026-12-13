<?php

namespace App\Http\Controllers;

use App\Http\Requests\Short\SaveShortPageRequest;
use App\Models\ShortPage;
use App\Models\ShortProduct;
use App\Support\ShortPageDefaults;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ShortPageController extends Controller
{
    /**
     * Display the Short Page customizer & real-time preview studio.
     */
    public function index(Request $request): View
    {
        ShortPageDefaults::ensureSeeded();

        $products = ShortProduct::query()
            ->orderBy('id')
            ->get();

        $productsPayload = $products
            ->map(static fn (ShortProduct $product): array => $product->toProductItemPayload())
            ->values()
            ->all();

        $productsBySlug = [];
        foreach ($productsPayload as $item) {
            $productsBySlug[$item['slug']] = $item;
        }

        $pages = ShortPage::query()
            ->orderByDesc('is_home')
            ->orderBy('id')
            ->get();

        $pagesPayload = $pages
            ->map(static fn (ShortPage $page): array => $page->toBioPagePayload($productsBySlug))
            ->values()
            ->all();

        $requestedSlug = (string) $request->query('page', '');
        $activePageId = $pages->firstWhere('slug', $requestedSlug)?->id ?? $pages->first()?->id;

        return view('short.index', [
            'pagesPayload' => $pagesPayload,
            'productsPayload' => $productsPayload,
            'themePresets' => array_values(ShortPageDefaults::themePresets()),
            'activePageId' => $activePageId,
        ]);
    }

    /**
     * Create a new ShortPage.
     */
    public function store(SaveShortPageRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $page = DB::transaction(static function () use ($validated): ShortPage {
            $isHome = (bool) ($validated['is_home'] ?? false);
            if ($isHome) {
                ShortPage::query()->where('is_home', true)->update(['is_home' => false]);
            }

            return ShortPage::query()->create([
                'slug' => $validated['slug'],
                'title' => $validated['title'],
                'is_home' => $isHome,
                'is_published' => (bool) ($validated['is_published'] ?? true),
                'show_branding' => (bool) ($validated['show_branding'] ?? true),
                'profile' => $validated['profile'],
                'theme' => $validated['theme'],
                'blocks' => $validated['blocks'],
                'seo' => $validated['seo'] ?? [
                    'title' => $validated['title'],
                    'description' => '',
                ],
            ]);
        });

        return response()->json([
            'message' => 'Halaman short baru berhasil dibuat.',
            'page' => $page->toBioPagePayload(),
        ], 201);
    }

    /**
     * Persist updated customization for an existing ShortPage.
     */
    public function update(SaveShortPageRequest $request, ShortPage $shortPage): JsonResponse
    {
        $validated = $request->validated();

        DB::transaction(static function () use ($validated, $shortPage): void {
            $isHome = (bool) ($validated['is_home'] ?? $shortPage->is_home);
            if ($isHome && ! $shortPage->is_home) {
                ShortPage::query()
                    ->where('id', '!=', $shortPage->id)
                    ->where('is_home', true)
                    ->update(['is_home' => false]);
            }

            $shortPage->update([
                'slug' => $validated['slug'],
                'title' => $validated['title'],
                'is_home' => $isHome,
                'is_published' => (bool) ($validated['is_published'] ?? true),
                'show_branding' => (bool) ($validated['show_branding'] ?? true),
                'profile' => $validated['profile'],
                'theme' => $validated['theme'],
                'blocks' => $validated['blocks'],
                'seo' => $validated['seo'] ?? $shortPage->seo,
            ]);
        });

        $shortPage->refresh();

        return response()->json([
            'message' => 'Perubahan halaman short berhasil disimpan.',
            'page' => $shortPage->toBioPagePayload(),
        ]);
    }

    /**
     * Delete a non-home ShortPage.
     */
    public function destroy(ShortPage $shortPage): JsonResponse
    {
        if ($shortPage->is_home) {
            return response()->json([
                'message' => 'Halaman utama tidak dapat dihapus. Pindahkan status utama ke halaman lain terlebih dahulu.',
            ], 422);
        }

        $shortPage->delete();

        return response()->json([
            'message' => 'Halaman short berhasil dihapus.',
        ]);
    }

    /**
     * Upload an image asset (avatar, banner, cover, product thumbnail) for Short Pages.
     */
    public function uploadMedia(Request $request): JsonResponse
    {
        $request->validate([
            'file' => ['required', 'image', 'max:4096'],
        ]);

        $path = $request->file('file')->store('short', 'public');

        return response()->json([
            'url' => Storage::disk('public')->url($path),
            'path' => $path,
        ], 201);
    }
}
