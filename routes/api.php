<?php

use App\Http\Controllers\Api\V1\ShortApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/short')
    ->name('api.v1.short.')
    ->middleware(['short.api.key', 'throttle:120,1'])
    ->group(function (): void {
        Route::get('/home', [ShortApiController::class, 'home'])->name('home');
        Route::get('/pages', [ShortApiController::class, 'pages'])->name('pages.index');
        Route::get('/pages/{slug}', [ShortApiController::class, 'showPage'])->name('pages.show');
        Route::get('/products', [ShortApiController::class, 'products'])->name('products.index');
        Route::get('/products/{slug}', [ShortApiController::class, 'showProduct'])->name('products.show');

        Route::post('/orders', [ShortApiController::class, 'storeOrder'])
            ->middleware('throttle:30,1')
            ->name('orders.store');
        Route::post('/orders/{orderCode}/confirm', [ShortApiController::class, 'confirmOrder'])
            ->middleware('throttle:30,1')
            ->name('orders.confirm');
        Route::post('/newsletter', [ShortApiController::class, 'subscribeNewsletter'])
            ->middleware('throttle:30,1')
            ->name('newsletter.store');
    });
