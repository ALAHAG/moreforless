<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

// Category pages live at the root (/women, /men, /kids). Registered last, and
// the lookahead keeps it from swallowing Filament's and Livewire's own paths.
Route::get('/{category:slug}', [PageController::class, 'category'])
    ->where('category', '(?!admin|livewire|storage|up)[a-z0-9-]+')
    ->name('category');
