<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreShortOrderRequest;
use App\Http\Requests\Api\StoreShortSubscriberRequest;
use App\Http\Resources\ShortPageResource;
use App\Http\Resources\ShortProductResource;
use App\Models\ShortOrder;
use App\Models\ShortPage;
use App\Models\ShortProduct;
use App\Models\ShortSubscriber;
use App\Support\ShortPageDefaults;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class ShortApiController extends Controller
{
    /**
     * Voucher catalog evaluated server-side.
     *
     * @var array<string, int>
     */
    private const VOUCHERS = [
        'LOFTIDE10' => 10,
        'LOFTIDE20' => 20,
    ];

    /**
     * Return the active Home ShortPage payload.
     */
    public function home(Request $request): JsonResponse
    {
        ShortPageDefaults::ensureSeeded();

        $page = ShortPage::query()
            ->where('is_published', true)
            ->where('is_home', true)
            ->first()
            ?? ShortPage::query()
                ->where('is_published', true)
                ->orderBy('id')
                ->first();

        if (! $page) {
            return response()->json(['message' => 'Home short page not found.'], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'data' => (new ShortPageResource(
                $page,
                $this->activeProductsBySlug($request),
                $this->publishedNavPages(),
            ))->toArray($request),
        ]);
    }

    /**
     * List all published ShortPages for navigation / static params.
     */
    public function pages(): JsonResponse
    {
        ShortPageDefaults::ensureSeeded();

        $pages = ShortPage::query()
            ->where('is_published', true)
            ->orderByDesc('is_home')
            ->orderBy('id')
            ->get()
            ->map(static fn (ShortPage $page): array => [
                'id' => $page->id,
                'slug' => $page->is_home ? '' : $page->slug,
                'rawSlug' => $page->slug,
                'title' => $page->title,
                'isHome' => $page->is_home,
            ])
            ->values()
            ->all();

        return response()->json(['data' => $pages]);
    }

    /**
     * Return a single published ShortPage by slug.
     */
    public function showPage(Request $request, string $slug): JsonResponse
    {
        ShortPageDefaults::ensureSeeded();

        $normalized = strtolower(trim($slug));

        $page = ShortPage::query()
            ->where('is_published', true)
            ->where('slug', $normalized)
            ->first();

        if (! $page) {
            return response()->json(['message' => 'Short page not found.'], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'data' => (new ShortPageResource(
                $page,
                $this->activeProductsBySlug($request),
                $this->publishedNavPages(),
            ))->toArray($request),
        ]);
    }

    /**
     * List all active ShortProducts.
     */
    public function products(Request $request): JsonResponse
    {
        ShortPageDefaults::ensureSeeded();

        $products = ShortProduct::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get()
            ->map(static fn (ShortProduct $product): array => (new ShortProductResource($product))->toArray($request))
            ->values()
            ->all();

        return response()->json(['data' => $products]);
    }

    /**
     * Return a single active ShortProduct by slug.
     */
    public function showProduct(Request $request, string $slug): JsonResponse
    {
        ShortPageDefaults::ensureSeeded();

        $product = ShortProduct::query()
            ->where('is_active', true)
            ->where('slug', strtolower(trim($slug)))
            ->first();

        if (! $product) {
            return response()->json(['message' => 'Product not found.'], Response::HTTP_NOT_FOUND);
        }

        return response()->json([
            'data' => (new ShortProductResource($product))->toArray($request),
        ]);
    }

    /**
     * Create a ShortOrder from the native short-loftide checkout page.
     */
    public function storeOrder(StoreShortOrderRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $product = ShortProduct::query()
            ->where('is_active', true)
            ->where('slug', strtolower(trim($validated['product_slug'])))
            ->first();

        if (! $product) {
            return response()->json(['message' => 'Produk tidak ditemukan atau tidak aktif.'], Response::HTTP_NOT_FOUND);
        }

        if ($product->stock_left !== null && $product->stock_left <= 0) {
            return response()->json(['message' => 'Maaf, stok produk ini sudah habis.'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $isFree = $product->is_free || $product->price <= 0;
        $subtotal = $isFree ? 0 : (int) $product->price;

        $voucherCode = strtoupper(trim((string) ($validated['voucher_code'] ?? '')));
        $discountAmount = 0;
        if (! $isFree && $voucherCode !== '' && isset(self::VOUCHERS[$voucherCode])) {
            $discountAmount = (int) round(($subtotal * self::VOUCHERS[$voucherCode]) / 100);
        } else {
            $voucherCode = null;
        }

        $totalAmount = max(0, $subtotal - $discountAmount);
        $isInstantPaid = $isFree || $totalAmount === 0;

        $paymentMethod = $isInstantPaid ? 'free' : $validated['payment_method'];
        $paymentChannel = $validated['payment_channel'] ?? ($paymentMethod === 'qris' ? 'QRIS' : null);

        $order = DB::transaction(static function () use (
            $product,
            $validated,
            $subtotal,
            $voucherCode,
            $discountAmount,
            $totalAmount,
            $paymentMethod,
            $paymentChannel,
            $isInstantPaid,
        ): ShortOrder {
            $orderCode = 'LFT-'.random_int(100000, 999999);
            while (ShortOrder::query()->where('order_code', $orderCode)->exists()) {
                $orderCode = 'LFT-'.random_int(100000, 999999);
            }

            $vaReference = null;
            if ($paymentMethod === 'va') {
                $prefixes = [
                    'BCA' => '8801',
                    'Mandiri' => '8950',
                    'BNI' => '8277',
                    'BRI' => '2621',
                ];
                $prefix = $prefixes[(string) $paymentChannel] ?? '8801';
                $vaReference = $prefix.' '.random_int(1000, 9999).' '.random_int(1000, 9999).' '.random_int(1000, 9999);
            }

            $created = ShortOrder::query()->create([
                'order_code' => $orderCode,
                'short_product_id' => $product->id,
                'product_slug' => $product->slug,
                'product_title' => $product->title,
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_whatsapp' => $validated['customer_whatsapp'],
                'notes' => $validated['notes'] ?? null,
                'subtotal' => $subtotal,
                'voucher_code' => $voucherCode,
                'discount_amount' => $discountAmount,
                'total_amount' => $totalAmount,
                'payment_method' => $paymentMethod,
                'payment_channel' => $paymentChannel,
                'payment_reference' => $vaReference,
                'status' => $isInstantPaid ? 'paid' : 'pending',
                'paid_at' => $isInstantPaid ? now() : null,
                'expires_at' => $isInstantPaid ? null : now()->addMinutes(15),
            ]);

            if ($isInstantPaid) {
                $product->increment('sold_count');
                if ($product->stock_left !== null && $product->stock_left > 0) {
                    $product->decrement('stock_left');
                }
            }

            return $created;
        });

        return response()->json([
            'message' => $isInstantPaid ? 'Akses produk berhasil diaktifkan.' : 'Pesanan berhasil dibuat. Silakan selesaikan pembayaran.',
            'data' => [
                'orderCode' => $order->order_code,
                'status' => $order->status,
                'subtotal' => $order->subtotal,
                'voucherCode' => $order->voucher_code,
                'discountAmount' => $order->discount_amount,
                'totalAmount' => $order->total_amount,
                'paymentMethod' => $order->payment_method,
                'paymentChannel' => $order->payment_channel,
                'paymentReference' => $order->payment_reference,
                'deliveryUrl' => $isInstantPaid ? ($product->delivery_url ?: 'https://loftide.com') : null,
                'expiresAt' => $order->expires_at?->toIso8601String(),
            ],
        ], Response::HTTP_CREATED);
    }

    /**
     * Confirm a pending ShortOrder payment.
     */
    public function confirmOrder(string $orderCode): JsonResponse
    {
        $order = ShortOrder::query()
            ->with('product')
            ->where('order_code', strtoupper(trim($orderCode)))
            ->first();

        if (! $order) {
            return response()->json(['message' => 'Pesanan tidak ditemukan.'], Response::HTTP_NOT_FOUND);
        }

        if ($order->status !== 'paid') {
            DB::transaction(static function () use ($order): void {
                $order->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);

                if ($order->product) {
                    $order->product->increment('sold_count');
                    if ($order->product->stock_left !== null && $order->product->stock_left > 0) {
                        $order->product->decrement('stock_left');
                    }
                }
            });
        }

        $order->refresh();

        return response()->json([
            'message' => 'Pembayaran berhasil dikonfirmasi.',
            'data' => [
                'orderCode' => $order->order_code,
                'status' => $order->status,
                'totalAmount' => $order->total_amount,
                'paidAt' => $order->paid_at?->toIso8601String(),
                'deliveryUrl' => $order->product?->delivery_url ?: 'https://loftide.com',
            ],
        ]);
    }

    /**
     * Store a newsletter subscriber from a ShortPage.
     */
    public function subscribeNewsletter(StoreShortSubscriberRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $subscriber = ShortSubscriber::query()->updateOrCreate(
            ['email' => strtolower(trim($validated['email']))],
            ['source_slug' => $validated['source_slug'] ?? 'home'],
        );

        return response()->json([
            'message' => 'Terima kasih! Email kamu sudah terdaftar.',
            'data' => [
                'id' => $subscriber->id,
                'email' => $subscriber->email,
            ],
        ], Response::HTTP_CREATED);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function activeProductsBySlug(Request $request): array
    {
        $map = [];
        $products = ShortProduct::query()->where('is_active', true)->orderBy('id')->get();
        foreach ($products as $product) {
            $map[$product->slug] = (new ShortProductResource($product))->toArray($request);
        }

        return $map;
    }

    /**
     * @return list<array{slug: string, label: string, isHome: bool}>
     */
    private function publishedNavPages(): array
    {
        return ShortPage::query()
            ->where('is_published', true)
            ->orderByDesc('is_home')
            ->orderBy('id')
            ->get()
            ->map(static fn (ShortPage $page): array => [
                'slug' => $page->is_home ? '' : $page->slug,
                'label' => $page->is_home ? 'Utama' : ucfirst($page->slug),
                'isHome' => $page->is_home,
            ])
            ->values()
            ->all();
    }
}
