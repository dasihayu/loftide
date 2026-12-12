<?php

namespace App\Http\Controllers;

use App\Http\Requests\Short\SaveShortProductRequest;
use App\Models\ShortProduct;
use Illuminate\Http\JsonResponse;

class ShortProductController extends Controller
{
    /**
     * Store a newly created Loftide ShortProduct.
     */
    public function store(SaveShortProductRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $isFree = (bool) ($validated['is_free'] ?? false);

        $product = ShortProduct::query()->create([
            'slug' => $validated['slug'],
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'category' => $validated['category'],
            'price' => $isFree ? 0 : (int) $validated['price'],
            'original_price' => $isFree ? null : ($validated['original_price'] ?? null),
            'is_free' => $isFree,
            'thumbnail' => $validated['thumbnail'] ?: '/images/short-demo/prod-uikit.svg',
            'badge' => $validated['badge'] ?? null,
            'stock_left' => $validated['stock_left'] ?? null,
            'sold_count' => (int) ($validated['sold_count'] ?? 0),
            'rating' => $validated['rating'] ?? 4.9,
            'description' => $validated['description'],
            'highlights' => array_values(array_filter(
                array_map('trim', (array) ($validated['highlights'] ?? [])),
                static fn (string $line): bool => $line !== '',
            )),
            'delivery_url' => $validated['delivery_url'] ?? null,
            'whatsapp_url' => $validated['whatsapp_url'] ?? null,
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        return response()->json([
            'message' => 'Produk Loftide berhasil ditambahkan.',
            'product' => $product->toProductItemPayload(),
        ], 201);
    }

    /**
     * Update an existing Loftide ShortProduct.
     */
    public function update(SaveShortProductRequest $request, ShortProduct $shortProduct): JsonResponse
    {
        $validated = $request->validated();
        $isFree = (bool) ($validated['is_free'] ?? false);

        $shortProduct->update([
            'slug' => $validated['slug'],
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'category' => $validated['category'],
            'price' => $isFree ? 0 : (int) $validated['price'],
            'original_price' => $isFree ? null : ($validated['original_price'] ?? null),
            'is_free' => $isFree,
            'thumbnail' => $validated['thumbnail'] ?: '/images/short-demo/prod-uikit.svg',
            'badge' => $validated['badge'] ?? null,
            'stock_left' => $validated['stock_left'] ?? null,
            'sold_count' => (int) ($validated['sold_count'] ?? 0),
            'rating' => $validated['rating'] ?? 4.9,
            'description' => $validated['description'],
            'highlights' => array_values(array_filter(
                array_map('trim', (array) ($validated['highlights'] ?? [])),
                static fn (string $line): bool => $line !== '',
            )),
            'delivery_url' => $validated['delivery_url'] ?? null,
            'whatsapp_url' => $validated['whatsapp_url'] ?? null,
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        $shortProduct->refresh();

        return response()->json([
            'message' => 'Produk Loftide berhasil diperbarui.',
            'product' => $shortProduct->toProductItemPayload(),
        ]);
    }

    /**
     * Remove a ShortProduct.
     */
    public function destroy(ShortProduct $shortProduct): JsonResponse
    {
        $shortProduct->delete();

        return response()->json([
            'message' => 'Produk Loftide berhasil dihapus.',
        ]);
    }
}
