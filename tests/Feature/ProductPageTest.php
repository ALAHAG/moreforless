<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SiteIsLive;
use Tests\TestCase;

class ProductPageTest extends TestCase
{
    use RefreshDatabase, SiteIsLive;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SiteContentSeeder::class);
        $this->siteIsLive();
        $this->category = Category::where('slug', 'women')->firstOrFail();
    }

    private function product(array $attributes = []): Product
    {
        return Product::create(array_merge([
            'category_id' => $this->category->id,
            'name' => 'Test Jumper',
            'slug' => 'test-jumper',
            'price' => 40.00,
            'description' => 'A jumper for testing.',
            'is_published' => true,
        ], $attributes));
    }

    // -------------------------------------------------------------- routing

    public function test_a_product_page_renders(): void
    {
        $product = $this->product();

        $this->get("/women/{$product->slug}")
            ->assertOk()
            ->assertSee('Test Jumper')
            ->assertSee('A jumper for testing.');
    }

    public function test_a_product_is_not_reachable_under_another_category(): void
    {
        $this->product();

        // Both slugs resolve independently, so without an explicit check this
        // would return 200 and duplicate the page on every category URL.
        $this->get('/men/test-jumper')->assertNotFound();
    }

    public function test_an_unpublished_product_is_not_reachable(): void
    {
        $this->product(['is_published' => false]);

        $this->get('/women/test-jumper')->assertNotFound();
    }

    public function test_the_page_has_exactly_one_h1(): void
    {
        $this->product();

        $html = $this->get('/women/test-jumper')->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, '<h1'));
    }

    // ------------------------------------------------------------- variants

    public function test_variants_render_as_size_and_colour_pickers(): void
    {
        $product = $this->product();

        foreach ([['S', 'Navy'], ['M', 'Navy'], ['S', 'Black']] as [$size, $colour]) {
            ProductVariant::create([
                'product_id' => $product->id,
                'size' => $size,
                'colour' => $colour,
            ]);
        }

        $html = $this->get('/women/test-jumper')->assertOk()->getContent();

        $this->assertStringContainsString("selectSize('S')", $html);
        $this->assertStringContainsString("selectSize('M')", $html);
        $this->assertStringContainsString("selectColour('Navy')", $html);
        $this->assertStringContainsString("selectColour('Black')", $html);
    }

    public function test_unavailable_variants_are_excluded(): void
    {
        $product = $this->product();

        ProductVariant::create(['product_id' => $product->id, 'size' => 'S', 'is_available' => true]);
        ProductVariant::create(['product_id' => $product->id, 'size' => 'XXL', 'is_available' => false]);

        $html = $this->get('/women/test-jumper')->assertOk()->getContent();

        $this->assertStringContainsString("selectSize('S')", $html);
        $this->assertStringNotContainsString("selectSize('XXL')", $html);
    }

    public function test_variant_prices_fall_back_to_the_product_price(): void
    {
        $product = $this->product(['price' => 40.00]);

        $plain = ProductVariant::create(['product_id' => $product->id, 'size' => 'S']);
        $dearer = ProductVariant::create(['product_id' => $product->id, 'size' => 'M', 'retail_price' => 45.00]);

        $this->assertSame(40.0, $plain->retailPrice());
        $this->assertSame(45.0, $dearer->retailPrice());
    }

    public function test_a_price_range_is_shown_when_variants_differ(): void
    {
        $product = $this->product(['price' => 40.00]);

        ProductVariant::create(['product_id' => $product->id, 'size' => 'S', 'retail_price' => 40.00]);
        ProductVariant::create(['product_id' => $product->id, 'size' => 'M', 'retail_price' => 55.00]);

        $this->assertTrue($product->fresh()->hasPriceRange());

        $this->get('/women')->assertOk()->assertSee('from $40.00');
    }

    public function test_no_price_range_when_every_variant_costs_the_same(): void
    {
        $product = $this->product(['price' => 40.00]);

        ProductVariant::create(['product_id' => $product->id, 'size' => 'S']);
        ProductVariant::create(['product_id' => $product->id, 'size' => 'M']);

        $this->assertFalse($product->fresh()->hasPriceRange());
        $this->get('/women')->assertOk()->assertDontSee('from $');
    }

    // ------------------------------------------------------------ discounts

    public function test_a_discount_badge_shows_when_the_was_price_is_higher(): void
    {
        $this->product(['price' => 30.00, 'compare_at_price' => 40.00]);

        $this->get('/women/test-jumper')
            ->assertOk()
            ->assertSee('-25%')
            ->assertSee('$40.00');
    }

    public function test_no_discount_when_the_was_price_is_not_higher(): void
    {
        // Equal, and lower, are both "not a discount" — showing one would lie.
        foreach ([40.00, 35.00] as $compareAt) {
            $product = $this->product([
                'slug' => 'test-'.$compareAt,
                'price' => 40.00,
                'compare_at_price' => $compareAt,
            ]);

            $this->assertFalse($product->hasDiscount());
            $this->assertNull($product->discountBadge());
        }
    }

    public function test_the_badge_format_setting_is_respected(): void
    {
        $product = $this->product(['price' => 30.00, 'compare_at_price' => 40.00]);

        Setting::put('shop.discount_badge_format', 'percent');
        $this->assertSame('-25%', $product->fresh()->discountBadge());

        Setting::put('shop.discount_badge_format', 'amount');
        $this->assertSame('Save $10.00', $product->fresh()->discountBadge());

        Setting::put('shop.discount_badge_format', 'both');
        $this->assertStringContainsString('-25%', $product->fresh()->discountBadge());
        $this->assertStringContainsString('Save $10.00', $product->fresh()->discountBadge());
    }

    public function test_the_struck_through_price_can_be_turned_off(): void
    {
        $this->product(['price' => 30.00, 'compare_at_price' => 40.00]);

        Setting::put('shop.show_compare_at_price', false);

        $this->get('/women/test-jumper')
            ->assertOk()
            // The badge stays; only the struck-through original is suppressed.
            ->assertSee('-25%')
            ->assertDontSee('line-through', escape: false);
    }

    // ----------------------------------------------------------------- card

    public function test_the_card_links_to_the_product_and_offers_a_details_button(): void
    {
        $this->product();

        $html = $this->get('/women')->assertOk()->getContent();

        $this->assertStringContainsString('/women/test-jumper', $html);
        $this->assertStringContainsString('View details', $html);
        // Visible on touch, hover-revealed only on fine-pointer devices.
        $this->assertStringContainsString('hover-reveal', $html);
    }
}
