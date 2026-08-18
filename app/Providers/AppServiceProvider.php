<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Nav is derived from the categories table so adding one never means
        // editing a menu by hand. Scoped to the site chrome so Filament's
        // views are untouched.
        View::composer(
            ['components.site.header', 'components.site.footer'],
            function ($view) {
                $categories = Category::ordered()->get(['slug', 'name']);

                $view->with('navLinks', [
                    ['label' => 'Home', 'href' => route('home')],
                    ...$categories->map(fn (Category $category) => [
                        'label' => $category->name,
                        'href' => route('category', $category->slug),
                    ])->all(),
                    ['label' => 'About', 'href' => route('home').'#about'],
                    ['label' => 'Contact', 'href' => route('home').'#contact'],
                ]);
            }
        );
    }
}
