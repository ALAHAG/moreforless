<?php

use App\Models\HeroSlide;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

if (! function_exists('setting')) {
    /**
     * Read a site setting by dot key, e.g. setting('contact.email').
     * Values are cached until an admin writes one.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('canonical_url')) {
    /**
     * Canonical URL built from APP_URL rather than the request host, so the
     * site cannot self-canonicalise to whatever hostname it was reached on.
     * Query strings are dropped deliberately.
     */
    function canonical_url(): string
    {
        $path = rtrim(request()->getPathInfo(), '/');

        return rtrim(config('app.url'), '/').($path === '' ? '/' : $path);
    }
}

if (! function_exists('social_image_url')) {
    /**
     * Image for og:image / twitter:image, in order of preference:
     * an explicitly set one, then the first published slide, then the logo.
     */
    function social_image_url(): ?string
    {
        $path = setting('seo.og_image')
            ?: HeroSlide::published()->ordered()->value('image_path')
            ?: setting('site.logo');

        return $path ? Storage::disk('public')->url($path) : null;
    }
}
