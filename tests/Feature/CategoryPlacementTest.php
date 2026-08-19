<?php

namespace Tests\Feature;

use App\Models\Category;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SiteIsLive;
use Tests\TestCase;

class CategoryPlacementTest extends TestCase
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
            'card_description' => 'End of season markdowns.',
            'sort_order' => 9,
        ], $attributes));
    }

    public function test_a_new_category_gets_its_own_page(): void
    {
        $this->sale();

        // A category always has a page; the flags only control where it is
        // linked from.
        $this->get('/sale')->assertOk()->assertSee('Sale');
    }

    public function test_it_can_appear_in_the_menu_only(): void
    {
        $this->sale(['show_in_menu' => true, 'show_on_home' => false, 'show_as_feature' => false]);

        $html = $this->get('/')->assertOk()->getContent();

        // Linked from the nav, but no card and no feature block.
        $this->assertStringContainsString('/sale', $html);
        $this->assertStringNotContainsString('End of season markdowns.', $html);
    }

    public function test_it_can_appear_on_the_home_page_only(): void
    {
        $this->sale(['show_in_menu' => false, 'show_on_home' => true, 'show_as_feature' => false]);

        $html = $this->get('/')->assertOk()->getContent();

        // The card is present…
        $this->assertStringContainsString('End of season markdowns.', $html);
        // …but it is not in the header or footer navigation.
        $this->assertSame(
            0,
            substr_count($html, 'class="text-sm font-medium text-muted-foreground transition-colors hover:text-primary">
                    Sale')
        );
    }

    public function test_it_can_appear_in_both(): void
    {
        $this->sale(['show_in_menu' => true, 'show_on_home' => true]);

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('/sale', $html);
        $this->assertStringContainsString('End of season markdowns.', $html);
    }

    public function test_it_can_appear_in_neither_and_still_have_a_page(): void
    {
        $this->sale(['show_in_menu' => false, 'show_on_home' => false, 'show_as_feature' => false]);

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('End of season markdowns.', $html);

        // Still reachable directly — useful for a campaign you link to yourself.
        $this->get('/sale')->assertOk();
    }

    public function test_the_feature_block_is_separate_from_the_home_card(): void
    {
        $this->sale([
            'show_on_home' => true,
            'show_as_feature' => false,
            'intro' => 'A distinctive intro line for the feature block.',
        ]);

        $html = $this->get('/')->assertOk()->getContent();

        // Card yes, full-width block no — otherwise every new category would
        // add another large section to the home page.
        $this->assertStringContainsString('End of season markdowns.', $html);
        $this->assertStringNotContainsString('A distinctive intro line for the feature block.', $html);
    }

    public function test_the_range_grid_disappears_when_no_category_opts_in(): void
    {
        Category::query()->update(['show_on_home' => false]);

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('id="categories"', $html);
    }

    public function test_optional_copy_falls_back_to_the_category_name(): void
    {
        // A category can be created with almost nothing and still render.
        $bare = Category::create(['slug' => 'holiday', 'name' => 'Holiday']);

        $this->assertSame('Holiday', $bare->headingText());
        $this->assertSame('Holiday', $bare->eyebrowText());

        $this->get('/holiday')->assertOk()->assertSee('Holiday');
    }

    public function test_the_three_seeded_categories_keep_every_placement(): void
    {
        foreach (['women', 'men', 'kids'] as $slug) {
            $category = Category::where('slug', $slug)->firstOrFail();

            $this->assertTrue($category->show_in_menu, $slug);
            $this->assertTrue($category->show_on_home, $slug);
            $this->assertTrue($category->show_as_feature, $slug);
        }
    }
}
