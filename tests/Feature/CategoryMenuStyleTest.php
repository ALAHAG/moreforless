<?php

namespace Tests\Feature;

use App\Models\Category;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SiteIsLive;
use Tests\TestCase;

class CategoryMenuStyleTest extends TestCase
{
    use RefreshDatabase, SiteIsLive;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SiteContentSeeder::class);
        $this->siteIsLive();
    }

    private function sale(array $attributes = []): Category
    {
        return Category::create(array_merge([
            'slug' => 'sale',
            'name' => 'Sale',
            'show_in_menu' => true,
            'sort_order' => 9,
        ], $attributes));
    }

    public function test_a_category_without_a_colour_is_styled_normally(): void
    {
        $category = $this->sale();

        $this->assertNull($category->menuStyle());
        $this->assertNull($category->menuTextStyle());

        $this->get('/')->assertOk()->assertDontSee('style="color:', escape: false);
    }

    public function test_a_colour_alone_recolours_the_text(): void
    {
        $category = $this->sale(['menu_colour' => '#e11d48']);

        $this->assertSame('color: #e11d48;', $category->menuStyle());

        $this->get('/')->assertOk()->assertSee('color: #e11d48;', escape: false);
    }

    public function test_highlighting_fills_the_pill_and_picks_white_text_on_a_dark_colour(): void
    {
        $category = $this->sale(['menu_colour' => '#e11d48', 'menu_highlight' => true]);

        $this->assertSame('background-color: #e11d48; color: #ffffff;', $category->menuStyle());
    }

    public function test_it_picks_dark_text_on_a_light_colour(): void
    {
        // Without this an admin could choose pale yellow and make the label
        // invisible against it.
        $category = $this->sale(['menu_colour' => '#fde047', 'menu_highlight' => true]);

        $this->assertSame('background-color: #fde047; color: #1b1c1f;', $category->menuStyle());
    }

    public function test_short_hex_is_accepted(): void
    {
        $category = $this->sale(['menu_colour' => '#fff', 'menu_highlight' => true]);

        $this->assertSame('background-color: #fff; color: #1b1c1f;', $category->menuStyle());
    }

    public function test_anything_that_is_not_a_hex_colour_is_ignored(): void
    {
        // The value lands in a style attribute, so it must never be trusted.
        foreach (['red', 'rgb(1,2,3)', 'expression(alert(1))', '#12345', 'url(x)', ''] as $bad) {
            $category = $this->sale(['slug' => 'sale-'.md5($bad), 'menu_colour' => $bad]);

            $this->assertNull($category->menuStyle(), "Accepted a bad colour: [{$bad}]");
        }
    }

    public function test_an_injection_attempt_never_reaches_the_page(): void
    {
        $this->sale(['menu_colour' => '#fff;} body { display:none } .x {']);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('display:none', escape: false);
    }

    public function test_the_footer_takes_the_colour_but_not_the_pill(): void
    {
        $this->sale(['menu_colour' => '#e11d48', 'menu_highlight' => true]);

        $html = $this->get('/')->assertOk()->getContent();

        // Header pill…
        $this->assertStringContainsString('background-color: #e11d48;', $html);
        // …and a plain coloured footer link alongside it.
        $this->assertStringContainsString('style="color: #e11d48;"', $html);
    }

    public function test_the_accent_only_applies_to_categories_in_the_menu(): void
    {
        $this->sale(['menu_colour' => '#e11d48', 'show_in_menu' => false]);

        $this->get('/')->assertOk()->assertDontSee('#e11d48', escape: false);
    }
}
