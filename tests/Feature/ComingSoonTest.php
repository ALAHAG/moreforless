<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Deliberately does NOT use the SiteIsLive trait — this is the one suite that
 * exercises the holding page itself.
 */
class ComingSoonTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SiteContentSeeder::class);
    }

    public function test_it_is_on_by_default(): void
    {
        $this->assertTrue((bool) Setting::get('site.coming_soon'));
    }

    public function test_visitors_get_the_launch_page_at_the_home_url(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Opening soon')
            ->assertSee('Our new site is on its way')
            // Deliberately 200, not 503: this page is worth indexing before launch.
            ->assertDontSee('Something for Everyone');
    }

    public function test_every_other_public_page_folds_back_to_it(): void
    {
        \App\Models\Product::create([
            'category_id' => \App\Models\Category::where('slug', 'women')->value('id'),
            'name' => 'Test Jumper',
            'slug' => 'test-jumper',
        ]);

        foreach (['/women', '/men', '/kids', '/women/test-jumper'] as $url) {
            $this->get($url)->assertRedirect('/');
        }
    }

    public function test_a_url_that_never_existed_still_404s(): void
    {
        // Route model binding resolves before this middleware, so a missing
        // record is a genuine 404 rather than a redirect. That is correct — a
        // page that does not exist should not imply one is coming.
        $this->get('/women/no-such-product')->assertNotFound();
        $this->get('/no-such-category')->assertNotFound();
    }

    public function test_signed_in_staff_see_the_real_site(): void
    {
        // So the catalogue can be built and reviewed while the public waits.
        $this->actingAs(User::factory()->admin()->create())
            ->get('/')
            ->assertOk()
            ->assertSee('Something for Everyone')
            ->assertDontSee('Our new site is on its way');
    }

    public function test_staff_can_still_reach_category_pages(): void
    {
        $this->actingAs(User::factory()->editor()->create())
            ->get('/women')
            ->assertOk();
    }

    public function test_switching_it_off_puts_the_real_site_live(): void
    {
        Setting::put('site.coming_soon', false);

        $this->get('/')->assertOk()->assertSee('Something for Everyone');
        $this->get('/women')->assertOk();
    }

    // --------------------------------------------------------- auto launch

    public function test_the_countdown_alone_does_not_put_the_site_live(): void
    {
        // The whole point of auto_launch defaulting to false: time passing must
        // not publish a half-filled catalogue.
        Setting::put('site.launch_at', now()->subDay()->format('Y-m-d H:i'));

        $this->assertFalse((bool) Setting::get('site.auto_launch'));
        $this->assertTrue(site_is_held());

        $this->get('/')->assertOk()->assertSee('Our new site is on its way');
    }

    public function test_auto_launch_lifts_the_hold_once_the_moment_passes(): void
    {
        Setting::putMany([
            'site.auto_launch' => true,
            'site.launch_at' => now()->subMinute()->format('Y-m-d H:i'),
        ]);

        $this->assertFalse(site_is_held());

        $this->get('/')->assertOk()->assertSee('Something for Everyone');
        $this->get('/women')->assertOk();
    }

    public function test_auto_launch_holds_until_the_moment_arrives(): void
    {
        Setting::putMany([
            'site.auto_launch' => true,
            'site.launch_at' => now()->addDay()->format('Y-m-d H:i'),
        ]);

        $this->assertTrue(site_is_held());
        $this->get('/')->assertOk()->assertSee('Our new site is on its way');
    }

    public function test_auto_launch_with_no_date_keeps_the_hold(): void
    {
        // Nothing to expire against, so the safe reading is "still held".
        Setting::putMany([
            'site.auto_launch' => true,
            'site.launch_at' => null,
        ]);

        $this->assertTrue(site_is_held());
        $this->get('/')->assertOk()->assertSee('Our new site is on its way');
    }

    public function test_the_launch_is_set_to_the_end_of_the_month(): void
    {
        $this->assertSame('2026-08-31 23:59', Setting::get('site.launch_at'));
    }

    // ----------------------------------------------------------- countdown

    public function test_the_launch_date_is_read_in_the_business_timezone(): void
    {
        Setting::put('site.launch_at', '2026-08-31 09:00');

        $html = $this->get('/')->assertOk()->getContent();

        // The app runs in UTC and the shop is in Melbourne. 9am Melbourne in
        // August is UTC+10, so the emitted instant must carry that offset —
        // parsing as UTC would move launch by ten hours.
        $this->assertStringContainsString('2026-08-31T09:00:00+10:00', $html);
        $this->assertStringContainsString('Launching 31 August 2026', $html);
    }

    public function test_a_missing_launch_date_hides_the_countdown(): void
    {
        Setting::put('site.launch_at', null);

        $this->get('/')
            ->assertOk()
            ->assertSee('Our new site is on its way')
            ->assertDontSee('countdown(', escape: false);
    }

    public function test_a_malformed_launch_date_does_not_break_the_page(): void
    {
        Setting::put('site.launch_at', 'not a date at all');

        $this->get('/')
            ->assertOk()
            ->assertSee('Our new site is on its way')
            ->assertDontSee('countdown(', escape: false);
    }

    // ------------------------------------------------------------- content

    public function test_it_shows_how_to_reach_the_business(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Laverton Market, Shed 2/14 Leakes Rd, Laverton North VIC 3026')
            ->assertSee('moreforless.au@gmail.com')
            ->assertSee('+61 494 787 141');
    }

    public function test_it_carries_no_navigation(): void
    {
        // Every nav link would lead to a page that redirects straight back.
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('aria-label="Main"', $html);
        $this->assertStringNotContainsString('aria-label="Footer"', $html);
    }

    public function test_the_whatsapp_button_still_shows(): void
    {
        $this->get('/')->assertOk()->assertSee('wa.me/61494787141', escape: false);
    }

    // ----------------------------------------------------------------- seo

    public function test_the_sitemap_narrows_to_the_home_page(): void
    {
        $body = $this->get('/sitemap.xml')->assertOk()->getContent();

        // Listing URLs that redirect would only invite crawlers to index them.
        $this->assertSame(1, substr_count($body, '<loc>'));
    }

    public function test_the_sitemap_returns_to_full_size_once_live(): void
    {
        Setting::put('site.coming_soon', false);

        $body = $this->get('/sitemap.xml')->assertOk()->getContent();

        $this->assertGreaterThan(1, substr_count($body, '<loc>'));
    }

    public function test_robots_is_still_reachable_while_held(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Sitemap:');
    }
}
