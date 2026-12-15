<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PublicOrderController;
use App\Http\Controllers\PublicSiteController;
use App\Http\Controllers\PublicSupportController;
use App\Http\Controllers\ShortPageController;
use App\Http\Controllers\ShortProductController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SiteSettingController;
use App\Http\Controllers\SupportDeskController;
use App\Http\Controllers\SupportReportController;
use App\Http\Middleware\EnsureContactFormEnabled;
use App\Http\Middleware\EnsureLiveSupportEnabled;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/projects', [PublicSiteController::class, 'projects'])->name('public.projects.index');
Route::get('/projects/{project:slug}', [PublicSiteController::class, 'showProject'])->name('public.projects.show');
Route::get('/blog', [PublicSiteController::class, 'blog'])->name('public.blog.index');
Route::get('/blog/{post:slug}', [PublicSiteController::class, 'showPost'])->name('public.blog.show');
Route::get('/layanan', [PublicSiteController::class, 'services'])->name('public.services.index');
Route::get('/layanan/{package}', [PublicSiteController::class, 'showServicePackage'])->name('public.services.show');
Route::post('/inquiries', [PublicSiteController::class, 'storeInquiry'])
    ->middleware([EnsureContactFormEnabled::class, 'throttle:5,1'])
    ->name('public.inquiries.store');

Route::get('/pesanan', [PublicOrderController::class, 'create'])->name('public.orders.create');
Route::post('/pesanan', [PublicOrderController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('public.orders.store');
Route::get('/pesanan/{order:public_token}', [PublicOrderController::class, 'show'])->name('public.orders.show');

Route::prefix('support')->name('support.')->middleware(EnsureLiveSupportEnabled::class)->group(function () {
    Route::get('/', [PublicSupportController::class, 'index'])->name('index');
    Route::post('/tickets', [PublicSupportController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('store');
    Route::get('/chat/{ticket:public_token}', [PublicSupportController::class, 'show'])->name('show');
    Route::get('/chat/{ticket:public_token}/messages', [PublicSupportController::class, 'messages'])->name('messages');
    Route::post('/chat/{ticket:public_token}/messages', [PublicSupportController::class, 'sendMessage'])
        ->middleware('throttle:40,1')
        ->name('messages.store');
    Route::get('/chat/{ticket:public_token}/attachments/{message}', [PublicSupportController::class, 'attachment'])
        ->name('attachments.show');
    Route::post('/chat/{ticket:public_token}/rating', [PublicSupportController::class, 'storeRating'])
        ->middleware('throttle:10,1')
        ->name('rating.store');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::middleware('admin')->group(function () {
        Route::resource('dashboard/projects', ProjectController::class)
            ->except(['show'])
            ->names('projects');
        Route::patch('dashboard/projects/{project}/toggle-featured', [ProjectController::class, 'toggleFeatured'])
            ->name('projects.toggle-featured');

        Route::resource('dashboard/blog', PostController::class)
            ->parameters(['blog' => 'post'])
            ->except(['show'])
            ->names('posts');
        Route::patch('dashboard/blog/{post}/publish', [PostController::class, 'publish'])
            ->name('posts.publish');

        Route::resource('dashboard/faqs', FaqController::class)
            ->except(['show'])
            ->names('faqs');
        Route::patch('dashboard/faqs/{faq}/toggle-active', [FaqController::class, 'toggleActive'])
            ->name('faqs.toggle-active');

        Route::prefix('dashboard/short')->name('short.')->group(function () {
            Route::get('/', [ShortPageController::class, 'index'])->name('index');
            Route::post('/pages', [ShortPageController::class, 'store'])->name('pages.store');
            Route::put('/pages/{shortPage}', [ShortPageController::class, 'update'])->name('pages.update');
            Route::delete('/pages/{shortPage}', [ShortPageController::class, 'destroy'])->name('pages.destroy');
            Route::post('/upload', [ShortPageController::class, 'uploadMedia'])->name('upload');

            Route::post('/products', [ShortProductController::class, 'store'])->name('products.store');
            Route::put('/products/{shortProduct}', [ShortProductController::class, 'update'])->name('products.update');
            Route::delete('/products/{shortProduct}', [ShortProductController::class, 'destroy'])->name('products.destroy');
        });

        Route::prefix('dashboard/inbox')->name('inquiries.')->group(function () {
            Route::get('/', [InquiryController::class, 'index'])->name('index');
            Route::get('/{inquiry}', [InquiryController::class, 'show'])->name('show');
            Route::post('/{inquiry}/reply', [InquiryController::class, 'reply'])->name('reply');
            Route::patch('/{inquiry}/status', [InquiryController::class, 'updateStatus'])->name('status');
            Route::delete('/{inquiry}', [InquiryController::class, 'destroy'])->name('destroy');
        });

        Route::get('dashboard/settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('dashboard/settings', [SiteSettingController::class, 'update'])->name('settings.update');
    });

    Route::prefix('dashboard/orders')->name('orders.')->group(function () {
        Route::get('/export', [OrderController::class, 'exportCsv'])->name('export');
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/{order}/attachments/{attachment}', [OrderController::class, 'attachment'])->name('attachment');
        Route::patch('/{order}/status', [OrderController::class, 'updateStatus'])->name('status');
        Route::patch('/{order}/note', [OrderController::class, 'updateNote'])->name('note');
        Route::post('/{order}/ticket', [OrderController::class, 'createTicket'])->name('ticket');
        Route::get('/{order}', [OrderController::class, 'show'])->name('show');
    });

    Route::prefix('dashboard/support')->name('dashboard.support.')->group(function () {
        Route::get('/', [SupportDeskController::class, 'index'])->name('index');
        Route::get('/queue', [SupportDeskController::class, 'queue'])->name('queue');
        Route::patch('/availability', [SupportDeskController::class, 'toggleAvailability'])->name('availability');
        Route::get('/reports', [SupportReportController::class, 'index'])->name('reports');
        Route::get('/reports/export', [SupportReportController::class, 'exportCsv'])->name('reports.export');
        Route::post('/agents', [SupportReportController::class, 'storeAgent'])
            ->middleware('admin')
            ->name('agents.store');
        Route::get('/{ticket}', [SupportDeskController::class, 'show'])->name('show');
        Route::get('/{ticket}/messages', [SupportDeskController::class, 'messages'])->name('messages');
        Route::post('/{ticket}/messages', [SupportDeskController::class, 'sendMessage'])->name('messages.store');
        Route::get('/{ticket}/attachments/{message}', [SupportDeskController::class, 'attachment'])->name('attachments.show');
        Route::post('/{ticket}/claim', [SupportDeskController::class, 'claim'])->name('claim');
        Route::post('/{ticket}/resolve', [SupportDeskController::class, 'resolve'])->name('resolve');
        Route::post('/{ticket}/reopen', [SupportDeskController::class, 'reopen'])->name('reopen');
    });

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
