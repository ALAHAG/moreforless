<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\ComingSoon;
use Illuminate\Support\Facades\Route;

// robots.txt and sitemap.xml stay outside the launch gate: crawlers should
// still be able to read them, and the sitemap narrows itself to the home page
// while coming-soon mode is on.
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::middleware(ComingSoon::class)->group(function () {
    Route::get('/', [PageController::class, 'home'])->name('home');

    Route::post('/contact', [ContactController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('contact.store');

    // Product pages sit under their category: /women/ribbed-knit-jumper.
    // The lookahead keeps these from swallowing Filament's and Livewire's paths.
    Route::get('/{category:slug}/{product:slug}', [ProductController::class, 'show'])
        ->where('category', '(?!admin|livewire|storage|up|trade)[a-z0-9-]+')
        ->where('product', '[a-z0-9-]+')
        ->name('product');

    // Category pages live at the root (/women, /men, /kids), registered last.
    Route::get('/{category:slug}', [PageController::class, 'category'])
        ->where('category', '(?!admin|livewire|storage|up|trade)[a-z0-9-]+')
        ->name('category');
});
