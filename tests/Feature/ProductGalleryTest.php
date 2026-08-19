<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SiteIsLive;
use Tests\TestCase;

class ProductGalleryTest extends TestCase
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
        $product = Product::create(array_merge([
            'category_id' => $this->category->id,
            'name' => 'Test Jumper',
            'slug' => 'test-jumper',
            'price' => 40.00,
            'image_path' => 'products/cover.jpg',
            'image_alt' => 'The cover shot',
            'is_published' => true,
        ], $attributes));

        foreach ([['S', 'Navy'], ['S', 'Black']] as [$size, $colour]) {
            ProductVariant::create([
                'product_id' => $product->id,
                'size' => $size,
                'colour' => $colour,
            ]);
        }

        return $product->fresh();
    }

    private function withGallery(): Product
    {
        return $this->product([
            'gallery' => [
                ['colour' => null, 'images' => ['products/shared.jpg']],
                ['colour' => 'Navy', 'images' => ['products/navy-1.jpg', 'products/navy-2.jpg']],
                ['colour' => 'Black', 'images' => ['products/black-1.jpg']],
            ],
        ]);
    }

    // --------------------------------------------------------------- model

    public function test_the_cover_is_always_the_first_image(): void
    {
        $images = $this->withGallery()->galleryImages();

        $this->assertStringContainsString('products/cover.jpg', $images[0]['src']);
        $this->assertNull($images[0]['colour'], 'The cover applies to every colour.');
        $this->assertSame('The cover shot', $images[0]['alt']);
    }

    public function test_every_gallery_image_is_returned_with_its_colour(): void
    {
        $images = $this->withGallery()->galleryImages();

        // Cover + 1 shared + 2 navy + 1 black.
        $this->assertCount(5, $images);
        $this->assertSame(
            [null, null, 'Navy', 'Navy', 'Black'],
            array_column($images, 'colour')
        );
    }

    public function test_alt_text_is_derived_from_the_product_and_colour(): void
    {
        $images = $this->withGallery()->galleryImages();

        $this->assertSame('Test Jumper, view 2', $images[1]['alt']);
        $this->assertSame('Test Jumper in Navy, view 3', $images[2]['alt']);
    }

    public function test_a_product_with_no_gallery_still_returns_its_cover(): void
    {
        $images = $this->product()->galleryImages();

        $this->assertCount(1, $images);
        $this->assertStringContainsString('products/cover.jpg', $images[0]['src']);
    }

    public function test_a_product_with_no_images_at_all_returns_nothing(): void
    {
        $images = $this->product(['image_path' => null, 'image_alt' => null])->galleryImages();

        $this->assertSame([], $images);
    }

    public function test_gallery_colours_lists_only_colours_with_photos(): void
    {
        $this->assertSame(['Navy', 'Black'], $this->withGallery()->galleryColours());
    }

    // ---------------------------------------------------- malformed input

    public function test_malformed_gallery_data_degrades_to_the_cover(): void
    {
        // gallery is admin-authored JSON; a bad shape must not 500 the page.
        foreach ([
            'not-an-array',
            ['no-images-key' => true],
            [['colour' => 'Navy']],
            [['colour' => 'Navy', 'images' => 'a-string-not-a-list']],
            [null],
        ] as $bad) {
            $product = $this->product(['slug' => 'bad-'.md5(serialize($bad)), 'gallery' => $bad]);

            $images = $product->galleryImages();

            $this->assertNotEmpty($images, 'The cover should survive malformed gallery data.');
            $this->assertStringContainsString('products/cover.jpg', $images[0]['src']);

            $this->get('/women/'.$product->slug)->assertOk();
        }
    }

    public function test_blank_image_paths_are_skipped(): void
    {
        $product = $this->product([
            'gallery' => [['colour' => null, 'images' => ['', '   ', 'products/real.jpg']]],
        ]);

        $images = $product->galleryImages();

        $this->assertCount(2, $images, 'Cover plus the one real image.');
        $this->assertStringContainsString('products/real.jpg', $images[1]['src']);
    }

    // ---------------------------------------------------------------- page

    public function test_the_page_passes_the_gallery_to_the_component(): void
    {
        $this->withGallery();

        $html = $this->get('/women/test-jumper')->assertOk()->getContent();

        $this->assertStringContainsString('productDetail(', $html);
        foreach (['cover.jpg', 'shared.jpg', 'navy-1.jpg', 'navy-2.jpg', 'black-1.jpg'] as $file) {
            $this->assertStringContainsString($file, $html, "Missing {$file}");
        }
    }

    public function test_the_cover_is_rendered_server_side_for_no_javascript_and_lcp(): void
    {
        $this->withGallery();

        $this->get('/women/test-jumper')
            ->assertOk()
            // A real src attribute, not only an x-bind, so the image appears
            // without JavaScript and counts as the LCP element.
            ->assertSee('src="'.asset('storage/products/cover.jpg').'"', escape: false)
            ->assertSee('fetchpriority="high"', escape: false);
    }

    public function test_the_lightbox_is_present_and_labelled(): void
    {
        $this->withGallery();

        $this->get('/women/test-jumper')
            ->assertOk()
            ->assertSee('aria-modal="true"', escape: false)
            ->assertSee('aria-label="Product images"', escape: false)
            ->assertSee('aria-label="Close images"', escape: false)
            ->assertSee('aria-label="Previous image"', escape: false)
            ->assertSee('aria-label="Next image"', escape: false);
    }

    public function test_the_lightbox_sits_above_the_whatsapp_button_and_toast(): void
    {
        $this->withGallery();

        // Those occupy z-50 and z-[60]; an overlay beneath them would be
        // partly covered.
        $this->get('/women/test-jumper')->assertOk()->assertSee('z-[70]', escape: false);
    }

    // ----------------------------------------------------------------- seo

    public function test_json_ld_lists_every_image(): void
    {
        $this->withGallery();

        $html = $this->get('/women/test-jumper')->assertOk()->getContent();

        preg_match('/"image":(\[.*?\]|"[^"]*")/', $html, $matches);
        $this->assertNotEmpty($matches, 'No image key in the JSON-LD.');

        $decoded = json_decode($matches[1], true);
        $this->assertIsArray($decoded);
        $this->assertCount(5, $decoded);
    }

    public function test_json_ld_keeps_a_single_image_as_a_string(): void
    {
        $this->product();

        $html = $this->get('/women/test-jumper')->assertOk()->getContent();

        // Schema.org accepts either; a bare string is correct for one image.
        $this->assertMatchesRegularExpression('/"image":"[^"]*cover\.jpg"/', $html);
    }

    public function test_a_product_without_a_gallery_renders_as_before(): void
    {
        $this->product();

        $this->get('/women/test-jumper')
            ->assertOk()
            ->assertSee('Test Jumper')
            ->assertSee('The cover shot');
    }
}
