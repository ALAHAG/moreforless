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

if (! function_exists('launch_at')) {
    /**
     * The launch moment, read in the business timezone.
     *
     * The admin types a local time and the app runs in UTC, so parsing without
     * the zone would shift launch by ten hours. A blank or malformed value
     * returns null rather than throwing — the countdown simply hides.
     */
    function launch_at(): ?\Illuminate\Support\Carbon
    {
        $raw = Setting::get('site.launch_at');

        if (blank($raw)) {
            return null;
        }

        try {
            return \Illuminate\Support\Carbon::parse($raw, config('site.timezone'));
        } catch (\Throwable) {
            return null;
        }
    }
}

if (! function_exists('site_is_held')) {
    /**
     * Whether the public site is currently behind the launch page.
     *
     * Two separate switches on purpose:
     *   - site.coming_soon  holds the site
     *   - site.auto_launch  lets the hold expire on its own at launch_at
     *
     * Auto-launch is off by default, so a countdown reaching zero never puts a
     * half-filled catalogue live without someone deciding to.
     */
    function site_is_held(): bool
    {
        if (! Setting::get('site.coming_soon', false)) {
            return false;
        }

        if (! Setting::get('site.auto_launch', false)) {
            return true;
        }

        $launch = launch_at();

        // No usable date means nothing to expire against, so the hold stands.
        return $launch === null || $launch->isFuture();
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
