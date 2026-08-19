<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ComingSoon
{
    /**
     * Holds the public site behind a launch page.
     *
     * A setting rather than renamed view files: going live is then a switch in
     * the admin, not a code change and a deploy. Signed-in staff bypass it, so
     * the real site can be built and reviewed while the public sees the
     * holding page.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! setting('site.coming_soon', false)) {
            return $next($request);
        }

        // Any authenticated user is staff — there are no public accounts.
        if (auth()->check()) {
            return $next($request);
        }

        // The home page becomes the launch page. Deliberately a 200, not a 503:
        // it carries the business name, address and socials, and is worth
        // indexing in its own right before launch.
        if ($request->routeIs('home')) {
            return response()->view('pages.coming-soon');
        }

        // Everything else folds back to it, so half-finished category and
        // product pages are never reachable or indexable.
        return redirect()->route('home');
    }
}
