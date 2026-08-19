<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

// Product pages sit under their category: /women/ribbed-knit-jumper.
// Registered before the single-segment category route so neither shadows the
// other; the two patterns differ in segment count, so ordering is belt and
// braces rather than strictly required.
Route::get('/{category:slug}/{product:slug}', [ProductController::class, 'show'])
    ->where('category', '(?!admin|livewire|storage|up|trade)[a-z0-9-]+')
    ->where('product', '[a-z0-9-]+')
    ->name('product');

// Category pages live at the root (/women, /men, /kids). Registered last, and
// the lookahead keeps it from swallowing Filament's and Livewire's own paths.
Route::get('/{category:slug}', [PageController::class, 'category'])
    ->where('category', '(?!admin|livewire|storage|up|trade)[a-z0-9-]+')
    ->name('category');
