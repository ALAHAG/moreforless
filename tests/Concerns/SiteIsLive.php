<?php

namespace Tests\Concerns;

use App\Models\Setting;

trait SiteIsLive
{
    /**
     * Turns the launch holding page off for a test.
     *
     * Coming-soon mode ships on by default, so without this every assertion
     * about the live site would be made against the holding page. Tests of the
     * live site opt out explicitly; the holding page has its own tests.
     */
    protected function siteIsLive(): void
    {
        Setting::put('site.coming_soon', false);
    }
}
