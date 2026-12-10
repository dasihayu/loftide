<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PublicSiteController;
use App\Http\Controllers\SiteSettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/projects', [PublicSiteController::class, 'projects'])->name('public.projects.index');
Route::get('/projects/{project:slug}', [PublicSiteController::class, 'showProject'])->name('public.projects.show');
Route::get('/blog', [PublicSiteController::class, 'blog'])->name('public.blog.index');
Route::get('/blog/{post:slug}', [PublicSiteController::class, 'showPost'])->name('public.blog.show');
Route::post('/inquiries', [PublicSiteController::class, 'storeInquiry'])
    ->middleware('throttle:5,1')
    ->name('public.inquiries.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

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

    Route::prefix('dashboard/inbox')->name('inquiries.')->group(function () {
        Route::get('/', [InquiryController::class, 'index'])->name('index');
        Route::get('/{inquiry}', [InquiryController::class, 'show'])->name('show');
        Route::post('/{inquiry}/reply', [InquiryController::class, 'reply'])->name('reply');
        Route::patch('/{inquiry}/status', [InquiryController::class, 'updateStatus'])->name('status');
        Route::delete('/{inquiry}', [InquiryController::class, 'destroy'])->name('destroy');
    });

    Route::get('dashboard/settings', [SiteSettingController::class, 'edit'])->name('settings.edit');
    Route::put('dashboard/settings', [SiteSettingController::class, 'update'])->name('settings.update');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
