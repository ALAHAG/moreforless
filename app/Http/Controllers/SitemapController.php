<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Served from a route rather than public/robots.txt because the Sitemap
     * directive must be an absolute URL, which only APP_URL knows.
     */
    public function robots(): Response
    {
        $base = rtrim(config('app.url'), '/');

        $body = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /livewire',
            '',
            'Sitemap: '.$base.'/sitemap.xml',
            '',
        ]);

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(): Response
    {
        $base = rtrim(config('app.url'), '/');

        $urls = [[
            'loc' => $base.'/',
            'lastmod' => Category::max('updated_at'),
            'priority' => '1.0',
        ]];

        // While the launch page is up, every other public URL redirects to the
        // home page — listing them would invite crawlers to index redirects.
        if (setting('site.coming_soon', false)) {
            return $this->render($urls);
        }

        foreach (Category::ordered()->get() as $category) {
            $urls[] = [
                'loc' => $base.'/'.$category->slug,
                // Reflects the newest of the category itself or its products.
                'lastmod' => max(
                    $category->updated_at,
                    $category->products()->max('updated_at') ?: $category->updated_at
                ),
                'priority' => '0.8',
            ];

            foreach ($category->publishedProducts()->get() as $product) {
                $urls[] = [
                    'loc' => $base.'/'.$category->slug.'/'.$product->slug,
                    'lastmod' => $product->updated_at,
                    'priority' => '0.6',
                ];
            }
        }

        return $this->render($urls);
    }

    /** @param  list<array{loc: string, lastmod: mixed, priority: string}>  $urls */
    private function render(array $urls): Response
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($urls as $url) {
            $xml .= '  <url>'."\n";
            $xml .= '    <loc>'.e($url['loc']).'</loc>'."\n";

            if ($url['lastmod']) {
                $xml .= '    <lastmod>'.\Carbon\Carbon::parse($url['lastmod'])->toAtomString().'</lastmod>'."\n";
            }

            $xml .= '    <changefreq>weekly</changefreq>'."\n";
            $xml .= '    <priority>'.$url['priority'].'</priority>'."\n";
            $xml .= '  </url>'."\n";
        }

        $xml .= '</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
