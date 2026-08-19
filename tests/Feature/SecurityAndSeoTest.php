<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\Product;
use App\Models\Setting;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\Concerns\SiteIsLive;
use Tests\TestCase;

class SecurityAndSeoTest extends TestCase
{
    use RefreshDatabase, SiteIsLive;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SiteContentSeeder::class);
        $this->siteIsLive();
    }

    // ---------------------------------------------------------------- security

    public function test_security_headers_are_present(): void
    {
        $response = $this->get('/');

        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('Content-Security-Policy', "frame-ancestors 'none'");
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_security_headers_also_cover_the_admin_panel(): void
    {
        $this->get('/admin/login')->assertHeader('X-Frame-Options', 'DENY');
    }

    public function test_models_reject_unfillable_attributes(): void
    {
        $category = Category::where('slug', 'women')->first();

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Test Item',
            'slug' => 'test-item',
            'id' => 999999,
        ]);

        $this->assertNotSame(999999, $product->id);
    }

    public function test_seeding_in_production_without_an_admin_password_is_refused(): void
    {
        $this->app->detectEnvironment(fn () => 'production');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Refusing to seed');

        // Called directly rather than via $this->seed(): the db:seed command
        // interposes its own production confirmation prompt.
        $this->app->make(DatabaseSeeder::class)->run();
    }

    // --------------------------------------------------------------------- seo

    public function test_home_page_has_exactly_one_h1(): void
    {
        HeroSlide::create([
            'image_path' => 'slides/a.jpg',
            'image_mobile_path' => 'slides/a-mobile.jpg',
            'alt' => 'A',
            'headline' => 'Slide One',
            'is_published' => true,
        ]);

        HeroSlide::create([
            'image_path' => 'slides/b.jpg',
            'alt' => 'B',
            'headline' => 'Slide Two',
            'is_published' => true,
        ]);

        $html = $this->get('/')->assertOk()->getContent();

        // Both sliders plus the fallback block render at once, separated only
        // by CSS — the h1 must not live on a slide.
        $this->assertSame(1, substr_count($html, '<h1'));
    }

    public function test_category_page_has_exactly_one_h1(): void
    {
        $html = $this->get('/women')->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, '<h1'));
    }

    public function test_home_page_advertises_a_social_image(): void
    {
        HeroSlide::create([
            'image_path' => 'slides/banner.jpg',
            'alt' => 'Banner',
            'is_published' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('property="og:image"', escape: false)
            ->assertSee('name="twitter:card" content="summary_large_image"', escape: false);
    }

    public function test_twitter_card_downgrades_when_no_image_is_available(): void
    {
        // Remove every image source the layout falls back through.
        HeroSlide::query()->delete();
        Setting::put("site.logo", null);
        $this->get('/')
            ->assertOk()
            ->assertSee('name="twitter:card" content="summary"', escape: false)
            ->assertDontSee('property="og:image"', escape: false);
    }

    public function test_canonical_uses_the_configured_app_url_not_the_request_host(): void
    {
        config(['app.url' => 'https://moreforless.com.au']);

        $this->get('/women')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="https://moreforless.com.au/women">', escape: false);
    }

    public function test_sitemap_lists_every_public_url(): void
    {
        config(['app.url' => 'https://moreforless.com.au']);

        $response = $this->get('/sitemap.xml')->assertOk();

        $response->assertHeader('Content-Type', 'application/xml');
        $response->assertSee('https://moreforless.com.au/', escape: false);

        foreach (['women', 'men', 'kids'] as $slug) {
            $response->assertSee("https://moreforless.com.au/$slug", escape: false);
        }
    }

    public function test_robots_disallows_admin_and_points_at_an_absolute_sitemap(): void
    {
        config(['app.url' => 'https://moreforless.com.au']);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap: https://moreforless.com.au/sitemap.xml');
    }

    public function test_category_page_emits_breadcrumb_structured_data(): void
    {
        $this->get('/kids')
            ->assertOk()
            ->assertSee('BreadcrumbList', escape: false)
            ->assertSee('ItemList', escape: false);
    }

    public function test_structured_data_cannot_break_out_of_the_script_tag(): void
    {
        // Settings are admin-editable, so a stored payload must stay inert.
        \App\Models\Setting::put('site.name', '</script><script>alert(1)</script>');

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('</script><script>alert(1)', $html);
        $this->assertStringContainsString('<', $html);
    }
}
