<?php

use App\Models\HeroSlide;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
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

if (! function_exists('media_disk')) {
    /** The configured media disk — "public" locally, "s3" on ephemeral hosts. */
    function media_disk(): \Illuminate\Contracts\Filesystem\Filesystem
    {
        return Storage::disk(config('site.media_disk'));
    }
}

if (! function_exists('image_dimensions')) {
    /**
     * [width, height] for a stored image, or null.
     *
     * Reads the bytes rather than assuming a local filesystem path: remote
     * disks such as S3 have no real path, so getimagesize() cannot be used.
     * Cached forever, so each object is fetched at most once.
     *
     * @return array{0: int, 1: int}|null
     */
    function image_dimensions(?string $path): ?array
    {
        if (blank($path)) {
            return null;
        }

        $dimensions = Cache::rememberForever('media.size.'.md5($path), function () use ($path) {
            $disk = media_disk();

            if (! $disk->exists($path)) {
                return [];
            }

            $size = @getimagesizefromstring((string) $disk->get($path));

            return $size ? [(int) $size[0], (int) $size[1]] : [];
        });

        return $dimensions ?: null;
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

        return $path ? media_disk()->url($path) : null;
    }
}
