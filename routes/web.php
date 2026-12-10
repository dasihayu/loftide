<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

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

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
