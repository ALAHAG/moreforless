<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use RuntimeException;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // A production site on SQLite means DB_CONNECTION never reached the
        // app — either it is unset, or config was cached before the
        // environment was injected. Laravel's default is sqlite, so this
        // fails silently as "database file does not exist" on the first query.
        // Fail loudly at boot instead.
        // Console is exempt: blocking artisan would stop you running migrate or
        // site:doctor to diagnose and fix the very problem being reported.
        if (! app()->runningInConsole() && app()->isProduction() && config('database.default') === 'sqlite') {
            throw new RuntimeException(
                'Refusing to boot: DB_CONNECTION resolves to "sqlite" in production. '
                .'Set DB_CONNECTION=mysql (and DB_DATABASE) in the environment, then '
                .'redeploy so the config cache is rebuilt.'
            );
        }

        // Nav is derived from the categories table so adding one never means
        // editing a menu by hand. Scoped to the site chrome so Filament's
        // views are untouched.
        View::composer(
            ['components.site.header', 'components.site.footer'],
            function ($view) {
                $categories = Category::inMenu()->ordered()->get([
                    'slug', 'name', 'menu_colour', 'menu_highlight',
                ]);

                $view->with('navLinks', [
                    ['label' => 'Home', 'href' => route('home')],
                    ...$categories->map(fn (Category $category) => [
                        'label' => $category->name,
                        'href' => route('category', $category->slug),
                        // Null unless the category has been given an accent.
                        'style' => $category->menuStyle(),
                        'text_style' => $category->menuTextStyle(),
                        'highlight' => (bool) $category->menu_highlight && $category->menuStyle() !== null,
                    ])->all(),
                    ['label' => 'About', 'href' => route('home').'#about'],
                    ['label' => 'Contact', 'href' => route('home').'#contact'],
                ]);
            }
        );
    }
}
